<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Counsellor;
use App\Models\CounsellorTlAssignment;
use App\Models\CounsellorUnassignedBalance;
use App\Models\DailyApplicationCount;
use App\Models\PerformanceTarget;
use App\Models\Team;
use App\Models\UnassignedDailyApplicationCount;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class TlPerformanceController extends Controller
{
    public function index(Request $request): View
    {
        $actor = $request->user();
        $actorRole = $actor->role instanceof \BackedEnum
            ? $actor->role->value
            : (string) $actor->role;

        abort_unless(in_array($actorRole, ['super_admin', 'admin'], true), 403);

        $isSuperAdmin = $actorRole === 'super_admin';
        $academicYears = AcademicYear::query()->orderByDesc('start_date')->get();

        $academicYearRecord = $request->filled('academic_year')
            ? $academicYears->firstWhere('id', (int) $request->input('academic_year'))
            : $academicYears->first();

        if (!$academicYearRecord) {
            return view('tl-performance.index', [
                'academicYears' => $academicYears,
                'selectedAcademicYear' => null,
                'selectedMonth' => 'overall',
                'monthOptions' => collect(),
                'periodLabel' => 'No academic year configured',
                'ownMetrics' => null,
                'comparisonRows' => collect(),
                'ownCounsellors' => collect(),
                'allTlDetails' => collect(),
                'isSuperAdmin' => $isSuperAdmin,
                'teamOptions' => collect(),
                'teamDistribution' => collect(),
                'filteredOwnCounsellors' => collect(),
                'selectedTeamId' => null,
                'selectedCounsellorId' => null,
                'selectedRag' => 'all',
                'selectedDeskCallStatus' => 'all',
                'currentAssignedCounsellorIds' => collect(),
                'deskCallStatusUrl' => null,
                'selectedTlId' => null,
                'tlOptions' => collect(),
                'counsellorOptions' => collect(),
                'superAdminSummary' => [
                    'tl_count' => 0,
                    'counsellor_count' => 0,
                    'target' => 0,
                    'achieved' => 0,
                    'percentage' => 0,
                ],
                'unassignedTlSummary' => ['counsellor_count' => 0, 'target' => 0, 'achieved' => 0],
                'unassignedTeamApplications' => 0,
            ]);
        }

        $selectedAcademicYear = (int) $academicYearRecord->id;

        $yearStart = Carbon::parse($academicYearRecord->start_date)->startOfMonth();
        $yearEnd = Carbon::parse($academicYearRecord->end_date)->startOfMonth();
        $monthOptions = collect();
        $cursor = $yearStart->copy();

        while ($cursor->lte($yearEnd)) {
            $monthOptions->push([
                'value' => $cursor->format('Y-m'),
                'label' => $cursor->format('F Y'),
            ]);
            $cursor->addMonth();
        }

        $currentMonthKey = now(config('app.timezone', 'Asia/Kolkata'))->format('Y-m');
        $currentMonthInYear = $monthOptions->contains('value', $currentMonthKey);
        $selectedMonth = (string) $request->input(
            'month',
            $currentMonthInYear ? $currentMonthKey : 'overall'
        );

        $validMonthKeys = $monthOptions->pluck('value');
        if ($selectedMonth !== 'overall' && !$validMonthKeys->contains($selectedMonth)) {
            $selectedMonth = 'overall';
        }

        $reportMonthKeys = $selectedMonth === 'overall'
            ? $validMonthKeys->all()
            : [$selectedMonth];

        $firstReportMonth = Carbon::createFromFormat('Y-m', $reportMonthKeys[0])->startOfMonth();
        $lastReportMonth = Carbon::createFromFormat('Y-m', $reportMonthKeys[count($reportMonthKeys) - 1])->startOfMonth();
        $periodStart = $firstReportMonth->copy();
        $periodEnd = $lastReportMonth->copy()->endOfMonth();

        $now = now(config('app.timezone', 'Asia/Kolkata'));
        $allocationCutoff = $now->copy()->endOfDay();
        $academicYearCutoff = Carbon::parse($academicYearRecord->end_date)->endOfDay();
        if ($academicYearCutoff->lt($allocationCutoff)) {
            $allocationCutoff = $academicYearCutoff;
        }
        if ($selectedMonth !== 'overall') {
            $selectedMonthCutoff = Carbon::createFromFormat('Y-m', $selectedMonth)->endOfMonth()->endOfDay();
            if ($selectedMonthCutoff->lt($allocationCutoff)) {
                $allocationCutoff = $selectedMonthCutoff;
            }
        }
        $allocationCutoffString = $allocationCutoff->toDateTimeString();

        $assignments = CounsellorTlAssignment::query()
            ->with(['counsellor.team', 'tlUser'])
            ->whereNull('cancelled_at')
            ->whereDate('effective_from', '<=', $periodEnd->toDateString())
            ->where(function ($query) use ($periodStart) {
                $query->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $periodStart->toDateString());
            })
            ->get();

        // Resolve assignments by TL and reporting month. Transfers are always effective on month boundaries.
        $assignedByMonth = [];
        foreach ($reportMonthKeys as $monthKey) {
            $monthStart = Carbon::createFromFormat('Y-m', $monthKey)->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();

            foreach ($assignments as $assignment) {
                $startsOnOrBeforeMonth = Carbon::parse($assignment->effective_from)->startOfDay()
                    ->lte($monthStart->copy()->startOfDay());
                $endsOnOrAfterMonth = !$assignment->effective_to
                    || Carbon::parse($assignment->effective_to)->startOfDay()->gte($monthEnd->copy()->startOfDay());

                if (!$startsOnOrBeforeMonth || !$endsOnOrAfterMonth) {
                    continue;
                }

                $tlId = (int) $assignment->tl_user_id;
                $counsellorId = (int) $assignment->counsellor_id;
                $assignedByMonth[$monthKey][$tlId][$counsellorId] = true;
            }
        }

        $allCounsellorIds = collect($assignedByMonth)
            ->flatMap(fn ($byTl) => collect($byTl)->flatMap(fn ($ids) => array_keys($ids)))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $counsellorsById = $allCounsellorIds->isEmpty()
            ? collect()
            : Counsellor::query()
                ->with('team')
                ->whereIn('id', $allCounsellorIds)
                ->get()
                ->keyBy('id');

        $targetMap = [];
        $achievementMap = [];
        $releasedTargetMap = [];
        $allocatedTargetMap = [];
        $releasedAchievementMap = [];
        $allocatedAchievementMap = [];

        if ($allCounsellorIds->isNotEmpty()) {
            $targets = PerformanceTarget::query()
                ->where('academic_year_id', $academicYearRecord->id)
                ->where('target_scope', 'monthly_counsellor')
                ->whereIn('counsellor_id', $allCounsellorIds)
                ->whereBetween('target_month', [
                    $firstReportMonth->toDateString(),
                    $lastReportMonth->toDateString(),
                ])
                ->get(['counsellor_id', 'target_month', 'target']);

            foreach ($targets as $target) {
                $monthKey = Carbon::parse($target->target_month)->format('Y-m');
                $key = (int) $target->counsellor_id . '|' . $monthKey;
                $targetMap[$key] = (float) ($targetMap[$key] ?? 0) + (float) $target->target;
            }

            $dailyCounts = DailyApplicationCount::query()
                ->whereIn('counsellor_id', $allCounsellorIds)
                ->whereBetween('application_date', [
                    $firstReportMonth->toDateString(),
                    $lastReportMonth->copy()->endOfMonth()->toDateString(),
                ])
                ->whereDate('application_date', '<=', $allocationCutoff->toDateString())
                ->select('counsellor_id')
                ->selectRaw("DATE_FORMAT(application_date, '%Y-%m') as month_key")
                ->selectRaw('SUM(application_count) as achieved')
                ->groupBy('counsellor_id', 'month_key')
                ->get();

            foreach ($dailyCounts as $dailyCount) {
                $key = (int) $dailyCount->counsellor_id . '|' . $dailyCount->month_key;
                $achievementMap[$key] = (float) $dailyCount->achieved;
            }

            $balances = CounsellorUnassignedBalance::query()
                ->with([
                    'allocations' => function ($query) use ($allocationCutoffString) {
                        $query->where('created_at', '<=', $allocationCutoffString);
                    },
                ])
                ->where('academic_year_id', $selectedAcademicYear)
                ->where('created_at', '<=', $allocationCutoffString)
                ->whereBetween('period_month', [
                    $firstReportMonth->toDateString(),
                    $lastReportMonth->toDateString(),
                ])
                ->where(function ($query) use ($allCounsellorIds, $allocationCutoffString) {
                    $query->whereIn('source_counsellor_id', $allCounsellorIds)
                        ->orWhereHas('allocations', function ($allocationQuery) use ($allCounsellorIds, $allocationCutoffString) {
                            $allocationQuery
                                ->whereIn('destination_counsellor_id', $allCounsellorIds)
                                ->where('created_at', '<=', $allocationCutoffString);
                        });
                })
                ->get();

            foreach ($balances as $balance) {
                $monthKey = Carbon::parse($balance->period_month)->format('Y-m');
                if (!in_array($monthKey, $reportMonthKeys, true)) {
                    continue;
                }

                $sourceKey = (int) $balance->source_counsellor_id . '|' . $monthKey;
                if ($balance->balance_type === CounsellorUnassignedBalance::TYPE_TARGET) {
                    $releasedTargetMap[$sourceKey] = (float) ($releasedTargetMap[$sourceKey] ?? 0)
                        + (float) $balance->released_amount;
                } elseif ($balance->balance_type === CounsellorUnassignedBalance::TYPE_ACHIEVEMENT) {
                    $releasedAchievementMap[$sourceKey] = (float) ($releasedAchievementMap[$sourceKey] ?? 0)
                        + (float) $balance->released_amount;
                }

                foreach ($balance->allocations as $allocation) {
                    $destinationKey = (int) $allocation->destination_counsellor_id . '|' . $monthKey;
                    if ($balance->balance_type === CounsellorUnassignedBalance::TYPE_TARGET) {
                        $allocatedTargetMap[$destinationKey] = (float) ($allocatedTargetMap[$destinationKey] ?? 0)
                            + (float) $allocation->amount;
                    } elseif ($balance->balance_type === CounsellorUnassignedBalance::TYPE_ACHIEVEMENT) {
                        $allocatedAchievementMap[$destinationKey] = (float) ($allocatedAchievementMap[$destinationKey] ?? 0)
                            + (float) $allocation->amount;
                    }
                }
            }
        }

        // Include active Admin/TL accounts plus any account with assignment history in this selected period.
        $tlUsers = User::query()
            ->where('role', 'admin')
            ->where('is_active', true)
            ->get(['id', 'name', 'email', 'role', 'is_active'])
            ->keyBy('id');

        foreach ($assignments as $assignment) {
            if ($assignment->tlUser && !$tlUsers->has($assignment->tl_user_id)) {
                $tlUsers->put($assignment->tl_user_id, $assignment->tlUser);
            }
        }

        if (!$tlUsers->has($actor->id) && !$isSuperAdmin) {
            $tlUsers->put($actor->id, $actor);
        }

        $totalsByTl = [];
        $detailsByTl = [];

        foreach ($tlUsers as $tlId => $tlUser) {
            $tlId = (int) $tlId;
            $totalsByTl[$tlId] = [
                'tl_user_id' => $tlId,
                'tl_name' => $tlUser->name,
                'counsellor_count' => 0,
                'target' => 0.0,
                'achieved' => 0.0,
                'percentage' => 0.0,
                'gap' => 0.0,
                'ahead' => 0.0,
            ];
            $detailsByTl[$tlId] = [];

            foreach ($reportMonthKeys as $monthKey) {
                $counsellorIds = array_keys($assignedByMonth[$monthKey][$tlId] ?? []);

                foreach ($counsellorIds as $counsellorId) {
                    $counsellorId = (int) $counsellorId;
                    $personKey = $counsellorId . '|' . $monthKey;

                    $target = max(
                        0,
                        (float) ($targetMap[$personKey] ?? 0)
                            - (float) ($releasedTargetMap[$personKey] ?? 0)
                            + (float) ($allocatedTargetMap[$personKey] ?? 0)
                    );

                    $achieved = max(
                        0,
                        (float) ($achievementMap[$personKey] ?? 0)
                            - (float) ($releasedAchievementMap[$personKey] ?? 0)
                            + (float) ($allocatedAchievementMap[$personKey] ?? 0)
                    );

                    $totalsByTl[$tlId]['target'] += $target;
                    $totalsByTl[$tlId]['achieved'] += $achieved;

                    if (!isset($detailsByTl[$tlId][$counsellorId])) {
                        $counsellor = $counsellorsById->get($counsellorId);
                        $detailsByTl[$tlId][$counsellorId] = [
                            'counsellor_id' => $counsellorId,
                            'counsellor_name' => $counsellor?->name ?? 'Unknown counsellor',
                            'team_name' => $counsellor?->team?->name ?? 'Unknown team',
                            'team_id' => $counsellor?->team_id ? (int) $counsellor->team_id : null,
                            'is_active' => (bool) ($counsellor?->is_active ?? false),
                            'target' => 0.0,
                            'achieved' => 0.0,
                            'percentage' => 0.0,
                        ];
                    }

                    $detailsByTl[$tlId][$counsellorId]['target'] += $target;
                    $detailsByTl[$tlId][$counsellorId]['achieved'] += $achieved;
                }
            }
        }

        foreach ($totalsByTl as $tlId => &$total) {
            $counsellorDetails = $detailsByTl[$tlId] ?? [];
            foreach ($counsellorDetails as &$detail) {
                $detail['percentage'] = $detail['target'] > 0
                    ? round(($detail['achieved'] / $detail['target']) * 100, 2)
                    : 0.0;
            }
            unset($detail);
            $detailsByTl[$tlId] = collect($counsellorDetails)
                ->sortBy('counsellor_name')
                ->values();

            $total['counsellor_count'] = count($counsellorDetails);
            $total['percentage'] = $total['target'] > 0
                ? round(($total['achieved'] / $total['target']) * 100, 2)
                : 0.0;
            $total['gap'] = max(0, $total['target'] - $total['achieved']);
            $total['ahead'] = max(0, $total['achieved'] - $total['target']);
        }
        unset($total);

        $comparisonRows = collect(array_values($totalsByTl))
            ->sort(function (array $a, array $b) use ($actor) {
                return ($b['percentage'] <=> $a['percentage'])
                    ?: ($b['achieved'] <=> $a['achieved'])
                    ?: strcmp($a['tl_name'], $b['tl_name']);
            })
            ->values()
            ->map(function (array $row, int $index) use ($actor) {
                $row['rank'] = $index + 1;
                $row['is_self'] = (int) $row['tl_user_id'] === (int) $actor->id;
                return $row;
            });

        $ownMetrics = $totalsByTl[$actor->id] ?? null;
        $ownCounsellors = $isSuperAdmin
            ? collect()
            : ($detailsByTl[$actor->id] ?? collect());

        // Build page-specific workspace data for the signed-in role. TLs see
        // only their own assigned portfolio; Super Admin receives the
        // organisation-wide portfolio view while shared reporting calculations
        // and unrelated dashboards remain unchanged.
        $teamOptions = collect();
        $teamDistribution = collect();
        $filteredOwnCounsellors = collect();
        $selectedTeamId = null;
        $selectedCounsellorId = null;
        $selectedRag = 'all';
        $selectedDeskCallStatus = 'all';
        $currentAssignedCounsellorIds = collect();
        $deskCallStatusUrl = null;
        $selectedTlId = null;
        $tlOptions = collect();
        $counsellorOptions = collect();
        $superAdminSummary = [
            'tl_count' => 0,
            'counsellor_count' => 0,
            'target' => 0.0,
            'achieved' => 0.0,
            'percentage' => 0.0,
        ];
        $unassignedTlSummary = [
            'counsellor_count' => 0,
            'target' => 0.0,
            'achieved' => 0.0,
        ];
        $unassignedTeamApplications = 0;

        if (!$isSuperAdmin) {
            $ownCounsellors = collect($ownCounsellors)->values();
            $counsellorIds = $ownCounsellors
                ->pluck('counsellor_id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();

            // Latest desk-call response per counsellor, using the existing
            // qa_notifications workflow without changing its schema.
            $deskStatuses = $this->latestDeskCallStatuses($counsellorIds);

            $ownCounsellors = $ownCounsellors->map(function (array $row) use ($deskStatuses) {
                $target = (float) ($row['target'] ?? 0);
                $achieved = (float) ($row['achieved'] ?? 0);
                $percentage = $target > 0 ? round(($achieved / $target) * 100, 2) : 0.0;
                $rag = $target <= 0 ? 'no_target' : ($percentage >= 90 ? 'green' : ($percentage >= 60 ? 'amber' : 'red'));

                $row['percentage'] = $percentage;
                $row['rag_status'] = $rag;
                $row['rag_label'] = match ($rag) {
                    'green' => 'On Track',
                    'amber' => 'Approaching',
                    'red' => 'At Risk',
                    default => 'Target Pending',
                };
                $row['desk_call'] = $deskStatuses->get((int) $row['counsellor_id'], [
                    'label' => 'No recent call',
                    'state' => 'none',
                    'sender_name' => null,
                    'sent_at' => null,
                    'responded_at' => null,
                ]);

                return $row;
            });

            $teamOptions = $ownCounsellors
                ->filter(fn (array $row) => !empty($row['team_id']))
                ->map(fn (array $row) => [
                    'id' => (int) $row['team_id'],
                    'name' => (string) $row['team_name'],
                ])
                ->unique('id')
                ->sortBy('name')
                ->values();

            $ownPortfolioCounsellorCount = $ownCounsellors->pluck('counsellor_id')->unique()->count();
            $teamDistribution = $ownCounsellors
                ->groupBy(fn (array $row) => (int) ($row['team_id'] ?? 0))
                ->map(function ($rows, $teamId) use ($ownPortfolioCounsellorCount) {
                    $target = (float) $rows->sum('target');
                    $achieved = (float) $rows->sum('achieved');
                    $counsellorCount = $rows->pluck('counsellor_id')->unique()->count();
                    return [
                        'team_id' => (int) $teamId,
                        'team_name' => (string) ($rows->first()['team_name'] ?? 'Unassigned Team'),
                        'counsellor_count' => $counsellorCount,
                        'distribution_percentage' => $ownPortfolioCounsellorCount > 0 ? round(($counsellorCount / $ownPortfolioCounsellorCount) * 100, 1) : 0.0,
                        'target' => $target,
                        'achieved' => $achieved,
                        'percentage' => $target > 0 ? round(($achieved / $target) * 100, 2) : 0.0,
                    ];
                })
                ->sortBy('team_name')
                ->values();

            $today = now(config('app.timezone', 'Asia/Kolkata'))->toDateString();
            $currentAssignedCounsellorIds = CounsellorTlAssignment::query()
                ->where('tl_user_id', $actor->id)
                ->whereNull('cancelled_at')
                ->whereDate('effective_from', '<=', $today)
                ->where(function ($query) use ($today) {
                    $query->whereNull('effective_to')
                        ->orWhereDate('effective_to', '>=', $today);
                })
                ->pluck('counsellor_id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();

            $availableIds = $ownCounsellors->pluck('counsellor_id')->map(fn ($id) => (int) $id);
            $validTeamIds = $teamOptions->pluck('id')->map(fn ($id) => (int) $id);

            $requestedTeam = $request->input('team');
            if ($requestedTeam !== null && $requestedTeam !== '' && $validTeamIds->contains((int) $requestedTeam)) {
                $selectedTeamId = (int) $requestedTeam;
            }

            $requestedCounsellor = $request->input('counsellor');
            if ($requestedCounsellor !== null && $requestedCounsellor !== '' && $availableIds->contains((int) $requestedCounsellor)) {
                $selectedCounsellorId = (int) $requestedCounsellor;
            }
            if ($selectedTeamId !== null && $selectedCounsellorId !== null) {
                $selectedCounsellorRow = $ownCounsellors->firstWhere('counsellor_id', $selectedCounsellorId);
                if (!$selectedCounsellorRow || (int) ($selectedCounsellorRow['team_id'] ?? 0) !== $selectedTeamId) {
                    $selectedCounsellorId = null;
                }
            }

            $allowedRag = ['all', 'red', 'amber', 'green', 'no_target'];
            $requestedRag = (string) $request->input('rag', 'all');
            if (in_array($requestedRag, $allowedRag, true)) {
                $selectedRag = $requestedRag;
            }

            $allowedDeskStates = ['all', 'pending', 'viewed', 'responded', 'none'];
            $requestedDeskState = (string) $request->input('desk_call', 'all');
            if (in_array($requestedDeskState, $allowedDeskStates, true)) {
                $selectedDeskCallStatus = $requestedDeskState;
            }

            $filteredOwnCounsellors = $ownCounsellors
                ->when($selectedTeamId !== null, fn ($rows) => $rows->where('team_id', $selectedTeamId))
                ->when($selectedCounsellorId !== null, fn ($rows) => $rows->where('counsellor_id', $selectedCounsellorId))
                ->when($selectedRag !== 'all', fn ($rows) => $rows->where('rag_status', $selectedRag))
                ->when($selectedDeskCallStatus !== 'all', fn ($rows) => $rows->where('desk_call.state', $selectedDeskCallStatus))
                ->sortBy('counsellor_name')
                ->values();

            // Summary cards follow the active portfolio filters. The TL
            // comparison table remains untouched and always uses full totals.
            if ($ownMetrics !== null) {
                $filteredTarget = (float) $filteredOwnCounsellors->sum('target');
                $filteredAchieved = (float) $filteredOwnCounsellors->sum('achieved');
                $ownMetrics['counsellor_count'] = $filteredOwnCounsellors->count();
                $ownMetrics['target'] = $filteredTarget;
                $ownMetrics['achieved'] = $filteredAchieved;
                $ownMetrics['percentage'] = $filteredTarget > 0 ? round(($filteredAchieved / $filteredTarget) * 100, 2) : 0.0;
                $ownMetrics['gap'] = max(0, $filteredTarget - $filteredAchieved);
                $ownMetrics['ahead'] = max(0, $filteredAchieved - $filteredTarget);
            }

            $deskCallStatusUrl = route('tl-performance.desk-call-statuses');
        }

        $allTlDetails = collect();
        if ($isSuperAdmin) {
            // Build an organisation-wide counsellor portfolio for the selected
            // academic period. Every row retains its effective TL attribution.
            $rawSuperAdminRows = collect();
            foreach ($comparisonRows as $tlRow) {
                $tlId = (int) $tlRow['tl_user_id'];
                foreach (($detailsByTl[$tlId] ?? collect()) as $detail) {
                    $target = (float) ($detail['target'] ?? 0);
                    $achieved = (float) ($detail['achieved'] ?? 0);
                    $percentage = $target > 0 ? round(($achieved / $target) * 100, 2) : 0.0;
                    $rag = $target <= 0 ? 'no_target' : ($percentage >= 90 ? 'green' : ($percentage >= 60 ? 'amber' : 'red'));

                    $rawSuperAdminRows->push(array_merge($detail, [
                        'tl_user_id' => $tlId,
                        'tl_name' => $tlRow['tl_name'],
                        'remaining' => max(0, $target - $achieved),
                        'rag_status' => $rag,
                        'rag_label' => match ($rag) {
                            'green' => 'On Track',
                            'amber' => 'Approaching',
                            'red' => 'At Risk',
                            default => 'Target Pending',
                        },
                    ]));
                }
            }

            $tlOptions = $comparisonRows->map(fn (array $row) => [
                'id' => (int) $row['tl_user_id'],
                'name' => (string) $row['tl_name'],
            ])->sortBy('name')->values();

            $requestedTlId = $request->input('tl');
            if ($requestedTlId !== null && $requestedTlId !== ''
                && $tlOptions->contains(fn ($option) => (int) $option['id'] === (int) $requestedTlId)) {
                $selectedTlId = (int) $requestedTlId;
            }

            // Team choices narrow to the selected TL's own represented teams.
            // This prevents a TL selection from leaving unrelated CC Teams in the filter.
            $tlScopedRows = $rawSuperAdminRows
                ->when($selectedTlId !== null, fn ($rows) => $rows->where('tl_user_id', $selectedTlId));

            $teamOptions = $tlScopedRows
                ->filter(fn (array $row) => !empty($row['team_id']))
                ->map(fn (array $row) => [
                    'id' => (int) $row['team_id'],
                    'name' => (string) $row['team_name'],
                ])
                ->unique('id')
                ->sortBy('name')
                ->values();

            $requestedTeam = $request->input('team');
            if ($requestedTeam !== null && $requestedTeam !== ''
                && $teamOptions->contains(fn ($option) => (int) $option['id'] === (int) $requestedTeam)) {
                $selectedTeamId = (int) $requestedTeam;
            }

            $allowedRag = ['all', 'red', 'amber', 'green', 'no_target'];
            $requestedRag = (string) $request->input('rag', 'all');
            if (in_array($requestedRag, $allowedRag, true)) {
                $selectedRag = $requestedRag;
            }

            $counsellorOptionRows = $tlScopedRows
                ->when($selectedTeamId !== null, fn ($rows) => $rows->where('team_id', $selectedTeamId));
            $counsellorOptions = $counsellorOptionRows
                ->map(fn (array $row) => [
                    'id' => (int) $row['counsellor_id'],
                    'name' => (string) $row['counsellor_name'],
                ])
                ->unique('id')
                ->sortBy('name')
                ->values();

            $requestedCounsellor = $request->input('counsellor');
            if ($requestedCounsellor !== null && $requestedCounsellor !== ''
                && $counsellorOptions->contains(fn ($option) => (int) $option['id'] === (int) $requestedCounsellor)) {
                $selectedCounsellorId = (int) $requestedCounsellor;
            }

            $visibleSuperAdminRows = $rawSuperAdminRows
                ->when($selectedTlId !== null, fn ($rows) => $rows->where('tl_user_id', $selectedTlId))
                ->when($selectedTeamId !== null, fn ($rows) => $rows->where('team_id', $selectedTeamId))
                ->when($selectedCounsellorId !== null, fn ($rows) => $rows->where('counsellor_id', $selectedCounsellorId))
                ->when($selectedRag !== 'all', fn ($rows) => $rows->where('rag_status', $selectedRag))
                ->values();

            // The TL comparison, team distribution and portfolio details share
            // the same selected filters so every figure on this page reconciles.
            $comparisonRows = $visibleSuperAdminRows
                ->groupBy('tl_user_id')
                ->map(function ($rows, $tlId) use ($actor) {
                    $target = (float) $rows->sum('target');
                    $achieved = (float) $rows->sum('achieved');
                    $tlName = (string) ($rows->first()['tl_name'] ?? 'Team Leader');
                    return [
                        'tl_user_id' => (int) $tlId,
                        'tl_name' => $tlName,
                        'counsellor_count' => $rows->pluck('counsellor_id')->unique()->count(),
                        'target' => $target,
                        'achieved' => $achieved,
                        'percentage' => $target > 0 ? round(($achieved / $target) * 100, 2) : 0.0,
                        'gap' => max(0, $target - $achieved),
                        'ahead' => max(0, $achieved - $target),
                        'is_self' => (int) $tlId === (int) $actor->id,
                    ];
                })
                ->sort(function (array $a, array $b) {
                    return ($b['percentage'] <=> $a['percentage'])
                        ?: ($b['achieved'] <=> $a['achieved'])
                        ?: strcmp($a['tl_name'], $b['tl_name']);
                })
                ->values()
                ->map(function (array $row, int $index) {
                    $row['rank'] = $index + 1;
                    return $row;
                });

            $allTlDetails = $comparisonRows->map(function (array $row) use ($visibleSuperAdminRows) {
                return [
                    'tl_user_id' => $row['tl_user_id'],
                    'tl_name' => $row['tl_name'],
                    'metrics' => $row,
                    'counsellors' => $visibleSuperAdminRows
                        ->where('tl_user_id', (int) $row['tl_user_id'])
                        ->sortBy('counsellor_name', SORT_NATURAL | SORT_FLAG_CASE)
                        ->values(),
                ];
            })->values();

            $visibleCounsellorCount = $visibleSuperAdminRows->pluck('counsellor_id')->unique()->count();
            $teamDistribution = $visibleSuperAdminRows
                ->groupBy(fn (array $row) => (int) ($row['team_id'] ?? 0))
                ->map(function ($rows, $teamId) use ($visibleCounsellorCount) {
                    $target = (float) $rows->sum('target');
                    $achieved = (float) $rows->sum('achieved');
                    $counsellorCount = $rows->pluck('counsellor_id')->unique()->count();
                    return [
                        'team_id' => (int) $teamId,
                        'team_name' => (string) ($rows->first()['team_name'] ?? 'Unassigned Team'),
                        'counsellor_count' => $counsellorCount,
                        'distribution_percentage' => $visibleCounsellorCount > 0 ? round(($counsellorCount / $visibleCounsellorCount) * 100, 1) : 0.0,
                        'tl_count' => $rows->pluck('tl_user_id')->unique()->count(),
                        'target' => $target,
                        'achieved' => $achieved,
                        'percentage' => $target > 0 ? round(($achieved / $target) * 100, 2) : 0.0,
                    ];
                })
                ->sortBy('team_name')
                ->values();

            $superAdminTarget = (float) $visibleSuperAdminRows->sum('target');
            $superAdminAchieved = (float) $visibleSuperAdminRows->sum('achieved');
            $superAdminSummary = [
                'tl_count' => $comparisonRows->count(),
                'counsellor_count' => $visibleSuperAdminRows->pluck('counsellor_id')->unique()->count(),
                'target' => $superAdminTarget,
                'achieved' => $superAdminAchieved,
                'percentage' => $superAdminTarget > 0 ? round(($superAdminAchieved / $superAdminTarget) * 100, 2) : 0.0,
            ];

            // Reconcile the TL-attributed portfolio with the active counsellor roster.
            // Counsellor-months without an effective TL assignment remain separate;
            // they must never be credited to an arbitrary TL.
            $unassignedRosterQuery = Counsellor::query()
                ->where('is_active', true)
                ->whereNotIn('name', ['Total', 'Grand Total']);

            if ($selectedTeamId !== null) {
                $unassignedRosterQuery->where('team_id', $selectedTeamId);
            }
            if ($selectedCounsellorId !== null) {
                $unassignedRosterQuery->where('id', $selectedCounsellorId);
            }

            $unassignedRoster = $selectedTlId === null
                ? $unassignedRosterQuery->get(['id', 'team_id'])
                : collect();

            if ($unassignedRoster->isNotEmpty()) {
                $unassignedRosterIds = $unassignedRoster->pluck('id')->map(fn ($id) => (int) $id)->values();

                $unassignedTargets = PerformanceTarget::query()
                    ->where('academic_year_id', $selectedAcademicYear)
                    ->where('target_scope', 'monthly_counsellor')
                    ->whereIn('counsellor_id', $unassignedRosterIds)
                    ->whereBetween('target_month', [
                        $firstReportMonth->toDateString(),
                        $lastReportMonth->toDateString(),
                    ])
                    ->get(['counsellor_id', 'target_month', 'target']);

                $unassignedAchievements = DailyApplicationCount::query()
                    ->whereIn('counsellor_id', $unassignedRosterIds)
                    ->whereBetween('application_date', [
                        $periodStart->toDateString(),
                        min($periodEnd->toDateString(), $allocationCutoff->toDateString()),
                    ])
                    ->get(['counsellor_id', 'application_date', 'application_count']);

                $unassignedBalances = CounsellorUnassignedBalance::query()
                    ->with(['allocations' => function ($query) use ($allocationCutoffString) {
                        $query->where('created_at', '<=', $allocationCutoffString);
                    }])
                    ->where('academic_year_id', $selectedAcademicYear)
                    ->where('created_at', '<=', $allocationCutoffString)
                    ->whereBetween('period_month', [
                        $firstReportMonth->toDateString(),
                        $lastReportMonth->toDateString(),
                    ])
                    ->where(function ($query) use ($unassignedRosterIds, $allocationCutoffString) {
                        $query->whereIn('source_counsellor_id', $unassignedRosterIds)
                            ->orWhereHas('allocations', function ($allocationQuery) use ($unassignedRosterIds, $allocationCutoffString) {
                                $allocationQuery
                                    ->whereIn('destination_counsellor_id', $unassignedRosterIds)
                                    ->where('created_at', '<=', $allocationCutoffString);
                            });
                    })
                    ->get();

                $unassignedAdjustmentMaps = [
                    'released_target' => [],
                    'allocated_target' => [],
                    'released_achievement' => [],
                    'allocated_achievement' => [],
                ];

                foreach ($unassignedBalances as $balance) {
                    $monthKey = Carbon::parse($balance->period_month)->format('Y-m');
                    $sourceId = (int) $balance->source_counsellor_id;
                    $sourceKey = $sourceId . '|' . $monthKey;

                    if ($balance->balance_type === CounsellorUnassignedBalance::TYPE_TARGET) {
                        $unassignedAdjustmentMaps['released_target'][$sourceKey] =
                            ($unassignedAdjustmentMaps['released_target'][$sourceKey] ?? 0) + (float) $balance->released_amount;
                    } elseif ($balance->balance_type === CounsellorUnassignedBalance::TYPE_ACHIEVEMENT) {
                        $unassignedAdjustmentMaps['released_achievement'][$sourceKey] =
                            ($unassignedAdjustmentMaps['released_achievement'][$sourceKey] ?? 0) + (float) $balance->released_amount;
                    }

                    foreach ($balance->allocations as $allocation) {
                        $destinationId = (int) $allocation->destination_counsellor_id;
                        $destinationKey = $destinationId . '|' . $monthKey;

                        if ($balance->balance_type === CounsellorUnassignedBalance::TYPE_TARGET) {
                            $unassignedAdjustmentMaps['allocated_target'][$destinationKey] =
                                ($unassignedAdjustmentMaps['allocated_target'][$destinationKey] ?? 0) + (float) $allocation->amount;
                        } elseif ($balance->balance_type === CounsellorUnassignedBalance::TYPE_ACHIEVEMENT) {
                            $unassignedAdjustmentMaps['allocated_achievement'][$destinationKey] =
                                ($unassignedAdjustmentMaps['allocated_achievement'][$destinationKey] ?? 0) + (float) $allocation->amount;
                        }
                    }
                }

                $targetByPersonMonth = $unassignedTargets->groupBy(function ($row) {
                    return (int) $row->counsellor_id . '|' . Carbon::parse($row->target_month)->format('Y-m');
                })->map(fn ($rows) => (float) $rows->sum('target'));

                $achievementByPersonMonth = $unassignedAchievements->groupBy(function ($row) {
                    return (int) $row->counsellor_id . '|' . Carbon::parse($row->application_date)->format('Y-m');
                })->map(fn ($rows) => (float) $rows->sum('application_count'));

                $assignedPersonIdsByMonth = [];
                foreach ($reportMonthKeys as $monthKey) {
                    $assignedPersonIdsByMonth[$monthKey] = collect($assignedByMonth[$monthKey] ?? [])
                        ->flatMap(fn ($tlAssignmentsForMonth) => array_keys($tlAssignmentsForMonth))
                        ->map(fn ($id) => (int) $id)
                        ->unique()
                        ->flip();
                }

                $unassignedByCounsellor = [];
                foreach ($reportMonthKeys as $monthKey) {
                    $assignedIdsForMonth = $assignedPersonIdsByMonth[$monthKey] ?? collect();

                    foreach ($unassignedRoster as $unassignedCounsellor) {
                        $counsellorId = (int) $unassignedCounsellor->id;
                        if ($assignedIdsForMonth->has($counsellorId)) {
                            continue;
                        }

                        $personKey = $counsellorId . '|' . $monthKey;
                        $target = max(0,
                            (float) ($targetByPersonMonth->get($personKey, 0))
                            - (float) ($unassignedAdjustmentMaps['released_target'][$personKey] ?? 0)
                            + (float) ($unassignedAdjustmentMaps['allocated_target'][$personKey] ?? 0)
                        );
                        $achieved = max(0,
                            (float) ($achievementByPersonMonth->get($personKey, 0))
                            - (float) ($unassignedAdjustmentMaps['released_achievement'][$personKey] ?? 0)
                            + (float) ($unassignedAdjustmentMaps['allocated_achievement'][$personKey] ?? 0)
                        );

                        $unassignedByCounsellor[$counsellorId] ??= ['target' => 0.0, 'achieved' => 0.0];
                        $unassignedByCounsellor[$counsellorId]['target'] += $target;
                        $unassignedByCounsellor[$counsellorId]['achieved'] += $achieved;
                    }
                }

                foreach ($unassignedByCounsellor as $counsellorTotals) {
                    $target = (float) $counsellorTotals['target'];
                    $achieved = (float) $counsellorTotals['achieved'];
                    $percentage = $target > 0 ? round(($achieved / $target) * 100, 2) : 0.0;
                    $rag = $target <= 0 ? 'no_target' : ($percentage >= 90 ? 'green' : ($percentage >= 60 ? 'amber' : 'red'));

                    if ($selectedRag !== 'all' && $selectedRag !== $rag) {
                        continue;
                    }

                    $unassignedTlSummary['target'] += $target;
                    $unassignedTlSummary['achieved'] += $achieved;
                    if ($target > 0 || $achieved > 0) {
                        $unassignedTlSummary['counsellor_count']++;
                    }
                }
            }

            // Daily MIS entries have team attribution only. Show them separately
            // on the TL overview; never add them to an individual TL's score.
            $unassignedTeamScope = collect();
            if ($selectedTeamId !== null) {
                $unassignedTeamScope = collect([(int) $selectedTeamId]);
            } elseif ($selectedCounsellorId !== null) {
                $selectedPerson = Counsellor::query()->find($selectedCounsellorId);
                $unassignedTeamScope = $selectedPerson?->team_id
                    ? collect([(int) $selectedPerson->team_id])
                    : collect();
            } elseif ($selectedTlId !== null) {
                $unassignedTeamScope = $rawSuperAdminRows
                    ->where('tl_user_id', $selectedTlId)
                    ->pluck('team_id')->filter()->map(fn ($id) => (int) $id)->unique()->values();
            } else {
                $unassignedTeamScope = Team::query()->where('is_active', true)->pluck('id')->map(fn ($id) => (int) $id);
            }

            if ($unassignedTeamScope->isNotEmpty()) {
                $unassignedTeamApplications = (int) UnassignedDailyApplicationCount::query()
                    ->whereIn('team_id', $unassignedTeamScope)
                    ->whereBetween('application_date', [
                        $periodStart->toDateString(),
                        min($periodEnd->toDateString(), $now->toDateString()),
                    ])
                    ->sum('daily_applications');
            }

        }

        $periodLabel = $selectedMonth === 'overall'
            ? $academicYearRecord->name . ' · Overall academic year'
            : Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y');

        return view('tl-performance.index', compact(
            'academicYears',
            'academicYearRecord',
            'selectedAcademicYear',
            'selectedMonth',
            'monthOptions',
            'periodLabel',
            'ownMetrics',
            'comparisonRows',
            'ownCounsellors',
            'allTlDetails',
            'isSuperAdmin',
            'teamOptions',
            'teamDistribution',
            'filteredOwnCounsellors',
            'selectedTeamId',
            'selectedCounsellorId',
            'selectedRag',
            'selectedDeskCallStatus',
            'currentAssignedCounsellorIds',
            'deskCallStatusUrl',
            'selectedTlId',
            'tlOptions',
            'counsellorOptions',
            'superAdminSummary',
            'unassignedTlSummary',
            'unassignedTeamApplications'
        ));
    }

    /**
     * Send a desk-call request from the TL portfolio page.
     * Unlike the general Counsellors page, access is based on the TL's
     * effective counsellor assignment, not CC Team membership.
     */
    public function sendDeskCall(Request $request, Counsellor $counsellor): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user && $this->isAdminTl($user), 403);
        $allowedCounsellorIds = $this->currentAssignedCounsellorIds((int) $user->id);
        abort_unless($allowedCounsellorIds->contains((int) $counsellor->id), 403, 'This counsellor is not currently assigned to an active TL portfolio.');

        if (!$counsellor->is_active) {
            return back()->with('error', 'Only active assigned counsellors can receive desk-call requests.');
        }

        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:240'],
        ]);

        $hasPendingRequest = DB::table('qa_notifications')
            ->where('counsellor_id', $counsellor->id)
            ->where('type', 'desk_call')
            ->where('status', 'unread')
            ->whereNull('response_status')
            ->exists();

        if ($hasPendingRequest) {
            return back()->with('error', 'This counsellor already has an unanswered desk-call request.');
        }

        $message = "Please come to my desk as soon as possible.\n\nRequested by: {$user->name}";
        $note = trim((string) ($validated['note'] ?? ''));
        if ($note !== '') {
            $message .= "\n\nAdditional note: {$note}";
        }

        $now = now(config('app.timezone', 'Asia/Kolkata'));
        DB::table('qa_notifications')->insert([
            'counsellor_id' => $counsellor->id,
            'sent_by' => $user->id,
            'type' => 'desk_call',
            'message' => $message,
            'sent_at' => $now,
            'seen_at' => null,
            'status' => 'unread',
            'response_status' => null,
            'responded_at' => null,
            'responded_by' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return back()->with('success', "Desk-call request sent to {$counsellor->name}.");
    }

    /** Send desk-call requests to selected counsellors in the current TL portfolio. */
    public function sendBulkDeskCall(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user && $this->isAdminTl($user), 403);

        $validated = $request->validate([
            'counsellor_ids' => ['required', 'array', 'min:1', 'max:100'],
            'counsellor_ids.*' => ['required', 'integer', 'distinct', 'exists:counsellors,id'],
            'note' => ['nullable', 'string', 'max:240'],
        ]);

        $requestedIds = collect($validated['counsellor_ids'])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();
        $currentAssignedIds = $this->currentAssignedCounsellorIds((int) $user->id);

        abort_unless($requestedIds->diff($currentAssignedIds)->isEmpty(), 403, 'One or more selected counsellors are outside your current TL portfolio.');

        $activeCounsellors = Counsellor::query()
            ->whereIn('id', $requestedIds)
            ->where('is_active', true)
            ->whereNotIn('name', ['Total', 'Grand Total'])
            ->orderBy('name')
            ->get();

        if ($activeCounsellors->isEmpty()) {
            return back()->with('error', 'No active assigned counsellors were selected.');
        }

        $pendingIds = DB::table('qa_notifications')
            ->where('type', 'desk_call')
            ->whereIn('counsellor_id', $activeCounsellors->pluck('id'))
            ->where('status', 'unread')
            ->whereNull('response_status')
            ->pluck('counsellor_id')
            ->map(fn ($id) => (int) $id)
            ->unique();

        $recipients = $activeCounsellors
            ->reject(fn (Counsellor $counsellor) => $pendingIds->contains((int) $counsellor->id))
            ->values();

        if ($recipients->isEmpty()) {
            return back()->with('error', 'No new desk-call requests were sent. All selected counsellors already have an unanswered request.');
        }

        $message = "Please come to my desk as soon as possible.\n\nRequested by: {$user->name}";
        $note = trim((string) ($validated['note'] ?? ''));
        if ($note !== '') {
            $message .= "\n\nAdditional note: {$note}";
        }

        $now = now(config('app.timezone', 'Asia/Kolkata'));
        $rows = $recipients->map(fn (Counsellor $counsellor) => [
            'counsellor_id' => $counsellor->id,
            'sent_by' => $user->id,
            'type' => 'desk_call',
            'message' => $message,
            'sent_at' => $now,
            'seen_at' => null,
            'status' => 'unread',
            'response_status' => null,
            'responded_at' => null,
            'responded_by' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        DB::table('qa_notifications')->insert($rows);

        $skipped = $requestedIds->count() - count($rows);
        $result = 'Desk-call requests sent to ' . count($rows) . ' counsellor(s).';
        if ($skipped > 0) {
            $result .= " {$skipped} were inactive or already had an unanswered request.";
        }

        return back()->with('success', $result);
    }

    /** Return latest desk-call states for counsellors currently assigned to this TL. */
    public function deskCallStatuses(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user && $this->isAdminTl($user), 403);

        $validated = $request->validate([
            'counsellor_ids' => ['required', 'array', 'min:1', 'max:100'],
            'counsellor_ids.*' => ['required', 'integer', 'distinct', 'exists:counsellors,id'],
        ]);

        $requestedIds = collect($validated['counsellor_ids'])->map(fn ($id) => (int) $id)->unique();
        $currentAssignedIds = $this->currentAssignedCounsellorIds((int) $user->id);
        abort_unless($requestedIds->diff($currentAssignedIds)->isEmpty(), 403);

        return response()->json([
            'statuses' => $this->latestDeskCallStatuses($requestedIds),
        ]);
    }

    private function isAdminTl(User $user): bool
    {
        $role = $user->role instanceof \BackedEnum ? $user->role->value : (string) $user->role;
        return strtolower(trim($role)) === 'admin';
    }

    private function currentAssignedCounsellorIds(int $tlUserId): Collection
    {
        $today = now(config('app.timezone', 'Asia/Kolkata'))->toDateString();

        return CounsellorTlAssignment::query()
            ->where('tl_user_id', $tlUserId)
            ->whereNull('cancelled_at')
            ->whereDate('effective_from', '<=', $today)
            ->where(function ($query) use ($today) {
                $query->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $today);
            })
            ->pluck('counsellor_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();
    }

    private function latestDeskCallStatuses(Collection $counsellorIds): Collection
    {
        if ($counsellorIds->isEmpty()) {
            return collect();
        }

        $latestIds = DB::table('qa_notifications')
            ->selectRaw('MAX(id) as id')
            ->where('type', 'desk_call')
            ->whereIn('counsellor_id', $counsellorIds)
            ->groupBy('counsellor_id');

        return DB::table('qa_notifications as n')
            ->joinSub($latestIds, 'latest_desk_calls', fn ($join) => $join->on('n.id', '=', 'latest_desk_calls.id'))
            ->leftJoin('users as sender', 'sender.id', '=', 'n.sent_by')
            ->get([
                'n.counsellor_id',
                'n.status',
                'n.response_status',
                'n.sent_at',
                'n.responded_at',
                'sender.name as sender_name',
            ])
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
                    $label = $responseLabel;
                    $state = 'responded';
                } elseif (strtolower((string) $row->status) === 'read') {
                    $label = 'Viewed · Awaiting response';
                    $state = 'viewed';
                } else {
                    $label = 'Waiting for response';
                    $state = 'pending';
                }

                return [
                    'label' => $label,
                    'state' => $state,
                    'sender_name' => $row->sender_name,
                    'sent_at' => $row->sent_at,
                    'responded_at' => $row->responded_at,
                ];
            });
    }

}
