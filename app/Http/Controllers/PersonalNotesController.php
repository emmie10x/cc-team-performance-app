<?php

namespace App\Http\Controllers;

use App\Models\PersonalNote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PersonalNotesController extends Controller
{
    /**
     * Return only the signed-in user's private notes.
     */
    public function index(Request $request): JsonResponse
    {
        $notes = PersonalNote::query()
            ->where('user_id', $request->user()->getAuthIdentifier())
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get([
                'id',
                'title',
                'content',
                'created_at',
                'updated_at',
            ]);

        return response()->json([
            'notes' => $notes,
        ]);
    }

    /**
     * Create a note owned by the signed-in account.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:150'],
            'content' => ['nullable', 'string', 'max:100000'],
        ]);

        $title = trim((string) ($validated['title'] ?? ''));

        $note = PersonalNote::query()->create([
            'user_id' => $request->user()->getAuthIdentifier(),
            'title' => $title !== '' ? $title : 'Untitled note',
            'content' => (string) ($validated['content'] ?? ''),
        ]);

        return response()->json([
            'message' => 'Note created.',
            'note' => $note,
        ], 201);
    }

    /**
     * Update a note only when it belongs to the signed-in account.
     */
    public function update(Request $request, int $note): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'nullable', 'string', 'max:150'],
            'content' => ['sometimes', 'nullable', 'string', 'max:100000'],
        ]);

        $personalNote = $this->ownedNote($request, $note);

        if (array_key_exists('title', $validated)) {
            $title = trim((string) ($validated['title'] ?? ''));
            $personalNote->title = $title !== '' ? $title : 'Untitled note';
        }

        if (array_key_exists('content', $validated)) {
            $personalNote->content = (string) ($validated['content'] ?? '');
        }

        $personalNote->save();

        return response()->json([
            'message' => 'Note saved.',
            'note' => $personalNote->fresh(),
        ]);
    }

    /**
     * Delete a note only when it belongs to the signed-in account.
     */
    public function destroy(Request $request, int $note): JsonResponse
    {
        $personalNote = $this->ownedNote($request, $note);
        $personalNote->delete();

        return response()->json([
            'message' => 'Note deleted.',
            'deleted' => true,
        ]);
    }

    /**
     * Scope every note mutation to the authenticated owner.
     * A guessed note ID belonging to another account returns 404.
     */
    private function ownedNote(Request $request, int $note): PersonalNote
    {
        return PersonalNote::query()
            ->where('user_id', $request->user()->getAuthIdentifier())
            ->whereKey($note)
            ->firstOrFail();
    }
}
