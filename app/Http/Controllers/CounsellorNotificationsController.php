<?php
namespace App\Http\Controllers;

use App\Models\Counsellor;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CounsellorNotificationsController extends Controller
{
    /**
     * Show all notifications belonging to the logged-in counsellor.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $counsellor = Counsellor::query()
            ->whereKey($user->counsellor_id)
            ->where('is_active', true)
            ->first();

        if (! $counsellor) {
            abort(
                403,
                'Your user account is not linked to an active counsellor profile.'
            );
        }

        
$notifications = DB::table('qa_notifications as n')
    ->leftJoin('users as sender', 'sender.id', '=', 'n.sent_by')
    ->leftJoin('qa_live_audit_requests as live_audit', function ($join) {
        $join->on('live_audit.notification_id', '=', 'n.id')
            ->orOn('live_audit.reminder_notification_id', '=', 'n.id');
    })
    ->leftJoin('qa_live_audit_reschedule_requests as pending_reschedule', function ($join) {
    $join->on(
        'pending_reschedule.live_audit_request_id',
        '=',
        'live_audit.id'
    )->where('pending_reschedule.status', '=', 'pending');
})
    ->where('n.counsellor_id', $counsellor->id)
    ->select([
        'n.id',
        'n.type',
        'n.message',
        'n.sent_at',
        'n.seen_at',
        'n.status',
        'n.response_status',
        'n.responded_at',
        'sender.name as sender_name',
        'live_audit.id as live_audit_request_id',
        'live_audit.status as live_audit_status',
        'live_audit.scheduled_end_at as live_audit_scheduled_end_at',
        'live_audit.escalated_at as live_audit_escalated_at',
        'pending_reschedule.id as pending_reschedule_id',
    ])
    ->orderByRaw(
        "CASE WHEN n.status = 'unread' THEN 0 ELSE 1 END"
    )
    ->orderByDesc('n.sent_at')
    ->orderByDesc('n.id')
    ->paginate(20);


        $unreadCount = DB::table('qa_notifications')
            ->where('counsellor_id', $counsellor->id)
            ->where('status', 'unread')
            ->count();

        return view(
            'counsellor.notifications.index',
            compact('counsellor', 'notifications', 'unreadCount')
        );
    }

    /**
     * Mark a notification as read without recording an audit response.
     */
    public function markRead(
        Request $request,
        int $notification
    ): RedirectResponse {
        $user = $request->user();

        $counsellor = Counsellor::query()
            ->whereKey($user->counsellor_id)
            ->where('is_active', true)
            ->first();

        if (! $counsellor) {
            abort(
                403,
                'Your user account is not linked to an active counsellor profile.'
            );
        }

        $notificationExists = DB::table('qa_notifications')
            ->where('id', $notification)
            ->where('counsellor_id', $counsellor->id)
            ->exists();

        if (! $notificationExists) {
            abort(404);
        }

        $updated = DB::table('qa_notifications')
            ->where('id', $notification)
            ->where('counsellor_id', $counsellor->id)
            ->where('status', 'unread')
            ->update([
                'status' => 'read',
                'seen_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            $updated
                ? 'Notification marked as read.'
                : 'This notification has already been read.'
        );
    }
}
