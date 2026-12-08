<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exports\AdminTLApplicationReportExport;
use App\Exports\TlAssignedPortfolioExport;
use App\Models\AcademicYear;
use App\Models\Counsellor;
use App\Models\CounsellorTlAssignment;
use App\Models\DailyApplicationCount;
use App\Models\User;
use App\Services\TlPortfolioService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Export endpoints dedicated to the My TL Performance page.
 * The existing /reports/admin-tl/excel route and its export remain untouched.
 */
class TlPerformanceWorkspaceExportController extends Controller
{
    public function export(Request $request, TlPortfolioService $portfolioService): BinaryFileResponse
    {
        $user = $request->user();
        abort_unless($user, 401);

        $role = strtolower(trim($user->role instanceof \BackedEnum ? $user->role->value : (string) $user->role));
        if ($role === 'super_admin') {
            return $this->exportSuperAdmin($request, $portfolioService);
        }
        abort_unless($role === 'admin', 403);

        $scope = (string) $request->input('scope', 'assigned');
        abort_unless(in_array($scope, ['assigned', 'teams'], true), 422, 'Choose a valid report scope.');

        $academicYear = AcademicYear::query()
            ->whereKey((int) $request->input('academic_year'))
            ->firstOrFail();

        $month = (string) $request->input('month', 'overall');
        [$periodStart, $periodEnd, $periodLabel] = $this->resolvePeriod($academicYear, $month);

        $selectedTeamId = $request->filled('team') ? (int) $request->input('team') : null;
        $selectedCounsellorId = $request->filled('counsellor') ? (int) $request->input('counsellor') : null;

        if ($scope === 'teams') {
            // This broader report deliberately ignores the page's assignment-only
            // Team/Counsellor/RAG filters and uses the account's existing team access.
            $selectedTeamId = null;
            $selectedCounsellorId = null;

            // Explicitly selected legacy option: reuse the existing report
            // class without editing or changing the old Admin/TL export.
            $accessibleTeamIds = collect($user->accessibleTeamIds())
                ->map(fn ($id) => (int) $id)
                ->filter(fn ($id) => $id > 0)
                ->values()
                ->all();

            abort_if($accessibleTeamIds === [], 403, 'No CC teams are accessible to this TL account.');

            if ($selectedTeamId !== null) {
                abort_unless(in_array($selectedTeamId, $accessibleTeamIds, true), 403, 'You do not have access to the selected CC Team.');
            }

            if ($selectedCounsellorId !== null) {
                $counsellorQuery = Counsellor::query()
                    ->whereKey($selectedCounsellorId)
                    ->where('is_active', true)
                    ->whereIn('team_id', $accessibleTeamIds);

                if ($selectedTeamId !== null) {
                    $counsellorQuery->where('team_id', $selectedTeamId);
                }

                abort_unless($counsellorQuery->exists(), 403, 'You do not have access to the selected counsellor.');
            }

            return Excel::download(
                new AdminTLApplicationReportExport(
                    $accessibleTeamIds,
                    $periodStart,
                    $periodEnd,
                    $selectedTeamId,
                    $selectedCounsellorId,
                ),
                'TL-Accessible-Teams-Report-' . $periodLabel . '.xlsx'
            );
        }

        $portfolio = $portfolioService->forTl(
            (int) $user->id,
            $academicYear,
            $month === 'overall' ? null : $month,
        );

        $portfolioRows = collect($portfolio['counsellors'] ?? []);
        $portfolioIds = $portfolioRows->pluck('id')->map(fn ($id) => (int) $id)->unique()->values();

        $teamMap = $portfolioIds->isEmpty()
            ? collect()
            : Counsellor::query()
                ->with('team:id,name')
                ->whereIn('id', $portfolioIds)
                ->get(['id', 'team_id'])
                ->keyBy('id');

        if ($selectedTeamId !== null) {
            $teamCounsellorIds = $teamMap
                ->filter(fn ($counsellor) => (int) $counsellor->team_id === $selectedTeamId)
                ->keys()
                ->map(fn ($id) => (int) $id);

            abort_unless($teamCounsellorIds->isNotEmpty(), 403, 'The selected team is not part of your assigned portfolio for this period.');
            $portfolioRows = $portfolioRows->whereIn('id', $teamCounsellorIds);
        }

        if ($selectedCounsellorId !== null) {
            abort_unless($portfolioIds->contains($selectedCounsellorId), 403, 'The selected counsellor is not part of your assigned portfolio for this period.');
            if ($selectedTeamId !== null) {
                abort_unless($teamMap->has($selectedCounsellorId) && (int) $teamMap[$selectedCounsellorId]->team_id === $selectedTeamId, 403);
            }
            $portfolioRows = $portfolioRows->where('id', $selectedCounsellorId);
        }

        $ragFilter = (string) $request->input('rag', 'all');
        abort_unless(in_array($ragFilter, ['all', 'red', 'amber', 'green', 'no_target'], true), 422, 'Invalid performance status filter.');

        $portfolioRows = $portfolioRows->map(function (array $row) use ($teamMap) {
            $target = (float) ($row['target'] ?? 0);
            $achieved = (float) ($row['achieved'] ?? 0);
            $percentage = $target > 0 ? round(($achieved / $target) * 100, 2) : 0.0;
            $counsellor = $teamMap->get((int) $row['id']);
            $row['team_id'] = $counsellor?->team_id ? (int) $counsellor->team_id : null;
            $row['team'] = $counsellor?->team?->name ?? ($row['team'] ?? 'Unassigned Team');
            $row['rag_status'] = $target <= 0 ? 'no_target' : ($percentage >= 90 ? 'green' : ($percentage >= 60 ? 'amber' : 'red'));
            $row['percentage'] = $percentage;
            return $row;
        });

        if ($ragFilter !== 'all') {
            $portfolioRows = $portfolioRows->where('rag_status', $ragFilter);
        }

        $deskCallFilter = (string) $request->input('desk_call', 'all');
        abort_unless(in_array($deskCallFilter, ['all', 'pending', 'viewed', 'responded', 'none'], true), 422, 'Invalid desk-call status filter.');
        $deskCallStates = $this->latestDeskCallStates($portfolioRows->pluck('id')->map(fn ($id) => (int) $id));
        $portfolioRows = $portfolioRows->map(function (array $row) use ($deskCallStates) {
            $desk = $deskCallStates->get((int) $row['id'], ['state' => 'none', 'label' => 'No recent call']);
            $row['desk_call_state'] = $desk['state'];
            $row['desk_call_label'] = $desk['label'];
            return $row;
        });
        if ($deskCallFilter !== 'all') {
            $portfolioRows = $portfolioRows->where('desk_call_state', $deskCallFilter);
        }

        $portfolioRows = $portfolioRows->sortBy('name')->values();
        $selectedIds = $portfolioRows->pluck('id')->map(fn ($id) => (int) $id)->values();

        $totalTarget = (float) $portfolioRows->sum('target');
        $totalAchieved = (float) $portfolioRows->sum('achieved');
        $summaryRows = [
            ['Metric', 'Value'],
            ['TL Name', $user->name],
            ['Academic Year', $academicYear->name],
            ['Reporting Period', $periodLabel],
            ['Counsellors', $portfolioRows->count()],
            ['Target', $totalTarget],
            ['Achievement', $totalAchieved],
            ['Remaining', max(0, $totalTarget - $totalAchieved)],
            ['Ahead', max(0, $totalAchieved - $totalTarget)],
            ['Achievement %', $totalTarget > 0 ? round(($totalAchieved / $totalTarget) * 100, 2) . '%' : '0.00%'],
            ['Performance Filter', $ragFilter === 'all' ? 'All' : strtoupper($ragFilter)],
            ['Desk Call Filter', $deskCallFilter === 'all' ? 'All' : ucwords(str_replace('_', ' ', $deskCallFilter))],
        ];

        $teamRows = [['CC Team', 'Counsellors', 'Target', 'Achieved', 'Remaining', 'Achievement %']];
        foreach ($portfolioRows->groupBy('team')->sortKeys() as $teamName => $rows) {
            $target = (float) $rows->sum('target');
            $achieved = (float) $rows->sum('achieved');
            $teamRows[] = [
                (string) $teamName,
                $rows->count(),
                $target,
                $achieved,
                max(0, $target - $achieved),
                $target > 0 ? round(($achieved / $target) * 100, 2) . '%' : '0.00%',
            ];
        }

        $counsellorRows = [['Counsellor', 'CC Team', 'Status', 'Target', 'Achieved', 'Remaining', 'Achievement %', 'RAG', 'Desk Call Status']];
        foreach ($portfolioRows as $row) {
            $counsellorRows[] = [
                $row['name'],
                $row['team'],
                !empty($row['is_active']) ? 'Active' : 'Offboarded',
                (float) $row['target'],
                (float) $row['achieved'],
                (float) $row['gap'],
                round((float) $row['percentage'], 2) . '%',
                match ($row['rag_status']) {
                    'green' => 'On Track',
                    'amber' => 'Approaching',
                    'red' => 'At Risk',
                    default => 'Target Pending',
                },
                $row['desk_call_label'],
            ];
        }

        $dailyRows = [['Application Date', 'Counsellor', 'CC Team', 'Applications']];
        if ($selectedIds->isNotEmpty()) {
            $dailyRecords = DailyApplicationCount::query()
                ->with(['counsellor:id,name', 'team:id,name'])
                ->whereIn('counsellor_id', $selectedIds)
                ->whereBetween('application_date', [
                    $portfolio['period_from'],
                    $portfolio['period_to'],
                ])
                ->orderBy('application_date')
                ->orderBy('counsellor_id')
                ->get();

            foreach ($dailyRecords as $record) {
                $dailyRows[] = [
                    Carbon::parse($record->application_date)->format('d-M-Y'),
                    $record->counsellor?->name ?? 'Unknown counsellor',
                    $record->team?->name ?? 'Unassigned Team',
                    (int) $record->application_count,
                ];
            }
        }

        return Excel::download(
            new TlAssignedPortfolioExport($summaryRows, $teamRows, $counsellorRows, $dailyRows),
            'My-TL-Assigned-Portfolio-' . $periodLabel . '.xlsx'
        );
    }

    /**
     * Organisation-wide TL export. This is used only from the Super Admin
     * version of /tl-performance; the existing Admin/TL export stays separate.
     */
    private function exportSuperAdmin(Request $request, TlPortfolioService $portfolioService): BinaryFileResponse
    {
        $scope = (string) $request->input('scope', 'all_tls');
        abort_unless(in_array($scope, ['all_tls', 'selected_tl', 'selected_team'], true), 422, 'Choose a valid Super Admin report scope.');

        $academicYear = AcademicYear::query()
            ->whereKey((int) $request->input('academic_year'))
            ->firstOrFail();
        $month = (string) $request->input('month', 'overall');
        [$periodStart, $periodEnd, $periodLabel] = $this->resolvePeriod($academicYear, $month);

        $selectedTlId = $request->filled('tl') ? (int) $request->input('tl') : null;
        $selectedTeamId = $request->filled('team') ? (int) $request->input('team') : null;
        $selectedCounsellorId = $request->filled('counsellor') ? (int) $request->input('counsellor') : null;
        $ragFilter = (string) $request->input('rag', 'all');

        abort_unless(in_array($ragFilter, ['all', 'red', 'amber', 'green', 'no_target'], true), 422, 'Invalid performance status filter.');

        $assignmentQuery = CounsellorTlAssignment::query()
            ->whereNull('cancelled_at')
            ->whereDate('effective_from', '<=', $periodEnd->toDateString())
            ->where(function ($query) use ($periodStart) {
                $query->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $periodStart->toDateString());
            });

        $periodTlIds = $assignmentQuery->clone()
            ->distinct()
            ->pluck('tl_user_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($scope === 'selected_tl') {
            abort_unless($selectedTlId && $periodTlIds->contains($selectedTlId), 422, 'Select a TL with assignments in this reporting period.');
            $tlIds = collect([$selectedTlId]);
        } else {
            // The all-TL and selected-team scopes deliberately cover all TL
            // portfolios in the selected reporting period.
            $tlIds = $periodTlIds;
        }

        if ($scope === 'selected_team') {
            abort_unless($selectedTeamId, 422, 'Select a CC Team for this report.');
        }

        $tlUsers = User::query()
            ->whereIn('id', $tlIds)
            ->get(['id', 'name', 'role', 'is_active'])
            ->keyBy('id');

        $portfolioRows = collect();
        foreach ($tlIds as $tlId) {
            $tlUser = $tlUsers->get($tlId);
            if (!$tlUser) {
                continue;
            }

            $portfolio = $portfolioService->forTl(
                (int) $tlId,
                $academicYear,
                $month === 'overall' ? null : $month,
            );

            foreach (collect($portfolio['counsellors'] ?? []) as $row) {
                $portfolioRows->push(array_merge($row, [
                    'tl_user_id' => (int) $tlId,
                    'tl_name' => $tlUser->name,
                ]));
            }
        }

        $portfolioIds = $portfolioRows->pluck('id')->map(fn ($id) => (int) $id)->unique()->values();
        $teamMap = $portfolioIds->isEmpty()
            ? collect()
            : Counsellor::query()
                ->with('team:id,name')
                ->whereIn('id', $portfolioIds)
                ->get(['id', 'team_id', 'is_active'])
                ->keyBy('id');

        $portfolioRows = $portfolioRows->map(function (array $row) use ($teamMap) {
            $counsellor = $teamMap->get((int) $row['id']);
            $target = (float) ($row['target'] ?? 0);
            $achieved = (float) ($row['achieved'] ?? 0);
            $percentage = $target > 0 ? round(($achieved / $target) * 100, 2) : 0.0;
            $row['team_id'] = $counsellor?->team_id ? (int) $counsellor->team_id : null;
            $row['team'] = $counsellor?->team?->name ?? ($row['team'] ?? 'Unassigned Team');
            $row['is_active'] = (bool) ($counsellor?->is_active ?? ($row['is_active'] ?? false));
            $row['percentage'] = $percentage;
            $row['remaining'] = max(0, $target - $achieved);
            $row['rag_status'] = $target <= 0 ? 'no_target' : ($percentage >= 90 ? 'green' : ($percentage >= 60 ? 'amber' : 'red'));
            return $row;
        });

        if ($scope === 'selected_team' || $selectedTeamId !== null) {
            $portfolioRows = $portfolioRows->where('team_id', $selectedTeamId);
        }
        if ($scope === 'selected_tl' && $selectedTlId !== null) {
            $portfolioRows = $portfolioRows->where('tl_user_id', $selectedTlId);
        }
        if ($selectedCounsellorId !== null) {
            $portfolioRows = $portfolioRows->where('id', $selectedCounsellorId);
        }
        if ($ragFilter !== 'all') {
            $portfolioRows = $portfolioRows->where('rag_status', $ragFilter);
        }

        $portfolioRows = $portfolioRows->sortBy(['tl_name', 'name'])->values();

        $totalTarget = (float) $portfolioRows->sum('target');
        $totalAchieved = (float) $portfolioRows->sum('achieved');
        $scopeLabel = match ($scope) {
            'selected_tl' => 'Selected TL Portfolio',
            'selected_team' => 'Selected CC Team Across All TLs',
            default => 'All TL Portfolios',
        };
        $summaryRows = [
            ['Metric', 'Value'],
            ['Report Scope', $scopeLabel],
            ['Academic Year', $academicYear->name],
            ['Reporting Period', $periodLabel],
            ['TLs Represented', $portfolioRows->pluck('tl_user_id')->unique()->count()],
            ['Counsellors Represented', $portfolioRows->pluck('id')->unique()->count()],
            ['Target', $totalTarget],
            ['Achievement', $totalAchieved],
            ['Remaining', max(0, $totalTarget - $totalAchieved)],
            ['Ahead', max(0, $totalAchieved - $totalTarget)],
            ['Achievement %', $totalTarget > 0 ? round(($totalAchieved / $totalTarget) * 100, 2) . '%' : '0.00%'],
            ['Performance Filter', $ragFilter === 'all' ? 'All' : strtoupper($ragFilter)],
        ];

        $teamRows = [['CC Team', 'Counsellors', 'TLs Represented', 'Target', 'Achieved', 'Remaining', 'Achievement %']];
        foreach ($portfolioRows->groupBy('team')->sortKeys() as $teamName => $rows) {
            $target = (float) $rows->sum('target');
            $achieved = (float) $rows->sum('achieved');
            $teamRows[] = [
                (string) $teamName,
                $rows->pluck('id')->unique()->count(),
                $rows->pluck('tl_user_id')->unique()->count(),
                $target,
                $achieved,
                max(0, $target - $achieved),
                $target > 0 ? round(($achieved / $target) * 100, 2) . '%' : '0.00%',
            ];
        }

        $counsellorRows = [['TL', 'Counsellor', 'CC Team', 'Status', 'Target', 'Achieved', 'Remaining', 'Achievement %', 'RAG']];
        foreach ($portfolioRows as $row) {
            $counsellorRows[] = [
                $row['tl_name'],
                $row['name'],
                $row['team'],
                !empty($row['is_active']) ? 'Active' : 'Offboarded',
                (float) $row['target'],
                (float) $row['achieved'],
                (float) $row['remaining'],
                round((float) $row['percentage'], 2) . '%',
                match ($row['rag_status']) {
                    'green' => 'On Track',
                    'amber' => 'Approaching',
                    'red' => 'At Risk',
                    default => 'Target Pending',
                },
            ];
        }

        // Attribute each daily entry to the TL whose assignment was effective
        // on the application date. This avoids assigning a transferred
        // counsellor's entire year of daily applications to one TL.
        $dailyRows = [['Application Date', 'TL', 'Counsellor', 'CC Team', 'Applications']];
        $selectedIds = $portfolioRows->pluck('id')->map(fn ($id) => (int) $id)->unique()->values();
        if ($selectedIds->isNotEmpty()) {
            $dailyRecords = DailyApplicationCount::query()
                ->with(['counsellor:id,name', 'team:id,name'])
                ->whereIn('counsellor_id', $selectedIds)
                ->whereBetween('application_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
                ->orderBy('application_date')
                ->orderBy('counsellor_id')
                ->get();

            $assignmentRows = CounsellorTlAssignment::query()
                ->whereIn('counsellor_id', $selectedIds)
                ->whereNull('cancelled_at')
                ->whereDate('effective_from', '<=', $periodEnd->toDateString())
                ->where(function ($query) use ($periodStart) {
                    $query->whereNull('effective_to')
                        ->orWhereDate('effective_to', '>=', $periodStart->toDateString());
                })
                ->get(['counsellor_id', 'tl_user_id', 'effective_from', 'effective_to']);
            $assignmentNames = $tlUsers->mapWithKeys(fn ($item) => [(int) $item->id => $item->name]);

            foreach ($dailyRecords as $record) {
                $date = Carbon::parse($record->application_date);
                $effectiveAssignment = $assignmentRows
                    ->filter(function ($assignment) use ($record, $date) {
                        if ((int) $assignment->counsellor_id !== (int) $record->counsellor_id) {
                            return false;
                        }
                        $start = Carbon::parse($assignment->effective_from)->startOfDay();
                        $end = $assignment->effective_to ? Carbon::parse($assignment->effective_to)->endOfDay() : null;
                        return $start->lte($date) && (!$end || $end->gte($date));
                    })
                    ->sortByDesc('effective_from')
                    ->first();

                if (!$effectiveAssignment) {
                    continue;
                }
                if ($scope === 'selected_tl' && (int) $effectiveAssignment->tl_user_id !== (int) $selectedTlId) {
                    continue;
                }
                if ($scope === 'selected_team' || $selectedTeamId !== null) {
                    $recordTeamId = (int) ($record->team_id ?? $record->counsellor?->team_id ?? 0);
                    if ($recordTeamId !== (int) $selectedTeamId) {
                        continue;
                    }
                }

                $dailyRows[] = [
                    $date->format('d-M-Y'),
                    $assignmentNames->get((int) $effectiveAssignment->tl_user_id, 'Unknown TL'),
                    $record->counsellor?->name ?? 'Unknown counsellor',
                    $record->team?->name ?? 'Unassigned Team',
                    (int) $record->application_count,
                ];
            }
        }

        $filenameScope = match ($scope) {
            'selected_tl' => 'Selected-TL-Portfolio',
            'selected_team' => 'Selected-CC-Team',
            default => 'All-TL-Portfolios',
        };

        return Excel::download(
            new TlAssignedPortfolioExport($summaryRows, $teamRows, $counsellorRows, $dailyRows),
            'Super-Admin-' . $filenameScope . '-' . $periodLabel . '.xlsx'
        );
    }

    /** Latest desk-call state per counsellor; used only by the assigned-portfolio export. */
    private function latestDeskCallStates($counsellorIds): \Illuminate\Support\Collection
    {
        $ids = collect($counsellorIds)->map(fn ($id) => (int) $id)->unique()->values();
        if ($ids->isEmpty()) {
            return collect();
        }

        $latestIds = DB::table('qa_notifications')
            ->selectRaw('MAX(id) as id')
            ->where('type', 'desk_call')
            ->whereIn('counsellor_id', $ids)
            ->groupBy('counsellor_id');

        return DB::table('qa_notifications as n')
            ->joinSub($latestIds, 'latest_desk_calls', fn ($join) => $join->on('n.id', '=', 'latest_desk_calls.id'))
            ->get(['n.counsellor_id', 'n.status', 'n.response_status'])
            ->keyBy('counsellor_id')
            ->map(function ($row) {
                $responseLabel = match (strtolower((string) $row->response_status)) {
                    'coming' => "I'm Coming",
                    'on_call' => "I'm On Call",
                    'acknowledged' => 'Acknowledged',
                    'ready' => 'Ready',
                    default => null,
                };

                if ($responseLabel !== null) {
                    return ['state' => 'responded', 'label' => $responseLabel];
                }
                if (strtolower((string) $row->status) === 'read') {
                    return ['state' => 'viewed', 'label' => 'Viewed · Awaiting response'];
                }
                return ['state' => 'pending', 'label' => 'Waiting for response'];
            });
    }

    /** Resolve only academic-year/month periods accepted by the TL page. */
    private function resolvePeriod(AcademicYear $academicYear, string $month): array
    {
        $yearStart = Carbon::parse($academicYear->start_date)->startOfDay();
        $yearEnd = Carbon::parse($academicYear->end_date)->endOfDay();
        $now = now(config('app.timezone', 'Asia/Kolkata'));

        if ($month === 'overall' || $month === '') {
            $end = $yearEnd->copy()->min($now->copy()->endOfDay());
            return [$yearStart, $end, 'Academic-Year'];
        }

        try {
            $monthStart = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
            if ($monthStart->format('Y-m') !== $month) {
                abort(422, 'Invalid reporting month.');
            }
        } catch (\Throwable $exception) {
            abort(422, 'Invalid reporting month.');
        }

        abort_unless(
            $monthStart->gte($yearStart->copy()->startOfMonth())
                && $monthStart->lte($yearEnd->copy()->startOfMonth()),
            422,
            'The selected month is outside the academic year.'
        );

        $start = $monthStart->copy()->startOfMonth();
        $end = $monthStart->copy()->endOfMonth()->endOfDay();
        if ($end->gt($yearEnd)) {
            $end = $yearEnd->copy();
        }

        return [$start, $end, $monthStart->format('F-Y')];
    }
}
