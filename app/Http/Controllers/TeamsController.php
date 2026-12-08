<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeamsController extends Controller
{
    public function index(): View
{
    $user = auth()->user();

    $teamsQuery = Team::query()
        ->withCount('counsellors')
        ->orderBy('name');

    if (!$user->isSuperAdmin()) {
        $teamsQuery->whereIn(
            'id',
            $user->accessibleTeamIds()
        );
    }

    $teams = $teamsQuery->get();

    return view('teams.index', [
        'teams' => $teams,
    ]);
}

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:teams,name',
            ],
        ]);

        Team::create([
            'name' => trim($validated['name']),
            'is_active' => true,
        ]);

        return redirect()
            ->route('teams')
            ->with('success', 'Team created successfully.');
    }


    public function update(
        Request $request,
        Team $team
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('teams', 'name')
                    ->ignore($team->id),
            ],
        ]);

        $team->update([
            'name' => trim($validated['name']),
        ]);

        return redirect()
            ->route('teams')
            ->with('success', 'Team name updated successfully.');
    }

    public function toggleStatus(Team $team): RedirectResponse
    {
        $team->update([
            'is_active' => ! $team->is_active,
        ]);

        return redirect()
            ->route('teams')
            ->with(
                'success',
                $team->is_active
                    ? 'Team activated successfully.'
                    : 'Team deactivated successfully.'
            );
    }
}