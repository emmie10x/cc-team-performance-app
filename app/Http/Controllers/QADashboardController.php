<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Counsellor;
use App\Models\QAAudit;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QADashboardController extends Controller
{
    /**
     * QA Control Centre. All data is constrained by the signed-in user's
     * effective team scope; weekly coverage always counts every completed
     * audit type exactly once (regular, scheduled live and extra).
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user && $user->canAccessPermission('qa.audit.view'), 403);

        $teamIds = collect($user->accessibleTeamIds())
            ->map(static fn ($id): int => (int) $id)
            ->filter(static fn (int $id): bool => $id > 0)
            ->unique()
            ->values()
            ->all();

        abort_unless($user->isSuperAdmin() || $teamIds !== [], 403,
            'No CC teams are assigned to your account. Ask Manager to assign your permitted teams in User Management.');

        $teams = Team::query()
            ->whereIn('id', $teamIds)
            ->orderBy('name')
            ->get();

        $academicYears = AcademicYear::query()
            ->orderByDesc('start_date')
            ->get();

        $selectedAcademicYearId = $request->input(
            'academic_year',
            $academicYears->first()?->id
        );
        $selectedAcademicYear = $academicYears->firstWhere('id', (int) $selectedAcademicYearId);
        if (! $selectedAcademicYear) {
            $selectedAcademicYear = $academicYears->first();
            $selectedAcademicYearId = $selectedAcademicYear?->id;
        }

        $selectedTeamId = $request->input('team');
        if ($selectedTeamId !== null && $selectedTeamId !== ''
            && ! in_array((int) $selectedTeamId, $teamIds, true)) {
            abort(403, 'The selected team is outside your permitted access.');
        }
        $selectedTeamId = ($selectedTeamId !== null && $selectedTeamId !== '')
            ? (int) $selectedTeamId
            : null;

        $filterCounsellors = Counsellor::query()
            ->where('is_active', true)
            ->whereNotIn('name', ['Total', 'Grand Total'])
            ->whereIn('team_id', $teamIds)
            ->when($selectedTeamId, static fn ($query) => $query->where('team_id', $selectedTeamId))
            ->orderBy('name')
            ->get(['id', 'name', 'team_id']);

        $selectedCounsellorId = $request->input('counsellor');
        if ($selectedCounsellorId !== null && $selectedCounsellorId !== '') {
            $selectedCounsellorId = (int) $selectedCounsellorId;
            if (! $filterCounsellors->contains('id', $selectedCounsellorId)) {
                abort(403, 'The selected Counsellor is outside your permitted team scope.');
            }
        } else {
            $selectedCounsellorId = null;
        }

        $selectedPeriod = (string) $request->input('period', 'this_week');
        $selectedAqsStatus = (string) $request->input('aqs_status', 'all');
        $selectedAuditType = (string) $request->input('audit_type', 'all');
        $selectedCoverage = (string) $request->input('coverage', 'all');

        if (! in_array($selectedPeriod, ['this_week', 'last_7_days', 'current_15_days', 'custom'], true)) {
            $selectedPeriod = 'this_week';
        }
        if (! in_array($selectedAqsStatus, ['all', 'green', 'amber', 'red'], true)) {
            $selectedAqsStatus = 'all';
        }
        if (! in_array($selectedAuditType, ['all', 'regular', 'live', 'extra'], true)) {
            $selectedAuditType = 'all';
        }
        if (! in_array($selectedCoverage, ['all', 'audited', 'pending', 'due', 'overdue'], true)) {
            $selectedCoverage = 'all';
        }

        $now = now(config('app.timezone', 'Asia/Kolkata'));
        $periodStart = $now->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
        $periodEnd = $now->copy()->endOfDay();
        $customRangeMessage = null;

        switch ($selectedPeriod) {
            case 'last_7_days':
                $periodStart = $now->copy()->subDays(6)->startOfDay();
                break;
            case 'current_15_days':
                $periodStart = $now->copy()->subDays(14)->startOfDay();
                break;
            case 'custom':
                $startInput = trim((string) $request->input('start_date', ''));
                $endInput = trim((string) $request->input('end_date', ''));
                try {
                    $customStart = Carbon::createFromFormat('!Y-m-d', $startInput, $now->getTimezone());
                    $customEnd = Carbon::createFromFormat('!Y-m-d', $endInput, $now->getTimezone());
                    $datesAreExact = $customStart && $customEnd
                        && $customStart->format('Y-m-d') === $startInput
                        && $customEnd->format('Y-m-d') === $endInput;
                    if (! $datesAreExact || $customEnd->lt($customStart)) {
                        throw new \InvalidArgumentException('Invalid custom date range.');
                    }
                    $periodStart = $customStart->startOfDay();
                    $periodEnd = $customEnd->endOfDay();
                } catch (\Throwable $exception) {
                    $selectedPeriod = 'this_week';
                    $periodStart = $now->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
                    $periodEnd = $now->copy()->endOfDay();
                    $customRangeMessage = 'Choose a valid start date and end date. End Date cannot be earlier than Start Date.';
                }
                break;
        }

        // Do not include future time in the selected period.
        if ($periodEnd->gt($now)) {
            $periodEnd = $now->copy();
        }

        if ($selectedAcademicYear) {
            $academicStart = Carbon::parse($selectedAcademicYear->start_date, $now->getTimezone())->startOfDay();
            $academicEnd = Carbon::parse($selectedAcademicYear->end_date, $now->getTimezone())->endOfDay();
            if ($periodStart->lt($academicStart)) {
                $periodStart = $academicStart;
            }
            if ($periodEnd->gt($academicEnd)) {
                $periodEnd = $academicEnd;
            }
        }

        $periodIsValid = $periodEnd->gte($periodStart);
        $baseAuditQuery = QAAudit::query()
            ->whereIn('team_id', $teamIds)
            ->when($selectedTeamId, static fn ($query) => $query->where('team_id', $selectedTeamId))
            ->when($selectedCounsellorId, static fn ($query) => $query->where('counsellor_id', $selectedCounsellorId));

        $allPeriodAudits = $periodIsValid
            ? (clone $baseAuditQuery)->whereBetween('audited_at', [$periodStart, $periodEnd])
                ->orderByDesc('audited_at')->orderByDesc('id')->get()
            : collect();

        $auditIds = $allPeriodAudits->pluck('id')->map(static fn ($id): int => (int) $id)->all();
        $extraAuditIds = empty($auditIds)
            ? []
            : DB::table('qa_extra_audit_requests')
                ->whereNotNull('completed_audit_id')
                ->whereIn('completed_audit_id', $auditIds)
                ->pluck('completed_audit_id')
                ->map(static fn ($id): int => (int) $id)
                ->unique()
                ->values()
                ->all();
        $extraAuditLookup = array_fill_keys($extraAuditIds, true);

        // Audit type filtering is for analysis and history only. Weekly target
        // coverage below always uses all completed audit records, regardless
        // of the selected type filter.
        $analysisAudits = $allPeriodAudits->filter(static function ($audit) use ($selectedAuditType, $extraAuditLookup) {
            $isExtra = isset($extraAuditLookup[(int) $audit->id]);
            return match ($selectedAuditType) {
                'live' => (string) $audit->audit_type === 'live',
                'extra' => $isExtra,
                'regular' => (string) $audit->audit_type === 'regular' && ! $isExtra,
                default => true,
            };
        })->values();

        $counsellorsQuery = Counsellor::query()
            ->with('team')
            ->where('is_active', true)
            ->whereNotIn('name', ['Total', 'Grand Total'])
            ->whereIn('team_id', $teamIds)
            ->when($selectedTeamId, static fn ($query) => $query->where('team_id', $selectedTeamId))
            ->when($selectedCounsellorId, static fn ($query) => $query->where('id', $selectedCounsellorId));
        $allCounsellors = $counsellorsQuery->orderBy('name')->get();

        // Weekly coverage is measured by calendar week (Monday-Sunday).
        // Each Counsellor-week needs at least one completed audit of any type.
        $weekRanges = [];
        if ($periodIsValid) {
            $cursor = $periodStart->copy()->startOfWeek(Carbon::MONDAY);
            $coverageEnd = $periodEnd->copy()->min($now);
            while ($cursor->lte($coverageEnd)) {
                $weekStart = $cursor->copy()->max($periodStart);
                $weekEnd = $cursor->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay()->min($periodEnd)->min($now);
                if ($weekEnd->gte($weekStart)) {
                    $weekRanges[] = [
                        'start' => $weekStart,
                        'end' => $weekEnd,
                        'elapsed' => $weekEnd->copy()->endOfDay()->lt($now->copy()->startOfDay()),
                    ];
                }
                $cursor->addWeek();
            }
        }
        $requiredWeeks = count($weekRanges);

        $allAuditsByCounsellor = $allPeriodAudits->groupBy('counsellor_id');
        $analysisByCounsellor = $analysisAudits->groupBy('counsellor_id');
        $counsellorAuditStats = collect();

        foreach ($allCounsellors as $counsellor) {
            $allCounsellorAudits = $allAuditsByCounsellor->get($counsellor->id, collect())->values();
            $selectedCounsellorAudits = $analysisByCounsellor->get($counsellor->id, collect())->values();
            $coveredWeeks = 0;
            $overdueWeeks = 0;
            $currentWeekDue = false;

            foreach ($weekRanges as $week) {
                $hasAuditInWeek = $allCounsellorAudits->contains(static function ($audit) use ($week) {
                    $auditedAt = Carbon::parse($audit->audited_at);
                    return $auditedAt->gte($week['start']) && $auditedAt->lte($week['end']);
                });
                if ($hasAuditInWeek) {
                    $coveredWeeks++;
                } elseif ($week['elapsed']) {
                    $overdueWeeks++;
                } else {
                    $currentWeekDue = true;
                }
            }

            $latestOverall = $allCounsellorAudits->sortByDesc('audited_at')->first();
            $latestSelected = $selectedCounsellorAudits->sortByDesc('audited_at')->first();
            $coveragePercentage = $requiredWeeks > 0
                ? round(($coveredWeeks / $requiredWeeks) * 100, 1)
                : 0.0;
            $coverageStatus = $overdueWeeks > 0
                ? 'overdue'
                : ($currentWeekDue ? 'due' : ($coveragePercentage >= 100 && $requiredWeeks > 0 ? 'on_target' : ($allCounsellorAudits->isEmpty() ? 'pending' : 'partial')));

            $regularCount = $allCounsellorAudits->filter(static fn ($audit) =>
                (string) $audit->audit_type === 'regular' && ! isset($extraAuditLookup[(int) $audit->id])
            )->count();
            $liveCount = $allCounsellorAudits->where('audit_type', 'live')->count();
            $extraCount = $allCounsellorAudits->filter(static fn ($audit) => isset($extraAuditLookup[(int) $audit->id]))->count();

            $counsellorAuditStats->put($counsellor->id, [
                'audit_count' => $selectedCounsellorAudits->count(),
                'total_completed_audits' => $allCounsellorAudits->count(),
                'regular_count' => $regularCount,
                'live_count' => $liveCount,
                'extra_count' => $extraCount,
                'latest_aqs' => $latestOverall?->aqs_percentage,
                'status' => $latestOverall?->qa_status,
                'last_audit' => $latestOverall?->audited_at,
                'latest_audit_id' => $latestOverall?->id,
                'covered_weeks' => $coveredWeeks,
                'required_weeks' => $requiredWeeks,
                'coverage_percentage' => $coveragePercentage,
                'coverage_status' => $coverageStatus,
                'overdue_weeks' => $overdueWeeks,
                'current_week_due' => $currentWeekDue,
                'selected_latest_aqs' => $latestSelected?->aqs_percentage,
                'selected_status' => $latestSelected?->qa_status,
            ]);
        }

        $counsellors = $allCounsellors->filter(function ($counsellor) use ($counsellorAuditStats, $selectedCoverage, $selectedAqsStatus) {
            $stats = $counsellorAuditStats->get($counsellor->id, []);
            $hasAnyAudit = (int) ($stats['total_completed_audits'] ?? 0) > 0;
            $matchesCoverage = match ($selectedCoverage) {
                'audited' => $hasAnyAudit,
                'pending' => ! $hasAnyAudit,
                'due' => (bool) ($stats['current_week_due'] ?? false),
                'overdue' => (int) ($stats['overdue_weeks'] ?? 0) > 0,
                default => true,
            };
            if (! $matchesCoverage) {
                return false;
            }
            if ($selectedAqsStatus !== 'all') {
                return ($stats['selected_status'] ?? null) === $selectedAqsStatus;
            }
            return true;
        })->values();

        $counsellorIds = $allCounsellors->pluck('id')->map(static fn ($id): int => (int) $id)->all();
        $counsellorQaResponses = collect();
        if ($counsellorIds !== []) {
            $counsellorQaResponses = DB::table('qa_notifications')
                ->whereIn('counsellor_id', $counsellorIds)
                ->where('type', 'live_audit')
                ->orderByDesc('sent_at')->orderByDesc('id')
                ->get(['id', 'counsellor_id', 'status', 'sent_at', 'response_status', 'responded_at', 'responded_by'])
                ->groupBy('counsellor_id')
                ->map(static fn ($rows) => $rows->first());
        }

        foreach ($counsellors as $counsellor) {
            $response = $counsellorQaResponses->get($counsellor->id);
            $stats = $counsellorAuditStats->get($counsellor->id, []);
            $stats['qa_response_status'] = $response?->response_status;
            $stats['qa_response_at'] = $response?->responded_at;
            $stats['qa_response_notification_id'] = $response?->id;
            $stats['live_audit_requested_at'] = $response?->sent_at;
            $stats['live_audit_notification_status'] = $response?->status;
            $counsellorAuditStats->put($counsellor->id, $stats);
        }

        // Live Audit Control Tower: visible schedules are scoped by permitted
        // teams, not only by the QA user who originally created the schedule.
        $liveQueueQuery = DB::table('qa_live_audit_requests as r')
            ->join('counsellors as c', 'c.id', '=', 'r.counsellor_id')
            ->join('teams as t', 't.id', '=', 'r.team_id')
            ->leftJoin('qa_notifications as n', 'n.id', '=', 'r.notification_id')
            ->leftJoin('qa_notifications as rn', 'rn.id', '=', 'r.reminder_notification_id')
            ->leftJoin('users as qa', 'qa.id', '=', 'r.qa_user_id')
            ->whereIn('r.team_id', $teamIds)
            ->whereNull('r.completed_audit_id')
            ->whereNotIn('r.status', ['completed', 'cancelled'])
            ->when($selectedTeamId, static fn ($query) => $query->where('r.team_id', $selectedTeamId))
            ->when($selectedCounsellorId, static fn ($query) => $query->where('r.counsellor_id', $selectedCounsellorId));

        $liveAuditQueueCount = (clone $liveQueueQuery)->count('r.id');
        $liveAuditQueue = (clone $liveQueueQuery)
            ->orderByRaw('CASE WHEN r.scheduled_start_at <= ? THEN 0 ELSE 1 END', [$now->toDateTimeString()])
            ->orderBy('r.scheduled_start_at')
            ->limit(10)
            ->get([
                'r.id', 'r.counsellor_id', 'r.team_id', 'r.qa_user_id',
                'r.scheduled_start_at', 'r.scheduled_end_at', 'r.status',
                'r.reminder_sent_at', 'r.escalated_at', 'r.completed_audit_id',
                'c.name as counsellor_name', 't.name as team_name', 'qa.name as qa_name',
                DB::raw('COALESCE(n.response_status, rn.response_status) as response_status'),
                DB::raw('COALESCE(n.responded_at, rn.responded_at) as responded_at'),
            ]);

        $canManageAudits = $user->canAccessPermission('qa.audit.manage');
        $canManageLiveAudits = $user->canAccessPermission('qa.live_audit.manage');
        $canStartLiveAudit = $canManageAudits && $canManageLiveAudits;
        $liveAuditQueue = $liveAuditQueue->map(function ($row) use ($now, $canStartLiveAudit) {
            $response = $row->response_status ?? null;
            if (($row->completed_audit_id ?? null) !== null || $row->status === 'completed') {
                $label = 'Completed';
                $class = 'success';
            } elseif ($row->status === 'escalated' || $row->escalated_at !== null) {
                $label = match ($response) {
                    'coming' => 'Coming · Escalated',
                    'on_call' => 'On Call · Escalated',
                    default => 'Escalated',
                };
                $class = 'danger';
            } else {
                [$label, $class] = match ($response) {
                    'coming' => ['Coming', 'success'],
                    'on_call' => ['On Call', 'info'],
                    'acknowledged' => ['Acknowledged', 'success'],
                    default => [! empty($row->reminder_sent_at) ? 'Reminder sent' : 'Awaiting response', 'warning'],
                };
            }
            $row->response_label = $label;
            $row->response_class = $class;
            $row->scheduled_start_label = Carbon::parse($row->scheduled_start_at)->format('d M Y, h:i A');
            $row->scheduled_end_label = Carbon::parse($row->scheduled_end_at)->format('h:i A');
            $row->is_due = Carbon::parse($row->scheduled_start_at)->lte($now);
            $row->can_start = $canStartLiveAudit && $row->is_due && empty($row->completed_audit_id) && ! in_array($row->status, ['completed', 'cancelled'], true);
            return $row;
        });

        $auditsTodayQuery = QAAudit::query()
            ->whereIn('team_id', $teamIds)
            ->whereDate('audited_at', $now->toDateString())
            ->when($selectedTeamId, static fn ($query) => $query->where('team_id', $selectedTeamId))
            ->when($selectedCounsellorId, static fn ($query) => $query->where('counsellor_id', $selectedCounsellorId));
        if ($selectedAuditType === 'live') {
            $auditsTodayQuery->where('audit_type', 'live');
        } elseif ($selectedAuditType === 'regular') {
            $auditsTodayQuery->where('audit_type', 'regular')
                ->whereNotExists(static function ($query) {
                    $query->selectRaw('1')->from('qa_extra_audit_requests as ear')
                        ->whereColumn('ear.completed_audit_id', 'qa_audits.id');
                });
        } elseif ($selectedAuditType === 'extra') {
            $auditsTodayQuery->whereExists(static function ($query) {
                $query->selectRaw('1')->from('qa_extra_audit_requests as ear')
                    ->whereColumn('ear.completed_audit_id', 'qa_audits.id');
            });
        }
        $auditsToday = $auditsTodayQuery->count();

        $auditsInPeriod = $analysisAudits->count();
        $auditsPassed = $analysisAudits->where('qa_status', 'green')->count();
        $redAudits = $analysisAudits->where('qa_status', 'red')->count();
        $extraAuditsInPeriod = $analysisAudits->filter(static fn ($audit) => isset($extraAuditLookup[(int) $audit->id]))->count();
        $averageAqs = $analysisAudits->whereNotNull('aqs_percentage')->avg('aqs_percentage');
        $averageAqs = $averageAqs !== null ? round((float) $averageAqs, 1) : null;

        $coverageRequired = $allCounsellors->count() * $requiredWeeks;
        $coverageAchieved = $counsellorAuditStats->sum('covered_weeks');
        $coveragePercentage = $coverageRequired > 0
            ? round(($coverageAchieved / $coverageRequired) * 100, 1)
            : 0.0;

        // Quality intelligence is calculated from the same filtered audit population.
        $analysisAuditIds = $analysisAudits->pluck('id')->map(static fn ($id): int => (int) $id)->all();
        $ragDistribution = [
            'green' => $analysisAudits->where('qa_status', 'green')->count(),
            'amber' => $analysisAudits->where('qa_status', 'amber')->count(),
            'red' => $analysisAudits->where('qa_status', 'red')->count(),
        ];

        $aqsTrend = $analysisAudits
            ->filter(static fn ($audit) => $audit->aqs_percentage !== null)
            ->groupBy(static fn ($audit) => Carbon::parse($audit->audited_at)->startOfWeek(Carbon::MONDAY)->format('Y-m-d'))
            ->map(function ($rows, $weekStart) {
                return [
                    'week' => Carbon::parse($weekStart)->format('d M'),
                    'average' => round((float) $rows->avg('aqs_percentage'), 1),
                    'audits' => $rows->count(),
                ];
            })
            ->sortKeys()
            ->take(-8)
            ->values();

        $parameterFailureAnalysis = collect();
        if ($analysisAuditIds !== []) {
            $parameterFailureAnalysis = DB::table('qa_audit_parameters')
                ->whereIn('qa_audit_id', $analysisAuditIds)
                ->select([
                    'parameter_code',
                    DB::raw('MAX(parameter_name) as parameter_name'),
                    DB::raw("SUM(CASE WHEN rating = 'fail' THEN 1 ELSE 0 END) as fail_count"),
                    DB::raw("SUM(CASE WHEN rating IN ('pass', 'fail') THEN 1 ELSE 0 END) as rated_count"),
                ])
                ->groupBy('parameter_code')
                ->orderByDesc('fail_count')
                ->get()
                ->map(function ($row) {
                    $row->failure_rate = (int) $row->rated_count > 0
                        ? round(((int) $row->fail_count / (int) $row->rated_count) * 100, 1)
                        : 0.0;
                    return $row;
                });
        }

        $teamQualityComparison = $analysisAudits
            ->groupBy('team_id')
            ->map(function ($rows, $teamId) use ($teams) {
                return [
                    'team_id' => (int) $teamId,
                    'team_name' => $teams->firstWhere('id', (int) $teamId)?->name ?? 'Former team',
                    'average_aqs' => round((float) ($rows->whereNotNull('aqs_percentage')->avg('aqs_percentage') ?? 0), 1),
                    'audit_count' => $rows->count(),
                ];
            })
            ->sortBy('team_name')
            ->values();

        $auditPeriodLabel = match ($selectedPeriod) {
            'last_7_days' => 'Last 7 Days',
            'current_15_days' => 'Current 15 Days',
            'custom' => 'Custom Range',
            default => 'This Week',
        };

        return view('qa.dashboard', [
            'counsellors' => $counsellors,
            'counsellorCount' => $counsellors->count(),
            'counsellorAuditStats' => $counsellorAuditStats,
            'auditsToday' => $auditsToday,
            'auditsInPeriod' => $auditsInPeriod,
            'auditsPassed' => $auditsPassed,
            'redAudits' => $redAudits,
            'averageAqs' => $averageAqs,
            'extraAuditsInPeriod' => $extraAuditsInPeriod,
            'auditPeriodLabel' => $auditPeriodLabel,
            'filterCounsellors' => $filterCounsellors,
            'academicYears' => $academicYears,
            'teams' => $teams,
            'selectedAcademicYearId' => $selectedAcademicYearId,
            'selectedTeamId' => $selectedTeamId,
            'selectedCounsellorId' => $selectedCounsellorId,
            'selectedPeriod' => $selectedPeriod,
            'selectedAqsStatus' => $selectedAqsStatus,
            'selectedAuditType' => $selectedAuditType,
            'selectedCoverage' => $selectedCoverage,
            'periodStart' => $periodStart,
            'periodEnd' => $periodEnd,
            'customRangeMessage' => $customRangeMessage,
            'coveragePercentage' => $coveragePercentage,
            'coverageAchieved' => $coverageAchieved,
            'coverageRequired' => $coverageRequired,
            'requiredWeeks' => $requiredWeeks,
            'liveAuditQueue' => $liveAuditQueue,
            'liveAuditQueueCount' => $liveAuditQueueCount,
            'canManageAudits' => $canManageAudits,
            'canManageLiveAudits' => $canManageLiveAudits,
            'ragDistribution' => $ragDistribution,
            'aqsTrend' => $aqsTrend,
            'parameterFailureAnalysis' => $parameterFailureAnalysis,
            'teamQualityComparison' => $teamQualityComparison,
        ]);
    }
}
