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
        abort_unless($user && $user->is_active, 403);

        $query = $request->query();

        if ($user->isSuperAdmin()) {
            return redirect()->route('dashboard.super-admin', $query);
        }

        // Keep the account's normal dashboard as the preferred landing page.
        $preferred = match ($user->role) {
            UserRole::ADMIN => ['dashboard.admin.view', 'dashboard.admin'],
            UserRole::MIS => ['dashboard.mis.view', 'dashboard.mis'],
            UserRole::QA => ['dashboard.qa.view', 'qa.dashboard'],
            UserRole::COUNSELLOR => ['dashboard.counsellor.view', 'dashboard.counsellor'],
            default => [null, null],
        };

        if ($preferred[0] && $user->canAccessPermission($preferred[0])) {
            return redirect()->route($preferred[1], $query);
        }

        // Functional groups can expose another operational dashboard without
        // changing users.role. Choose the first dashboard the account can use.
        foreach ([
            ['dashboard.admin.view', 'dashboard.admin'],
            ['dashboard.mis.view', 'dashboard.mis'],
            ['dashboard.qa.view', 'qa.dashboard'],
            ['dashboard.counsellor.view', 'dashboard.counsellor'],
        ] as [$permission, $route]) {
            if ($user->canAccessPermission($permission)) {
                return redirect()->route($route, $query);
            }
        }

        // Accounts with only a non-dashboard functional area still receive a
        // useful landing page instead of a 403 on the root URL.
        foreach ([
            ['performance.view', 'performance'],
            ['counsellors.view', 'counsellors'],
            ['reports.view', 'reports'],
            ['notifications.view', 'notifications.center.index'],
            ['profile.manage', 'profile.edit'],
        ] as [$permission, $route]) {
            if ($user->canAccessPermission($permission)) {
                return redirect()->route($route, $query);
            }
        }

        abort(403, 'No dashboard or landing page is currently assigned to your account.');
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
