<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Counsellor;
use App\Models\CounsellorUnassignedBalance;
use App\Models\Team;
use App\Models\User;
use App\Services\CounsellorUnassignedAllocationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CounsellorUnassignedBalanceController extends Controller
{
    /**
     * Display source-team-wise unassigned target and achievement balances.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'academic_year_id' => ['nullable', 'integer', 'exists:academic_years,id'],
            'team_id' => ['nullable', 'integer', 'exists:teams,id'],
            'balance_type' => ['nullable', 'string', 'in:target,achievement'],
        ]);

        $actor = $request->user();
        abort_unless($actor instanceof User, 403, 'You are not authorised to view unassigned balances.');

        $accessibleTeamIds = array_values(array_unique(array_map(
            'intval',
            $actor->accessibleTeamIds()
        )));

        if (
            !empty($filters['team_id'])
            && !in_array((int) $filters['team_id'], $accessibleTeamIds, true)
        ) {
            abort(403, 'You do not have access to this source team.');
        }

        $query = CounsellorUnassignedBalance::query()
            ->with([
                'academicYear',
                'sourceTeam',
                'sourceCounsellor',
                'releasedBy',
            ])
            ->withSum('allocations', 'amount')
            ->whereIn('source_team_id', $accessibleTeamIds);

        if (!empty($filters['academic_year_id'])) {
            $query->where('academic_year_id', $filters['academic_year_id']);
        }

        if (!empty($filters['team_id'])) {
            $query->where('source_team_id', $filters['team_id']);
        }

        if (!empty($filters['balance_type'])) {
            $query->where('balance_type', $filters['balance_type']);
        }

        $balances = $query
            ->orderByDesc('academic_year_id')
            ->orderByDesc('period_month')
            ->orderBy('source_team_id')
            ->orderBy('balance_type')
            ->get();

        // Add display-only totals without changing any database records.
        $balances->each(function (CounsellorUnassignedBalance $balance): void {
            $allocatedAmount = (int) ($balance->allocations_sum_amount ?? 0);
            $releasedAmount = (int) $balance->released_amount;

            $balance->setAttribute('allocated_amount', $allocatedAmount);
            $balance->setAttribute(
                'available_amount',
                max(0, $releasedAmount - $allocatedAmount)
            );
        });

        $balancesByTeam = $balances->groupBy('source_team_id');

        $summary = [
            'target_released' => (int) $balances
                ->where('balance_type', CounsellorUnassignedBalance::TYPE_TARGET)
                ->sum('released_amount'),
            'target_allocated' => (int) $balances
                ->where('balance_type', CounsellorUnassignedBalance::TYPE_TARGET)
                ->sum('allocated_amount'),
            'target_available' => (int) $balances
                ->where('balance_type', CounsellorUnassignedBalance::TYPE_TARGET)
                ->sum('available_amount'),
            'achievement_released' => (int) $balances
                ->where('balance_type', CounsellorUnassignedBalance::TYPE_ACHIEVEMENT)
                ->sum('released_amount'),
            'achievement_allocated' => (int) $balances
                ->where('balance_type', CounsellorUnassignedBalance::TYPE_ACHIEVEMENT)
                ->sum('allocated_amount'),
            'achievement_available' => (int) $balances
                ->where('balance_type', CounsellorUnassignedBalance::TYPE_ACHIEVEMENT)
                ->sum('available_amount'),
        ];

        $academicYears = AcademicYear::query()
            ->orderByDesc('start_date')
            ->get();

        $teams = Team::query()
            ->whereIn('id', $accessibleTeamIds)
            ->orderBy('name')
            ->get();

        // MIS can allocate only within their assigned team scope.
        // Super Admin's accessibleTeamIds() contains every team.
        $activeCounsellors = Counsellor::query()
            ->where('is_active', true)
            ->whereNotNull('team_id')
            ->whereIn('team_id', $accessibleTeamIds)
            ->orderBy('name')
            ->get(['id', 'name', 'team_id']);

        return view('unassigned-balances.index', compact(
            'balances',
            'balancesByTeam',
            'summary',
            'academicYears',
            'teams',
            'activeCounsellors',
            'filters'
        ));
    }

    /**
     * Allocate part or all of a balance to an active counsellor.
     */
    public function allocate(
        Request $request,
        CounsellorUnassignedBalance $balance,
        CounsellorUnassignedAllocationService $allocationService
    ): RedirectResponse {
        $validated = $request->validate([
            'destination_counsellor_id' => [
                'required',
                'integer',
                'exists:counsellors,id',
            ],
            'amount' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $actor = $request->user();
        abort_unless($actor instanceof User, 403, 'You are not authorised to allocate balances.');

        $allocation = $allocationService->allocate(
            (int) $balance->id,
            (int) $validated['destination_counsellor_id'],
            (int) $validated['amount'],
            $actor,
            $validated['notes'] ?? null
        );

        return redirect()
            ->route('unassigned-balances.index')
            ->with(
                'success',
                number_format((int) $allocation->amount)
                    . ' '
                    . ucfirst($balance->balance_type)
                    . ' balance allocated successfully.'
            );
    }

    /**
     * Show the release details and complete allocation history for a balance.
     */
    public function history(Request $request, CounsellorUnassignedBalance $balance): View
    {
        $actor = $request->user();
        abort_unless($actor instanceof User, 403, 'You are not authorised to view allocation history.');
        abort_unless(
            $actor->hasTeamAccess((int) $balance->source_team_id),
            403,
            'You do not have access to this source team.'
        );

        $balance->load([
            'academicYear',
            'sourceTeam',
            'sourceCounsellor',
            'releasedBy',
            'allocations' => function ($query): void {
                $query->with([
                    'destinationCounsellor',
                    'destinationTeam',
                    'allocatedBy',
                ])->orderByDesc('created_at')->orderByDesc('id');
            },
        ]);

        return view('unassigned-balances.history', [
            'balance' => $balance,
            'allocations' => $balance->allocations,
        ]);
    }
}
