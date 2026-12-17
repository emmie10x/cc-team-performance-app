<?php

namespace App\Http\Controllers;

use App\Models\AssistanceRequest;
use App\Models\AssistanceRequestAttachment;

use App\Models\PrivateConversation;

use App\Models\PrivateMessage;

use App\Models\User;

use App\UserRole;

use Illuminate\Database\QueryException;

use Illuminate\Http\JsonResponse;

use Illuminate\Http\RedirectResponse;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;
use RuntimeException;

use Illuminate\View\View;

class SupportCentreController extends Controller

{

    private const ADMIN_ROLES = [

        'super_admin',

        'admin',

        'qa',

        'mis',

    ];

    /** Show the counsellor's assistance form and their previous requests. */

    public function createAssistance(Request $request): View

    {

        $user = $request->user();

        abort_unless($this->isCounsellor($user), 403);

        $administrators = User::query()

            ->where('is_active', true)

            ->whereIn('role', self::ADMIN_ROLES)

            ->orderBy('name')

            ->get(['id', 'name', 'role']);

        $requests = AssistanceRequest::query()

            ->where('requester_user_id', $user->id)

            ->with(['attachments' => fn ($query) => $query->where('expires_at', '>', now())])

            ->latest()

            ->paginate(10);

        return view('support.assistance.create', compact('administrators', 'requests'));

    }

    /** Store a new, separately tracked assistance request for one administrator. */

    public function storeAssistance(Request $request): RedirectResponse

    {

        $user = $request->user();

        abort_unless($this->isCounsellor($user), 403);

        $data = $request->validate([

            'recipient_user_id' => ['required', 'integer'],

            'subject' => ['required', 'string', 'max:160'],

            'issue' => ['required', 'string', 'min:5', 'max:5000'],

            'attachments' => ['nullable', 'array', 'max:3'],

            'attachments.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],

            'attachments_integrity' => ['nullable', 'string', 'max:4096'],

        ], [

            'attachments.max' => 'You can attach a maximum of 3 screenshots.',

            'attachments.*.image' => 'Each attachment must be a valid image.',

            'attachments.*.mimes' => 'Only PNG, JPG, JPEG and WEBP screenshots are allowed.',

            'attachments.*.max' => 'Each screenshot must be 5 MB or smaller.',

        ]);

        $recipient = User::query()

            ->whereKey($data['recipient_user_id'])

            ->where('is_active', true)

            ->whereIn('role', self::ADMIN_ROLES)

            ->firstOrFail();

        $uploadedFiles = array_values($request->file('attachments', []));
        $clientFingerprints = [];

        if ($uploadedFiles !== []) {
            $clientFingerprints = json_decode((string) $request->input('attachments_integrity', ''), true);

            if (! is_array($clientFingerprints) || count($clientFingerprints) !== count($uploadedFiles)) {
                throw ValidationException::withMessages([
                    'attachments' => 'Screenshot integrity information was missing. Please select the screenshots again and resubmit.',
                ]);
            }

            foreach ($uploadedFiles as $index => $uploadedFile) {
                $fingerprint = $clientFingerprints[$index] ?? null;
                $sourcePath = $uploadedFile->getRealPath();
                $sourceHash = is_string($sourcePath) ? @hash_file('sha256', $sourcePath) : false;
                $browserHash = is_array($fingerprint) ? strtolower((string) ($fingerprint['sha256'] ?? '')) : '';
                $browserSize = is_array($fingerprint) ? (int) ($fingerprint['size'] ?? -1) : -1;
                $browserType = is_array($fingerprint) ? strtolower((string) ($fingerprint['type'] ?? '')) : '';
                $serverMime = (string) $uploadedFile->getMimeType();
                $serverSize = (int) $uploadedFile->getSize();

                // Browser File.type can be inferred from the filename extension,
                // not the actual bytes. A JPEG named "photo.png" may be reported as
                // image/png by the browser while PHP correctly detects image/jpeg.
                // The server-detected MIME is authoritative; verify bytes and size here.
                if ($browserType !== $serverMime) {
                    Log::info('Assistance screenshot browser MIME differs from detected file content; using server-detected MIME.', [
                        'requester_user_id' => $user->id,
                        'attachment_index' => $index,
                        'browser_type' => $browserType,
                        'server_detected_type' => $serverMime,
                    ]);
                }

                if (
                    ! is_string($sourceHash)
                    || ! preg_match('/^[a-f0-9]{64}$/', $browserHash)
                    || ! hash_equals($browserHash, $sourceHash)
                    || $browserSize !== $serverSize
                ) {
                    Log::warning('Assistance screenshot differed between browser selection and PHP upload temporary file.', [
                        'requester_user_id' => $user->id,
                        'attachment_index' => $index,
                        'browser_size' => $browserSize,
                        'server_size' => $serverSize,
                        'browser_type' => $browserType,
                        'server_type' => $serverMime,
                        'browser_hash_matches_server' => is_string($sourceHash) && is_string($browserHash) && hash_equals($browserHash, $sourceHash),
                    ]);

                    throw ValidationException::withMessages([
                        'attachments' => 'A screenshot changed while being uploaded. Please choose the original image again and submit the request.',
                    ]);
                }
            }
        }

        $submittedAt = now();

        $expiresAt = $submittedAt->copy()->addHours(72);

        $storedPaths = [];

        try {

            DB::transaction(function () use ($user, $recipient, $data, $uploadedFiles, $clientFingerprints, $submittedAt, $expiresAt, &$storedPaths): void {

                $assistanceRequest = AssistanceRequest::create([

                    'requester_user_id' => $user->id,

                    'requester_name' => $user->name,

                    'requester_role' => $this->roleValue($user),

                    'recipient_user_id' => $recipient->id,

                    'recipient_name' => $recipient->name,

                    'recipient_role' => $this->roleValue($recipient),

                    'subject' => $data['subject'],

                    'issue' => $data['issue'],

                    'status' => 'pending',

                    'created_at' => $submittedAt,

                    'updated_at' => $submittedAt,

                ]);

                $disk = Storage::disk('local');

                foreach ($uploadedFiles as $index => $file) {

                    $mimeType = (string) $file->getMimeType();

                    $extension = match ($mimeType) {

                        'image/jpeg' => 'jpg',

                        'image/png' => 'png',

                        'image/webp' => 'webp',

                        default => throw new RuntimeException('The uploaded screenshot type is not supported.'),

                    };

                    $uploadedAbsolutePath = $file->getRealPath();
                    $sourceStream = is_string($uploadedAbsolutePath)
                        ? @fopen($uploadedAbsolutePath, 'rb')
                        : false;

                    if (! is_resource($sourceStream)) {
                        throw new RuntimeException('The uploaded screenshot could not be opened for binary storage.');
                    }

                    $storedPath = 'assistance-attachments/' . $assistanceRequest->id
                        . '/' . Str::uuid()->toString() . '.' . $extension;

                    try {
                        $writeSucceeded = $disk->writeStream($storedPath, $sourceStream);
                    } finally {
                        if (is_resource($sourceStream)) {
                            fclose($sourceStream);
                        }
                    }

                    if (! $writeSucceeded || ! $disk->exists($storedPath)) {
                        throw new RuntimeException('A screenshot could not be saved to private storage.');
                    }

                    $storedPaths[] = $storedPath;

                    // Verify browser -> PHP -> private storage as three separate stages.
                    $storedAbsolutePath = $disk->path($storedPath);
                    $storedSize = (int) $disk->size($storedPath);
                    $uploadedSize = (int) $file->getSize();
                    $uploadedHash = is_string($uploadedAbsolutePath)
                        ? @hash_file('sha256', $uploadedAbsolutePath)
                        : false;
                    $storedHash = is_file($storedAbsolutePath)
                        ? @hash_file('sha256', $storedAbsolutePath)
                        : false;
                    $browserHash = strtolower((string) ($clientFingerprints[$index]['sha256'] ?? ''));
                    $storedImageInfo = is_file($storedAbsolutePath)
                        ? @getimagesize($storedAbsolutePath)
                        : false;

                    $browserToPhpMatches = is_string($uploadedHash)
                        && preg_match('/^[a-f0-9]{64}$/', $browserHash)
                        && hash_equals($browserHash, $uploadedHash);
                    $phpToStorageMatches = is_string($uploadedHash)
                        && is_string($storedHash)
                        && hash_equals($uploadedHash, $storedHash);

                    if (
                        ! $browserToPhpMatches
                        || ! $phpToStorageMatches
                        || $storedSize !== $uploadedSize
                        || ! is_array($storedImageInfo)
                        || ($storedImageInfo['mime'] ?? null) !== $mimeType
                    ) {
                        Log::error('Assistance screenshot integrity check failed after private storage write.', [
                            'requester_user_id' => $user->id,
                            'request_id' => $assistanceRequest->id,
                            'attachment_index' => $index,
                            'browser_to_php_matches' => (bool) $browserToPhpMatches,
                            'php_to_storage_matches' => (bool) $phpToStorageMatches,
                            'uploaded_size' => $uploadedSize,
                            'stored_size' => $storedSize,
                            'mime_type' => $mimeType,
                            'stored_image_header_valid' => is_array($storedImageInfo),
                        ]);

                        throw ValidationException::withMessages([
                            'attachments' => 'A screenshot failed its integrity check during upload. Please select the original image again.',
                        ]);
                    }

                    $originalName = basename(str_replace('\\', '/', (string) $file->getClientOriginalName()));

                    $originalName = preg_replace('/[\x00-\x1F\x7F]/u', '', $originalName) ?: ('screenshot.' . $extension);

                    // Match the stored/download filename extension to the detected image bytes.
                    // This avoids serving JPEG content with a misleading .png filename.
                    $originalBaseName = pathinfo($originalName, PATHINFO_FILENAME);
                    $originalBaseName = trim((string) $originalBaseName) !== ''
                        ? (string) $originalBaseName
                        : 'screenshot';
                    $originalName = $originalBaseName . '.' . $extension;

                    $originalName = function_exists('mb_substr')

                        ? mb_substr($originalName, 0, 255)

                        : substr($originalName, 0, 255);

                    $assistanceRequest->attachments()->create([

                        'uploaded_by_user_id' => $user->id,

                        'original_name' => $originalName,

                        'stored_path' => $storedPath,

                        'mime_type' => $mimeType,

                        'size_bytes' => $storedSize,

                        'expires_at' => $expiresAt,

                    ]);

                }

            });

        } catch (Throwable $exception) {

            foreach ($storedPaths as $storedPath) {

                Storage::disk('local')->delete($storedPath);

            }

            throw $exception;

        }

        return redirect()

            ->route('support.assistance.create')

            ->with('success', 'Your assistance request has been sent.');

    }

    /** Show each administrator their assigned requests; Super Admin can oversee all. */

    public function assistanceIndex(Request $request): View

    {

        $user = $request->user();

        abort_unless($this->isAdministrator($user), 403);

        $query = AssistanceRequest::query()

            ->with(['attachments' => fn ($attachmentQuery) => $attachmentQuery->where('expires_at', '>', now())])

            ->withCount(['attachments' => fn ($attachmentQuery) => $attachmentQuery->where('expires_at', '>', now())])

            ->latest();

        if (!$this->isSuperAdmin($user)) {

            $query->where('recipient_user_id', $user->id);

        }

        if ($request->filled('status') && in_array($request->input('status'), [

            'pending', 'acknowledged', 'contacted', 'resolved',

        ], true)) {

            $query->where('status', $request->input('status'));

        }

        $requests = $query->paginate(20)->withQueryString();

        return view('support.assistance.index', compact('requests'));

    }

    /** Show the complete assistance request to its assigned recipient or Super Admin. */

    public function showAssistance(Request $request, AssistanceRequest $assistanceRequest): View

    {

        $user = $request->user();

        abort_unless($this->isAdministrator($user), 403);

        if (!$this->isSuperAdmin($user)) {

            abort_unless(

                (int) $assistanceRequest->recipient_user_id === (int) $user->id,

                403

            );

        }

        $assistanceRequest->load(['attachments' => fn ($query) => $query->where('expires_at', '>', now())]);

        return view('support.assistance.show', compact('assistanceRequest'));

    }

    /** Update a request's workflow status. Only its recipient or Super Admin may do this. */

    public function updateAssistanceStatus(Request $request, AssistanceRequest $assistanceRequest): RedirectResponse

    {

        $user = $request->user();

        abort_unless($this->isAdministrator($user), 403);

        if (!$this->isSuperAdmin($user)) {

            abort_unless((int) $assistanceRequest->recipient_user_id === (int) $user->id, 403);

        }

        $data = $request->validate([

            'status' => ['required', 'in:acknowledged,contacted,resolved'],

        ]);

        $transitions = [

            'pending' => ['acknowledged'],

            'acknowledged' => ['contacted', 'resolved'],

            'contacted' => ['resolved'],

            'resolved' => [],

        ];

        $allowed = $transitions[$assistanceRequest->status] ?? [];

        abort_unless(in_array($data['status'], $allowed, true), 422, 'This status change is not allowed.');

        $now = now();

        $assistanceRequest->status = $data['status'];

        if ($data['status'] === 'acknowledged') {

            $assistanceRequest->acknowledged_at = $now;

        } elseif ($data['status'] === 'contacted') {

            $assistanceRequest->contacted_at = $now;

        } elseif ($data['status'] === 'resolved') {

            $assistanceRequest->resolved_at = $now;

        }

        $assistanceRequest->save();

        return back()->with('success', 'Assistance request updated.');

    }

    /** Stream a screenshot only to its requester, assigned administrator or Super Admin. */
    public function viewAssistanceAttachment(Request $request, AssistanceRequestAttachment $attachment)
    {
        return $this->assistanceAttachmentResponse($request, $attachment, false);
    }

    /** Download a screenshot only to its requester, assigned administrator or Super Admin. */
    public function downloadAssistanceAttachment(Request $request, AssistanceRequestAttachment $attachment)
    {
        return $this->assistanceAttachmentResponse($request, $attachment, true);
    }

    private function assistanceAttachmentResponse(Request $request, AssistanceRequestAttachment $attachment, bool $download)
    {
        $user = $request->user();
        abort_unless($user, 401);

        $assistanceRequest = $attachment->assistanceRequest;
        abort_unless($assistanceRequest, 404);

        $isRequester = (int) $assistanceRequest->requester_user_id === (int) $user->id;
        $isAssignedRecipient = (int) $assistanceRequest->recipient_user_id === (int) $user->id;

        abort_unless($isRequester || $isAssignedRecipient || $this->isSuperAdmin($user), 403);
        abort_if($attachment->isExpired(), 404);

        $storedPath = (string) $attachment->stored_path;
        abort_unless(
            str_starts_with($storedPath, 'assistance-attachments/') && ! str_contains($storedPath, '..'),
            404
        );

        abort_unless(in_array($attachment->mime_type, ['image/jpeg', 'image/png', 'image/webp'], true), 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($storedPath), 404);

        try {
            $storedSize = (int) $disk->size($storedPath);
            $storedMime = (string) $disk->mimeType($storedPath);
        } catch (Throwable $exception) {
            Log::warning('Assistance screenshot metadata could not be read from private storage.', [
                'attachment_id' => $attachment->id,
                'exception' => $exception->getMessage(),
            ]);
            abort(404);
        }

        if ($storedSize !== (int) $attachment->size_bytes || $storedMime !== $attachment->mime_type) {
            Log::warning('Assistance screenshot metadata differs from its attachment record.', [
                'attachment_id' => $attachment->id,
                'record_size' => (int) $attachment->size_bytes,
                'stored_size' => $storedSize,
                'record_mime' => $attachment->mime_type,
                'stored_mime' => $storedMime,
            ]);
            abort(404);
        }

        $safeName = basename(str_replace('\\', '/', (string) $attachment->original_name));
        $headers = [
            'Content-Type' => $attachment->mime_type,
            'Content-Length' => (string) $storedSize,
            'Cache-Control' => 'private, no-store, max-age=0',
            'Pragma' => 'no-cache',
            'X-Content-Type-Options' => 'nosniff',
            'Accept-Ranges' => 'none',
        ];

        // Stream through Laravel's configured private disk. This avoids exposing
        // absolute server paths and avoids BinaryFileResponse/X-Sendfile behaviour.
        Log::info('Assistance screenshot streamed from private storage.', [
            'attachment_id' => $attachment->id,
            'size_bytes' => $storedSize,
            'mime_type' => $storedMime,
            'mode' => $download ? 'download' : 'inline',
        ]);

        return $download
            ? $disk->download($storedPath, $safeName, $headers)
            : $disk->response($storedPath, $safeName, $headers, 'inline');
    }

    /** Directory for counsellors; administrators see their own conversations. */

    /** Show every conversation belonging to the signed-in participant. */
    public function chatsIndex(Request $request): View
    {
        $user = $request->user();
        abort_unless($this->isCounsellor($user) || $this->isAdministrator($user), 403);

        $filter = (string) $request->query('filter', 'all');
        if (! in_array($filter, ['all', 'unread', 'read', 'starred'], true)) {
            $filter = 'all';
        }

        $baseQuery = PrivateConversation::query();
        $this->applyParticipantScope($baseQuery, $user);

        $filterCounts = [
            'all' => (clone $baseQuery)->count(),
            'unread' => $this->applyUnreadFilter(clone $baseQuery, $user)->count(),
            'read' => $this->applyReadFilter(clone $baseQuery, $user)->count(),
            'starred' => $this->applyStarredFilter(clone $baseQuery, $user)->count(),
        ];

        $conversationsQuery = clone $baseQuery;
        if ($filter === 'unread') {
            $this->applyUnreadFilter($conversationsQuery, $user);
        } elseif ($filter === 'read') {
            $this->applyReadFilter($conversationsQuery, $user);
        } elseif ($filter === 'starred') {
            $this->applyStarredFilter($conversationsQuery, $user);
        }

        // These aliases let the view read the correct participant-specific state
        // even when an administrator is stored in either legacy participant slot.
        $conversationsQuery
            ->select('private_conversations.*')
            ->selectRaw(
                'CASE WHEN counsellor_user_id = ? THEN counsellor_last_read_at ELSE admin_last_read_at END AS participant_last_read_at',
                [(int) $user->id]
            )
            ->selectRaw(
                'CASE WHEN counsellor_user_id = ? THEN counsellor_starred_at ELSE admin_starred_at END AS participant_starred_at',
                [(int) $user->id]
            )
            ->with(['counsellorUser', 'administrator'])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id');

        $directoryConversations = (clone $baseQuery)
            ->with(['counsellorUser', 'administrator'])
            ->get();

        $conversationsByParticipant = $directoryConversations->mapWithKeys(
            function (PrivateConversation $conversation) use ($user) {
                $this->attachParticipantViewData($conversation, $user);
                $otherId = (int) $conversation->otherParticipant->id;
                return [$otherId => $conversation];
            }
        );

        $conversations = $conversationsQuery
            ->paginate(20)
            ->withQueryString();

        $conversations->getCollection()->transform(function (PrivateConversation $conversation) use ($user) {
            return $this->attachParticipantViewData($conversation, $user);
        });

        $administratorsQuery = User::query()
            ->where('is_active', true)
            ->whereIn('role', self::ADMIN_ROLES)
            ->orderBy('name');

        if ($this->isAdministrator($user)) {
            $administratorsQuery->whereKeyNot($user->id);
        }

        $administrators = $administratorsQuery->get(['id', 'name', 'role']);

        $counsellors = $this->isAdministrator($user)
            ? User::query()
                ->where('is_active', true)
                ->where('role', 'counsellor')
                ->orderBy('name')
                ->get(['id', 'name', 'role'])
            : collect();

        // Keep the old variable available for existing counsellor directory markup
        // while the view is updated to use the role-neutral directory map.
        $conversationsByAdmin = $conversationsByParticipant;
        $readAtColumn = 'participant_last_read_at';
        $starredAtColumn = 'participant_starred_at';

        return view('support.chats.index', compact(
            'conversations',
            'conversationsByAdmin',
            'conversationsByParticipant',
            'administrators',
            'counsellors',
            'filter',
            'filterCounts',
            'readAtColumn',
            'starredAtColumn'
        ));
    }

    /** Any active counsellor or administrator may start an eligible one-to-one chat. */
    public function startChat(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($this->isCounsellor($user) || $this->isAdministrator($user), 403);

        // admin_user_id is accepted for compatibility with the existing counsellor form.
        $recipientId = $request->input('recipient_user_id', $request->input('admin_user_id'));
        $request->validate([
            'recipient_user_id' => ['nullable', 'integer'],
            'admin_user_id' => ['nullable', 'integer'],
        ]);
        abort_unless(filter_var($recipientId, FILTER_VALIDATE_INT) !== false, 422, 'Choose a valid recipient.');

        $recipient = User::query()
            ->whereKey((int) $recipientId)
            ->where('is_active', true)
            ->firstOrFail();

        abort_unless((int) $recipient->id !== (int) $user->id, 422, 'You cannot start a conversation with yourself.');

        $recipientRole = $this->roleValue($recipient);
        $recipientIsAdministrator = in_array($recipientRole, self::ADMIN_ROLES, true);
        $recipientIsCounsellor = $recipientRole === 'counsellor';

        // Counsellors may contact administrators only. Administrators may contact
        // either an active counsellor or another active administrator.
        abort_unless(
            $this->isCounsellor($user)
                ? $recipientIsAdministrator
                : ($recipientIsAdministrator || $recipientIsCounsellor),
            403,
            'This recipient is not available for private chat.'
        );

        if ($this->isCounsellor($user)) {
            // Keep the established counsellor/admin column orientation unchanged.
            $participantOneId = (int) $user->id;
            $participantTwoId = (int) $recipient->id;
        } elseif ($recipientIsCounsellor) {
            // Admin-initiated counsellor chats use the same legacy orientation.
            $participantOneId = (int) $recipient->id;
            $participantTwoId = (int) $user->id;
        } else {
            // Admin/admin conversations are stored in a canonical order so either
            // administrator opening the chat reuses the same unique pair.
            $participantIds = [(int) $user->id, (int) $recipient->id];
            sort($participantIds, SORT_NUMERIC);
            [$participantOneId, $participantTwoId] = $participantIds;
        }

        try {
            $conversation = PrivateConversation::firstOrCreate([
                'counsellor_user_id' => $participantOneId,
                'admin_user_id' => $participantTwoId,
            ]);
        } catch (QueryException $exception) {
            // A simultaneous click may hit the unique pair index; reuse the row that won.
            $conversation = PrivateConversation::query()
                ->where('counsellor_user_id', $participantOneId)
                ->where('admin_user_id', $participantTwoId)
                ->first();

            if (! $conversation) {
                throw $exception;
            }
        }

        return redirect()->route('support.chats.show', $conversation);
    }

    /** Display a conversation only to its two recorded participants. */
    public function showChat(Request $request, PrivateConversation $conversation): View
    {
        $user = $request->user();
        $this->authorizeConversation($user, $conversation);

        // Presence is specific to the Support Centre chat area, not a claim that
        // the user is online anywhere else in the application.
        $this->touchChatPresence($user);
        $this->markConversationRead($user, $conversation);
        $conversation->refresh();
        $conversation->load(['counsellorUser', 'administrator']);

        $this->attachParticipantViewData($conversation, $user);
        $otherParticipant = $conversation->otherParticipant;
        $isStarred = $conversation->participant_starred_at !== null;
        $otherIsOnline = $this->isChatParticipantOnline($otherParticipant);
        $peerLastReadAt = $conversation->{$this->readAtColumn($otherParticipant, $conversation)};

        $messages = $conversation->messages()
            ->with('sender:id,name')
            ->where('expires_at', '>', now())
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(200)
            ->get()
            ->reverse()
            ->values();

        $messages->each(function (PrivateMessage $message) use ($user, $peerLastReadAt) {
            $isMine = (int) $message->sender_user_id === (int) $user->id;
            $isRead = $isMine
                && $peerLastReadAt
                && $message->created_at
                && $message->created_at->lte($peerLastReadAt);

            $message->setAttribute('is_read_by_recipient', (bool) $isRead);
        });

        return view('support.chats.show', compact(
            'conversation',
            'messages',
            'otherParticipant',
            'isStarred',
            'otherIsOnline'
        ));
    }

    /** Toggle a star for the signed-in participant only. */
    public function toggleStar(Request $request, PrivateConversation $conversation): RedirectResponse
    {
        $user = $request->user();
        $this->authorizeConversation($user, $conversation);
        $column = $this->starredAtColumn($user, $conversation);
        $conversation->{$column} = $conversation->{$column} ? null : now();
        $conversation->save();

        $redirect = $request->input('return_to') === 'chat'
            ? redirect()->route('support.chats.show', $conversation)
            : redirect()->route('support.chats.index', ['filter' => $request->input('filter', 'all')]);

        return $redirect->with('success', $conversation->{$column}
            ? 'Conversation added to Starred.'
            : 'Conversation removed from Starred.');
    }

    /** Poll active messages, refresh Support Centre presence and calculate read ticks. */
    public function chatMessages(Request $request, PrivateConversation $conversation): JsonResponse
    {
        $user = $request->user();
        $this->authorizeConversation($user, $conversation);
        $this->touchChatPresence($user);
        $this->markConversationRead($user, $conversation);
        $conversation->refresh();
        $conversation->load(['counsellorUser', 'administrator']);

        $otherParticipant = (int) $conversation->counsellor_user_id === (int) $user->id
            ? $conversation->administrator
            : $conversation->counsellorUser;

        abort_unless($otherParticipant, 404, 'The other participant is no longer available.');

        $peerLastReadAt = $conversation->{$this->readAtColumn($otherParticipant, $conversation)};
        $otherIsOnline = $this->isChatParticipantOnline($otherParticipant);

        $messages = $conversation->messages()
            ->with('sender:id,name')
            ->where('expires_at', '>', now())
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(200)
            ->get()
            ->reverse()
            ->values()
            ->map(function (PrivateMessage $message) use ($user, $peerLastReadAt) {
                $isMine = (int) $message->sender_user_id === (int) $user->id;
                $isRead = $isMine
                    && $peerLastReadAt
                    && $message->created_at
                    && $message->created_at->lte($peerLastReadAt);

                return [
                    'id' => $message->id,
                    'sender_id' => (int) $message->sender_user_id,
                    'sender_name' => $message->sender?->name ?? 'Former user',
                    'body' => $message->body,
                    'created_at' => $message->created_at?->toIso8601String(),
                    'expires_at' => $message->expires_at?->toIso8601String(),
                    'is_read' => (bool) $isRead,
                ];
            });

        return response()->json([
            'messages' => $messages,
            'other_online' => $otherIsOnline,
        ])->header('Cache-Control', 'no-store, private');
    }

    /** Send text-only content with a fixed 72-hour expiry. */
    public function storeChatMessage(Request $request, PrivateConversation $conversation): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $this->authorizeConversation($user, $conversation);
        $data = $request->validate([
            'body' => ['required', 'string', 'max:3000'],
        ]);

        $sentAt = now();
        $message = DB::transaction(function () use ($conversation, $user, $data, $sentAt) {
            $lockedConversation = PrivateConversation::query()
                ->whereKey($conversation->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->authorizeConversation($user, $lockedConversation);

            $newMessage = $lockedConversation->messages()->create([
                'sender_user_id' => $user->id,
                'body' => $data['body'],
                'expires_at' => $sentAt->copy()->addHours(72),
                'created_at' => $sentAt,
                'updated_at' => $sentAt,
            ]);

            $lockedConversation->last_message_at = $sentAt;
            $lockedConversation->{$this->readAtColumn($user, $lockedConversation)} = $sentAt;
            $lockedConversation->save();

            return $newMessage;
        });

        if (! $request->expectsJson()) {
            return redirect()->route('support.chats.show', $conversation);
        }

        return response()->json([
            'message' => [
                'id' => $message->id,
                'sender_id' => (int) $user->id,
                'sender_name' => $user->name,
                'body' => $message->body,
                'created_at' => $message->created_at?->toIso8601String(),
                'expires_at' => $message->expires_at?->toIso8601String(),
                'is_read' => false,
            ],
        ], 201)->header('Cache-Control', 'no-store, private');
    }

    /** Store an expiring heartbeat while a participant is active in Private Chats. */
    private function touchChatPresence(User $user): void
    {
        Cache::put(
            $this->chatPresenceKey((int) $user->id),
            now()->timestamp,
            now()->addSeconds(75)
        );
    }

    /** Presence means the user's Private Chats page has polled within the last 75 seconds. */
    private function isChatParticipantOnline(User $user): bool
    {
        $lastActivity = Cache::get($this->chatPresenceKey((int) $user->id));

        return is_numeric($lastActivity)
            && (int) $lastActivity >= now()->subSeconds(75)->timestamp;
    }

    private function chatPresenceKey(int $userId): string
    {
        return 'support-centre:private-chat:presence:' . $userId;
    }

    /** Restrict access to the exact two IDs recorded on the conversation. */
    private function authorizeConversation(User $user, PrivateConversation $conversation): void
    {
        $allowedRole = $this->isCounsellor($user) || $this->isAdministrator($user);
        $isRecordedParticipant = (int) $conversation->counsellor_user_id === (int) $user->id
            || (int) $conversation->admin_user_id === (int) $user->id;

        abort_unless($allowedRole && $isRecordedParticipant, 403);
    }

    /** Limit the conversation list to rows containing this exact participant ID. */
    private function applyParticipantScope($query, User $user): void
    {
        if ($this->isCounsellor($user)) {
            $query->where('counsellor_user_id', $user->id);
            return;
        }

        $query->where(function ($participantQuery) use ($user) {
            $participantQuery
                ->where('counsellor_user_id', $user->id)
                ->orWhere('admin_user_id', $user->id);
        });
    }

    private function applyUnreadFilter($query, User $user)
    {
        $id = (int) $user->id;

        return $query->where(function ($participantQuery) use ($id) {
            $participantQuery
                ->where(function ($slotQuery) use ($id) {
                    $slotQuery->where('counsellor_user_id', $id)
                        ->whereNotNull('last_message_at')
                        ->where(function ($readQuery) {
                            $readQuery->whereNull('counsellor_last_read_at')
                                ->orWhereColumn('last_message_at', '>', 'counsellor_last_read_at');
                        });
                })
                ->orWhere(function ($slotQuery) use ($id) {
                    $slotQuery->where('admin_user_id', $id)
                        ->whereNotNull('last_message_at')
                        ->where(function ($readQuery) {
                            $readQuery->whereNull('admin_last_read_at')
                                ->orWhereColumn('last_message_at', '>', 'admin_last_read_at');
                        });
                });
        });
    }

    private function applyReadFilter($query, User $user)
    {
        $id = (int) $user->id;

        return $query->where(function ($participantQuery) use ($id) {
            $participantQuery
                ->where(function ($slotQuery) use ($id) {
                    $slotQuery->where('counsellor_user_id', $id)
                        ->where(function ($readQuery) {
                            $readQuery->whereNull('last_message_at')
                                ->orWhere(function ($readState) {
                                    $readState->whereNotNull('counsellor_last_read_at')
                                        ->whereColumn('last_message_at', '<=', 'counsellor_last_read_at');
                                });
                        });
                })
                ->orWhere(function ($slotQuery) use ($id) {
                    $slotQuery->where('admin_user_id', $id)
                        ->where(function ($readQuery) {
                            $readQuery->whereNull('last_message_at')
                                ->orWhere(function ($readState) {
                                    $readState->whereNotNull('admin_last_read_at')
                                        ->whereColumn('last_message_at', '<=', 'admin_last_read_at');
                                });
                        });
                });
        });
    }

    private function applyStarredFilter($query, User $user)
    {
        $id = (int) $user->id;

        return $query->where(function ($participantQuery) use ($id) {
            $participantQuery
                ->where(function ($slotQuery) use ($id) {
                    $slotQuery->where('counsellor_user_id', $id)
                        ->whereNotNull('counsellor_starred_at');
                })
                ->orWhere(function ($slotQuery) use ($id) {
                    $slotQuery->where('admin_user_id', $id)
                        ->whereNotNull('admin_starred_at');
                });
        });
    }

    private function readAtColumn(User $user, PrivateConversation $conversation): string
    {
        if ((int) $conversation->counsellor_user_id === (int) $user->id) {
            return 'counsellor_last_read_at';
        }

        if ((int) $conversation->admin_user_id === (int) $user->id) {
            return 'admin_last_read_at';
        }

        abort(403);
    }

    private function starredAtColumn(User $user, PrivateConversation $conversation): string
    {
        if ((int) $conversation->counsellor_user_id === (int) $user->id) {
            return 'counsellor_starred_at';
        }

        if ((int) $conversation->admin_user_id === (int) $user->id) {
            return 'admin_starred_at';
        }

        abort(403);
    }

    private function attachParticipantViewData(PrivateConversation $conversation, User $user): PrivateConversation
    {
        $conversation->loadMissing(['counsellorUser', 'administrator']);

        $otherParticipant = (int) $conversation->counsellor_user_id === (int) $user->id
            ? $conversation->administrator
            : $conversation->counsellorUser;

        abort_unless($otherParticipant, 404, 'The other participant is no longer available.');

        $conversation->setRelation('otherParticipant', $otherParticipant);
        $conversation->setAttribute(
            'participant_last_read_at',
            $conversation->{$this->readAtColumn($user, $conversation)}
        );
        $conversation->setAttribute(
            'participant_starred_at',
            $conversation->{$this->starredAtColumn($user, $conversation)}
        );

        return $conversation;
    }

    private function markConversationRead(User $user, PrivateConversation $conversation): void
    {
        $column = $this->readAtColumn($user, $conversation);
        $conversation->{$column} = now();
        $conversation->save();
    }

    private function isCounsellor(User $user): bool

    {

        return $this->roleValue($user) === 'counsellor';

    }

    private function isAdministrator(User $user): bool

    {

        return in_array($this->roleValue($user), self::ADMIN_ROLES, true);

    }

    private function isSuperAdmin(User $user): bool

    {

        return $this->roleValue($user) === 'super_admin';

    }

    private function roleValue(User $user): string

    {

        return $user->role instanceof UserRole

            ? $user->role->value

            : (string) $user->role;

    }

}
