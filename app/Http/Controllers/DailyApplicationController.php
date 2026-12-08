<?php

namespace App\Http\Controllers;

use App\Models\Counsellor;
use App\Models\DailyApplicationCount;
use App\Models\Team;
use App\Models\UnassignedDailyApplicationCount;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DailyApplicationController extends Controller
{
    /**
     * Display the daily application entry screen.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $accessibleTeamIds = collect($user->accessibleTeamIds())
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values()
            ->all();

        $selectedDate = $request->input('date', now()->toDateString());

        try {
            $selectedDate = Carbon::createFromFormat('Y-m-d', $selectedDate)
                ->toDateString();
        } catch (\Throwable $e) {
            $selectedDate = now()->toDateString();
        }

        $selectedTeamId = $request->filled('team_id')
            ? (int) $request->input('team_id')
            : null;

        if ($selectedTeamId !== null && $selectedTeamId <= 0) {
            $selectedTeamId = null;
        }

        $teamsQuery = Team::query()->orderBy('name');

        if (!$user->isSuperAdmin()) {
            $teamsQuery->whereIn('id', $accessibleTeamIds);
        }

        $teams = $teamsQuery->get();

        if (
            $selectedTeamId !== null
            && !$user->isSuperAdmin()
            && !in_array($selectedTeamId, $accessibleTeamIds, true)
        ) {
            $selectedTeamId = null;
        }

        $counsellorsQuery = Counsellor::query()
            ->where('is_active', true)
            ->orderBy('name');

        if (!$user->isSuperAdmin()) {
            $counsellorsQuery->whereIn('team_id', $accessibleTeamIds);
        }

        if ($selectedTeamId !== null) {
            $counsellorsQuery->where('team_id', $selectedTeamId);
        }

        $counsellors = $counsellorsQuery->get();

        $existingCounts = DailyApplicationCount::query()
            ->whereDate('application_date', $selectedDate)
            ->when(
                $selectedTeamId !== null,
                fn ($query) => $query->where('team_id', $selectedTeamId)
            )
            ->whereIn('counsellor_id', $counsellors->pluck('id'))
            ->get()
            ->keyBy('counsellor_id');

        $assignedDailyTotal = (int) $existingCounts->sum('application_count');

        // Unassigned applications are kept separately by date and CC Team.
        // They contribute to actual operational totals, never to counsellor
        // achievement, TL portfolio achievement or incentive calculations.
        $unassignedCounts = UnassignedDailyApplicationCount::query()
            ->whereDate('application_date', $selectedDate)
            ->whereIn('team_id', $teams->pluck('id')->map(fn ($id) => (int) $id)->all())
            ->when(
                $selectedTeamId !== null,
                fn ($query) => $query->where('team_id', $selectedTeamId)
            )
            ->get()
            ->keyBy('team_id');

        $unassignedDailyTotal = (int) $unassignedCounts->sum('daily_applications');
        $dailyTotal = $assignedDailyTotal + $unassignedDailyTotal;

        return view('daily-applications.index', [
            'teams' => $teams,
            'counsellors' => $counsellors,
            'existingCounts' => $existingCounts,
            'unassignedCounts' => $unassignedCounts,
            'assignedDailyTotal' => $assignedDailyTotal,
            'unassignedDailyTotal' => $unassignedDailyTotal,
            'selectedDate' => $selectedDate,
            'selectedTeamId' => $selectedTeamId,
            'dailyTotal' => $dailyTotal,
        ]);
    }

    /**
     * Save or update daily and/or incentive-eligible application counts.
     *
     * The AJAX auto-save submits only one of the two arrays. A normal form
     * submission may submit both arrays. An omitted field is never changed.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $accessibleTeamIds = collect($user->accessibleTeamIds())
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values()
            ->all();

        $validated = $request->validate([
            'application_date' => [
                'required',
                'date_format:Y-m-d',
            ],
            'team_id' => [
                'nullable',
                'integer',
                'exists:teams,id',
            ],
            'counts' => [
                'required_without:incentive_counts',
                'array',
            ],
            'counts.*' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'incentive_counts' => [
                'required_without:counts',
                'array',
            ],
            'incentive_counts.*' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);

        $applicationDate = Carbon::createFromFormat(
            'Y-m-d',
            $validated['application_date']
        )->toDateString();

        $selectedTeamId = isset($validated['team_id']) && $validated['team_id'] !== ''
            ? (int) $validated['team_id']
            : null;

        if ($selectedTeamId !== null && $selectedTeamId <= 0) {
            $selectedTeamId = null;
        }

        if (
            $selectedTeamId !== null
            && !$user->isSuperAdmin()
            && !in_array($selectedTeamId, $accessibleTeamIds, true)
        ) {
            abort(403, 'You do not have access to this team.');
        }

        $dailyCounts = $validated['counts'] ?? [];
        $incentiveCounts = $validated['incentive_counts'] ?? [];

        $submittedCounsellorIds = collect(array_keys($dailyCounts))
            ->merge(array_keys($incentiveCounts))
            ->filter(fn ($id) => is_numeric($id) && (int) $id > 0)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        // Keep the existing offboarding protection: lock active counsellor
        // rows before writing, using the same order as the offboarding flow.
        $savedCount = DB::transaction(function () use (
            $submittedCounsellorIds,
            $selectedTeamId,
            $user,
            $accessibleTeamIds,
            $dailyCounts,
            $incentiveCounts,
            $applicationDate
        ): int {
            $allowedCounsellorsQuery = Counsellor::query()
                ->where('is_active', true)
                ->whereIn('id', $submittedCounsellorIds->all())
                ->orderBy('id')
                ->lockForUpdate();

            if ($selectedTeamId !== null) {
                $allowedCounsellorsQuery->where('team_id', $selectedTeamId);
            } elseif (!$user->isSuperAdmin()) {
                $allowedCounsellorsQuery->whereIn('team_id', $accessibleTeamIds);
            }

            $allowedCounsellors = $allowedCounsellorsQuery
                ->get(['id', 'team_id'])
                ->keyBy(fn (Counsellor $counsellor) => (int) $counsellor->id);

            $saved = 0;

            foreach ($allowedCounsellors as $counsellorId => $counsellor) {
                $updates = [
                    'team_id' => (int) $counsellor->team_id,
                    'entered_by' => $user->id,
                ];

                // Numeric HTML array keys are converted to integers by PHP.
                // Check both forms so only submitted fields are updated.
                if (array_key_exists($counsellorId, $dailyCounts)) {
                    $dailyValue = $dailyCounts[$counsellorId];
                    $updates['application_count'] = ($dailyValue === null || $dailyValue === '')
                        ? 0
                        : (int) $dailyValue;
                }

                if (array_key_exists($counsellorId, $incentiveCounts)) {
                    $incentiveValue = $incentiveCounts[$counsellorId];
                    $updates['incentive_application_count'] = ($incentiveValue === null || $incentiveValue === '')
                        ? 0
                        : (int) $incentiveValue;
                }

                DailyApplicationCount::updateOrCreate(
                    [
                        'application_date' => $applicationDate,
                        'counsellor_id' => (int) $counsellorId,
                    ],
                    $updates
                );

                $saved++;
            }

            return $saved;
        }, 3);

        $redirectParams = ['date' => $applicationDate];
        if ($selectedTeamId !== null) {
            $redirectParams['team_id'] = $selectedTeamId;
        }

        if ($request->expectsJson()) {
            if ($savedCount === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid counsellor entries were saved.',
                ], 422);
            }

            return response()->json([
                'success' => true,
                'message' => 'Application counts saved successfully.',
                'saved_count' => $savedCount,
                'application_date' => $applicationDate,
                'saved_fields' => array_values(array_filter([
                    $dailyCounts !== [] ? 'daily' : null,
                    $incentiveCounts !== [] ? 'incentive' : null,
                ])),
            ]);
        }

        return redirect()
            ->route('daily-applications.index', $redirectParams)
            ->with('success', 'Daily and incentive application counts saved successfully.');
    }

    /**
     * Save/update unassigned daily applications by CC Team.
     * This endpoint is intentionally separate from counsellor entry and
     * never writes to daily_application_counts.
     */
    public function storeUnassigned(Request $request)
    {
        $user = Auth::user();
        $accessibleTeamIds = collect($user->accessibleTeamIds())
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values()
            ->all();

        $validated = $request->validate([
            'application_date' => ['required', 'date_format:Y-m-d'],
            'team_id' => ['nullable', 'integer', 'exists:teams,id'],
            'unassigned_daily_counts' => ['required', 'array', 'min:1'],
            'unassigned_daily_counts.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $applicationDate = Carbon::createFromFormat(
            'Y-m-d',
            $validated['application_date']
        )->toDateString();

        $selectedTeamId = isset($validated['team_id']) && $validated['team_id'] !== ''
            ? (int) $validated['team_id']
            : null;

        if ($selectedTeamId !== null && !in_array($selectedTeamId, $accessibleTeamIds, true)) {
            abort(403, 'You do not have access to this team.');
        }

        $submittedTeamIds = collect(array_keys($validated['unassigned_daily_counts']))
            ->filter(fn ($id) => is_numeric($id) && (int) $id > 0)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($submittedTeamIds->isEmpty()) {
            return back()->withErrors([
                'unassigned_daily_counts' => 'Select at least one accessible CC Team.',
            ])->withInput();
        }

        foreach ($submittedTeamIds as $teamId) {
            if (!in_array($teamId, $accessibleTeamIds, true)) {
                abort(403, 'You do not have access to one or more selected teams.');
            }

            if ($selectedTeamId !== null && $teamId !== $selectedTeamId) {
                abort(403, 'The submitted CC Team does not match the selected team.');
            }
        }

        $savedCount = DB::transaction(function () use (
            $validated,
            $submittedTeamIds,
            $applicationDate,
            $user
        ): int {
            $saved = 0;

            foreach ($submittedTeamIds as $teamId) {
                $rawValue = $validated['unassigned_daily_counts'][$teamId]
                    ?? $validated['unassigned_daily_counts'][(string) $teamId]
                    ?? null;

                // Blank means "leave unchanged". Enter 0 explicitly to clear
                // a previously saved count.
                if ($rawValue === null || $rawValue === '') {
                    continue;
                }

                $record = UnassignedDailyApplicationCount::query()
                    ->whereDate('application_date', $applicationDate)
                    ->where('team_id', $teamId)
                    ->lockForUpdate()
                    ->first();

                if (!$record) {
                    $record = new UnassignedDailyApplicationCount();
                    $record->application_date = $applicationDate;
                    $record->team_id = $teamId;
                    $record->entered_by = $user->id;
                }

                $record->daily_applications = (int) $rawValue;
                $record->updated_by = $user->id;
                $record->save();
                $saved++;
            }

            return $saved;
        }, 3);

        $redirectParams = ['date' => $applicationDate];
        if ($selectedTeamId !== null) {
            $redirectParams['team_id'] = $selectedTeamId;
        }

        if ($request->expectsJson()) {
            if ($savedCount === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No unassigned application value was saved. Enter a number (use 0 to clear an existing value).',
                ], 422);
            }

            return response()->json([
                'success' => true,
                'message' => 'Unassigned daily applications saved successfully.',
                'saved_count' => $savedCount,
                'application_date' => $applicationDate,
            ]);
        }

        if ($savedCount === 0) {
            return redirect()
                ->route('daily-applications.index', $redirectParams)
                ->withErrors([
                    'unassigned_daily_counts' => 'No unassigned application values were entered. Enter a number (use 0 to clear an existing value).',
                ]);
        }

        return redirect()
            ->route('daily-applications.index', $redirectParams)
            ->with('success', 'Unassigned daily applications saved successfully.');
    }

}
