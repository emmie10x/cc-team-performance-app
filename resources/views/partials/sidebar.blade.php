<aside class="sidebar" id="appSidebar" data-compact="false">

    {{-- =========================================================
         SIDEBAR HEADER
    ========================================================== --}}
    <div class="sidebar-header">

        <a
            href="{{ route('dashboard') }}"
            class="logo"
            aria-label="CC Team Performance"
        >
            <span class="logo-mark" aria-hidden="true">
                <img
                    src="{{ asset('images/cc-performance-logo.png') }}"
                    alt=""
                    class="logo-mark-image"
                    style="width:100%; height:100%; object-fit:contain; display:block; padding:4px; box-sizing:border-box;"
                >
            </span>

            <span class="logo-text">
                <span class="brand-title">
                    CC Performance
                </span>

                
            </span>
        </a>

        <button
            type="button"
            class="sidebar-toggle"
            id="sidebarToggle"
            aria-label="Collapse sidebar"
            title="Collapse sidebar"
        >
            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="M15 6l-6 6 6 6"/>
            </svg>
        </button>

        <button type="button" class="sidebar-mobile-close" id="mobileSidebarClose" aria-label="Close navigation menu" title="Close menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>

    </div>


    {{-- =========================================================
         NAVIGATION
    ========================================================== --}}
    <nav class="sidebar-nav" aria-label="Main navigation">
        @php
            $sidebarUser = auth()->user();
            $sidebarIsSuperAdmin = $sidebarUser->isSuperAdmin();
            $sidebarIsAdmin = $sidebarUser->isAdmin();
            $sidebarIsMis = $sidebarUser->isMis();
            $sidebarIsCounsellor = $sidebarUser->role === \App\UserRole::COUNSELLOR;
            $sidebarIsQa = $sidebarUser->role === \App\UserRole::QA;
            $sidebarRole = $sidebarUser->role;
            $sidebarRoleValue = $sidebarRole instanceof \BackedEnum
                ? $sidebarRole->value
                : (string) $sidebarRole;

            // Cache effective permission checks for this sidebar render.
            $sidebarPermissionCache = [];
            $sidebarCan = function (string $permissionKey) use ($sidebarUser, &$sidebarPermissionCache): bool {
                if (!array_key_exists($permissionKey, $sidebarPermissionCache)) {
                    $sidebarPermissionCache[$permissionKey] = $sidebarUser->canAccessPermission($permissionKey);
                }

                return $sidebarPermissionCache[$permissionKey];
            };
        @endphp

        {{-- Dashboard is shown only when the account has its role-specific dashboard permission. --}}
        @php
            $dashboardPermission = match ($sidebarRoleValue) {
                'admin' => 'dashboard.admin.view',
                'mis' => 'dashboard.mis.view',
                'qa' => 'dashboard.qa.view',
                'counsellor' => 'dashboard.counsellor.view',
                default => null,
            };
            $showDashboardLink = $sidebarIsSuperAdmin || ($dashboardPermission && $sidebarCan($dashboardPermission));
        @endphp
        @if (!$sidebarIsQa && $showDashboardLink)
            <a href="{{ route('dashboard') }}"
               class="nav-item {{ request()->routeIs('dashboard*') ? 'active' : '' }}"
               title="Dashboard">
                <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></span>
                <span class="nav-label">Dashboard</span>
            </a>
        @endif

        {{-- QA Dashboard is a standalone destination, separate from the Reports accordion. --}}
        @if (!$sidebarIsSuperAdmin && $sidebarCan('dashboard.qa.view'))
            <a href="{{ route('qa.dashboard') }}"
               class="nav-item {{ request()->routeIs('qa.dashboard') ? 'active' : '' }}"
               title="QA Dashboard">
                <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h4M14 12h3M7 16h3M13 16h4"/></svg></span>
                <span class="nav-label">QA Dashboard</span>
            </a>
        @endif

        {{-- Additional dashboards granted through functional access groups. --}}
        @if (!$sidebarIsSuperAdmin && !$sidebarIsAdmin && $sidebarCan('dashboard.admin.view'))
            <a href="{{ route('dashboard.admin') }}" class="nav-item {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}" title="Admin / TL Dashboard">
                <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 8h10M7 12h4M14 12h3M7 16h10"/></svg></span>
                <span class="nav-label">Admin / TL Dashboard</span>
            </a>
        @endif
        @if (!$sidebarIsSuperAdmin && !$sidebarIsMis && $sidebarCan('dashboard.mis.view'))
            <a href="{{ route('dashboard.mis') }}" class="nav-item {{ request()->routeIs('dashboard.mis') ? 'active' : '' }}" title="MIS Dashboard">
                <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 16v-4M12 16V8M17 16v-6"/></svg></span>
                <span class="nav-label">MIS Dashboard</span>
            </a>
        @endif
        @if (!$sidebarIsSuperAdmin && !$sidebarIsCounsellor && $sidebarCan('dashboard.counsellor.view'))
            <a href="{{ route('dashboard.counsellor') }}" class="nav-item {{ request()->routeIs('dashboard.counsellor') ? 'active' : '' }}" title="Counsellor Dashboard">
                <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.8-3.4 3.1-5.2 7-5.2s6.2 1.8 7 5.2"/></svg></span>
                <span class="nav-label">Counsellor Dashboard</span>
            </a>
        @endif

        {{-- 01. Performance: team-scoped performance for managers and counsellors. --}}
        @php
            $performanceActive = request()->routeIs('counsellor.team-performance', 'counsellors*');
            $showPerformanceGroup = $sidebarCan('counsellor.team_performance.view')
                || (!$sidebarIsCounsellor && $sidebarCan('counsellors.view'));
        @endphp
        @if ($showPerformanceGroup)
            <div class="sidebar-nav-group {{ $performanceActive ? 'is-active' : '' }}">
                <button type="button" class="nav-item nav-group-toggle {{ $performanceActive ? 'active' : '' }}"
                        data-sidebar-group-toggle aria-controls="sidebar-performance"
                        aria-expanded="{{ $performanceActive ? 'true' : 'false' }}" title="Performance">
                    <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19V5"/><path d="M4 19h16"/><path d="M8 15v-4"/><path d="M12 15V8"/><path d="M16 15v-7"/></svg></span>
                    <span class="nav-label">Performance</span>
                    <span class="nav-group-chevron" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></span>
                </button>
                <div class="sidebar-submenu" id="sidebar-performance" @if (!$performanceActive) hidden @endif>
                    @if ($sidebarIsCounsellor && $sidebarCan('counsellor.team_performance.view'))
                        <a href="{{ route('counsellor.team-performance') }}" class="nav-item {{ request()->routeIs('counsellor.team-performance') ? 'active' : '' }}" title="Team Performance">
                            <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19V5"/><path d="M4 19h16"/><path d="M8 15v-4"/><path d="M12 15V8"/><path d="M16 15v-6"/></svg></span>
                            <span class="nav-label">Team Performance</span>
                        </a>
                    @endif
                    @if ($sidebarCan('counsellors.view'))
                        <a href="{{ route('counsellors') }}" class="nav-item {{ request()->routeIs('counsellors*') ? 'active' : '' }}" title="Counsellors Performance">
                            <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.8-3.4 3.1-5.2 7-5.2s6.2 1.8 7 5.2"/></svg></span>
                            <span class="nav-label">Counsellors Performance</span>
                        </a>
                    @endif
                </div>
            </div>
        @endif

        {{-- 03. Daily MIS. Show only the links still permitted for this account. --}}
        @if ($sidebarCan('daily_applications.view') || $sidebarCan('unassigned_balances.view') || $sidebarCan('uploads.view'))
            @php $dailyMisActive = request()->routeIs('daily-applications.*', 'unassigned-balances.*', 'uploads*'); @endphp
            <div class="sidebar-nav-group {{ $dailyMisActive ? 'is-active' : '' }}">
                <button type="button" class="nav-item nav-group-toggle {{ $dailyMisActive ? 'active' : '' }}"
                        data-sidebar-group-toggle aria-controls="sidebar-daily-mis"
                        aria-expanded="{{ $dailyMisActive ? 'true' : 'false' }}" title="Daily MIS">
                    <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 8h8M8 12h3M14 12h2M8 16h3M14 16h2"/></svg></span>
                    <span class="nav-label">Daily MIS</span>
                    <span class="nav-group-chevron" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></span>
                </button>
                <div class="sidebar-submenu" id="sidebar-daily-mis" @if (!$dailyMisActive) hidden @endif>
                    @if ($sidebarCan('daily_applications.view'))
                    <a href="{{ route('daily-applications.index') }}" class="nav-item {{ request()->routeIs('daily-applications.*') ? 'active' : '' }}" title="Daily Applications">
                        <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 8h8M8 12h3M14 12h2M8 16h3M14 16h2"/></svg></span>
                        <span class="nav-label">Daily Applications</span>
                    </a>
                    @endif
                    @if ($sidebarCan('unassigned_balances.view'))
                    <a href="{{ route('unassigned-balances.index') }}" class="nav-item {{ request()->routeIs('unassigned-balances.*') ? 'active' : '' }}" title="Unassigned Balances">
                        <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5"/><path d="m3 16 9 5 9-5"/></svg></span>
                        <span class="nav-label">Unassigned Balances</span>
                    </a>
                    @endif
                    <!-- @if ($sidebarCan('uploads.view'))
                        <a href="{{ route('uploads') }}" class="nav-item {{ request()->routeIs('uploads*') ? 'active' : '' }}" title="Upload Centre">
                            <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4m0 0L7 9m5-5 5 5"/><path d="M4 15v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4"/></svg></span>
                            <span class="nav-label">Upload Centre</span>
                        </a>
                    @endif -->
                </div>
            </div>
        @endif

        {{-- 04. Quality assurance. --}}
        @php
            $qualityActive = request()->routeIs('qa.live-audit-schedules.*', 'qa.audit.history*', 'qa.reports*', 'qa.audit.result', 'counsellor.qa-reports.*', 'application-reports.*', 'reports', 'reports.pdf');
            $canViewSharedQaReports = $sidebarIsCounsellor
                ? app(\App\Services\AccessPermissionService::class)->canEnterFunctionalRoute($sidebarUser, 'qa.reports', 'GET')
                : $sidebarCan('qa.reports.view');
            $showQualityGroup = $sidebarCan('qa.audit.view')
                || $canViewSharedQaReports
                || $sidebarCan('qa.reports.view')
                || $sidebarCan('application_reports.view')
                || $sidebarCan('reports.view');
        @endphp
        @if ($showQualityGroup)
            <div class="sidebar-nav-group {{ $qualityActive ? 'is-active' : '' }}">
                <button type="button" class="nav-item nav-group-toggle {{ $qualityActive ? 'active' : '' }}"
                        data-sidebar-group-toggle aria-controls="sidebar-quality"
                        aria-expanded="{{ $qualityActive ? 'true' : 'false' }}" title="Reports">
                    <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 20 6v5c0 5-3.4 8-8 10-4.6-2-8-5-8-10V6z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg></span>
                    <span class="nav-label">Reports</span>
                    <span class="nav-group-chevron" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></span>
                </button>
                <div class="sidebar-submenu" id="sidebar-quality" @if (!$qualityActive) hidden @endif>
                    @if ($sidebarCan('reports.view'))
                        <a href="{{ route('reports') }}" class="nav-item {{ request()->routeIs('reports', 'reports.pdf') ? 'active' : '' }}" title="General Reports">
                            <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19V5M4 19h16M8 15v-5M12 15V8M16 15v-7"/></svg></span>
                            <span class="nav-label">General Reports</span>
                        </a>
                    @endif
                    @if ($sidebarCan('qa.audit.view'))
                        <a href="{{ route('qa.live-audit-schedules.index') }}" class="nav-item {{ request()->routeIs('qa.live-audit-schedules.*') ? 'active' : '' }}" title="Schedule Live Audits">
                            <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h3M8 17h6"/></svg></span>
                            <span class="nav-label">Schedule Live Audits</span>
                        </a>
                        <a href="{{ route('qa.audit.history') }}" class="nav-item {{ request()->routeIs('qa.audit.history*') ? 'active' : '' }}" title="Audit History">
                            <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h9l3 3v18H6z"/><path d="M14 3v4h4M9 12h6M9 16h4"/></svg></span>
                            <span class="nav-label">Audit History</span>
                        </a>
                    @endif
                    @if ($canViewSharedQaReports)
                        <a href="{{ route('qa.reports') }}" class="nav-item {{ request()->routeIs('qa.reports*', 'qa.audit.result') ? 'active' : '' }}" title="QA Reports">
                            <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19V5M4 19h16M8 15v-5M12 15V8M16 15V7"/></svg></span>
                            <span class="nav-label">QA Reports</span>
                        </a>
                    @endif
                    @if ($sidebarCan('application_reports.view'))
                        <a href="{{ route('application-reports.index') }}" class="nav-item {{ request()->routeIs('application-reports.*') ? 'active' : '' }}" title="Application Reports">
                            <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 12h7M9 16h7"/></svg></span>
                            <span class="nav-label">Application Reports</span>
                        </a>
                    @endif
                    @if ($sidebarIsCounsellor && $sidebarCan('qa.reports.view'))
                        <a href="{{ route('counsellor.qa-reports.index') }}" class="nav-item {{ request()->routeIs('counsellor.qa-reports.*') ? 'active' : '' }}" title="My QA Reports">
                            <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3.5h7l4 4V20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1z"/><path d="M14 3.5V8h4M9 12h6M9 16h6"/></svg></span>
                            <span class="nav-label">My QA Reports</span>
                        </a>
                    @endif
                </div>
            </div>
        @endif

        {{-- 05. Incentive management. --}}
        @if ($sidebarCan('performance.view'))
            @php $incentivesActive = request()->routeIs('performance'); @endphp
            <div class="sidebar-nav-group {{ $incentivesActive ? 'is-active' : '' }}">
                <button type="button" class="nav-item nav-group-toggle {{ $incentivesActive ? 'active' : '' }}"
                        data-sidebar-group-toggle aria-controls="sidebar-incentives"
                        aria-expanded="{{ $incentivesActive ? 'true' : 'false' }}" title="Incentive Management">
                    <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19V5M4 19h16M7 15l4-4 3 2 5-6"/></svg></span>
                    <span class="nav-label">Incentive Management</span>
                    <span class="nav-group-chevron" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></span>
                </button>
                <div class="sidebar-submenu" id="sidebar-incentives" @if (!$incentivesActive) hidden @endif>
                    <a href="{{ route('performance') }}" class="nav-item {{ $incentivesActive ? 'active' : '' }}" title="Incentives">
                        <span class="nav-icon"><span aria-hidden="true" style="font-size:19px;font-weight:500;line-height:1;">₹</span></span>
                        <span class="nav-label">Incentives</span>
                    </a>
                </div>
            </div>
        @endif

        {{-- 06. Administration and configuration. --}}
        @if ($sidebarIsSuperAdmin)
            @php
                $administrationActive = !request()->routeIs('users.login-history.*')
                    && request()->routeIs('target-management*', 'academic-years*', 'users*', 'teams*', 'access-management*');
                $showAdministrationGroup = $sidebarCan('target_management.view')
                    || $sidebarCan('academic_years.view')
                    || $sidebarCan('users.view')
                    || $sidebarCan('access_management.view')
                    || $sidebarCan('teams.manage');
            @endphp
            @if ($showAdministrationGroup)
            <div class="sidebar-nav-group {{ $administrationActive ? 'is-active' : '' }}">
                <button type="button" class="nav-item nav-group-toggle {{ $administrationActive ? 'active' : '' }}"
                        data-sidebar-group-toggle aria-controls="sidebar-administration"
                        aria-expanded="{{ $administrationActive ? 'true' : 'false' }}" title="User Access Control">
                    <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4.5" y="10" width="15" height="11" rx="2"/><path d="M7.5 10V7a4.5 4.5 0 0 1 9 0v3"/><circle cx="12" cy="15" r="1"/><path d="M12 16v2"/></svg></span>
                    <span class="nav-label">User Access Control</span>
                    <span class="nav-group-chevron" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></span>
                </button>
                <div class="sidebar-submenu" id="sidebar-administration" @if (!$administrationActive) hidden @endif>
                    @if ($sidebarCan('target_management.view'))
                    <a href="{{ route('target-management') }}" class="nav-item {{ request()->routeIs('target-management*') ? 'active' : '' }}" title="Target Management">
                        <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19V5M4 19h16M8 16v-4M12 16V8M16 16V6"/></svg></span>
                        <span class="nav-label">Target Management</span>
                    </a>
                    @endif
                    @if ($sidebarCan('academic_years.view'))
                    <a href="{{ route('academic-years') }}" class="nav-item {{ request()->routeIs('academic-years*') ? 'active' : '' }}" title="Academic Years">
                        <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M8 14h2M14 14h2M8 18h2"/></svg></span>
                        <span class="nav-label">Academic Years</span>
                    </a>
                    @endif
                    @if ($sidebarCan('users.view'))
                    <a href="{{ route('users') }}" class="nav-item {{ request()->routeIs('users*') ? 'active' : '' }}" title="User Management">
                        <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3.5 19c.7-3.1 2.6-4.8 5.5-4.8s4.8 1.7 5.5 4.8M16 11.5c2.3.2 3.8 1.5 4.5 3.8M16 5.5a3 3 0 0 1 0 5.9"/></svg></span>
                        <span class="nav-label">User Management</span>
                    </a>
                    @endif
                    @if ($sidebarCan('access_management.view'))
                    <a href="{{ route('access-management.index') }}" class="nav-item {{ request()->routeIs('access-management*') ? 'active' : '' }}" title="Access Control">
                        <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 20 6v5c0 5-3.4 8-8 10-4.6-2-8-5-8-10V6z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg></span>
                        <span class="nav-label">Access Control</span>
                    </a>
                    @endif
                    @if ($sidebarCan('teams.manage'))
                    <a href="{{ route('teams') }}" class="nav-item {{ request()->routeIs('teams*') ? 'active' : '' }}" title="CC Teams">
                        <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="5" width="16" height="14" rx="2"/><path d="M8 9h8M8 13h3M13 13h3"/></svg></span>
                        <span class="nav-label">CC Teams</span>
                    </a>
                    @endif
                </div>
            </div>
            @endif
        @endif

        {{-- 07. Support centre; preserve all original role gates and badges. --}}
        @if (in_array($sidebarRoleValue, ['super_admin', 'admin', 'mis', 'qa', 'counsellor'], true))
            @php
                $supportCentreActive = request()->routeIs('support.assistance.*', 'support.chats.*', 'notifications.center.*', 'users.login-history.*', 'support.call-to-desk.*');
                $hasSupportAssistanceLink = $sidebarIsCounsellor
                    ? (\Illuminate\Support\Facades\Route::has('support.assistance.create') && $sidebarCan('support.assistance.manage'))
                    : (\Illuminate\Support\Facades\Route::has('support.assistance.index') && $sidebarCan('support.assistance.view'));
                $hasSupportChatsLink = \Illuminate\Support\Facades\Route::has('support.chats.index') && $sidebarCan('support.chats.use');
                $hasNotificationsLink = \Illuminate\Support\Facades\Route::has('notifications.center.index') && $sidebarCan('notifications.view');
                $hasCallToDeskLink = \Illuminate\Support\Facades\Route::has('support.call-to-desk.index')
                    && $sidebarCan('support.call_to_desk.use');
                $hasLoginHistoryLink = $sidebarIsSuperAdmin
                    && \Illuminate\Support\Facades\Route::has('users.login-history.index')
                    && $sidebarCan('users.login_history.view');
                $showSupportCentre = $hasSupportAssistanceLink || $hasSupportChatsLink || $hasNotificationsLink || $hasCallToDeskLink || $hasLoginHistoryLink;
            @endphp
            @if ($showSupportCentre)
            <div class="sidebar-nav-group {{ $supportCentreActive ? 'is-active' : '' }}">
                <button type="button" class="nav-item nav-group-toggle {{ $supportCentreActive ? 'active' : '' }}"
                        data-sidebar-group-toggle aria-controls="sidebar-support-centre"
                        aria-expanded="{{ $supportCentreActive ? 'true' : 'false' }}" title="Support Centre">
                    <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16v13h-5l-3 3-3-3H4z"/><path d="M8 9h8M8 13h5"/></svg></span>
                    <span class="nav-label">Support Centre</span>
                    <span class="nav-group-chevron" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></span>
                </button>
                <div class="sidebar-submenu" id="sidebar-support-centre" @if (!$supportCentreActive) hidden @endif>
                    @if ($hasCallToDeskLink)
                        <a href="{{ route('support.call-to-desk.index') }}" class="nav-item {{ request()->routeIs('support.call-to-desk.*') ? 'active' : '' }}" title="Call to Desk">
                            <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6.6 3.8h3.1l1.5 4.3-2 1.5a15 15 0 0 0 5.2 5.2l1.5-2 4.3 1.5v3.1a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 4.6 6a2 2 0 0 1 2-2.2z"/><path d="M14.5 4.5a5 5 0 0 1 5 5M14.5 1.8a7.7 7.7 0 0 1 7.7 7.7"/></svg></span>
                            <span class="nav-label">Call to Desk</span>
                        </a>
                    @endif

                    @if ($hasSupportAssistanceLink)
                        @if ($sidebarIsCounsellor)
                            <a href="{{ route('support.assistance.create') }}" class="nav-item {{ request()->routeIs('support.assistance.create', 'support.assistance.store') ? 'active' : '' }}" title="Request Assistance">
                                <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5z"/><path d="M12 8v5M9.5 10.5h5"/></svg></span>
                                <span class="nav-label">Request Assistance</span>
                            </a>
                        @else
                            <a href="{{ route('support.assistance.index') }}" class="nav-item {{ request()->routeIs('support.assistance.*') ? 'active' : '' }}" title="Assistance Inbox">
                                <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16v13h-5l-3 3-3-3H4z"/><path d="M8 9h8M8 13h5"/></svg></span>
                                <span class="nav-label">Assistance Inbox</span>
                                @php
                                    $pendingSupportQuery = \App\Models\AssistanceRequest::query()->where('status', 'pending');
                                    if ($sidebarRoleValue !== 'super_admin') {
                                        $pendingSupportQuery->where('recipient_user_id', auth()->id());
                                    }
                                    $pendingSupportCount = (int) $pendingSupportQuery->count();
                                @endphp
                                <span data-support-assistance-badge aria-label="{{ $pendingSupportCount }} pending assistance requests" title="{{ $pendingSupportCount }} pending assistance requests" style="position:absolute;top:5px;right:8px;display:{{ $pendingSupportCount > 0 ? 'inline-flex' : 'none' }};align-items:center;justify-content:center;min-width:18px;height:18px;padding:0 4px;border-radius:999px;background:#dc2626;color:#fff;font-size:10px;font-weight:800;line-height:1;">{{ $pendingSupportCount > 99 ? '99+' : $pendingSupportCount }}</span>
                            </a>
                        @endif
                    @endif

                    @if ($hasSupportChatsLink)
                        <a href="{{ route('support.chats.index') }}" class="nav-item {{ request()->routeIs('support.chats.*') ? 'active' : '' }}" title="Private Chats">
                            <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 10h8M8 14h5"/><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H7l-4 2 1.2-4A7.5 7.5 0 0 1 3 13.5v-2A7.5 7.5 0 0 1 10.5 4h2A7.5 7.5 0 0 1 20 11.5z"/></svg></span>
                            <span class="nav-label">Private Chats</span>
                            @php
                                $chatUnreadQuery = \App\Models\PrivateConversation::query()->whereNotNull('last_message_at');
                                if ($sidebarIsCounsellor) {
                                    $chatUnreadQuery->where('counsellor_user_id', auth()->id())
                                        ->where(function ($query) {
                                            $query->whereNull('counsellor_last_read_at')
                                                ->orWhereColumn('last_message_at', '>', 'counsellor_last_read_at');
                                        });
                                } else {
                                    $chatUnreadQuery->where('admin_user_id', auth()->id())
                                        ->where(function ($query) {
                                            $query->whereNull('admin_last_read_at')
                                                ->orWhereColumn('last_message_at', '>', 'admin_last_read_at');
                                        });
                                }
                                $supportUnreadChatCount = (int) $chatUnreadQuery->count();
                            @endphp
                            <span data-support-chat-badge aria-label="{{ $supportUnreadChatCount }} unread private chats" title="{{ $supportUnreadChatCount }} unread private chats" style="position:absolute;top:5px;right:8px;display:{{ $supportUnreadChatCount > 0 ? 'inline-flex' : 'none' }};align-items:center;justify-content:center;min-width:18px;height:18px;padding:0 4px;border-radius:999px;background:#dc2626;color:#fff;font-size:10px;font-weight:800;line-height:1;">{{ $supportUnreadChatCount > 99 ? '99+' : $supportUnreadChatCount }}</span>
                        </a>
                    @endif

                    @if ($hasNotificationsLink)
                        <a href="{{ route('notifications.center.index') }}" class="nav-item {{ request()->routeIs('notifications.center.*') ? 'active' : '' }}" title="Notifications" style="position:relative;">
                            <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg></span>
                            <span class="nav-label">Notifications</span>
                            @php $sidebarCount = (int) ($sidebarNotificationCount ?? 0); @endphp
                            <span id="notificationsUnreadBadge" data-notification-badge aria-live="polite" aria-label="{{ $sidebarCount }} unread notifications" style="position:absolute;top:5px;right:8px;display:{{ $sidebarCount > 0 ? 'inline-flex' : 'none' }};align-items:center;justify-content:center;min-width:18px;height:18px;padding:0 4px;border-radius:999px;background:#dc2626;color:#fff;font-size:10px;font-weight:800;line-height:1;">{{ $sidebarCount > 99 ? '99+' : $sidebarCount }}</span>
                        </a>
                    @endif

                    @if ($hasLoginHistoryLink)
                        <a href="{{ route('users.login-history.index') }}" class="nav-item {{ request()->routeIs('users.login-history.*') ? 'active' : '' }}" title="Login History">
                            <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 2.64-6.36L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l3 2"/></svg></span>
                            <span class="nav-label">Login History</span>
                        </a>
                    @endif
                </div>
            </div>
            @endif
        @endif
    </nav>

    <style>
        /* Minimal, compact accordion navigation; styles stay within the sidebar. */
        #appSidebar .sidebar-nav-group { width: 100%; margin: 2px 0; }
        #appSidebar .nav-group-toggle {
            width: 100%;
            min-width: 0;
            appearance: none;
            -webkit-appearance: none;
            border: 0 !important;
            box-shadow: none !important;
            font: inherit;
            text-align: left;
            cursor: pointer;
            background: transparent;
        }
        #appSidebar .nav-group-toggle:hover { background: rgba(100, 116, 139, .055); }
        #appSidebar .nav-group-toggle:focus-visible { outline: 2px solid rgba(37, 99, 235, .42); outline-offset: 2px; }
        #appSidebar .nav-group-chevron {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            margin-left: auto;
            flex: 0 0 18px;
            color: #78869a;
            transition: transform .16s ease, color .16s ease;
        }
        #appSidebar .nav-group-chevron svg { display: block; width: 15px; height: 15px; }
        #appSidebar .nav-group-toggle[aria-expanded="true"] .nav-group-chevron { transform: rotate(90deg); color: #64748b; }
        #appSidebar .nav-group-toggle.active,
        #appSidebar .sidebar-nav > .nav-item.active {
            background: rgba(37, 99, 235, .075) !important;
            color: #2563eb !important;
            border: 0 !important;
            box-shadow: none !important;
        }
        #appSidebar .sidebar-submenu {
            display: flex;
            flex-direction: column;
            gap: 2px;
            margin: 2px 0 8px 13px;
            padding: 2px 0 2px 10px;
            border-left: 1px solid rgba(148, 163, 184, .24);
        }
        #appSidebar .sidebar-submenu[hidden] { display: none !important; }
        #appSidebar .sidebar-submenu .nav-item {
            min-height: 36px;
            padding-top: 7px;
            padding-bottom: 7px;
            border-radius: 8px;
            font-size: .94em;
            box-shadow: none !important;
        }
        #appSidebar .sidebar-submenu .nav-item.active {
            background: rgba(37, 99, 235, .065) !important;
            color: #2563eb !important;
            border: 0 !important;
        }
        #appSidebar .sidebar-submenu .nav-icon svg { width: 16px; height: 16px; }
        #appSidebar .sidebar-nav-group.is-active > .nav-group-toggle { color: #2563eb; }
        #appSidebar[data-compact="true"] .sidebar-submenu { display: none !important; }
        #appSidebar[data-compact="true"] .nav-group-chevron { display: none !important; }
        #appSidebar[data-compact="true"] .nav-group-toggle { justify-content: center; }
        #appSidebar[data-compact="true"] .nav-label { display: none !important; }
        @media (prefers-reduced-motion: reduce) { #appSidebar .nav-group-chevron { transition: none; } }

        #appSidebar .sidebar-mobile-close { display:none; align-items:center; justify-content:center; width:38px; height:38px; border:1px solid #e2e8f0; border-radius:11px; background:#fff; color:#475569; cursor:pointer; flex:0 0 38px; }
        #appSidebar .sidebar-mobile-close svg { width:18px; height:18px; }
        .cc-mobile-topbar, .cc-mobile-backdrop { display:none; }
        @media (max-width: 900px) {
            html, body { max-width:100%; overflow-x:hidden; }
            .cc-mobile-topbar { display:flex; position:fixed; left:0; top:0; right:0; height:56px; align-items:center; gap:12px; padding:7px 13px; background:rgba(255,255,255,.97); border-bottom:1px solid #e8edf4; box-shadow:0 2px 10px rgba(15,23,42,.04); z-index:9997; backdrop-filter:blur(10px); }
            .cc-mobile-menu-button { display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; border:1px solid #dbe4f0; border-radius:11px; background:#fff; color:#1e40af; cursor:pointer; flex:0 0 40px; }
            .cc-mobile-menu-button svg { width:20px; height:20px; }
            .cc-mobile-topbar-label { color:#1e293b; font-size:14px; font-weight:700; letter-spacing:.01em; }
            .cc-mobile-backdrop.is-visible { display:block; position:fixed; inset:0; z-index:9998; background:rgba(15,23,42,.42); backdrop-filter:blur(1px); }
            #appSidebar.sidebar { display:flex !important; flex-direction:column !important; position:fixed !important; top:0 !important; left:0 !important; bottom:0 !important; right:auto !important; width:min(88vw, 300px) !important; min-width:0 !important; max-width:300px !important; flex:0 0 min(88vw, 300px) !important; height:100vh !important; height:100dvh !important; max-height:100dvh !important; margin:0 !important; z-index:9999 !important; overflow-x:hidden !important; overflow-y:auto !important; transform:translateX(-105%) !important; visibility:hidden !important; pointer-events:none !important; transition:transform .24s ease, visibility .24s ease !important; box-shadow:8px 0 30px rgba(15,23,42,.15) !important; background:#fff !important; }
            #appSidebar.sidebar.is-mobile-open { transform:translateX(0) !important; visibility:visible !important; pointer-events:auto !important; }
            #appSidebar .sidebar-toggle { display:none !important; }
            #appSidebar .sidebar-mobile-close { display:inline-flex !important; }
            #appSidebar .sidebar-header { flex-shrink:0; }
            #appSidebar .sidebar-nav { min-height:0; overflow-y:auto; overscroll-behavior:contain; }
            #appSidebar .sidebar-footer { flex-shrink:0; }

            /*
             * A desktop collapsed preference is stored on the body. On mobile
             * the sidebar is a full-width drawer, so never carry the icon-only
             * layout into the drawer. These overrides restore the brand, labels,
             * chevrons and account details without changing the desktop state.
             */
            body.sidebar-collapsed #appSidebar.sidebar {
                width:min(88vw, 300px) !important;
                min-width:0 !important;
                max-width:300px !important;
                flex-basis:min(88vw, 300px) !important;
            }
            body.sidebar-collapsed #appSidebar .sidebar-header {
                justify-content:space-between !important;
                gap:12px !important;
                padding-left:18px !important;
                padding-right:14px !important;
            }
            body.sidebar-collapsed #appSidebar .logo {
                display:flex !important;
                flex:1 1 auto !important;
                min-width:0 !important;
                width:auto !important;
                max-width:calc(100% - 52px) !important;
                padding:0 !important;
                opacity:1 !important;
                visibility:visible !important;
                overflow:visible !important;
            }
            body.sidebar-collapsed #appSidebar .logo-text {
                display:flex !important;
                flex-direction:column !important;
                width:auto !important;
                max-width:100% !important;
                opacity:1 !important;
                visibility:visible !important;
                overflow:visible !important;
            }
            body.sidebar-collapsed #appSidebar .brand-title,
            body.sidebar-collapsed #appSidebar .sidebar-user-info,
            body.sidebar-collapsed #appSidebar .sidebar-user-name,
            body.sidebar-collapsed #appSidebar .sidebar-user-role,
            body.sidebar-collapsed #appSidebar .nav-label {
                display:block !important;
                width:auto !important;
                max-width:100% !important;
                height:auto !important;
                margin:initial !important;
                padding:initial !important;
                opacity:1 !important;
                visibility:visible !important;
                overflow:visible !important;
                transform:none !important;
            }
            body.sidebar-collapsed #appSidebar .nav-item,
            body.sidebar-collapsed #appSidebar .nav-group-toggle,
            body.sidebar-collapsed #appSidebar .sidebar-account-item,
            body.sidebar-collapsed #appSidebar .sidebar-logout-button {
                justify-content:flex-start !important;
                padding-left:12px !important;
                padding-right:12px !important;
                text-align:left !important;
            }
            body.sidebar-collapsed #appSidebar .sidebar-user {
                justify-content:flex-start !important;
                align-items:center !important;
                gap:12px !important;
            }
            body.sidebar-collapsed #appSidebar .sidebar-user-info {
                display:flex !important;
                flex-direction:column !important;
                align-items:flex-start !important;
            }
            body.sidebar-collapsed #appSidebar .sidebar-user-avatar {
                flex:0 0 40px !important;
            }
            body.sidebar-collapsed #appSidebar .nav-icon {
                flex:0 0 20px !important;
                margin-right:12px !important;
            }
            body.sidebar-collapsed #appSidebar .nav-group-chevron {
                display:inline-flex !important;
                margin-left:auto !important;
            }
            body.sidebar-collapsed #appSidebar .sidebar-submenu:not([hidden]) {
                display:flex !important;
            }
            body.sidebar-collapsed #appSidebar .sidebar-submenu[hidden] {
                display:none !important;
            }
            body.sidebar-collapsed .main {
                width:100% !important;
                max-width:100% !important;
                min-width:0 !important;
                margin-left:0 !important;
                padding-top:56px !important;
            }
            #appSidebar[data-compact="true"] .nav-label { display:inline !important; }
            #appSidebar[data-compact="true"] .nav-group-chevron { display:inline-flex !important; }
            #appSidebar[data-compact="true"] .nav-group-toggle { justify-content:flex-start !important; }
            #appSidebar[data-compact="true"] .sidebar-submenu:not([hidden]) { display:flex !important; }
            #appSidebar[data-compact="true"] .sidebar-submenu[hidden] { display:none !important; }
            body.cc-mobile-sidebar-open { overflow:hidden !important; }
        }
        @media (min-width: 901px) { .cc-mobile-topbar, .cc-mobile-backdrop, #appSidebar .sidebar-mobile-close { display:none !important; } }
        @media (prefers-reduced-motion: reduce) { #appSidebar.sidebar { transition:none !important; } }

        /* ==========================================================
           RESIZABLE DESKTOP SIDEBAR
           The main content uses the same --sidebar-width variable,
           so it moves smoothly as the navigation is resized.
        ========================================================== */
        :root {
            --sidebar-width: 280px;
        }

        #appSidebar .sidebar-resize-handle {
            display: none;
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            z-index: 10020;
            width: 10px;
            border: 0;
            padding: 0;
            margin: 0;
            background: transparent;
            cursor: col-resize;
            touch-action: none;
            user-select: none;
            -webkit-user-select: none;
        }

        #appSidebar .sidebar-resize-handle::after {
            content: "";
            position: absolute;
            top: 50%;
            right: 3px;
            width: 2px;
            height: 54px;
            border-radius: 999px;
            background: transparent;
            transform: translateY(-50%);
            transition: background .15s ease, height .15s ease;
        }

        #appSidebar .sidebar-resize-handle:hover::after,
        #appSidebar .sidebar-resize-handle:focus-visible::after,
        body.sidebar-resizing #appSidebar .sidebar-resize-handle::after {
            height: 72px;
            background: #8ab4f8;
        }

        #appSidebar .sidebar-resize-handle:focus-visible {
            outline: 2px solid rgba(37, 99, 235, .5);
            outline-offset: -2px;
        }

        body.sidebar-resizing,
        body.sidebar-resizing * {
            cursor: col-resize !important;
            user-select: none !important;
            -webkit-user-select: none !important;
        }

        body.sidebar-resizing #appSidebar,
        body.sidebar-resizing .main {
            transition: none !important;
        }

        body.sidebar-collapsed #appSidebar .sidebar-resize-handle,
        #appSidebar[data-compact="true"] .sidebar-resize-handle {
            display: none !important;
        }

        @media (min-width: 901px) {
            #appSidebar .sidebar-resize-handle {
                display: block;
            }
        }

        @media (max-width: 900px) {
            #appSidebar .sidebar-resize-handle {
                display: none !important;
            }

            #appSidebar.sidebar,
            body.sidebar-collapsed #appSidebar.sidebar {
                width: min(92vw, 340px) !important;
                max-width: 340px !important;
                flex-basis: min(92vw, 340px) !important;
            }
        }

    </style>

    <script>
        (function () {
            const sidebar = document.getElementById('appSidebar');
            if (!sidebar || sidebar.dataset.groupNavigationReady === 'true') return;
            sidebar.dataset.groupNavigationReady = 'true';

            // Keep only one accordion group open at a time.
            sidebar.addEventListener('click', function (event) {
                const toggle = event.target.closest('[data-sidebar-group-toggle]');
                if (!toggle || !sidebar.contains(toggle)) return;

                const submenuId = toggle.getAttribute('aria-controls');
                const submenu = submenuId ? document.getElementById(submenuId) : null;
                if (!submenu) return;

                const shouldOpen = toggle.getAttribute('aria-expanded') !== 'true';
                sidebar.querySelectorAll('[data-sidebar-group-toggle]').forEach(function (otherToggle) {
                    const otherId = otherToggle.getAttribute('aria-controls');
                    const otherMenu = otherId ? document.getElementById(otherId) : null;
                    otherToggle.setAttribute('aria-expanded', 'false');
                    if (otherMenu) otherMenu.hidden = true;
                });

                if (shouldOpen) {
                    toggle.setAttribute('aria-expanded', 'true');
                    submenu.hidden = false;
                }
            });

            // Use the sidebar's actual rendered width to determine icon-only mode.
            // Do not infer compact mode from generic body/html classes: those can
            // be present while the sidebar is still full width, which would hide
            // all navigation labels in the expanded layout.
            const syncCompactState = function () {
                // The mobile drawer must always use the expanded navigation,
                // even if the user's desktop sidebar preference is collapsed.
                if (window.matchMedia('(max-width: 900px)').matches) {
                    sidebar.dataset.compact = 'false';
                    return;
                }

                const sidebarWidth = sidebar.getBoundingClientRect().width;
                sidebar.dataset.compact = (sidebarWidth > 0 && sidebarWidth < 150) ? 'true' : 'false';
            };
            syncCompactState();
            window.addEventListener('resize', syncCompactState, { passive: true });
            sidebar.addEventListener('transitionend', syncCompactState);
            const observer = new MutationObserver(syncCompactState);
            observer.observe(sidebar, { attributes: true, attributeFilter: ['class', 'style'] });
            observer.observe(document.body, { attributes: true, attributeFilter: ['class', 'style'] });
            const toggleButton = sidebar.querySelector('#sidebarToggle');
            if (toggleButton) {
                toggleButton.addEventListener('click', function () {
                    window.requestAnimationFrame(syncCompactState);
                    window.setTimeout(syncCompactState, 260);
                });
            }
        })();
    </script>

<script>
(function () {
    'use strict';
    const sidebar = document.getElementById('appSidebar');
    if (!sidebar || sidebar.dataset.mobileDrawerReady === 'true') return;
    sidebar.dataset.mobileDrawerReady = 'true';

    const topbar = document.createElement('div');
    topbar.className = 'cc-mobile-topbar';
    topbar.innerHTML = '<button type="button" class="cc-mobile-menu-button" id="ccMobileMenuOpen" aria-label="Open navigation menu" aria-controls="appSidebar" aria-expanded="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><span class="cc-mobile-topbar-label">CC Performance</span>';
    document.body.appendChild(topbar);

    const backdrop = document.createElement('div');
    backdrop.className = 'cc-mobile-backdrop';
    backdrop.id = 'ccMobileSidebarBackdrop';
    backdrop.setAttribute('aria-hidden', 'true');
    document.body.appendChild(backdrop);

    const opener = topbar.querySelector('#ccMobileMenuOpen');
    const closer = sidebar.querySelector('#mobileSidebarClose');
    const isMobile = () => window.matchMedia('(max-width: 900px)').matches;

    function closeMenu(restoreFocus) {
        sidebar.classList.remove('is-mobile-open');
        backdrop.classList.remove('is-visible');
        document.body.classList.remove('cc-mobile-sidebar-open');
        opener.setAttribute('aria-expanded', 'false');
        if (restoreFocus && isMobile()) opener.focus({ preventScroll: true });
    }
    function openMenu() {
        if (!isMobile()) return;
        sidebar.classList.add('is-mobile-open');
        backdrop.classList.add('is-visible');
        document.body.classList.add('cc-mobile-sidebar-open');
        opener.setAttribute('aria-expanded', 'true');
        if (closer) closer.focus({ preventScroll: true });
    }

    opener.addEventListener('click', openMenu);
    if (closer) closer.addEventListener('click', () => closeMenu(true));
    backdrop.addEventListener('click', () => closeMenu(true));
    sidebar.addEventListener('click', function (event) {
        const link = event.target.closest('a[href]');
        if (link && isMobile()) closeMenu(false);
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && sidebar.classList.contains('is-mobile-open')) closeMenu(true);
    });
    window.addEventListener('resize', function () {
        if (!isMobile()) closeMenu(false);
    }, { passive: true });
})();
</script>

    <button
        type="button"
        class="sidebar-resize-handle"
        id="sidebarResizeHandle"
        role="separator"
        aria-orientation="vertical"
        aria-label="Resize sidebar"
        aria-valuemin="250"
        aria-valuemax="420"
        aria-valuenow="280"
        title="Drag to widen or narrow the sidebar. Double-click to reset."
    ></button>

    <script>
        (function () {
            'use strict';

            const sidebar = document.getElementById('appSidebar');
            const handle = document.getElementById('sidebarResizeHandle');
            if (!sidebar || !handle || handle.dataset.resizeReady === 'true') return;
            handle.dataset.resizeReady = 'true';

            const root = document.documentElement;
            const minWidth = 250;
            const defaultWidth = 280;
            const absoluteMaxWidth = 420;
            const mobileQuery = window.matchMedia('(max-width: 900px)');
            const storageKey = 'cc-performance-sidebar-width';

            function getMaxWidth() {
                return Math.max(minWidth, Math.min(absoluteMaxWidth, Math.floor(window.innerWidth * 0.38)));
            }

            function isCollapsed() {
                return document.body.classList.contains('sidebar-collapsed')
                    || sidebar.dataset.compact === 'true';
            }

            function applyWidth(value, persist) {
                const parsed = Number(value);
                const safeValue = Number.isFinite(parsed) ? parsed : defaultWidth;
                const width = Math.max(minWidth, Math.min(getMaxWidth(), Math.round(safeValue)));

                root.style.setProperty('--sidebar-width', width + 'px');
                handle.setAttribute('aria-valuenow', String(width));

                if (persist) {
                    try {
                        window.localStorage.setItem(storageKey, String(width));
                    } catch (error) {
                        // Resizing remains usable if browser storage is unavailable.
                    }
                }

                return width;
            }

            let initialWidth = defaultWidth;
            try {
                const savedWidth = window.localStorage.getItem(storageKey);
                if (savedWidth !== null && savedWidth !== '') initialWidth = Number(savedWidth);
            } catch (error) {
                // Use the default width when browser storage is unavailable.
            }
            applyWidth(initialWidth, false);

            let dragging = false;
            let pointerId = null;
            let startX = 0;
            let startWidth = defaultWidth;

            function stopDragging() {
                if (!dragging) return;
                dragging = false;
                document.body.classList.remove('sidebar-resizing');
                try {
                    if (pointerId !== null && handle.hasPointerCapture(pointerId)) {
                        handle.releasePointerCapture(pointerId);
                    }
                } catch (error) {
                    // Pointer capture may already have been released by the browser.
                }
                pointerId = null;
                try {
                    window.localStorage.setItem(storageKey, String(Math.round(sidebar.getBoundingClientRect().width)));
                } catch (error) {
                    // Keep the current width for this page even without storage.
                }
            }

            handle.addEventListener('pointerdown', function (event) {
                if (mobileQuery.matches || isCollapsed() || event.button !== 0) return;
                event.preventDefault();
                dragging = true;
                pointerId = event.pointerId;
                startX = event.clientX;
                startWidth = sidebar.getBoundingClientRect().width;
                document.body.classList.add('sidebar-resizing');
                try {
                    handle.setPointerCapture(pointerId);
                } catch (error) {
                    // Document-level pointer events still allow the resize to finish.
                }
            });

            handle.addEventListener('pointermove', function (event) {
                if (!dragging || (pointerId !== null && event.pointerId !== pointerId)) return;
                applyWidth(startWidth + (event.clientX - startX), false);
            });

            handle.addEventListener('pointerup', stopDragging);
            handle.addEventListener('pointercancel', stopDragging);
            handle.addEventListener('lostpointercapture', stopDragging);

            handle.addEventListener('keydown', function (event) {
                if (mobileQuery.matches || isCollapsed()) return;
                const currentWidth = sidebar.getBoundingClientRect().width;
                let nextWidth = currentWidth;

                if (event.key === 'ArrowRight') nextWidth += 16;
                else if (event.key === 'ArrowLeft') nextWidth -= 16;
                else if (event.key === 'Home') nextWidth = minWidth;
                else if (event.key === 'End') nextWidth = getMaxWidth();
                else return;

                event.preventDefault();
                applyWidth(nextWidth, true);
            });

            handle.addEventListener('dblclick', function (event) {
                event.preventDefault();
                applyWidth(defaultWidth, true);
            });

            window.addEventListener('resize', function () {
                const currentWidth = parseFloat(getComputedStyle(root).getPropertyValue('--sidebar-width')) || defaultWidth;
                applyWidth(currentWidth, false);
            }, { passive: true });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') stopDragging();
            });
        })();
    </script>

    {{-- =========================================================
         ACCOUNT / USER AREA
    ========================================================== --}}
    <div class="sidebar-footer">

        <div class="sidebar-user">

            <div class="sidebar-user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="sidebar-user-info">
                <div class="sidebar-user-name">
                    {{ auth()->user()->name }}
                </div>

                <div class="sidebar-user-role">
                    @switch(auth()->user()->role)
                        @case(\App\UserRole::SUPER_ADMIN)
                            Super Admin
                            @break

                        @case(\App\UserRole::ADMIN)
                            Admin / TL
                            @break

                        @case(\App\UserRole::MIS)
                            MIS
                            @break

                        @case(\App\UserRole::COUNSELLOR)
                            Counsellor
                            @break

                        @case(\App\UserRole::QA)
                            QA
                            @break

                        @default
                            User
                    @endswitch
                </div>
            </div>

        </div>


        {{-- Profile --}}
        @if ($sidebarCan('profile.manage'))
        <a
            href="{{ route('profile.edit') }}"
            class="nav-item sidebar-account-item {{ request()->routeIs('profile.*') ? 'active' : '' }}"
            title="My Profile"
        >
            <span class="nav-icon">
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <circle cx="12" cy="8" r="3.5"/>
                    <path d="M5 20c.8-3.4 3.1-5.2 7-5.2s6.2 1.8 7 5.2"/>
                </svg>
            </span>

            <span class="nav-label">
                My Profile
            </span>
        </a>
        @endif


        {{-- Logout --}}
        <form
            method="POST"
            action="{{ route('logout') }}"
            class="sidebar-logout-form"
        >
            @csrf

            <button
                type="submit"
                class="nav-item sidebar-account-item sidebar-logout-button"
                title="Log Out"
            >
                <span class="nav-icon">
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M10 17l5-5-5-5"/>
                        <path d="M15 12H3"/>
                        <path d="M20 4v16"/>
                    </svg>
                </span>

                <span class="nav-label">
                    Log Out
                </span>
            </button>
        </form>

    </div>

</aside>