@extends('layouts.app')

@section('title', 'Manage Account Access')

@section('content')
<style>
    .access-edit{--ae-line:#e2eaf3;--ae-text:#263d59;--ae-muted:#71839a;color:var(--ae-text);font-size:12px;font-weight:400;line-height:1.45;}
    .access-edit,.access-edit *,.access-edit *::before,.access-edit *::after{box-sizing:border-box;font-weight:400!important;}
    .access-edit h1,.access-edit h2,.access-edit strong,.access-edit b,.access-edit th{font-weight:500!important;}
    .ae-head{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:16px;padding:20px 22px;border-radius:14px;background:linear-gradient(112deg,#172f54,#244d82);color:#fff;box-shadow:0 8px 20px rgba(23,52,93,.09);}
    .ae-head h1{margin:0;color:#fff;font-size:22px;line-height:1.25;}.ae-head p{margin:6px 0 0;color:#d3e3f7;font-size:12px;}
    .ae-btn{display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:0 13px;border:1px solid #d8e3f0;border-radius:8px;background:#fff;color:#244a82;text-decoration:none;font:inherit;font-size:12px;cursor:pointer;}
    .ae-btn:hover{background:#f4f8fd;border-color:#b8cbe3;}.ae-btn:focus-visible,.ae-select:focus-visible,.ae-reason input:focus-visible{outline:3px solid rgba(50,112,220,.20);outline-offset:2px;}
    .ae-btn.primary{background:#2864d7;border-color:#2864d7;color:#fff;}.ae-btn.primary:hover{background:#1d4fae;}.ae-btn.danger{border-color:#f0cccc;color:#a33b3b;background:#fffafa;}
    .ae-card{margin-bottom:14px;border:1px solid var(--ae-line);border-radius:11px;background:#fff;overflow:hidden;box-shadow:0 2px 9px rgba(27,55,91,.025);}
    .ae-meta{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;padding:15px;}
    .ae-meta-item{min-width:0;padding:11px 12px;border:1px solid #edf1f6;border-radius:8px;background:#f8fafd;}.ae-meta-item small{display:block;color:#7e8da2;font-size:10px;text-transform:uppercase;letter-spacing:.05em;}.ae-meta-item span{display:block;margin-top:6px;color:#243b59;font-size:12px;overflow-wrap:anywhere;}
    .ae-section-title{padding:12px 15px;background:#f7faff;border-bottom:1px solid var(--ae-line);color:#244a75;font-size:12px;}
    .ae-perm-row{display:grid;grid-template-columns:minmax(0,1fr) 150px 100px 100px;gap:12px;align-items:center;padding:12px 15px;border-bottom:1px solid #eff3f8;}.ae-perm-row:last-child{border-bottom:0;}
    .ae-label{color:#29425f;font-size:12px;}.ae-description{display:block;margin-top:4px;color:#8493a7;font-size:10px;line-height:1.45;}
    .ae-select{width:100%;height:35px;padding:0 9px;border:1px solid #d8e3f0;border-radius:7px;background:#fff;color:#34516f;font:inherit;font-size:12px;}
    .ae-status{font-size:10px;color:#71839a;white-space:nowrap;}.ae-status.allowed{color:#23804f;}.ae-status.denied{color:#a33b3b;}
    .ae-form-foot{display:flex;gap:12px;align-items:end;flex-wrap:wrap;padding:15px;background:#fbfcfe;}
    .ae-reason{flex:1;min-width:250px;color:#71839b;font-size:10px;}.ae-reason label{display:block;}.ae-reason input{display:block!important;width:100%!important;height:36px!important;margin-top:6px;padding:0 10px!important;border:1px solid #d8e3f0!important;border-radius:7px!important;background:#fff!important;color:#34516f!important;font:inherit!important;font-size:12px!important;}
    .ae-note{padding:12px 15px;color:#71839b;font-size:11px;line-height:1.5;border-top:1px solid var(--ae-line);background:#fbfdff;}
    .ae-flash{margin-bottom:13px;padding:11px 14px;border:1px solid #cce8d5;border-radius:8px;background:#f0faf3;color:#27744a;font-size:12px;}
    .ae-error{margin-bottom:13px;padding:11px 14px;border:1px solid #f3d0d0;border-radius:8px;background:#fff6f6;color:#a43b3b;font-size:12px;}
    @media(max-width:900px){.ae-perm-row{grid-template-columns:minmax(0,1fr) 140px;}.ae-perm-row .ae-status{display:none;}}
    @media(max-width:760px){.ae-head{align-items:flex-start;flex-direction:column;padding:18px}.ae-meta{grid-template-columns:repeat(2,minmax(0,1fr))}.ae-perm-row{grid-template-columns:minmax(0,1fr);gap:8px}.ae-perm-row .ae-status{display:inline-block}.ae-form-foot .ae-btn{width:100%;}}
</style>

<div class="access-edit">
    <header class="ae-head">
        <div><h1>Account Access</h1><p>Individual access settings for {{ $user->name }}. Role: {{ ['admin' => 'Admin / TL', 'mis' => 'MIS', 'qa' => 'QA', 'counsellor' => 'Counsellor'][$role] ?? $role }}.</p></div>
        <a class="ae-btn" href="{{ route('access-management.index', ['tab' => 'users']) }}">← Back to register</a>
    </header>

    @if (session('success'))<div class="ae-flash">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="ae-error">{{ $errors->first() }}</div>@endif

    <section class="ae-card">
        <div class="ae-meta">
            <div class="ae-meta-item"><small>Account</small><span>{{ $user->name }}</span></div>
            <div class="ae-meta-item"><small>Email</small><span>{{ $user->email }}</span></div>
            <div class="ae-meta-item"><small>Account status</small><span>{{ $user->is_active ? 'Active' : 'Inactive' }}</span></div>
            <div class="ae-meta-item"><small>Assigned teams</small><span>{{ $teamNames->isNotEmpty() ? $teamNames->implode(', ') : 'No team assignment' }}</span></div>
        </div>
        <div class="ae-note">The system role remains {{ ['admin' => 'Admin / TL', 'mis' => 'MIS', 'qa' => 'QA', 'counsellor' => 'Counsellor'][$role] ?? $role }} and is changed only through User Management. Functional groups may add approved operational capabilities, but never platform administration or extra team scope. Team assignments remain controlled in User Management.</div>
    </section>

    <section class="ae-card">
        <div class="ae-section-title">Functional access groups</div>
        <div class="ae-meta">
            @foreach ($functionalGroupLabels as $groupKey => $groupDefinition)
                @php $groupEnabled = $user->isSuperAdmin() || in_array('management_oversight', $assignedFunctionalGroups, true) || in_array($groupKey, $assignedFunctionalGroups, true); @endphp
                <div class="ae-meta-item"><small>{{ $groupDefinition['label'] }}</small><span>{{ $groupEnabled ? 'Enabled' : 'Not assigned' }}</span></div>
            @endforeach
        </div>
        <div class="ae-note">These groups are managed from the Access Control matrix. Detailed Inherit / Allow / Deny settings below can still make an individual exception. A Deny always blocks that permission.</div>
    </section>

    <form method="POST" action="{{ route('access-management.users.update', $user) }}">
        @csrf @method('PATCH')
        @foreach ($permissions->groupBy('module') as $module => $modulePermissions)
            <section class="ae-card">
                <div class="ae-section-title">{{ $module }}</div>
                @foreach ($modulePermissions as $permission)
                    @php
                        $overrideValue = $permission->override_effect ?: 'inherit';
                        $effectiveLabel = $permission->effective_access ? 'Allowed' : 'Restricted';
                        $statusClass = $permission->effective_access ? 'allowed' : 'denied';
                    @endphp
                    <div class="ae-perm-row">
                        <div><div class="ae-label">{{ $permission->label }}</div><span class="ae-description">{{ $permission->description }}</span></div>
                        <select class="ae-select" name="permissions[{{ $permission->id }}]" aria-label="{{ $permission->label }} access">
                            <option value="inherit" {{ $overrideValue === 'inherit' ? 'selected' : '' }}>Inherit</option>
                            <option value="allow" {{ $overrideValue === 'allow' ? 'selected' : '' }}>Allow</option>
                            <option value="deny" {{ $overrideValue === 'deny' ? 'selected' : '' }}>Deny</option>
                        </select>
                        <span class="ae-status">{{ $permission->access_source_label }}: {{ $permission->role_default ? 'Allow' : 'Deny' }}</span>
                        <span class="ae-status {{ $statusClass }}">{{ $effectiveLabel }}</span>
                    </div>
                @endforeach
            </section>
        @endforeach

        <section class="ae-card">
            <div class="ae-form-foot">
                <div class="ae-reason"><label for="accessReason">Reason for this access change</label><input id="accessReason" type="text" name="reason" minlength="8" maxlength="500" required placeholder="Enter a short reason for audit history"></div>
                <button class="ae-btn primary" type="submit">Save permissions</button>
            </div>
            <div class="ae-note">Inherit follows the current functional-group or role default. Allow or Deny creates an account-specific override. Functional groups do not grant Super Admin-only controls or expand team assignments.</div>
        </section>
    </form>

    <section class="ae-card">
        <div class="ae-section-title">Reset individual overrides</div>
        <form method="POST" action="{{ route('access-management.users.reset-overrides', $user) }}" class="ae-form-foot" onsubmit="return confirm('Reset all individual overrides for this account and return it to the role template?');">
            @csrf
            <div class="ae-reason"><label for="resetReason">Reason for reset</label><input id="resetReason" type="text" name="reason" minlength="8" maxlength="500" required placeholder="Enter a short reason for audit history"></div>
            <button class="ae-btn danger" type="submit">Reset all overrides</button>
        </form>
    </section>
</div>
@endsection
