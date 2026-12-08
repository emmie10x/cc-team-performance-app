<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exports\AdminTLApplicationReportExport;
use App\Models\AcademicYear;
use App\Models\Counsellor;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdminTLReportController extends Controller
{
    /**
     * Export the current Admin/TL dashboard selection as an Excel workbook.
     *
     * The workbook uses daily_application_counts for actual applications and
     * performance_targets for official monthly targets. Access is restricted
     * to the authenticated user's accessible teams/counsellors.
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        $user = $request->user();

        $accessibleTeamIds = collect(
            $user?->accessibleTeamIds() ?? []
        )
            ->map(static fn ($id): int => (int) $id)
            ->filter(static fn (int $id): bool => $id > 0)
            ->values()
            ->all();

        if ($accessibleTeamIds === []) {
            abort(403, 'No CC teams are assigned to your account.');
        }

        $academicYears = AcademicYear::query()
            ->orderByDesc('start_date')
            ->get();

        $selectedAcademicYearId = $request->input('academic_year');
        $academicYear = $selectedAcademicYearId
            ? $academicYears->firstWhere('id', (int) $selectedAcademicYearId)
            : $academicYears->first();

        if (!$academicYear) {
            abort(422, 'Academic year is not available.');
        }

        $selectedMonth = (string) $request->input('month', 'overall');
        $selectedTeamId = $request->filled('team')
            ? (int) $request->input('team')
            : null;
        $selectedCounsellorId = $request->filled('counsellor')
            ? (int) $request->input('counsellor')
            : null;

        if (
            $selectedTeamId !== null
            && !in_array($selectedTeamId, $accessibleTeamIds, true)
        ) {
            abort(403, 'You do not have access to this team.');
        }

        if ($selectedCounsellorId !== null) {
            $counsellorQuery = Counsellor::query()
                ->where('id', $selectedCounsellorId)
                ->where('is_active', true)
                ->whereIn('team_id', $accessibleTeamIds);

            if ($selectedTeamId !== null) {
                $counsellorQuery->where('team_id', $selectedTeamId);
            }

            if (!$counsellorQuery->exists()) {
                abort(403, 'You do not have access to this counsellor.');
            }
        }

        $yearStart = Carbon::parse($academicYear->start_date)->startOfDay();
        $yearEnd = Carbon::parse($academicYear->end_date)->endOfDay();
        $todayEnd = now()->endOfDay();
        $allowedEnd = $yearEnd->lte($todayEnd)
            ? $yearEnd->copy()
            : $todayEnd->copy();

        if ($selectedMonth === 'custom') {
            $from = $request->input('from_date');
            $to = $request->input('to_date');

            try {
                $periodStart = Carbon::createFromFormat('Y-m-d', (string) $from)->startOfDay();
                $periodEnd = Carbon::createFromFormat('Y-m-d', (string) $to)->endOfDay();
            } catch (\Throwable $e) {
                abort(422, 'A valid From Date and To Date are required for a custom report.');
            }

            if ($periodStart->lt($yearStart)) {
                $periodStart = $yearStart->copy();
            }

            if ($periodEnd->gt($allowedEnd)) {
                $periodEnd = $allowedEnd->copy();
            }

            if ($periodStart->gt($periodEnd)) {
                abort(422, 'The custom report date range is invalid.');
            }

            $periodLabel = $periodStart->format('d-M-Y') . '_to_' . $periodEnd->format('d-M-Y');
        } elseif ($selectedMonth === 'overall' || $selectedMonth === '') {
            $periodStart = $yearStart->copy();
            $periodEnd = $allowedEnd->copy();
            $periodLabel = 'Academic-Year';
        } else {
            try {
                $selectedMonthDate = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
            } catch (\Throwable $e) {
                abort(422, 'Invalid report month.');
            }

            $periodStart = $selectedMonthDate->copy()->startOfMonth();
            $periodEnd = $selectedMonthDate->copy()->endOfMonth();

            if ($periodEnd->lt($yearStart) || $periodStart->gt($allowedEnd)) {
                abort(422, 'The selected month is outside the allowed academic-year reporting period.');
            }

            if ($periodStart->lt($yearStart)) {
                $periodStart = $yearStart->copy();
            }

            if ($periodEnd->gt($allowedEnd)) {
                $periodEnd = $allowedEnd->copy();
            }

            $periodLabel = $selectedMonthDate->format('F-Y');
        }

        $filename = 'CC-TL-Performance-Report-' . $periodLabel . '.xlsx';

        return Excel::download(
            new AdminTLApplicationReportExport(
                $accessibleTeamIds,
                $periodStart,
                $periodEnd,
                $selectedTeamId,
                $selectedCounsellorId,
            ),
            $filename
        );
    }
}
