<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Counsellor;
use App\Models\PerformanceTarget;
use App\Models\PerformanceTargetRevision;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TargetManagementController extends Controller
{
    public function index(Request $request): View
    {
        $academicYears = AcademicYear::query()
            ->orderByDesc('start_date')
            ->get();

        $selectedAcademicYearId = $request->input('academic_year');

        if (!$selectedAcademicYearId) {
            $selectedAcademicYearId = $academicYears
                ->first()
                ?->id;
        }

        $selectedMonth = $request->input('month');

        $teams = Team::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        /*
         * Active counsellors available for monthly target assignment.
         */
        $counsellors = Counsellor::query()
            ->with('team')
            ->where('is_active', true)
            ->whereNotNull('team_id')
            ->orderBy('name')
            ->get();

        /*
         * Seasonal team targets.
         */
        $seasonalTargets = PerformanceTarget::query()
            ->with([
                'academicYear',
                'team',
                'setBy',
                'revisions.changedBy',
            ])
            ->where('target_scope', 'season_team')
            ->when(
                $selectedAcademicYearId,
                function ($query) use ($selectedAcademicYearId) {
                    $query->where(
                        'academic_year_id',
                        $selectedAcademicYearId
                    );
                }
            )
            ->orderBy('team_id')
            ->get();

        /*
         * Monthly counsellor targets.
         */
        $monthlyTargets = PerformanceTarget::query()
            ->with([
                'academicYear',
                'team',
                'counsellor',
                'setBy',
                'revisions.changedBy',
            ])
            ->where('target_scope', 'monthly_counsellor')
            ->when(
                $selectedAcademicYearId,
                function ($query) use ($selectedAcademicYearId) {
                    $query->where(
                        'academic_year_id',
                        $selectedAcademicYearId
                    );
                }
            )
            ->when(
                $selectedMonth,
                function ($query) use ($selectedMonth) {
                    $query->whereDate(
                        'target_month',
                        Carbon::parse($selectedMonth)->startOfMonth()
                    );
                }
            )
            ->orderByDesc('target_month')
            ->orderBy('team_id')
            ->orderBy('counsellor_id')
            ->get();

        return view('target-management.index', [
            'academicYears' => $academicYears,
            'selectedAcademicYearId' => $selectedAcademicYearId,
            'selectedMonth' => $selectedMonth,
            'teams' => $teams,
            'counsellors' => $counsellors,
            'seasonalTargets' => $seasonalTargets,
            'monthlyTargets' => $monthlyTargets,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'target_scope' => [
                'required',
                'in:season_team,monthly_counsellor',
            ],

            'academic_year_id' => [
                'required',
                'integer',
                'exists:academic_years,id',
            ],

            'team_id' => [
                'nullable',
                'integer',
                'exists:teams,id',
            ],

            'counsellor_id' => [
                'nullable',
                'integer',
                'exists:counsellors,id',
            ],

            'target_month' => [
                'nullable',
                'date_format:Y-m',
            ],

            'target' => [
                'required',
                'integer',
                'min:0',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        /*
         * =========================================================
         * SEASONAL TEAM TARGET
         * =========================================================
         */
        if ($validated['target_scope'] === 'season_team') {
            if (empty($validated['team_id'])) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'team_id' => 'A team is required for a seasonal target.',
                    ]);
            }

            return $this->saveSeasonalTarget(
                $request,
                $validated
            );
        }

        /*
         * =========================================================
         * MONTHLY COUNSELLOR TARGET
         * =========================================================
         */
        if (empty($validated['counsellor_id'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'counsellor_id' => 'A counsellor is required for a monthly target.',
                ]);
        }

        if (empty($validated['target_month'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'target_month' => 'A month is required for a monthly target.',
                ]);
        }

        return $this->saveMonthlyCounsellorTarget(
            $request,
            $validated
        );
    }

    /**
     * Save or revise a seasonal team target.
     */
    private function saveSeasonalTarget(
        Request $request,
        array $validated
    ): RedirectResponse {
        return DB::transaction(function () use (
            $request,
            $validated
        ) {
            $target = PerformanceTarget::query()
                ->where('academic_year_id', $validated['academic_year_id'])
                ->where('team_id', $validated['team_id'])
                ->whereNull('counsellor_id')
                ->where('target_scope', 'season_team')
                ->first();

            /*
             * New seasonal target.
             */
            if (!$target) {
                PerformanceTarget::create([
                    'academic_year_id' => $validated['academic_year_id'],
                    'team_id' => $validated['team_id'],
                    'counsellor_id' => null,
                    'target_scope' => 'season_team',
                    'target_month' => null,
                    'target' => $validated['target'],
                    'status' => 'approved',
                    'set_by' => $request->user()->id,
                    'notes' => $validated['notes'] ?? null,
                ]);

                return redirect()
                    ->route('target-management', [
                        'academic_year' => $validated['academic_year_id'],
                    ])
                    ->with(
                        'success',
                        'Seasonal target created successfully.'
                    );
            }

            /*
             * Same value: update details without creating
             * unnecessary history.
             */
            if ((int) $target->target === (int) $validated['target']) {
                $target->update([
                    'set_by' => $request->user()->id,
                    'notes' => $validated['notes'] ?? null,
                ]);

                $returnTo = request()->input('return_to');

if (
    $returnTo &&
    str_starts_with(
        $returnTo,
        url('/')
    )
) {
    return redirect()
        ->to($returnTo)
        ->with(
            'success',
            'Monthly target saved successfully.'
        );
}

return redirect()
    ->route('target-management')
    ->with(
        'success',
        'Monthly target saved successfully.'
    );
            }

            /*
             * Changed value: save revision.
             */
            $oldTarget = (int) $target->target;
            $newTarget = (int) $validated['target'];

            $target->update([
                'target' => $newTarget,
                'status' => 'approved',
                'set_by' => $request->user()->id,
                'notes' => $validated['notes'] ?? null,
            ]);

            PerformanceTargetRevision::create([
                'performance_target_id' => $target->id,
                'old_target' => $oldTarget,
                'new_target' => $newTarget,
                'changed_by' => $request->user()->id,
                'reason' => $validated['notes'] ?? null,
            ]);

            return redirect()
                ->route('target-management', [
                    'academic_year' => $validated['academic_year_id'],
                ])
                ->with(
                    'success',
                    'Seasonal target updated and revision history saved successfully.'
                );
        });
    }

    /**
     * Save or revise an individual counsellor monthly target.
     */
    /**
 * Save or revise an individual counsellor monthly target.
 */
private function saveMonthlyCounsellorTarget(
    Request $request,
    array $validated
): RedirectResponse {
    return DB::transaction(function () use (
        $request,
        $validated
    ) {
        $academicYear = AcademicYear::query()
            ->find($validated['academic_year_id']);

        if (!$academicYear) {
            return back()
                ->withInput()
                ->withErrors([
                    'academic_year_id' =>
                        'Selected academic year could not be found.',
                ]);
        }

        $targetMonth = Carbon::createFromFormat(
            'Y-m',
            $validated['target_month']
        )->startOfMonth();

        /*
        |--------------------------------------------------------------------------
        | A monthly target must belong to the selected academic year.
        |--------------------------------------------------------------------------
        */

        if (
            $targetMonth->lt(
                $academicYear->start_date
                    ->copy()
                    ->startOfMonth()
            )
            ||
            $targetMonth->gt(
                $academicYear->end_date
                    ->copy()
                    ->startOfMonth()
            )
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'target_month' =>
                        "The selected month does not belong to academic year {$academicYear->name}.",
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Find counsellor.
        |--------------------------------------------------------------------------
        */

        $counsellor = Counsellor::query()
            ->with('team')
            ->lockForUpdate()
            ->find($validated['counsellor_id']);

        if (!$counsellor) {
            return back()
                ->withInput()
                ->withErrors([
                    'counsellor_id' =>
                        'Selected counsellor could not be found.',
                ]);
        }

        if (!$counsellor->is_active) {
            return back()
                ->withInput()
                ->withErrors([
                    'counsellor_id' =>
                        "Counsellor {$counsellor->name} is inactive and cannot receive a new or revised target.",
                ]);
        }

        if (!$counsellor->team_id) {
            return back()
                ->withInput()
                ->withErrors([
                    'counsellor_id' =>
                        "Counsellor {$counsellor->name} is not assigned to a CC team.",
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Current team is the team snapshot for a NEW target.
        |--------------------------------------------------------------------------
        */

        $teamId = (int) $counsellor->team_id;

        /*
        |--------------------------------------------------------------------------
        | Find existing monthly target.
        |--------------------------------------------------------------------------
        */

        $target = PerformanceTarget::query()
            ->where(
                'academic_year_id',
                $validated['academic_year_id']
            )
            ->where(
                'counsellor_id',
                $counsellor->id
            )
            ->where(
                'target_scope',
                'monthly_counsellor'
            )
            ->whereDate(
                'target_month',
                $targetMonth
            )
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Return URL from Counsellors page.
        |--------------------------------------------------------------------------
        */

        $returnTo = $request->input('return_to');

        $hasValidReturnTo =
            $returnTo
            &&
            str_starts_with(
                $returnTo,
                url('/')
            );

        /*
        |--------------------------------------------------------------------------
        | NEW MONTHLY TARGET
        |--------------------------------------------------------------------------
        */

        if (!$target) {

            PerformanceTarget::create([
                'academic_year_id' =>
                    $validated['academic_year_id'],

                'team_id' =>
                    $teamId,

                'counsellor_id' =>
                    $counsellor->id,

                'target_scope' =>
                    'monthly_counsellor',

                'target_month' =>
                    $targetMonth,

                'target' =>
                    $validated['target'],

                'status' =>
                    'approved',

                'set_by' =>
                    $request->user()->id,

                'notes' =>
                    $validated['notes'] ?? null,
            ]);

            if ($hasValidReturnTo) {
                return redirect()
                    ->to($returnTo)
                    ->with(
                        'success',
                        "Monthly target for {$counsellor->name} created successfully."
                    );
            }

            return redirect()
                ->route(
                    'target-management',
                    [
                        'academic_year' =>
                            $validated['academic_year_id'],

                        'month' =>
                            $targetMonth->format('Y-m'),
                    ]
                )
                ->with(
                    'success',
                    "Monthly target for {$counsellor->name} created successfully."
                );
        }

        /*
        |--------------------------------------------------------------------------
        | SAME TARGET — update details only.
        |--------------------------------------------------------------------------
        */

        if (
            (int) $target->target
            ===
            (int) $validated['target']
        ) {
            $target->update([
                'set_by' =>
                    $request->user()->id,

                'notes' =>
                    $validated['notes'] ?? null,

                'status' =>
                    'approved',
            ]);

            if ($hasValidReturnTo) {
                return redirect()
                    ->to($returnTo)
                    ->with(
                        'success',
                        "Monthly target details for {$counsellor->name} updated successfully."
                    );
            }

            return redirect()
                ->route(
                    'target-management',
                    [
                        'academic_year' =>
                            $validated['academic_year_id'],

                        'month' =>
                            $targetMonth->format('Y-m'),
                    ]
                )
                ->with(
                    'success',
                    "Monthly target details for {$counsellor->name} updated successfully."
                );
        }

        /*
        |--------------------------------------------------------------------------
        | TARGET CHANGED — preserve revision history.
        |--------------------------------------------------------------------------
        */

        $oldTarget =
            (int) $target->target;

        $newTarget =
            (int) $validated['target'];

        $target->update([
            'target' =>
                $newTarget,

            /*
             * IMPORTANT:
             * Preserve the original team snapshot.
             */
            'team_id' =>
                $target->team_id,

            'status' =>
                'approved',

            'set_by' =>
                $request->user()->id,

            'notes' =>
                $validated['notes'] ?? null,
        ]);

        PerformanceTargetRevision::create([
            'performance_target_id' =>
                $target->id,

            'old_target' =>
                $oldTarget,

            'new_target' =>
                $newTarget,

            'changed_by' =>
                $request->user()->id,

            'reason' =>
                $validated['notes'] ?? null,
        ]);

        if ($hasValidReturnTo) {
            return redirect()
                ->to($returnTo)
                ->with(
                    'success',
                    "Monthly target for {$counsellor->name} updated and revision history saved successfully."
                );
        }

        return redirect()
            ->route(
                'target-management',
                [
                    'academic_year' =>
                        $validated['academic_year_id'],

                    'month' =>
                        $targetMonth->format('Y-m'),
                ]
            )
            ->with(
                'success',
                "Monthly target for {$counsellor->name} updated and revision history saved successfully."
            );
    });
}
}