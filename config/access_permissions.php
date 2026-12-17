<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Permission catalogue and role ceilings
    |--------------------------------------------------------------------------
    |
    | allowed_roles is the fixed ceiling inherited from the application's
    | existing role middleware. Templates and per-user overrides can only
    | change access inside this list; they cannot expand a user's role.
    |
    */
    'permissions' => [
        // Dashboard access.
        ['key' => 'dashboard.admin.view', 'module' => 'Dashboards', 'label' => 'Admin dashboard', 'description' => 'Open the Admin dashboard.', 'allowed_roles' => ['admin']],
        ['key' => 'dashboard.admin.export', 'module' => 'Dashboards', 'label' => 'Download Admin/TL Excel report', 'description' => 'Download the Admin/TL performance report in Excel using the current dashboard filters and assigned team scope.', 'allowed_roles' => ['admin']],
        ['key' => 'dashboard.mis.view', 'module' => 'Dashboards', 'label' => 'MIS dashboard', 'description' => 'Open the MIS dashboard.', 'allowed_roles' => ['mis']],
        ['key' => 'dashboard.mis.export', 'module' => 'Dashboards', 'label' => 'MIS dashboard export', 'description' => 'Export MIS dashboard data.', 'allowed_roles' => ['mis']],
        ['key' => 'dashboard.counsellor.view', 'module' => 'Dashboards', 'label' => 'Counsellor dashboard', 'description' => 'Open the Counsellor dashboard.', 'allowed_roles' => ['counsellor']],
        ['key' => 'dashboard.qa.view', 'module' => 'Dashboards', 'label' => 'QA dashboard', 'description' => 'Open the QA dashboard.', 'allowed_roles' => ['qa']],

        // Performance and team data.
        ['key' => 'performance.view', 'module' => 'Performance', 'label' => 'Performance and incentives', 'description' => 'View performance and incentive information.', 'allowed_roles' => ['admin', 'mis']],
        ['key' => 'counsellors.view', 'module' => 'Counsellors', 'label' => 'Counsellor directory', 'description' => 'View the counsellor directory and performance list.', 'allowed_roles' => ['admin', 'mis']],
        ['key' => 'counsellors.export', 'module' => 'Counsellors', 'label' => 'Export counsellor list', 'description' => 'Export counsellor directory data.', 'allowed_roles' => ['admin', 'mis']],
        ['key' => 'counsellors.manage', 'module' => 'Counsellors', 'label' => 'Manage counsellor status and desk calls', 'description' => 'Change counsellor status and send desk calls.', 'allowed_roles' => ['admin', 'mis']],
        ['key' => 'counsellors.offboard', 'module' => 'Counsellors', 'label' => 'Offboard counsellors', 'description' => 'Offboard a counsellor account.', 'allowed_roles' => ['super_admin']],
        ['key' => 'counsellor.team_performance.view', 'module' => 'Performance', 'label' => 'Counsellor team performance', 'description' => 'View the team performance page available to counsellors.', 'allowed_roles' => ['counsellor']],

        // QA operations.
        ['key' => 'qa.audit.view', 'module' => 'Quality Assurance', 'label' => 'View QA audits and history', 'description' => 'View audit records, audit history and results.', 'allowed_roles' => ['qa', 'super_admin']],
        ['key' => 'qa.audit.manage', 'module' => 'Quality Assurance', 'label' => 'Create and manage QA audits', 'description' => 'Create, edit, delete and action QA audits and requests.', 'allowed_roles' => ['qa']],
        ['key' => 'qa.audit.export', 'module' => 'Quality Assurance', 'label' => 'Export QA audit history', 'description' => 'Export QA audit history.', 'allowed_roles' => ['qa']],
        ['key' => 'qa.live_audit.manage', 'module' => 'Quality Assurance', 'label' => 'Manage live audit schedules', 'description' => 'Create, escalate and review live audit schedules.', 'allowed_roles' => ['qa']],
        ['key' => 'qa.live_audit.alerts.view', 'module' => 'Quality Assurance', 'label' => 'View live audit alerts', 'description' => 'View live audit alerts available to Admin and QA.', 'allowed_roles' => ['admin', 'qa']],
        ['key' => 'qa.reports.view', 'module' => 'Quality Assurance', 'label' => 'QA reports', 'description' => 'View QA reports and audit results.', 'allowed_roles' => ['qa', 'super_admin', 'counsellor']],

        // Targeting and team administration.
        ['key' => 'unassigned_balances.view', 'module' => 'Target Management', 'label' => 'View unassigned balances', 'description' => 'View unassigned target and achievement balances.', 'allowed_roles' => ['mis']],
        ['key' => 'unassigned_balances.allocate', 'module' => 'Target Management', 'label' => 'Allocate unassigned balances', 'description' => 'Allocate unassigned targets and achievements.', 'allowed_roles' => ['mis']],
        ['key' => 'teams.view', 'module' => 'Teams', 'label' => 'View CC teams', 'description' => 'View CC team information. Reserved for Super Admin access.', 'allowed_roles' => ['super_admin']],
        ['key' => 'teams.manage', 'module' => 'Teams', 'label' => 'Manage CC teams', 'description' => 'Create, update and enable or disable teams.', 'allowed_roles' => ['super_admin']],
        ['key' => 'target_management.view', 'module' => 'Target Management', 'label' => 'View target management', 'description' => 'Open target management.', 'allowed_roles' => ['super_admin']],
        ['key' => 'target_management.manage', 'module' => 'Target Management', 'label' => 'Manage targets', 'description' => 'Create and update performance targets.', 'allowed_roles' => ['super_admin']],
        ['key' => 'academic_years.view', 'module' => 'Academic Years', 'label' => 'View academic years', 'description' => 'Open academic year management.', 'allowed_roles' => ['super_admin']],
        ['key' => 'academic_years.manage', 'module' => 'Academic Years', 'label' => 'Manage academic years', 'description' => 'Create academic years.', 'allowed_roles' => ['super_admin']],

        // MIS operations and reports.
        ['key' => 'daily_applications.view', 'module' => 'MIS Operations', 'label' => 'View daily applications', 'description' => 'View daily application entry and summary.', 'allowed_roles' => ['mis']],
        ['key' => 'daily_applications.manage', 'module' => 'MIS Operations', 'label' => 'Enter daily applications', 'description' => 'Add or update daily application counts.', 'allowed_roles' => ['mis']],
        ['key' => 'uploads.view', 'module' => 'MIS Operations', 'label' => 'View upload centre', 'description' => 'Open the upload centre.', 'allowed_roles' => ['mis']],
        ['key' => 'uploads.manage', 'module' => 'MIS Operations', 'label' => 'Upload and remove data files', 'description' => 'Upload files and remove upload batches.', 'allowed_roles' => ['mis']],
        ['key' => 'reports.view', 'module' => 'Reports', 'label' => 'View reports', 'description' => 'Open the general application and performance reports centre. Admin/TL users use the dedicated Admin/TL dashboard report instead.', 'allowed_roles' => ['mis']],
        ['key' => 'reports.export', 'module' => 'Reports', 'label' => 'Export reports', 'description' => 'Export the general reports centre output. Admin/TL users use the dedicated Admin/TL dashboard Excel report.', 'allowed_roles' => ['mis']],
        ['key' => 'application_reports.view', 'module' => 'Reports', 'label' => 'View application reports centre', 'description' => 'Open the application reports centre.', 'allowed_roles' => ['super_admin']],
        ['key' => 'application_reports.export', 'module' => 'Reports', 'label' => 'Export application reports', 'description' => 'Export application reports to Excel or PDF.', 'allowed_roles' => ['super_admin']],

        // User and access administration.
        ['key' => 'users.view', 'module' => 'User Management', 'label' => 'View users', 'description' => 'Open user management.', 'allowed_roles' => ['super_admin']],
        ['key' => 'users.manage', 'module' => 'User Management', 'label' => 'Create and update users', 'description' => 'Create users and update their profile, role and team assignments.', 'allowed_roles' => ['super_admin']],
        ['key' => 'users.manage_status', 'module' => 'User Management', 'label' => 'Activate and deactivate users', 'description' => 'Change account active status.', 'allowed_roles' => ['super_admin']],
        ['key' => 'users.delete', 'module' => 'User Management', 'label' => 'Delete users', 'description' => 'Delete an eligible user account.', 'allowed_roles' => ['super_admin']],
        ['key' => 'users.bulk_upload', 'module' => 'User Management', 'label' => 'Bulk counsellor upload', 'description' => 'Upload counsellors in bulk and download templates or credentials.', 'allowed_roles' => ['super_admin']],
        ['key' => 'users.login_history.view', 'module' => 'User Management', 'label' => 'View login history', 'description' => 'View user login and activity history.', 'allowed_roles' => ['super_admin']],
        ['key' => 'users.login_history.export', 'module' => 'User Management', 'label' => 'Export login history', 'description' => 'Export login history.', 'allowed_roles' => ['super_admin']],
        ['key' => 'access_management.view', 'module' => 'Access & Permissions', 'label' => 'View Access & Permissions', 'description' => 'Open the Access & Permissions register, templates and audit log.', 'allowed_roles' => ['super_admin']],
        ['key' => 'access_management.manage', 'module' => 'Access & Permissions', 'label' => 'Change access permissions', 'description' => 'Change role defaults and per-user permission overrides.', 'allowed_roles' => ['super_admin']],
        ['key' => 'access_management.export', 'module' => 'Access & Permissions', 'label' => 'Export access reports', 'description' => 'Export user access register and access change history.', 'allowed_roles' => ['super_admin']],

        // Notifications and support.
        ['key' => 'notifications.view', 'module' => 'Notifications', 'label' => 'View notifications', 'description' => 'Open and poll the notification centre.', 'allowed_roles' => ['admin', 'mis', 'qa', 'counsellor']],
        ['key' => 'notifications.manage', 'module' => 'Notifications', 'label' => 'Manage notifications', 'description' => 'Acknowledge, resolve and mark notifications as read.', 'allowed_roles' => ['admin', 'mis', 'qa', 'counsellor']],
        ['key' => 'support.assistance.view', 'module' => 'Support Centre', 'label' => 'View assistance requests', 'description' => 'View the assistance inbox or the personal request form.', 'allowed_roles' => ['admin', 'mis', 'qa']],
        ['key' => 'support.assistance.manage', 'module' => 'Support Centre', 'label' => 'Manage assistance requests', 'description' => 'Create or update assistance requests.', 'allowed_roles' => ['admin', 'mis', 'qa', 'counsellor']],
        ['key' => 'support.chats.use', 'module' => 'Support Centre', 'label' => 'Use private chats', 'description' => 'Start and use private one-to-one chats.', 'allowed_roles' => ['admin', 'mis', 'qa', 'counsellor']],
        ['key' => 'support.call_to_desk.use', 'module' => 'Support Centre', 'label' => 'Use Call to Desk', 'description' => 'Send desk calls and review their statuses.', 'allowed_roles' => ['admin', 'mis']],

        // Personal account features.
        ['key' => 'profile.manage', 'module' => 'My Account', 'label' => 'Manage own profile', 'description' => 'View and update the signed-in user\'s own profile.', 'allowed_roles' => ['admin', 'mis', 'qa', 'counsellor']],
        ['key' => 'personal_notes.use', 'module' => 'My Account', 'label' => 'Use personal notes', 'description' => 'Create and manage private notes for the signed-in account.', 'allowed_roles' => ['admin', 'mis', 'qa', 'counsellor']],
        ['key' => 'application_rules.view', 'module' => 'Application Rules', 'label' => 'View application rules', 'description' => 'View current rules and their history.', 'allowed_roles' => ['admin', 'mis', 'qa', 'counsellor']],
        ['key' => 'application_rules.manage', 'module' => 'Application Rules', 'label' => 'Manage application rules', 'description' => 'Edit, publish and restore application rule versions.', 'allowed_roles' => ['mis']],
    ],

    /*
    | Route-to-permission rules. Exact names take priority over patterns.
    | Each route pattern may define permissions by HTTP method.
    */
    'route_permissions' => [
        'dashboard.admin' => 'dashboard.admin.view',
        'dashboard.mis' => 'dashboard.mis.view',
        'dashboard.mis.export' => 'dashboard.mis.export',
        'dashboard.counsellor' => 'dashboard.counsellor.view',
        'qa.dashboard' => 'dashboard.qa.view',
        'performance' => 'performance.view',
        'counsellor.team-performance' => 'counsellor.team_performance.view',
        'counsellor.qa.notification.acknowledge' => 'notifications.manage',
        'qa.audit.history.export' => 'qa.audit.export',
        'counsellors.export' => 'counsellors.export',
        'counsellors.toggle-status' => 'counsellors.manage',
        'counsellors.offboard' => 'counsellors.offboard',
        'counsellors.desk-call-statuses' => 'counsellors.view',
        'counsellors.desk-call' => 'counsellors.manage',
        'counsellors.bulk-desk-call' => 'counsellors.manage',
        'unassigned-balances.allocate' => 'unassigned_balances.allocate',
        'teams.store' => 'teams.manage',
        'teams.toggle-status' => 'teams.manage',
        'teams.update' => 'teams.manage',
        'uploads.store' => 'uploads.manage',
        'uploads.destroy' => 'uploads.manage',
        'reports.pdf' => 'reports.export',
        'target-management.store' => 'target_management.manage',
        'academic-years.store' => 'academic_years.manage',
        'users.create' => 'users.manage',
        'users.store' => 'users.manage',
        'users.edit' => 'users.manage',
        'users.update' => 'users.manage',
        'users.toggle-status' => 'users.manage_status',
        'users.reset-password' => 'users.manage',
        'users.destroy' => 'users.delete',
        'users.bulk-upload' => 'users.bulk_upload',
        'users.bulk-upload.store' => 'users.bulk_upload',
        'users.bulk-upload.template' => 'users.bulk_upload',
        'users.bulk-upload.credentials' => 'users.bulk_upload',
        'users.export-counsellors' => 'users.bulk_upload',
        'users.login-history.index' => 'users.login_history.view',
        'users.login-history.show' => 'users.login_history.view',
        'users.login-history.export' => 'users.login_history.export',
        'daily-applications.store' => 'daily_applications.manage',
        'daily-applications.unassigned.store' => 'daily_applications.manage',
        'application-rules.edit' => 'application_rules.manage',
        'application-rules.publish' => 'application_rules.manage',
        'application-rules.history.restore' => 'application_rules.manage',
        'notifications.escalations.acknowledge' => 'notifications.manage',
        'notifications.escalations.resolve' => 'notifications.manage',
        'notifications.desk-call-response.read' => 'notifications.manage',
        'profile.edit' => 'profile.manage',
        'profile.update' => 'profile.manage',
        'profile.destroy' => 'profile.manage',
        'my-notes.*' => 'personal_notes.use',
        'support.assistance.create' => 'support.assistance.manage',
        'qa.live-audit-schedules.alerts' => 'qa.live_audit.alerts.view',
        'qa.live-audit-schedules.alerts.read' => 'qa.live_audit.alerts.view',
        'application-reports.index' => 'application_reports.view',
        'application-reports.excel' => 'application_reports.export',
        'application-reports.pdf' => 'application_reports.export',
        'dashboard.admin.export' => 'dashboard.admin.export',
    ],

    'route_patterns' => [
        'qa.audit.*' => [
            'GET' => 'qa.audit.view',
            'POST' => 'qa.audit.manage',
            'PATCH' => 'qa.audit.manage',
            'PUT' => 'qa.audit.manage',
            'DELETE' => 'qa.audit.manage',
        ],
        'qa.live-audit-schedules.*' => [
            'GET' => 'qa.audit.view',
            'POST' => 'qa.live_audit.manage',
            'PATCH' => 'qa.live_audit.manage',
        ],
        'qa.live-audit-reschedules.*' => [
            'GET' => 'qa.audit.view',
            'POST' => 'qa.live_audit.manage',
        ],
        'qa.live-audit-schedules.alerts*' => [
            'GET' => 'qa.audit.view',
            'POST' => 'notifications.manage',
        ],
        'qa.reports*' => ['GET' => 'qa.reports.view'],
        'counsellor.qa-reports.*' => ['GET' => 'qa.reports.view'],
        'counsellor.qa.notification.acknowledge' => ['POST' => 'notifications.manage'],
        'counsellor.notifications.*' => [
            'GET' => 'notifications.view',
            'POST' => 'notifications.manage',
        ],
        'counsellors' => ['GET' => 'counsellors.view'],
        'unassigned-balances.*' => [
            'GET' => 'unassigned_balances.view',
            'POST' => 'unassigned_balances.allocate',
        ],
        'teams' => ['GET' => 'teams.view'],
        'uploads' => ['GET' => 'uploads.view'],
        'reports' => ['GET' => 'reports.view'],
        'target-management' => ['GET' => 'target_management.view'],
        'academic-years' => ['GET' => 'academic_years.view'],
        'users' => ['GET' => 'users.view'],
        'users.*' => ['GET' => 'users.view', 'POST' => 'users.manage', 'PUT' => 'users.manage', 'PATCH' => 'users.manage', 'DELETE' => 'users.delete'],
        'daily-applications.*' => ['GET' => 'daily_applications.view', 'POST' => 'daily_applications.manage'],
        'application-rules.*' => ['GET' => 'application_rules.view', 'POST' => 'application_rules.manage'],
        'notifications.center.*' => ['GET' => 'notifications.view'],
        'notifications.poll' => ['GET' => 'notifications.view'],
        'support.assistance.*' => ['GET' => 'support.assistance.view', 'POST' => 'support.assistance.manage', 'PATCH' => 'support.assistance.manage'],
        'support.chats.*' => ['GET' => 'support.chats.use', 'POST' => 'support.chats.use', 'PATCH' => 'support.chats.use'],
        'support.call-to-desk.*' => ['GET' => 'support.call_to_desk.use', 'POST' => 'support.call_to_desk.use'],
    ],
];
