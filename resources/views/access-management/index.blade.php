@extends('layouts.app')

@section('title', 'Access & Permissions')

@section('content')
<style>
    .access-page{
        --ap-navy:#17345d;--ap-blue:#2864d7;--ap-blue-dark:#1d4fae;
        --ap-line:#e3eaf3;--ap-soft:#f6f9fd;--ap-text:#263d59;--ap-muted:#71839a;
        color:var(--ap-text);font-size:13px;font-weight:400;line-height:1.45;font-synthesis:none;
    }
    .access-page,.access-page *,.access-page *::before,.access-page *::after{box-sizing:border-box;font-weight:400!important;}
    .access-page h1,.access-page h2,.access-page h3,.access-page strong,.access-page b,.access-page th{font-weight:500!important;}
    .access-head{display:flex;justify-content:space-between;align-items:center;gap:20px;margin-bottom:16px;padding:21px 24px;border:1px solid rgba(255,255,255,.08);border-radius:15px;background:linear-gradient(112deg,#172f54 0%,#244d82 100%);color:#fff;box-shadow:0 8px 22px rgba(23,52,93,.10);}
    .access-head .eyebrow{margin:0 0 6px;color:#c9ddf8;font-size:10px;letter-spacing:.12em;text-transform:uppercase;}
    .access-head h1{margin:0;color:#fff;font-size:24px;line-height:1.2;letter-spacing:-.025em;}
    .access-head p{margin:7px 0 0;color:rgba(255,255,255,.82);font-size:12px;}
    .access-actions{display:flex;flex-wrap:wrap;gap:8px;align-items:center;}
    .access-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:36px;padding:0 13px;border:1px solid #d5e0ee;border-radius:8px;background:#fff;color:#284e7b;text-decoration:none;font:inherit;font-size:12px;line-height:1;cursor:pointer;transition:background .15s ease,border-color .15s ease,transform .15s ease;}
    .access-btn:hover{background:#f4f8fd;border-color:#b8cbe3;color:#173f70;}
    .access-btn:focus-visible,.access-tabs a:focus-visible,.access-role-switch a:focus-visible,.access-page input:focus-visible,.access-page select:focus-visible{outline:3px solid rgba(50,112,220,.20);outline-offset:2px;}
    .access-btn.primary{background:var(--ap-blue);color:#fff;border-color:var(--ap-blue);}
    .access-btn.primary:hover{background:var(--ap-blue-dark);border-color:var(--ap-blue-dark);}
    .access-btn.dark{background:rgba(255,255,255,.10);color:#fff;border-color:rgba(255,255,255,.34);}
    .access-btn.dark:hover{background:rgba(255,255,255,.18);border-color:rgba(255,255,255,.55);}
    .access-summary{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:16px;}
    .access-stat{position:relative;min-height:82px;padding:14px 16px;border:1px solid var(--ap-line);border-radius:11px;background:#fff;box-shadow:0 2px 8px rgba(27,55,91,.025);}
    .access-stat .label{color:var(--ap-muted);font-size:10px;letter-spacing:.07em;text-transform:uppercase;}
    .access-stat .value{margin-top:6px;color:var(--ap-navy);font-size:25px;line-height:1.1;font-variant-numeric:tabular-nums;}
    .access-tabs{display:flex;gap:4px;width:max-content;max-width:100%;margin-bottom:14px;padding:4px;border:1px solid var(--ap-line);border-radius:10px;background:#f2f6fb;overflow:auto;}
    .access-tabs a{display:inline-flex;align-items:center;min-height:35px;padding:0 15px;border-radius:7px;color:#63758d;text-decoration:none;white-space:nowrap;font-size:12px;transition:background .15s ease,color .15s ease;}
    .access-tabs a:hover{color:#244d7d;background:rgba(255,255,255,.65);}
    .access-tabs a.active{background:#fff;color:#1d477d;box-shadow:0 1px 4px rgba(30,64,110,.10);}
    .access-panel{border:1px solid var(--ap-line);border-radius:12px;background:#fff;overflow:hidden;box-shadow:0 3px 12px rgba(27,55,91,.025);}
    .access-panel-head{display:flex;justify-content:space-between;align-items:center;gap:16px;padding:16px 18px;border-bottom:1px solid var(--ap-line);background:#fbfcfe;}
    .access-panel-head h2{margin:0;color:#17365e;font-size:15px;line-height:1.3;}
    .access-panel-head p{margin:5px 0 0;color:var(--ap-muted);font-size:11.5px;}
    .access-toolbar{display:flex;gap:9px;align-items:center;padding:13px 16px;border-bottom:1px solid var(--ap-line);background:#fff;}
    .access-input,.access-select{height:36px;border:1px solid #d7e1ed;border-radius:8px;padding:0 11px;background:#fff;color:#2e4562;font:inherit;font-size:12px;min-width:0;}
    .access-input{width:min(360px,100%);}
    .access-input::placeholder{color:#98a6b8;}
    .access-table-wrap{overflow:auto;}
    .access-table{width:100%;border-collapse:separate;border-spacing:0;min-width:900px;}
    .access-table th{position:sticky;top:0;z-index:1;padding:11px 13px;text-align:left;color:#71839a;background:#f6f9fd;border-bottom:1px solid var(--ap-line);font-size:10px;letter-spacing:.055em;text-transform:uppercase;white-space:nowrap;}
    .access-table td{padding:12px 13px;border-bottom:1px solid #edf1f6;vertical-align:middle;color:#354c67;font-size:11.5px;}
    .access-table tbody tr:hover td{background:#fbfdff;}
    .access-table tr:last-child td{border-bottom:0;}
    .access-user{color:#19395f;font-size:12px;}
    .access-sub{display:block;margin-top:3px;color:#8796a9;font-size:10px;line-height:1.35;}
    .access-pill{display:inline-flex;align-items:center;min-height:22px;padding:2px 9px;border:1px solid transparent;border-radius:999px;background:#edf4ff;color:#315c92;font-size:10px;white-space:nowrap;}
    .access-pill.green{background:#eaf7ef;color:#23764a;border-color:#d7efdf;}
    .access-pill.gray{background:#f1f3f6;color:#657386;border-color:#e8ebef;}
    .access-pill.amber{background:#fff6e5;color:#95690f;border-color:#f7e8c4;}
    .access-row-link{color:#2563c8;text-decoration:none;font-size:11px;white-space:nowrap;}
    .access-row-link:hover{text-decoration:underline;}
    .access-note{padding:12px 16px;color:#71839b;font-size:11px;line-height:1.5;background:#fafcff;border-top:1px solid var(--ap-line);}
    .access-role-switch{display:flex;gap:6px;flex-wrap:wrap;align-items:center;justify-content:flex-end;}
    .access-role-switch .access-btn{min-height:34px;padding:0 13px;}
    .access-template-intro{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 18px;background:#fff;border-bottom:1px solid #edf1f6;}
    .access-template-intro p{margin:0;color:#71839a;font-size:11px;}
    .access-template-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;padding:14px;background:#f7f9fc;}
    .access-module{min-width:0;border:1px solid #e4eaf2;border-radius:10px;background:#fff;overflow:hidden;box-shadow:0 1px 3px rgba(27,55,91,.025);}
    .access-module-title{display:flex;align-items:center;justify-content:space-between;gap:8px;min-height:39px;padding:9px 13px;background:#f7faff;border-bottom:1px solid #e9eff6;color:#244a75;font-size:12px;}
    .access-module-title::after{content:'MODULE';font-size:8px;letter-spacing:.08em;color:#99a8ba;}
    .access-permission-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 14px;padding:5px 13px;}
    .access-permission{display:flex!important;align-items:flex-start;gap:10px;width:100%;min-width:0;min-height:58px;margin:0;padding:11px 2px;border-bottom:1px solid #f0f3f7;cursor:pointer;}
    .access-permission:nth-last-child(-n+2){border-bottom:0;}
    .access-permission input[type="checkbox"]{display:block!important;position:relative!important;flex:0 0 17px!important;width:17px!important;min-width:17px!important;max-width:17px!important;height:17px!important;min-height:17px!important;max-height:17px!important;margin:1px 0 0!important;padding:0!important;appearance:none!important;-webkit-appearance:none!important;border:1.5px solid #b8c6d8!important;border-radius:5px!important;background:#fff!important;box-shadow:none!important;cursor:pointer;}
    .access-permission input[type="checkbox"]:checked{border-color:#2864d7!important;background:#2864d7!important;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath d='m3.2 8.2 3 3 6.6-6.5' fill='none' stroke='%23fff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E")!important;background-size:13px 13px!important;background-position:center!important;background-repeat:no-repeat!important;}
    .access-permission input[type="checkbox"]:focus-visible{outline:3px solid rgba(40,100,215,.2)!important;outline-offset:2px;}
    .access-permission-label{display:block;color:#29425f;font-size:12px;line-height:1.35;}
    .access-permission-description{display:block;margin-top:4px;color:#8493a7;font-size:10px;line-height:1.45;}
    .access-savebar{display:flex;align-items:flex-end;gap:12px;flex-wrap:wrap;padding:15px 18px;background:#fff;border-top:1px solid var(--ap-line);}
    .access-reason{display:block;flex:1;min-width:260px;color:#71839b;font-size:10px;}
    .access-reason input{display:block!important;width:100%!important;height:37px!important;margin-top:6px;padding:0 11px!important;border:1px solid #d7e1ed!important;border-radius:8px!important;background:#fff!important;color:#2e4562!important;font:inherit!important;font-size:12px!important;}
    .access-flash{margin:0 0 13px;padding:11px 14px;border:1px solid #cce8d5;border-radius:8px;background:#f0faf3;color:#27744a;font-size:12px;}
    .access-error{margin:0 0 13px;padding:11px 14px;border:1px solid #f3d0d0;border-radius:8px;background:#fff6f6;color:#a43b3b;font-size:12px;}
    .access-page [hidden]{display:none!important;}
    @media(max-width:1050px){.access-template-grid{grid-template-columns:1fr;}}
    @media(max-width:760px){.access-head{align-items:flex-start;flex-direction:column;padding:18px}.access-summary{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.access-stat{min-height:76px;padding:12px}.access-tabs{width:100%}.access-toolbar{flex-wrap:wrap}.access-input{width:100%}.access-panel-head{align-items:flex-start;flex-direction:column}.access-role-switch{justify-content:flex-start}.access-permission-list{grid-template-columns:1fr}.access-permission:nth-last-child(-n+2){border-bottom:1px solid #f0f3f7}.access-permission:last-child{border-bottom:0}.access-savebar{align-items:stretch}.access-reason{min-width:100%}.access-savebar .access-btn{width:100%;}}
</style>

<div class="access-page">
    <header class="access-head">
        <div>
            <p class="eyebrow">Administration / Security</p>
            <h1>Access &amp; Permissions</h1>
            <p>Control module access using role templates and account-level exceptions.</p>
        </div>
        <div class="access-actions">
            <a class="access-btn dark" href="{{ route('access-management.export.register') }}">↓ Access Register</a>
            <a class="access-btn dark" href="{{ route('access-management.export.audit') }}">↓ Change History</a>
        </div>
    </header>

    @if (session('success'))<div class="access-flash">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="access-error">{{ $errors->first() }}</div>@endif

    <section class="access-summary">
        <div class="access-stat"><div class="label">Total accounts</div><div class="value">{{ $users->count() }}</div></div>
        <div class="access-stat"><div class="label">Active accounts</div><div class="value">{{ $users->where('is_active', true)->count() }}</div></div>
        <div class="access-stat"><div class="label">Inactive accounts</div><div class="value">{{ $users->where('is_active', false)->count() }}</div></div>
        <div class="access-stat"><div class="label">Custom access profiles</div><div class="value">{{ $users->where('permission_overrides_count', '>', 0)->count() }}</div></div>
    </section>

    <nav class="access-tabs" aria-label="Access management sections">
        <a href="{{ route('access-management.index', ['tab' => 'users']) }}" class="{{ $tab === 'users' ? 'active' : '' }}">User Access Register</a>
        <a href="{{ route('access-management.index', ['tab' => 'roles', 'role' => $selectedRole]) }}" class="{{ $tab === 'roles' ? 'active' : '' }}">Role Templates</a>
        <a href="{{ route('access-management.index', ['tab' => 'audit']) }}" class="{{ $tab === 'audit' ? 'active' : '' }}">Access Audit</a>
    </nav>

    @if ($tab === 'users')
        <section class="access-panel">
            <div class="access-panel-head">
                <div><h2>User Access Register</h2><p>Access is bounded by the account's existing role. Team assignments remain in User Management.</p></div>
            </div>
            <div class="access-toolbar">
                <input type="search" class="access-input" id="accessUserSearch" placeholder="Search by user, email, role or team..." aria-label="Search users">
                <select class="access-select" id="accessStatusFilter" aria-label="Filter by status"><option value="">All statuses</option><option value="active">Active</option><option value="inactive">Inactive</option></select>
                <select class="access-select" id="accessRoleFilter" aria-label="Filter by role"><option value="">All roles</option><option value="super_admin">Super Admin</option><option value="admin">Admin / TL</option><option value="mis">MIS</option><option value="qa">QA</option><option value="counsellor">Counsellor</option></select>
            </div>
            <div class="access-table-wrap">
                <table class="access-table" id="accessUsersTable">
                    <thead><tr><th>User</th><th>Role</th><th>Status</th><th>Dashboard</th><th>Assigned teams</th><th>Access type</th><th>Last login</th><th>Last permission change</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($users as $user)
                        @php
                            $roleValue = $user->role instanceof \BackedEnum ? $user->role->value : (string) $user->role;
                            $roleText = ['super_admin' => 'Super Admin', 'admin' => 'Admin / TL', 'mis' => 'MIS', 'qa' => 'QA', 'counsellor' => 'Counsellor'][$roleValue] ?? $roleValue;
                            $dashboardPermission = [
                                'admin' => 'dashboard.admin.view',
                                'mis' => 'dashboard.mis.view',
                                'qa' => 'dashboard.qa.view',
                                'counsellor' => 'dashboard.counsellor.view',
                            ][$roleValue] ?? null;
                            $dashboardText = !$user->is_active
                                ? 'Inactive'
                                : ($roleValue === 'super_admin'
                                    ? 'Super Admin'
                                    : (($dashboardPermission && $user->canAccessPermission($dashboardPermission))
                                        ? (['admin' => 'Admin', 'mis' => 'MIS', 'qa' => 'QA', 'counsellor' => 'Counsellor'][$roleValue] ?? '—')
                                        : 'Restricted'));
                            $lastLogin = $user->login_sessions_max_login_at ? \Illuminate\Support\Carbon::parse($user->login_sessions_max_login_at)->timezone(config('app.timezone'))->format('d M Y, h:i A') : '—';
                            $lastChangeRaw = max((string) ($user->access_audit_logs_max_created_at ?? ''), (string) ($roleTemplateChanges[$roleValue] ?? ''));
                            $lastChange = $lastChangeRaw !== '' ? \Illuminate\Support\Carbon::parse($lastChangeRaw)->timezone(config('app.timezone'))->format('d M Y, h:i A') : '—';
                            $teamText = $user->teams->pluck('name')->implode(', ');
                            $statusText = $user->is_active ? 'active' : 'inactive';
                            $roleCount = (int) ($user->permission_overrides_count ?? 0);
                        @endphp
                        <tr data-search="{{ strtolower($user->name.' '.$user->email.' '.$roleText.' '.$teamText) }}" data-status="{{ $statusText }}" data-role="{{ $roleValue }}">
                            <td><span class="access-user">{{ $user->name }}</span><span class="access-sub">{{ $user->email }}</span></td>
                            <td>{{ $roleText }}</td>
                            <td><span class="access-pill {{ $user->is_active ? 'green' : 'gray' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td>{{ $dashboardText }}</td>
                            <td>{{ $teamText ?: '—' }}</td>
                            <td><span class="access-pill {{ $roleCount > 0 ? 'amber' : 'gray' }}">{{ $roleCount > 0 ? 'Custom ('.$roleCount.')' : 'Role default' }}</span></td>
                            <td>{{ $lastLogin }}</td>
                            <td>{{ $lastChange }}</td>
                            <td>
                                @if (!$user->isSuperAdmin())
                                    <a class="access-row-link" href="{{ route('access-management.users.edit', $user) }}">Manage access →</a>
                                @else
                                    <span class="access-sub">Protected</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="access-note">Super Admin is a protected recovery role. Account role changes, account status and team membership remain managed in User Management.</div>
        </section>
    @elseif ($tab === 'roles')
        <section class="access-panel">
            <div class="access-panel-head">
                <div><h2>Role Templates</h2><p>{{ $roleAccountCount }} account(s) currently use this role. Changes apply to inherited permissions; individual overrides remain unchanged.</p></div>
                <div class="access-role-switch">
                    @foreach ($roles as $roleOption)
                        <a class="access-btn {{ $selectedRole === $roleOption ? 'primary' : '' }}" href="{{ route('access-management.index', ['tab' => 'roles', 'role' => $roleOption]) }}">{{ ['admin' => 'Admin / TL', 'mis' => 'MIS', 'qa' => 'QA', 'counsellor' => 'Counsellor'][$roleOption] }}</a>
                    @endforeach
                </div>
            </div>
            <div class="access-template-intro">
                <p>Select the default capabilities available to this role. Individual account overrides are kept separate.</p>
            </div>
            <form method="POST" action="{{ route('access-management.role-templates.update') }}">
                @csrf @method('PUT')
                <input type="hidden" name="role" value="{{ $selectedRole }}">
                <div class="access-template-grid">
                @foreach ($templatePermissions->groupBy('module') as $module => $modulePermissions)
                    <div class="access-module">
                        <div class="access-module-title">{{ $module }}</div>
                        <div class="access-permission-list">
                            @foreach ($modulePermissions as $permission)
                                <label class="access-permission">
                                    <input type="checkbox" name="allowed[]" value="{{ $permission->id }}" {{ $permission->role_default ? 'checked' : '' }}>
                                    <span><span class="access-permission-label">{{ $permission->label }}</span><span class="access-permission-description">{{ $permission->description }}</span></span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                </div>
                <div class="access-savebar">
                    <label class="access-reason">Reason for template change
                        <input type="text" name="reason" minlength="8" maxlength="500" required placeholder="e.g. Reduce report export access for this role">
                    </label>
                    <button type="submit" class="access-btn primary">Save role template</button>
                </div>
            </form>
            <div class="access-note">Role templates cannot grant permissions outside the role's current application boundaries. Super Admin is protected and is not editable here.</div>
        </section>
    @else
        <section class="access-panel">
            <div class="access-panel-head">
                <div><h2>Access Change History</h2><p>Records every individual override and role-template permission change.</p></div>
                <a class="access-btn" href="{{ route('access-management.export.audit') }}">↓ Export audit</a>
            </div>
            <div class="access-table-wrap">
                <table class="access-table" style="min-width:900px">
                    <thead><tr><th>Changed at</th><th>Changed by</th><th>Target</th><th>Role</th><th>Permission</th><th>Change</th><th>Previous</th><th>New</th><th>Reason</th></tr></thead>
                    <tbody>
                    @forelse ($auditLogs as $log)
                        @php $roleValue = (string) $log->target_role; @endphp
                        <tr>
                            <td>{{ $log->created_at?->timezone(config('app.timezone'))->format('d M Y, h:i A') }}</td>
                            <td>{{ $log->actor?->name ?? 'Deleted user' }}<span class="access-sub">{{ $log->actor?->email }}</span></td>
                            <td>{{ $log->targetUser?->name ?? 'Role template' }}<span class="access-sub">{{ $log->targetUser?->email }}</span></td>
                            <td>{{ ['super_admin' => 'Super Admin', 'admin' => 'Admin / TL', 'mis' => 'MIS', 'qa' => 'QA', 'counsellor' => 'Counsellor'][$roleValue] ?? $roleValue }}</td>
                            <td>{{ $log->permission?->label ?? ($log->metadata['permission_label'] ?? '—') }}</td>
                            <td>{{ str_replace('_', ' ', $log->action) }}</td>
                            <td>{{ $log->previous_value ?? '—' }}</td>
                            <td>{{ $log->new_value ?? '—' }}</td>
                            <td>{{ $log->reason ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="9" style="padding:24px;text-align:center;color:#8594a8">No access changes have been recorded yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div style="padding:12px 14px">{{ $auditLogs->links() }}</div>
        </section>
    @endif
</div>

@if ($tab === 'users')
<script>
(function () {
    const search = document.getElementById('accessUserSearch');
    const status = document.getElementById('accessStatusFilter');
    const role = document.getElementById('accessRoleFilter');
    const rows = Array.from(document.querySelectorAll('#accessUsersTable tbody tr'));
    function filterRows() {
        const term = (search.value || '').trim().toLowerCase();
        const statusValue = status.value;
        const roleValue = role.value;
        rows.forEach((row) => {
            const matches = (!term || row.dataset.search.includes(term))
                && (!statusValue || row.dataset.status === statusValue)
                && (!roleValue || row.dataset.role === roleValue);
            row.hidden = !matches;
        });
    }
    search.addEventListener('input', filterRows);
    status.addEventListener('change', filterRows);
    role.addEventListener('change', filterRows);
})();
</script>
@endif
@endsection
