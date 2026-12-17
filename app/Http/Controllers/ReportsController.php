<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Counsellor;
use App\Models\PerformanceRecord;
use App\Models\Team;
use App\Models\UploadBatch;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | FILTERS
        |--------------------------------------------------------------------------
        */

        $selectedAcademicYear = $request->input('academic_year');
        $selectedMonth = $request->input('month', 'overall');
        $selectedTeam = $request->input('team');
        $selectedCounsellor = $request->input('counsellor');
        $reportUser = $request->user();
        $accessibleTeamIds = $reportUser && !$reportUser->isSuperAdmin()
            ? collect($reportUser->accessibleTeamIds())->map(fn ($id) => (int) $id)->unique()->values()->all()
            : null;

        if ($selectedTeam !== null && $selectedTeam !== '' && $accessibleTeamIds !== null
            && !in_array((int) $selectedTeam, $accessibleTeamIds, true)) {
            abort(403, 'You do not have access to the selected team.');
        }


        /*
        |--------------------------------------------------------------------------
        | ACADEMIC YEARS
        |--------------------------------------------------------------------------
        */

        $academicYears = AcademicYear::query()
            ->orderByDesc('start_date')
            ->get();

        $academicYearRecord = null;

        if ($selectedAcademicYear) {
            $academicYearRecord = $academicYears->firstWhere(
                'id',
                $selectedAcademicYear
            );
        }


        /*
        |--------------------------------------------------------------------------
        | TEAMS
        |--------------------------------------------------------------------------
        */

        $teams = Team::query()
            ->where('is_active', true)
            ->when($accessibleTeamIds !== null, fn ($query) => $query->whereIn('id', $accessibleTeamIds))
            ->orderBy('name')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | COMPLETED MONTHLY UPLOADS ONLY
        |--------------------------------------------------------------------------
        |
        | Reports intentionally ignores daily and weekly uploads.
        |
        */

        $monthlyUploadsQuery = UploadBatch::query()
            ->where('status', 'completed')
            ->where('upload_frequency', 'monthly');

        if ($academicYearRecord) {
            $monthlyUploadsQuery
                ->whereDate(
                    'reporting_date',
                    '>=',
                    $academicYearRecord->start_date
                )
                ->whereDate(
                    'reporting_date',
                    '<=',
                    $academicYearRecord->end_date
                );
        }

        $monthlyUploads = $monthlyUploadsQuery
            ->orderByDesc('reporting_date')
            ->orderByDesc('uploaded_at')
            ->orderByDesc('id')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | AVAILABLE MONTHS
        |--------------------------------------------------------------------------
        */

        $availableMonths = $monthlyUploads
            ->pluck('reporting_date')
            ->filter()
            ->map(function ($date) {
                return Carbon::parse($date)->format('Y-m');
            })
            ->unique()
            ->sortDesc()
            ->values();


        /*
        |--------------------------------------------------------------------------
        | VALIDATE MONTH
        |--------------------------------------------------------------------------
        */

        if (
            $selectedMonth !== 'overall' &&
            !$availableMonths->contains($selectedMonth)
        ) {
            $selectedMonth = 'overall';
        }


        /*
        |--------------------------------------------------------------------------
        | LATEST UPLOAD PER MONTH
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        |
        | If a manager uploads July again, Reports must use the latest
        | July upload rather than counting both July uploads.
        |
        */

        $latestMonthlyUploads = $monthlyUploads
            ->groupBy(function ($upload) {
                return Carbon::parse(
                    $upload->reporting_date
                )->format('Y-m');
            })
            ->map(function ($uploads) {
                return $uploads
                    ->sortByDesc(function ($upload) {
                        return [
                            Carbon::parse(
                                $upload->reporting_date
                            )->timestamp,

                            optional(
                                $upload->uploaded_at
                            )->timestamp ?? 0,

                            $upload->id,
                        ];
                    })
                    ->first();
            })
            ->filter()
            ->values();


        /*
        |--------------------------------------------------------------------------
        | CURRENT MONTHLY UPLOAD
        |--------------------------------------------------------------------------
        */

        $currentUpload = null;

        if ($selectedMonth !== 'overall') {

            $currentUpload =
                $latestMonthlyUploads->first(
                    function ($upload) use ($selectedMonth) {

                        return Carbon::parse(
                            $upload->reporting_date
                        )->format('Y-m') === $selectedMonth;
                    }
                );
        }


        /*
        |--------------------------------------------------------------------------
        | CURRENT ORGANISATION ROSTER
        |--------------------------------------------------------------------------
        */

        $latestRosterUpload = $this->latestRosterUpload(
            $selectedAcademicYear
        );

        $currentRosterIds = collect();

        if ($latestRosterUpload) {

            $currentRosterIds =
                PerformanceRecord::query()
                    ->where(
                        'upload_batch_id',
                        $latestRosterUpload->id
                    )
                    ->whereHas(
                        'counsellor',
                        function ($query) {

                            $query
                                ->whereNotIn(
                                    'name',
                                    ['Total', 'Grand Total']
                                )
                                ->where(
                                    'is_active',
                                    true
                                );
                        }
                    )
                    ->pluck('counsellor_id')
                    ->unique()
                    ->values();
        }


        /*
        |--------------------------------------------------------------------------
        | COUNSELLOR FILTER
        |--------------------------------------------------------------------------
        */

        $counsellors = Counsellor::query()
            ->where('is_active', true)
            ->when($accessibleTeamIds !== null, fn ($query) => $query->whereIn('team_id', $accessibleTeamIds))
            ->whereNotIn(
                'name',
                ['Total', 'Grand Total']
            )
            ->whereIn(
                'id',
                $currentRosterIds->isEmpty()
                    ? [0]
                    : $currentRosterIds
            )
            ->when(
                $selectedTeam,
                function ($query) use ($selectedTeam) {

                    $query->where(
                        'team_id',
                        $selectedTeam
                    );
                }
            )
            ->orderBy('name')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | CURRENT RECORDS
        |--------------------------------------------------------------------------
        */

        $reportingUploadIds =
            $latestMonthlyUploads
                ->pluck('id')
                ->values();

        if ($selectedMonth !== 'overall') {

            $reportingUploadIds =
                $currentUpload
                    ? collect([$currentUpload->id])
                    : collect();
        }

        $currentRecordsQuery =
            $this->monthlyRecordsQuery(
                $selectedAcademicYear,
                $selectedTeam,
                $selectedCounsellor,
                $currentRosterIds,
                $reportingUploadIds,
                $accessibleTeamIds
            );

        /*
|--------------------------------------------------------------------------
| ORGANISATION RECORDS
|--------------------------------------------------------------------------
|
| Organisation applications belong to the organisation, not the
| individual counsellor.
|
| Therefore historical monthly totals must NOT be restricted
| by the current/latest employee roster.
|
*/

        $organisationRecordsQuery =
            $this->monthlyRecordsQuery(
                $selectedAcademicYear,
                $selectedTeam,
                $selectedCounsellor,
                collect(), // no current-roster restriction
                $reportingUploadIds,
                $accessibleTeamIds
            );

        $organisationRecords =
            $organisationRecordsQuery
                ->with([
                    'counsellor',
                    'team',
                ])
                ->get();

        /*
|--------------------------------------------------------------------------
| CURRENT EMPLOYEE RECORDS
|--------------------------------------------------------------------------
|
| These records are restricted to the current/latest roster.
| They are used for counsellor-level analytics.
|
*/

$currentRecords =
    $currentRecordsQuery
        ->with([
            'counsellor',
            'team',
        ])
        ->get();


        /*
        |--------------------------------------------------------------------------
        | SUMMARY
        |--------------------------------------------------------------------------
        |
        | Organisation totals include every valid counsellor record for the
        | selected period, including employees who later left.
        | Counsellor-level analytics continue to use the current roster.
        |
        */

        $currentSummary = $this->buildSummary(
            $organisationRecords,
            $currentRecords
        );


        /*
        |--------------------------------------------------------------------------
        | PREVIOUS MONTH
        |--------------------------------------------------------------------------
        */

        $previousMonth = null;
        $previousRecords = collect();

        if ($selectedMonth !== 'overall') {

            $previousMonth =
                $this->previousAvailableMonth(
                    $availableMonths,
                    $selectedMonth
                );

            if ($previousMonth) {

                $previousUpload =
                    $latestMonthlyUploads->first(
                        function ($upload) use ($previousMonth) {

                            return Carbon::parse(
                                $upload->reporting_date
                            )->format('Y-m') === $previousMonth;
                        }
                    );

                if ($previousUpload) {

                    $previousQuery =
                        $this->monthlyRecordsQuery(
                            $selectedAcademicYear,
                            $selectedTeam,
                            $selectedCounsellor,
                            $currentRosterIds,
                            collect([
                                $previousUpload->id,
                            ]),
                            $accessibleTeamIds
                        );

                    $previousRecords =
                        $previousQuery
                            ->with([
                                'counsellor',
                                'team',
                            ])
                            ->get();
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | WHAT CHANGED
        |--------------------------------------------------------------------------
        */

        $movement =
            $this->buildMovement(
                $currentRecords,
                $previousRecords
            );


        /*
        |--------------------------------------------------------------------------
        | PERFORMANCE LEAGUE
        |--------------------------------------------------------------------------
        */

        $performanceLeague =
            $this->buildLeague(
                $currentRecords
            );


        /*
        |--------------------------------------------------------------------------
        | ACADEMIC YEAR HEATMAP
        |--------------------------------------------------------------------------
        */

        $heatmap =
            $this->buildHeatmap(
                $selectedAcademicYear,
                $selectedTeam,
                $selectedCounsellor,
                $accessibleTeamIds
            );


        /*
        |--------------------------------------------------------------------------
        | ACADEMIC YEAR SUMMARY
        |--------------------------------------------------------------------------
        */

        $academicYearSummary =
            $this->buildAcademicYearSummary(
                $selectedAcademicYear,
                $selectedTeam,
                $selectedCounsellor,
                $accessibleTeamIds
            );


        /*
        |--------------------------------------------------------------------------
        | MONTHLY RESULT
        |--------------------------------------------------------------------------
        |
        | A completed monthly upload is already an actual monthly result.
        | We do NOT pretend it is a future projection.
        |
        */

        $projection =
            $this->buildMonthlyProjection(
                $currentSummary,
                $selectedMonth
            );


        /*
        |--------------------------------------------------------------------------
        | LABELS
        |--------------------------------------------------------------------------
        */

        if ($selectedMonth === 'overall') {

            $periodLabel =
                'All Available Months';

        } elseif ($selectedMonth) {

            $periodLabel =
                Carbon::createFromFormat(
                    'Y-m',
                    $selectedMonth
                )->format('F Y');

        } else {

            $periodLabel =
                'No data available';
        }


        $previousPeriodLabel =
            $previousMonth
                ? Carbon::createFromFormat(
                    'Y-m',
                    $previousMonth
                )->format('F Y')
                : null;


        /*
        |--------------------------------------------------------------------------
        | VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'reports',
            compact(
                'academicYears',
                'teams',
                'counsellors',

                'selectedAcademicYear',
                'selectedTeam',
                'selectedCounsellor',
                'selectedMonth',

                'academicYearRecord',
                'availableMonths',

                'currentSummary',
                'academicYearSummary',

                'movement',
                'performanceLeague',
                'heatmap',
                'projection',

                'periodLabel',
                'previousPeriodLabel',

                'currentUpload',
                'latestRosterUpload'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PDF EXPORT
    |--------------------------------------------------------------------------
    */

    public function exportPdf(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Use the same report engine as the web page.
        |--------------------------------------------------------------------------
        */

        $data = $this->buildReportData($request);

        $pdf = Pdf::loadView(
            'reports-pdf',
            $data
        );

        $pdf
            ->setPaper('a4', 'landscape');

        $filename =
            'CC-Performance-Report-' .
            str_replace(
                ' ',
                '-',
                $data['periodLabel']
            ) .
            '.pdf';

        return $pdf->download(
            $filename
        );
    }


    /*
    |--------------------------------------------------------------------------
    | BUILD REPORT DATA
    |--------------------------------------------------------------------------
    |
    | The PDF and web report should use the same calculations.
    |
    */

    private function buildReportData(
        Request $request
    ): array {

        $selectedAcademicYear =
            $request->input('academic_year');

        $selectedMonth =
            $request->input(
                'month',
                'overall'
            );

        $selectedTeam =
            $request->input('team');

        $selectedCounsellor =
            $request->input('counsellor');

        $reportUser = $request->user();
        $accessibleTeamIds = $reportUser && !$reportUser->isSuperAdmin()
            ? collect($reportUser->accessibleTeamIds())->map(fn ($id) => (int) $id)->unique()->values()->all()
            : null;

        if ($selectedTeam !== null && $selectedTeam !== '' && $accessibleTeamIds !== null
            && !in_array((int) $selectedTeam, $accessibleTeamIds, true)) {
            abort(403, 'You do not have access to the selected team.');
        }


        $academicYears =
            AcademicYear::query()
                ->orderByDesc('start_date')
                ->get();

        $academicYearRecord =
            $selectedAcademicYear
                ? $academicYears->firstWhere(
                    'id',
                    $selectedAcademicYear
                )
                : null;


        $teams =
            Team::query()
                ->where('is_active', true)
                ->when($accessibleTeamIds !== null, fn ($query) => $query->whereIn('id', $accessibleTeamIds))
                ->orderBy('name')
                ->get();


        $monthlyUploadsQuery =
            UploadBatch::query()
                ->where(
                    'status',
                    'completed'
                )
                ->where(
                    'upload_frequency',
                    'monthly'
                );

        if ($academicYearRecord) {

            $monthlyUploadsQuery
                ->whereDate(
                    'reporting_date',
                    '>=',
                    $academicYearRecord->start_date
                )
                ->whereDate(
                    'reporting_date',
                    '<=',
                    $academicYearRecord->end_date
                );
        }


        $monthlyUploads =
            $monthlyUploadsQuery
                ->orderByDesc('reporting_date')
                ->orderByDesc('uploaded_at')
                ->orderByDesc('id')
                ->get();


        $availableMonths =
            $monthlyUploads
                ->pluck('reporting_date')
                ->filter()
                ->map(function ($date) {

                    return Carbon::parse(
                        $date
                    )->format('Y-m');
                })
                ->unique()
                ->sortDesc()
                ->values();


        if (
            $selectedMonth !== 'overall' &&
            !$availableMonths->contains(
                $selectedMonth
            )
        ) {
            $selectedMonth = 'overall';
        }


        $latestMonthlyUploads =
            $monthlyUploads
                ->groupBy(function ($upload) {

                    return Carbon::parse(
                        $upload->reporting_date
                    )->format('Y-m');
                })
                ->map(function ($uploads) {

                    return $uploads
                        ->sortByDesc(function ($upload) {

                            return [
                                Carbon::parse(
                                    $upload->reporting_date
                                )->timestamp,

                                optional(
                                    $upload->uploaded_at
                                )->timestamp ?? 0,

                                $upload->id,
                            ];
                        })
                        ->first();
                })
                ->filter()
                ->values();


        $currentUpload = null;

        if ($selectedMonth !== 'overall') {

            $currentUpload =
                $latestMonthlyUploads->first(
                    function ($upload) use (
                        $selectedMonth
                    ) {

                        return Carbon::parse(
                            $upload->reporting_date
                        )->format('Y-m') ===
                            $selectedMonth;
                    }
                );
        }


        $latestRosterUpload =
            $this->latestRosterUpload(
                $selectedAcademicYear
            );


        $currentRosterIds =
            collect();

        if ($latestRosterUpload) {

            $currentRosterIds =
                PerformanceRecord::query()
                    ->where(
                        'upload_batch_id',
                        $latestRosterUpload->id
                    )
                    ->whereHas(
                        'counsellor',
                        function ($query) {

                            $query
                                ->whereNotIn(
                                    'name',
                                    [
                                        'Total',
                                        'Grand Total',
                                    ]
                                )
                                ->where(
                                    'is_active',
                                    true
                                );
                        }
                    )
                    ->pluck(
                        'counsellor_id'
                    )
                    ->unique()
                    ->values();
        }


        $counsellors =
            Counsellor::query()
                ->where('is_active', true)
                ->when($accessibleTeamIds !== null, fn ($query) => $query->whereIn('team_id', $accessibleTeamIds))
                ->whereNotIn(
                    'name',
                    [
                        'Total',
                        'Grand Total',
                    ]
                )
                ->whereIn(
                    'id',
                    $currentRosterIds->isEmpty()
                        ? [0]
                        : $currentRosterIds
                )
                ->when(
                    $selectedTeam,
                    function ($query) use (
                        $selectedTeam
                    ) {

                        $query->where(
                            'team_id',
                            $selectedTeam
                        );
                    }
                )
                ->orderBy('name')
                ->get();


        $reportingUploadIds =
            $latestMonthlyUploads
                ->pluck('id')
                ->values();

        if ($selectedMonth !== 'overall') {

            $reportingUploadIds =
                $currentUpload
                    ? collect([
                        $currentUpload->id,
                    ])
                    : collect();
        }


        $currentRecords =
            $this->monthlyRecordsQuery(
                $selectedAcademicYear,
                $selectedTeam,
                $selectedCounsellor,
                $currentRosterIds,
                $reportingUploadIds,
                $accessibleTeamIds
            )
                ->with([
                    'counsellor',
                    'team',
                ])
                ->get();



/*
|--------------------------------------------------------------------------
| ORGANISATION RECORDS
|--------------------------------------------------------------------------
|
| Applications belong to the organisation, not to the current
| employee roster.
|
| Therefore the selected month's organisation totals must include
| every valid counsellor who contributed during that month,
| including people who have subsequently left.
|
*/

$organisationRecordsQuery =
    $this->monthlyRecordsQuery(
        $selectedAcademicYear,
        $selectedTeam,
        $selectedCounsellor,
        collect(),
        $reportingUploadIds,
        $accessibleTeamIds
    );

if ($selectedMonth !== 'overall') {

    $organisationRecordsQuery->whereRaw(
        "DATE_FORMAT(reporting_date, '%Y-%m') = ?",
        [$selectedMonth]
    );
}

$organisationRecords =
    $organisationRecordsQuery
        ->with([
            'counsellor',
            'team',
        ])
        ->get();


/*
|--------------------------------------------------------------------------
| SUMMARY
|--------------------------------------------------------------------------
*/

        $currentSummary =
            $this->buildSummary(
                $organisationRecords,
                $currentRecords
            );


        $previousMonth = null;
        $previousRecords = collect();

        if ($selectedMonth !== 'overall') {

            $previousMonth =
                $this->previousAvailableMonth(
                    $availableMonths,
                    $selectedMonth
                );

            if ($previousMonth) {

                $previousUpload =
                    $latestMonthlyUploads->first(
                        function ($upload) use (
                            $previousMonth
                        ) {

                            return Carbon::parse(
                                $upload->reporting_date
                            )->format('Y-m') ===
                                $previousMonth;
                        }
                    );

                if ($previousUpload) {

                    $previousRecords =
                        $this->monthlyRecordsQuery(
                            $selectedAcademicYear,
                            $selectedTeam,
                            $selectedCounsellor,
                            $currentRosterIds,
                            collect([
                                $previousUpload->id,
                            ]),
                            $accessibleTeamIds
                        )
                            ->with([
                                'counsellor',
                                'team',
                            ])
                            ->get();
                }
            }
        }


        $movement =
            $this->buildMovement(
                $currentRecords,
                $previousRecords
            );


        $performanceLeague =
            $this->buildLeague(
                $currentRecords
            );


        $heatmap =
            $this->buildHeatmap(
                $selectedAcademicYear,
                $selectedTeam,
                $selectedCounsellor,
                $accessibleTeamIds
            );


        $academicYearSummary =
            $this->buildAcademicYearSummary(
                $selectedAcademicYear,
                $selectedTeam,
                $selectedCounsellor,
                $accessibleTeamIds
            );


        $projection =
            $this->buildMonthlyProjection(
                $currentSummary,
                $selectedMonth
            );


        if ($selectedMonth === 'overall') {

            $periodLabel =
                'All Available Months';

        } elseif ($selectedMonth) {

            $periodLabel =
                Carbon::createFromFormat(
                    'Y-m',
                    $selectedMonth
                )->format('F Y');

        } else {

            $periodLabel =
                'No data available';
        }


        $previousPeriodLabel =
            $previousMonth
                ? Carbon::createFromFormat(
                    'Y-m',
                    $previousMonth
                )->format('F Y')
                : null;


        return [
            'academicYears' =>
                $academicYears,

            'teams' =>
                $teams,

            'counsellors' =>
                $counsellors,

            'selectedAcademicYear' =>
                $selectedAcademicYear,

            'selectedTeam' =>
                $selectedTeam,

            'selectedCounsellor' =>
                $selectedCounsellor,

            'selectedMonth' =>
                $selectedMonth,

            'academicYearRecord' =>
                $academicYearRecord,

            'currentSummary' =>
                $currentSummary,

            'academicYearSummary' =>
                $academicYearSummary,

            'movement' =>
                $movement,

            'performanceLeague' =>
                $performanceLeague,

            'heatmap' =>
                $heatmap,

            'projection' =>
                $projection,

            'periodLabel' =>
                $periodLabel,

            'previousPeriodLabel' =>
                $previousPeriodLabel,

            'currentUpload' =>
                $currentUpload,

            'latestRosterUpload' =>
                $latestRosterUpload,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | LATEST ROSTER UPLOAD
    |--------------------------------------------------------------------------
    */

    private function latestRosterUpload(
        $academicYear
    ) {

        $query =
            UploadBatch::query()
                ->where(
                    'status',
                    'completed'
                )
                ->where(
                    'upload_frequency',
                    'monthly'
                );

        if ($academicYear) {

            $year =
                AcademicYear::find(
                    $academicYear
                );

            if ($year) {

                $query
                    ->whereDate(
                        'reporting_date',
                        '>=',
                        $year->start_date
                    )
                    ->whereDate(
                        'reporting_date',
                        '<=',
                        $year->end_date
                    );
            }
        }

        return $query
            ->orderByDesc(
                'reporting_date'
            )
            ->orderByDesc(
                'uploaded_at'
            )
            ->orderByDesc('id')
            ->first();
    }


    /*
    |--------------------------------------------------------------------------
    | MONTHLY RECORD QUERY
    |--------------------------------------------------------------------------
    */

    private function monthlyRecordsQuery(
        $academicYear,
        $team,
        $counsellor,
        Collection $rosterIds,
        Collection $uploadIds,
        ?array $accessibleTeamIds = null
    ) {

        return PerformanceRecord::query()
            ->whereIn(
                'upload_batch_id',
                $uploadIds
            )
            ->when($accessibleTeamIds !== null, fn ($query) => $query->whereIn('team_id', $accessibleTeamIds))
            ->whereHas(
                'counsellor',
                function ($query) {

                    $query->whereNotIn(
                        'name',
                        [
                            'Total',
                            'Grand Total',
                        ]
                    );
                }
            )
            ->when(
                $academicYear,
                function ($query) use (
                    $academicYear
                ) {

                    $query->where(
                        'academic_year_id',
                        $academicYear
                    );
                }
            )
            ->when(
                $team,
                function ($query) use (
                    $team
                ) {

                    $query->where(
                        'team_id',
                        $team
                    );
                }
            )
            ->when(
                $counsellor,
                function ($query) use (
                    $counsellor
                ) {

                    $query->where(
                        'counsellor_id',
                        $counsellor
                    );
                }
            )
            ->when(
                $rosterIds->isNotEmpty(),
                function ($query) use (
                    $rosterIds
                ) {

                    $query->whereIn(
                        'counsellor_id',
                        $rosterIds
                    );
                }
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SUMMARY
    |--------------------------------------------------------------------------
    */

    private function buildSummary(
        Collection $organisationRecords,
        Collection $currentRecords
    ): array {

        $target =
            (float) $organisationRecords->sum(
                'target'
            );

        $achieved =
            (float) $organisationRecords->sum(
                'achieved'
            );

        $gap =
            max(
                $target - $achieved,
                0
            );

        $percentage =
            $target > 0
                ? ($achieved / $target) * 100
                : 0;


        $counsellorGroups =
            $currentRecords->groupBy(
                'counsellor_id'
            );


        $top = 0;
        $improvement = 0;
        $risk = 0;


        foreach (
            $counsellorGroups
            as $group
        ) {

            $personTarget =
                (float) $group->sum(
                    'target'
                );

            $personAchieved =
                (float) $group->sum(
                    'achieved'
                );

            $personPercentage =
                $personTarget > 0
                    ? ($personAchieved / $personTarget) * 100
                    : 0;


            if ($personPercentage >= 90) {

                $top++;

            } elseif (
                $personPercentage >= 60
            ) {

                $improvement++;

            } else {

                $risk++;
            }
        }


        return [

            'target' =>
                $target,

            'achieved' =>
                $achieved,

            'gap' =>
                $gap,

            'percentage' =>
                $percentage,

            'counsellors' =>
                $counsellorGroups->count(),

            'top' =>
                $top,

            'improvement' =>
                $improvement,

            'risk' =>
                $risk,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | PREVIOUS MONTH
    |--------------------------------------------------------------------------
    */

    private function previousAvailableMonth(
        Collection $months,
        string $currentMonth
    ) {

        $sorted =
            $months
                ->sortDesc()
                ->values();

        $index =
            $sorted->search(
                $currentMonth
            );

        if ($index === false) {
            return null;
        }

        return $sorted->get(
            $index + 1
        );
    }


    /*
    |--------------------------------------------------------------------------
    | COUNSELLOR PERFORMANCE
    |--------------------------------------------------------------------------
    */

    private function counsellorPerformance(
        Collection $records
    ): Collection {

        return $records
            ->groupBy(
                'counsellor_id'
            )
            ->map(
                function ($group) {

                    $target =
                        (float) $group->sum(
                            'target'
                        );

                    $achieved =
                        (float) $group->sum(
                            'achieved'
                        );

                    $percentage =
                        $target > 0
                            ? ($achieved / $target) * 100
                            : 0;

                    $first =
                        $group->first();


                    return [

                        'id' =>
                            $first->counsellor_id,

                        'name' =>
                            $first->counsellor?->name
                            ?? 'Unknown',

                        'team' =>
                            $first->team?->name
                            ?? 'Unknown',

                        'target' =>
                            $target,

                        'achieved' =>
                            $achieved,

                        'percentage' =>
                            $percentage,
                    ];
                }
            );
    }


    /*
    |--------------------------------------------------------------------------
    | WHAT CHANGED
    |--------------------------------------------------------------------------
    */

    private function buildMovement(
        Collection $currentRecords,
        Collection $previousRecords
    ): array {

        $current =
            $this->counsellorPerformance(
                $currentRecords
            );

        $previous =
            $this->counsellorPerformance(
                $previousRecords
            );


        $rows =
            collect();


        foreach (
            $current
            as $currentRow
        ) {

            /*
            |--------------------------------------------------------------------------
            | IMPORTANT:
            |
            | No previous record means we cannot calculate movement.
            |
            | Therefore the counsellor is NOT included in improvements
            | or declines.
            |--------------------------------------------------------------------------
            */

            $previousRow =
                $previous->get(
                    $currentRow['id']
                );

            if (!$previousRow) {
                continue;
            }


            $currentPercentage =
                $currentRow['percentage'];

            $previousPercentage =
                $previousRow['percentage'];


            $movement =
                $currentPercentage -
                $previousPercentage;


            if ($movement >= 10) {

                $classification =
                    'major-up';

                $label =
                    'Major improvement';

            } elseif ($movement > 2) {

                $classification =
                    'up';

                $label =
                    'Improving';

            } elseif ($movement >= -2) {

                $classification =
                    'stable';

                $label =
                    'Stable';

            } elseif ($movement > -10) {

                $classification =
                    'down';

                $label =
                    'Declining';

            } else {

                $classification =
                    'major-down';

                $label =
                    'Critical decline';
            }


            $rows->push([

                'id' =>
                    $currentRow['id'],

                'name' =>
                    $currentRow['name'],

                'team' =>
                    $currentRow['team'],

                'current' =>
                    $currentPercentage,

                'previous' =>
                    $previousPercentage,

                'movement' =>
                    $movement,

                'classification' =>
                    $classification,

                'label' =>
                    $label,
            ]);
        }


        return [

            'all' =>
                $rows,

            /*
            |--------------------------------------------------------------------------
            | ONLY POSITIVE MOVEMENTS
            |--------------------------------------------------------------------------
            */

            'improvements' =>
                $rows
                    ->filter(
                        function ($row) {
                            return $row['movement'] > 0;
                        }
                    )
                    ->sortByDesc(
                        'movement'
                    )
                    ->take(5)
                    ->values(),

            /*
            |--------------------------------------------------------------------------
            | ONLY NEGATIVE MOVEMENTS
            |--------------------------------------------------------------------------
            */

            'declines' =>
                $rows
                    ->filter(
                        function ($row) {
                            return $row['movement'] < 0;
                        }
                    )
                    ->sortBy(
                        'movement'
                    )
                    ->take(5)
                    ->values(),
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | PERFORMANCE LEAGUE
    |--------------------------------------------------------------------------
    */

    private function buildLeague(
        Collection $records
    ): Collection {

        return $this->counsellorPerformance(
            $records
        )
            ->sortByDesc(
                'percentage'
            )
            ->values()
            ->map(
                function (
                    $row,
                    $index
                ) {

                    if (
                        $row['percentage'] >= 90
                    ) {

                        $status =
                            'top';

                        $statusText =
                            'Top Performer';

                    } elseif (
                        $row['percentage'] >= 60
                    ) {

                        $status =
                            'improvement';

                        $statusText =
                            'Needs Improvement';

                    } else {

                        $status =
                            'risk';

                        $statusText =
                            'At Risk';
                    }


                    $row['rank'] =
                        $index + 1;

                    $row['status'] =
                        $status;

                    $row['status_text'] =
                        $statusText;


                    return $row;
                }
            );
    }


    /*
    |--------------------------------------------------------------------------
    | MONTHLY RESULT
    |--------------------------------------------------------------------------
    */

    private function buildMonthlyProjection(
        array $summary,
        string $selectedMonth
    ): array {

        /*
        |--------------------------------------------------------------------------
        | Overall = multiple completed months.
        |
        | There is no single "projected month".
        |--------------------------------------------------------------------------
        */

        if (
            !$selectedMonth ||
            $selectedMonth === 'overall'
        ) {

            return [

                'available' =>
                    false,

                'actual' =>
                    $summary['percentage'],

                'projected' =>
                    null,

                'daily_pace' =>
                    0,

                'projected_achieved' =>
                    null,

                'target' =>
                    $summary['target'],

                'status' =>
                    'neutral',

                'status_text' =>
                    'Monthly data only',
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | A completed monthly upload is the actual monthly result.
        |
        | It should NOT be falsely labelled as a future projection.
        |--------------------------------------------------------------------------
        */

        $percentage =
            $summary['percentage'];


        if ($percentage >= 90) {

            $status =
                'good';

            $statusText =
                'On track';

        } elseif (
            $percentage >= 60
        ) {

            $status =
                'amber';

            $statusText =
                'Needs attention';

        } else {

            $status =
                'risk';

            $statusText =
                'Below target';
        }


        return [

            'available' =>
                false,

            'actual' =>
                $percentage,

            'projected' =>
                null,

            'daily_pace' =>
                0,

            'projected_achieved' =>
                null,

            'target' =>
                $summary['target'],

            'status' =>
                $status,

            'status_text' =>
                $statusText,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | ACADEMIC YEAR SUMMARY
    |--------------------------------------------------------------------------
    */

    private function buildAcademicYearSummary(
        $academicYear,
        $team,
        $counsellor,
        ?array $accessibleTeamIds = null
    ): array {

        if (!$academicYear) {

            return [

                'target' =>
                    0,

                'achieved' =>
                    0,

                'gap' =>
                    0,

                'percentage' =>
                    0,
            ];
        }


        $records =
            $this->historicalMonthlyQuery(
                $academicYear,
                $team,
                $counsellor,
                $accessibleTeamIds
            )->get();


        $target =
            (float) $records->sum(
                'target'
            );

        $achieved =
            (float) $records->sum(
                'achieved'
            );


        return [

            'target' =>
                $target,

            'achieved' =>
                $achieved,

            'gap' =>
                max(
                    $target - $achieved,
                    0
                ),

            'percentage' =>
                $target > 0
                    ? ($achieved / $target) * 100
                    : 0,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | HISTORICAL MONTHLY QUERY
    |--------------------------------------------------------------------------
    */

    private function historicalMonthlyQuery(
        $academicYear,
        $team,
        $counsellor,
        ?array $accessibleTeamIds = null
    ) {

        $year =
            AcademicYear::find(
                $academicYear
            );


        if (!$year) {

            return PerformanceRecord::query()
                ->whereRaw(
                    '1 = 0'
                );
        }


        $monthlyUploads =
            UploadBatch::query()
                ->where(
                    'status',
                    'completed'
                )
                ->where(
                    'upload_frequency',
                    'monthly'
                )
                ->whereDate(
                    'reporting_date',
                    '>=',
                    $year->start_date
                )
                ->whereDate(
                    'reporting_date',
                    '<=',
                    $year->end_date
                )
                ->orderByDesc(
                    'reporting_date'
                )
                ->orderByDesc(
                    'uploaded_at'
                )
                ->orderByDesc('id')
                ->get();


        /*
        |--------------------------------------------------------------------------
        | Latest upload for each month only.
        |--------------------------------------------------------------------------
        */

        $monthlyUploadIds =
            $monthlyUploads
                ->groupBy(
                    function ($upload) {

                        return Carbon::parse(
                            $upload->reporting_date
                        )->format('Y-m');
                    }
                )
                ->map(
                    function ($uploads) {

                        return $uploads
                            ->sortByDesc(
                                function ($upload) {

                                    return [
                                        Carbon::parse(
                                            $upload->reporting_date
                                        )->timestamp,

                                        optional(
                                            $upload->uploaded_at
                                        )->timestamp ?? 0,

                                        $upload->id,
                                    ];
                                }
                            )
                            ->first();
                    }
                )
                ->filter()
                ->pluck('id')
                ->values();


        return PerformanceRecord::query()
            ->whereIn(
                'upload_batch_id',
                $monthlyUploadIds
            )
            ->where(
                'academic_year_id',
                $academicYear
            )
            ->when($accessibleTeamIds !== null, fn ($query) => $query->whereIn('team_id', $accessibleTeamIds))
            ->whereHas(
                'counsellor',
                function ($query) {

                    $query->whereNotIn(
                        'name',
                        [
                            'Total',
                            'Grand Total',
                        ]
                    );
                }
            )
            ->when(
                $team,
                function ($query) use ($team) {

                    $query->where(
                        'team_id',
                        $team
                    );
                }
            )
            ->when(
                $counsellor,
                function ($query) use ($counsellor) {

                    $query->where(
                        'counsellor_id',
                        $counsellor
                    );
                }
            );
    }


    /*
    |--------------------------------------------------------------------------
    | HEATMAP
    |--------------------------------------------------------------------------
    */

    private function buildHeatmap(
        $academicYear,
        $team,
        $counsellor,
        ?array $accessibleTeamIds = null
    ): array {

        if (!$academicYear) {

            return [

                'months' =>
                    collect(),

                'rows' =>
                    collect(),
            ];
        }


        $year =
            AcademicYear::find(
                $academicYear
            );


        if (!$year) {

            return [

                'months' =>
                    collect(),

                'rows' =>
                    collect(),
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | OCTOBER → SEPTEMBER
        |--------------------------------------------------------------------------
        */

        $months =
            collect();

        $cursor =
            Carbon::parse(
                $year->start_date
            )->startOfMonth();

        $end =
            Carbon::parse(
                $year->end_date
            )->startOfMonth();


        while (
            $cursor->lte($end)
        ) {

            $months->push([

                'key' =>
                    $cursor->format('Y-m'),

                'label' =>
                    $cursor->format('M'),

                'full_label' =>
                    $cursor->format('F Y'),
            ]);

            $cursor->addMonth();
        }


        /*
        |--------------------------------------------------------------------------
        | HISTORICAL DATA
        |--------------------------------------------------------------------------
        */

        $records =
            $this->historicalMonthlyQuery(
                $academicYear,
                $team,
                $counsellor,
                $accessibleTeamIds
            )
                ->with([
                    'counsellor',
                    'team',
                ])
                ->get();


        $grouped =
            $records->groupBy(
                function ($record) {

                    return
                        $record->counsellor_id .
                        '|' .
                        Carbon::parse(
                            $record->reporting_date
                        )->format('Y-m');
                }
            );


        /*
        |--------------------------------------------------------------------------
        | COUNSELLORS
        |--------------------------------------------------------------------------
        */

        $counsellors =
            $records
                ->groupBy(
                    'counsellor_id'
                )
                ->map(
                    function ($group) {

                        $first =
                            $group->first();

                        return [

                            'id' =>
                                $first->counsellor_id,

                            'name' =>
                                $first
                                    ->counsellor
                                    ?->name
                                ?? 'Unknown',

                            'team' =>
                                $first
                                    ->team
                                    ?->name
                                ?? 'Unknown',
                        ];
                    }
                )
                ->sortBy('name')
                ->values();


        /*
        |--------------------------------------------------------------------------
        | ROWS
        |--------------------------------------------------------------------------
        */

        $rows =
            $counsellors->map(
                function (
                    $counsellor
                ) use (
                    $months,
                    $grouped
                ) {

                    $cells = [];


                    foreach (
                        $months
                        as $month
                    ) {

                        $key =
                            $counsellor['id'] .
                            '|' .
                            $month['key'];


                        $group =
                            $grouped->get(
                                $key
                            );


                        if (!$group) {

                            $cells[
                                $month['key']
                            ] = null;

                            continue;
                        }


                        $target =
                            (float) $group
                                ->sum(
                                    'target'
                                );

                        $achieved =
                            (float) $group
                                ->sum(
                                    'achieved'
                                );


                        $percentage =
                            $target > 0
                                ? ($achieved / $target) * 100
                                : 0;


                        $cells[
                            $month['key']
                        ] = [

                            'percentage' =>
                                $percentage,

                            'achieved' =>
                                $achieved,

                            'target' =>
                                $target,
                        ];
                    }


                    return [

                        'name' =>
                            $counsellor['name'],

                        'team' =>
                            $counsellor['team'],

                        'cells' =>
                            $cells,
                    ];
                }
            );


        return [

            'months' =>
                $months,

            'rows' =>
                $rows,
        ];
    }
}