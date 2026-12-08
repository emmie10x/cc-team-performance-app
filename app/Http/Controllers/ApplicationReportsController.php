<?php

namespace App\Http\Controllers;

use App\Exports\ApplicationReportExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class ApplicationReportsController extends Controller
{
    public function index(Request $request)
    {
        return view('application-reports.index', $this->buildReportData($request));
    }

    public function exportExcel(Request $request)
    {
        $data = $this->buildReportData($request);
        $excelData = $this->buildExcelReportData($data);
        $filename = 'Application-Report-' . $data['fromDate'] . '-to-' . $data['toDate'] . '.xlsx';

        return Excel::download(
            new ApplicationReportExport(
                $excelData['teams'],
                $excelData['counsellors'],
                $excelData['targets'],
                $excelData['achieved'],
            ),
            $filename,
        );
    }

    public function exportPdf(Request $request)
    {
        $data = $this->buildReportData($request);
        $pdf = Pdf::loadView('application-reports.pdf', $data)->setPaper('a4', 'landscape');
        $filename = 'Application-Report-' . $data['fromDate'] . '-to-' . $data['toDate'] . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Build the MIS-style roster and metric maps used only by the Excel export.
     * The on-screen report and PDF keep their existing daily-detail behaviour.
     *
     * @param array<string, mixed> $reportData
     * @return array{teams: Collection, counsellors: Collection, targets: Collection, achieved: Collection}
     */
    private function buildExcelReportData(array $reportData): array
    {
        $fromDate = Carbon::parse($reportData['fromDate'])->startOfDay();
        $toDate = Carbon::parse($reportData['toDate'])->endOfDay();
        $selectedTeamId = $reportData['selectedTeamId'];
        $selectedCounsellorId = $reportData['selectedCounsellorId'];
        $reportCutoff = $toDate->toDateTimeString();

        $teamQuery = DB::table('teams')->where('is_active', true);
        if ($selectedTeamId !== null) {
            $teamQuery->where('id', $selectedTeamId);
        }

        if ($selectedCounsellorId !== null) {
            $selectedCounsellorTeamId = DB::table('counsellors')
                ->where('id', $selectedCounsellorId)
                ->value('team_id');

            if ($selectedCounsellorTeamId === null) {
                $teamQuery->whereRaw('1 = 0');
            } else {
                $teamQuery->where('id', (int) $selectedCounsellorTeamId);
            }
        }

        $teams = $teamQuery->orderBy('name')->get(['id', 'name']);
        $teamIds = $teams->pluck('id')->map(static fn ($id): int => (int) $id)->values()->all();

        if ($teamIds === []) {
            return [
                'teams' => collect(),
                'counsellors' => collect(),
                'targets' => collect(),
                'achieved' => collect(),
            ];
        }

        // Match the MIS export's historical roster rule: counsellors who were
        // active at the report cutoff remain represented, even if now inactive.
        $counsellorsQuery = DB::table('counsellors')
            ->whereIn('team_id', $teamIds)
            ->where(function ($rosterQuery) use ($reportCutoff) {
                $rosterQuery
                    ->where('is_active', true)
                    ->orWhere(function ($inactiveQuery) use ($reportCutoff) {
                        $inactiveQuery
                            ->where('is_active', false)
                            ->whereExists(function ($releaseQuery) use ($reportCutoff) {
                                $releaseQuery
                                    ->selectRaw('1')
                                    ->from('counsellor_unassigned_balances as historical_offboarding')
                                    ->whereColumn(
                                        'historical_offboarding.source_counsellor_id',
                                        'counsellors.id'
                                    )
                                    ->where('historical_offboarding.created_at', '>', $reportCutoff);
                            });
                    });
            })
            ->whereNotIn('name', ['Total', 'Grand Total'])
            ->orderBy('team_id')
            ->orderBy('name');

        if ($selectedCounsellorId !== null) {
            $counsellorsQuery->where('id', $selectedCounsellorId);
        }

        $counsellors = $counsellorsQuery->get([
            'id',
            'name',
            'team_id',
            'agency_name',
            'doj',
            'email',
            'acknowledgment',
        ]);

        $counsellorIds = $counsellors
            ->pluck('id')
            ->map(static fn ($id): int => (int) $id)
            ->values()
            ->all();

        if ($counsellorIds === []) {
            return [
                'teams' => $teams,
                'counsellors' => $counsellors,
                'targets' => collect(),
                'achieved' => collect(),
            ];
        }

        $monthKeys = $this->monthKeysInRange($fromDate, $toDate);
        $fullMonthKeys = $this->fullyCoveredMonthKeys($fromDate, $toDate);
        $academicYearIds = DB::table('academic_years')
            ->whereDate('start_date', '<=', $toDate->toDateString())
            ->whereDate('end_date', '>=', $fromDate->toDateString())
            ->pluck('id')
            ->map(static fn ($id): int => (int) $id)
            ->values()
            ->all();

        // Overall = the sum of official monthly_counsellor targets for each
        // calendar month touched by the selected reporting date range. This
        // matches the existing MIS export's Overall column.
        $targets = collect();
        if ($academicYearIds !== [] && $monthKeys !== []) {
            $targetRows = DB::table('performance_targets')
                ->whereIn('academic_year_id', $academicYearIds)
                ->whereIn('team_id', $teamIds)
                ->whereIn('counsellor_id', $counsellorIds)
                ->where('target_scope', 'monthly_counsellor')
                ->whereIn('target_month', $monthKeys)
                ->selectRaw('counsellor_id, SUM(target) as overall_target')
                ->groupBy('counsellor_id')
                ->get();

            $targets = $targetRows->mapWithKeys(static fn ($row): array => [
                (int) $row->counsellor_id => (int) $row->overall_target,
            ]);

            // Include only target amounts that were allocated to these
            // counsellors by the report-end cutoff. Unassigned balances that
            // remain unallocated are not counted as an individual's target.
            $allocatedTargets = DB::table('counsellor_unassigned_allocations as allocation')
                ->join('counsellor_unassigned_balances as balance', 'balance.id', '=', 'allocation.balance_id')
                ->where('balance.balance_type', 'target')
                ->whereIn('balance.academic_year_id', $academicYearIds)
                ->whereIn('balance.period_month', $monthKeys)
                ->where('balance.created_at', '<=', $reportCutoff)
                ->where('allocation.created_at', '<=', $reportCutoff)
                ->whereIn('allocation.destination_counsellor_id', $counsellorIds)
                ->whereIn('allocation.destination_team_id', $teamIds)
                ->selectRaw('allocation.destination_counsellor_id, SUM(allocation.amount) as allocated_amount')
                ->groupBy('allocation.destination_counsellor_id')
                ->get();

            foreach ($allocatedTargets as $allocation) {
                $recipientId = (int) $allocation->destination_counsellor_id;
                $targets->put(
                    $recipientId,
                    (int) ($targets->get($recipientId, 0)) + (int) $allocation->allocated_amount,
                );
            }
        }

        // Achieved = actual application_count in the selected date range.
        // incentive_application_count is deliberately not included.
        $achievedRows = DB::table('daily_application_counts')
            ->whereIn('team_id', $teamIds)
            ->whereIn('counsellor_id', $counsellorIds)
            ->whereBetween('application_date', [$fromDate->toDateString(), $toDate->toDateString()])
            ->selectRaw('counsellor_id, SUM(application_count) as achieved')
            ->groupBy('counsellor_id')
            ->get();

        $achieved = $achievedRows->mapWithKeys(static fn ($row): array => [
            (int) $row->counsellor_id => (int) $row->achieved,
        ]);

        // Unassigned achievement credit has monthly granularity. Include it
        // only if the selected range fully contains that calendar month, just
        // as the MIS export does; do not assign it to an invented daily date.
        if ($academicYearIds !== [] && $fullMonthKeys !== []) {
            $allocatedAchievements = DB::table('counsellor_unassigned_allocations as allocation')
                ->join('counsellor_unassigned_balances as balance', 'balance.id', '=', 'allocation.balance_id')
                ->where('balance.balance_type', 'achievement')
                ->whereIn('balance.academic_year_id', $academicYearIds)
                ->whereIn('balance.period_month', $fullMonthKeys)
                ->where('balance.created_at', '<=', $reportCutoff)
                ->where('allocation.created_at', '<=', $reportCutoff)
                ->whereIn('allocation.destination_counsellor_id', $counsellorIds)
                ->whereIn('allocation.destination_team_id', $teamIds)
                ->selectRaw('allocation.destination_counsellor_id, SUM(allocation.amount) as allocated_amount')
                ->groupBy('allocation.destination_counsellor_id')
                ->get();

            foreach ($allocatedAchievements as $allocation) {
                $recipientId = (int) $allocation->destination_counsellor_id;
                $achieved->put(
                    $recipientId,
                    (int) ($achieved->get($recipientId, 0)) + (int) $allocation->allocated_amount,
                );
            }
        }

        return [
            'teams' => $teams,
            'counsellors' => $counsellors,
            'targets' => $targets,
            'achieved' => $achieved,
        ];
    }

    /** @return array<int, string> */
    private function monthKeysInRange(Carbon $fromDate, Carbon $toDate): array
    {
        $keys = [];
        $month = $fromDate->copy()->startOfMonth();
        $lastMonth = $toDate->copy()->startOfMonth();

        while ($month->lte($lastMonth)) {
            $keys[] = $month->toDateString();
            $month->addMonth();
        }

        return $keys;
    }

    /** @return array<int, string> */
    private function fullyCoveredMonthKeys(Carbon $fromDate, Carbon $toDate): array
    {
        $keys = [];
        $month = $fromDate->copy()->startOfMonth();
        $lastMonth = $toDate->copy()->startOfMonth();

        while ($month->lte($lastMonth)) {
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();

            if ($fromDate->copy()->startOfDay()->lte($monthStart)
                && $toDate->copy()->endOfDay()->gte($monthEnd)) {
                $keys[] = $monthStart->toDateString();
            }

            $month->addMonth();
        }

        return $keys;
    }

    /**
     * Build the existing on-screen / PDF application report data.
     * Keep this untouched so PDF and on-screen behaviour remain unchanged.
     */
    private function buildReportData(Request $request): array
    {
        $validated = $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date'],
            'team_id' => ['nullable', 'integer', 'exists:teams,id'],
            'counsellor_id' => ['nullable', 'integer', 'exists:counsellors,id'],
        ]);

        $fromDate = isset($validated['from_date'])
            ? Carbon::parse($validated['from_date'])->toDateString()
            : now()->startOfMonth()->toDateString();

        $toDate = isset($validated['to_date'])
            ? Carbon::parse($validated['to_date'])->toDateString()
            : now()->toDateString();

        if (Carbon::parse($fromDate)->gt(Carbon::parse($toDate))) {
            throw ValidationException::withMessages([
                'from_date' => 'The From Date must be on or before the To Date.',
            ]);
        }

        $selectedTeamId = isset($validated['team_id']) ? (int) $validated['team_id'] : null;
        $selectedCounsellorId = isset($validated['counsellor_id']) ? (int) $validated['counsellor_id'] : null;

        $teams = DB::table('teams')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        $counsellorsQuery = DB::table('counsellors')
            ->where('is_active', true)
            ->orderBy('name');

        if ($selectedTeamId !== null) {
            $counsellorsQuery->where('team_id', $selectedTeamId);
        }

        $counsellors = $counsellorsQuery->get(['id', 'name', 'team_id']);

        $rows = DB::table('daily_application_counts as daily')
            ->join('counsellors as counsellor', 'counsellor.id', '=', 'daily.counsellor_id')
            ->join('teams as team', 'team.id', '=', 'daily.team_id')
            ->whereBetween('daily.application_date', [$fromDate, $toDate])
            ->when($selectedTeamId !== null, function ($query) use ($selectedTeamId) {
                $query->where('daily.team_id', $selectedTeamId);
            })
            ->when($selectedCounsellorId !== null, function ($query) use ($selectedCounsellorId) {
                $query->where('daily.counsellor_id', $selectedCounsellorId);
            })
            ->orderBy('daily.application_date')
            ->orderBy('team.name')
            ->orderBy('counsellor.name')
            ->get([
                'daily.application_date',
                'daily.team_id',
                'team.name as team_name',
                'daily.counsellor_id',
                'counsellor.name as counsellor_name',
                'daily.application_count',
            ]);

        $teamSummary = $rows->groupBy('team_id')->map(function ($items) {
            $first = $items->first();
            return [
                'team_id' => (int) $first->team_id,
                'team_name' => $first->team_name,
                'counsellors' => $items->pluck('counsellor_id')->unique()->count(),
                'entries' => $items->count(),
                'applications' => (int) $items->sum('application_count'),
            ];
        })->sortBy('team_name')->values();

        $counsellorSummary = $rows->groupBy('counsellor_id')->map(function ($items) {
            $first = $items->first();
            return [
                'counsellor_id' => (int) $first->counsellor_id,
                'counsellor_name' => $first->counsellor_name,
                'team_name' => $first->team_name,
                'entries' => $items->count(),
                'applications' => (int) $items->sum('application_count'),
            ];
        })->sortBy('counsellor_name')->values();

        return [
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'selectedTeamId' => $selectedTeamId,
            'selectedCounsellorId' => $selectedCounsellorId,
            'teams' => $teams,
            'counsellors' => $counsellors,
            'rows' => $rows,
            'teamSummary' => $teamSummary,
            'counsellorSummary' => $counsellorSummary,
            'totalApplications' => (int) $rows->sum('application_count'),
            'uniqueTeamCount' => $rows->pluck('team_id')->unique()->count(),
            'uniqueCounsellorCount' => $rows->pluck('counsellor_id')->unique()->count(),
            'entryCount' => $rows->count(),
        ];
    }
}
