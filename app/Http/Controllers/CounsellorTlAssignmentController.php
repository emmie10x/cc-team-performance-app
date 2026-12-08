<?php

namespace App\Http\Controllers;

use App\Models\Counsellor;
use App\Models\CounsellorTlAssignment;
use App\Models\User;
use App\Services\CounsellorTlAssignmentService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CounsellorTlAssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $counsellors = Counsellor::query()
            ->with('team:id,name')
            ->where('is_active', true)
            ->whereNotIn('name', ['Total', 'Grand Total'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('team', fn ($teamQuery) => $teamQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('name')
            ->get();

        $counsellorIds = $counsellors->pluck('id');
        $assignments = CounsellorTlAssignment::query()
            ->with(['tl:id,name,email', 'assignedBy:id,name', 'endedBy:id,name', 'cancelledBy:id,name'])
            ->whereIn('counsellor_id', $counsellorIds)
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->get()
            ->groupBy('counsellor_id');

        $activeTls = User::query()
            ->where('role', 'admin')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $now = Carbon::now(config('app.timezone', 'Asia/Kolkata'));
        $currentMonthStart = $now->copy()->startOfMonth();
        $currentMonthEnd = $now->copy()->endOfMonth();
        $nextMonthStart = $now->copy()->addMonth()->startOfMonth();
        $today = $now->toDateString();

        $sourceTlIds = \Illuminate\Support\Facades\DB::table('counsellor_tl_assignments as assignments')
            ->join('counsellors', 'counsellors.id', '=', 'assignments.counsellor_id')
            ->where('counsellors.is_active', true)
            ->whereNull('assignments.cancelled_at')
            ->where(function ($query) use ($today, $currentMonthStart, $currentMonthEnd) {
                $query->where(function ($month) use ($currentMonthStart, $currentMonthEnd) {
                    $month->whereDate('assignments.effective_from', '<=', $currentMonthEnd->toDateString())
                        ->where(function ($end) use ($currentMonthStart) {
                            $end->whereNull('assignments.effective_to')
                                ->orWhereDate('assignments.effective_to', '>=', $currentMonthStart->toDateString());
                        });
                })->orWhereDate('assignments.effective_from', '>', $today);
            })
            ->distinct()
            ->pluck('assignments.tl_user_id');

        $sourceTls = User::query()
            ->whereIn('id', $sourceTlIds)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role', 'is_active']);

        $rows = $counsellors->map(function (Counsellor $counsellor) use (
            $assignments,
            $currentMonthStart,
            $currentMonthEnd,
            $nextMonthStart
        ) {
            $history = $assignments->get($counsellor->id, collect())
                ->whereNull('cancelled_at')
                ->values();

            $current = $history->first(function ($assignment) use ($currentMonthStart, $currentMonthEnd) {
                $from = Carbon::parse($assignment->effective_from)->startOfDay();
                $to = $assignment->effective_to
                    ? Carbon::parse($assignment->effective_to)->endOfDay()
                    : null;

                return $from->lte($currentMonthEnd)
                    && (!$to || $to->gte($currentMonthStart));
            });

            $next = $history->first(function ($assignment) use ($nextMonthStart) {
                $from = Carbon::parse($assignment->effective_from)->startOfDay();
                $to = $assignment->effective_to
                    ? Carbon::parse($assignment->effective_to)->endOfDay()
                    : null;

                return $from->lte($nextMonthStart)
                    && (!$to || $to->gte($nextMonthStart));
            });

            return [
                'counsellor' => $counsellor,
                'current' => $current,
                'next' => $next,
                'history' => $history,
            ];
        });

        $historyRows = CounsellorTlAssignment::query()
            ->with(['counsellor:id,name,team_id', 'counsellor.team:id,name', 'tl:id,name', 'assignedBy:id,name', 'endedBy:id,name', 'cancelledBy:id,name'])
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('counsellor', fn ($counsellorQuery) => $counsellorQuery->where('name', 'like', "%{$search}%"));
            })
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->get();

        return view('tl-assignments.index', [
            'rows' => $rows,
            'activeTls' => $activeTls,
            'sourceTls' => $sourceTls,
            'historyRows' => $historyRows,
            'search' => $search,
            'currentMonthLabel' => $currentMonthStart->format('F Y'),
            'nextMonthLabel' => $nextMonthStart->format('F Y'),
            'currentMonthStart' => $currentMonthStart->toDateString(),
            'nextMonthStart' => $nextMonthStart->toDateString(),
        ]);
    }

    public function store(Request $request, CounsellorTlAssignmentService $assignmentService): RedirectResponse
    {
        // The same endpoint supports both one-counsellor and multi-counsellor
        // assignment. Bulk requests are processed in one database transaction.
        if ($request->has('counsellor_ids')) {
            $validated = $request->validate([
                'counsellor_ids' => ['required', 'array', 'min:1', 'max:250'],
                'counsellor_ids.*' => ['required', 'integer', 'distinct', 'exists:counsellors,id'],
                'tl_user_id' => ['required', 'integer', 'exists:users,id'],
                'transfer_mode' => ['required', 'in:next_month,immediate'],
                'notes' => ['nullable', 'string', 'max:2000'],
                'search' => ['nullable', 'string', 'max:255'],
            ]);

            $result = $assignmentService->assignMany(
                $validated['counsellor_ids'],
                (int) $validated['tl_user_id'],
                $request->user(),
                $validated['transfer_mode'],
                $validated['notes'] ?? null
            );

            $effectiveLabel = $validated['transfer_mode'] === 'immediate'
                ? Carbon::now(config('app.timezone', 'Asia/Kolkata'))->startOfMonth()->format('d M Y')
                : Carbon::now(config('app.timezone', 'Asia/Kolkata'))->addMonth()->startOfMonth()->format('d M Y');

            $message = $validated['transfer_mode'] === 'immediate'
                ? sprintf(
                    '%d counsellor(s) assigned/transferred to %s. All recorded historical target and achievement attribution, including the complete current month, has moved to this TL portfolio.',
                    $result['count'],
                    $result['tl']->name
                )
                : sprintf(
                    '%d counsellor(s) scheduled under %s from %s. The entire current month remains attributed to their existing TLs.',
                    $result['count'],
                    $result['tl']->name,
                    $effectiveLabel
                );

            return redirect()
                ->route('tl-assignments.index', array_filter(['search' => $validated['search'] ?? null]))
                ->with('success', $message);
        }

        $validated = $request->validate([
            'counsellor_id' => ['required', 'integer', 'exists:counsellors,id'],
            'tl_user_id' => ['required', 'integer', 'exists:users,id'],
            'transfer_mode' => ['required', 'in:next_month,immediate'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $assignment = $assignmentService->assign(
            (int) $validated['counsellor_id'],
            (int) $validated['tl_user_id'],
            $request->user(),
            $validated['transfer_mode'],
            $validated['notes'] ?? null
        );

        $effectiveLabel = $validated['transfer_mode'] === 'immediate'
            ? Carbon::now(config('app.timezone', 'Asia/Kolkata'))->startOfMonth()->format('d M Y')
            : Carbon::parse($assignment->effective_from)->format('d M Y');

        $message = $validated['transfer_mode'] === 'immediate'
            ? sprintf(
                '%s is now under %s. All recorded historical targets and achievements, including the complete %s attribution, now belong to the new TL portfolio.',
                $assignment->counsellor?->name ?? 'The counsellor',
                $assignment->tl?->name ?? 'the selected TL',
                Carbon::now(config('app.timezone', 'Asia/Kolkata'))->format('F Y')
            )
            : sprintf(
                '%s is scheduled under %s from %s. The current month remains with the previous TL.',
                $assignment->counsellor?->name ?? 'The counsellor',
                $assignment->tl?->name ?? 'the selected TL',
                $effectiveLabel
            );

        return redirect()
            ->route('tl-assignments.index', array_filter(['search' => $validated['search'] ?? null]))
            ->with('success', $message);
    }

    public function transferPortfolio(Request $request, CounsellorTlAssignmentService $assignmentService): RedirectResponse
    {
        $validated = $request->validate([
            'from_tl_user_id' => ['required', 'integer', 'exists:users,id'],
            'to_tl_user_id' => ['required', 'integer', 'exists:users,id', 'different:from_tl_user_id'],
            'transfer_mode' => ['required', 'in:next_month,immediate'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $result = $assignmentService->transferPortfolio(
            (int) $validated['from_tl_user_id'],
            (int) $validated['to_tl_user_id'],
            $request->user(),
            $validated['transfer_mode'],
            $validated['notes'] ?? null
        );

        $message = $validated['transfer_mode'] === 'immediate'
            ? sprintf(
                'Portfolio transfer complete: %d counsellor(s) moved from %s to %s. %d counsellor(s) moved immediately with all recorded historical and current-month target/achievement attribution; %d upcoming-only assignment(s) remain scheduled for next month.',
                $result['count'],
                $result['from_tl']->name,
                $result['to_tl']->name,
                $result['immediate_count'],
                $result['scheduled_count']
            )
            : sprintf(
                'Portfolio transfer scheduled: %d counsellor(s) will move from %s to %s on the first day of next month. The current month remains with the outgoing TL.',
                $result['count'],
                $result['from_tl']->name,
                $result['to_tl']->name
            );

        return redirect()
            ->route('tl-assignments.index', array_filter(['search' => $validated['search'] ?? null]))
            ->with('success', $message);
    }
}
