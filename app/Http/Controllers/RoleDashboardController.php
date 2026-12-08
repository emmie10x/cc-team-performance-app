<?php

namespace App\Http\Controllers;

use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleDashboardController extends Controller
{
    /**
     * Redirect the logged-in user to the correct dashboard.
     *
     * Preserve the current query string so Dashboard filters
     * such as Academic Year, Month, Team and Counsellor are not lost.
     */
    public function index(Request $request): RedirectResponse
    {
        $user = $request->user();

        $query = $request->query();

        return match ($user->role) {
            UserRole::SUPER_ADMIN => redirect()
                ->route('dashboard.super-admin', $query),

            UserRole::ADMIN => redirect()
                ->route('dashboard.admin', $query),

            UserRole::MIS => redirect()
                ->route('dashboard.mis', $query),

            UserRole::QA => redirect()
                ->route('qa.dashboard', $query),

            UserRole::COUNSELLOR => redirect()
                ->route('dashboard.counsellor', $query),

            default => abort(
                403,
                'Your account role is not configured.'
            ),
        };
    }

    /**
     * Super Admin dashboard.
     */
    public function superAdmin(Request $request): View
    {
        return app(DashboardController::class)
            ->index($request);
    }

    /**
     * Admin / TL dashboard.
     *
     * Reuse the existing DashboardController calculations so
     * target, achievement and team-access logic stays in one place,
     * but render the dedicated Admin / TL dashboard view.
     */
    public function admin(Request $request): View
    {
        $dashboardView = app(DashboardController::class)
            ->index($request);

        return view(
            'dashboard.admin',
            $dashboardView->getData()
        );
    }

    /**
     * MIS dashboard.
     */
    public function mis(Request $request): View
    {
        return app(DashboardController::class)
            ->index($request);
    }

    /**
     * Counsellor dashboard.
     *
     * This remains separate until the counsellor-specific
     * dashboard is built.
     */
    public function counsellor(): View
    {
        return view('dashboard.counsellor');
    }
}
