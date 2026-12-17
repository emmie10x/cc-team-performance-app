<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Functional access groups
    |--------------------------------------------------------------------------
    |
    | These bundles describe work a person is authorised to perform. They do
    | not change users.role. Platform/security administration permissions are
    | intentionally excluded and remain Super Admin-only.
    |
    */
    'groups' => [
        'management_oversight' => [
            'label' => 'Management & Oversight',
            'description' => 'Management preset that enables all five functional areas, but not platform administration or unrestricted team scope.',
            'composite' => true,
            'permissions' => [],
            'role_permissions' => [],
        ],
        'team_leadership' => [
            'label' => 'Team Leadership',
            'description' => 'Admin/TL dashboard, permitted live-audit alerts, Call to Desk and application-rule visibility.',
            'composite' => false,
            'permissions' => [
                'dashboard.admin.view',
                'dashboard.admin.export',
                'qa.live_audit.alerts.view',
                'support.call_to_desk.use',
                'application_rules.view',
            ],
            'role_permissions' => [],
        ],
        'quality_assurance' => [
            'label' => 'Quality Assurance',
            'description' => 'QA dashboard, audit management, live-audit schedules and QA reports.',
            'composite' => false,
            'permissions' => [
                'dashboard.qa.view',
                'qa.audit.view',
                'qa.audit.manage',
                'qa.audit.export',
                'qa.live_audit.manage',
                'qa.live_audit.alerts.view',
                'qa.reports.view',
                'application_rules.view',
            ],
            'role_permissions' => [],
        ],
        'mis_operations' => [
            'label' => 'MIS Operations',
            'description' => 'MIS dashboard, team-scoped daily applications and reports, approved uploads, unassigned-balance viewing and application-rule visibility.',
            'composite' => false,
            'permissions' => [
                'dashboard.mis.view',
                'dashboard.mis.export',
                'daily_applications.view',
                'daily_applications.manage',
                'uploads.view',
                'uploads.manage',
                'reports.view',
                'reports.export',
                'unassigned_balances.view',
                'application_rules.view',
                'support.call_to_desk.use',
            ],
            'role_permissions' => [],
        ],
        'counsellor_performance' => [
            'label' => 'Counsellor Performance',
            'description' => 'Counsellor directory, performance and counsellor workspace features appropriate to the login role.',
            'composite' => false,
            'permissions' => [
                'performance.view',
                'counsellors.view',
                'counsellors.export',
            ],
            'role_permissions' => [
                // A counsellor receives only their own workspace, personal QA reports
                // and team-performance page from this group. They do not receive
                // the shared counsellor directory or export permissions.
                'counsellor' => [
                    'dashboard.counsellor.view',
                    'counsellor.team_performance.view',
                    'qa.reports.view',
                    'application_rules.view',
                ],
            ],
        ],
    ],

    'default_groups_by_role' => [
        'admin' => ['team_leadership', 'counsellor_performance'],
        'mis' => ['mis_operations', 'counsellor_performance'],
        'qa' => ['quality_assurance'],
        'counsellor' => ['counsellor_performance'],
    ],

    // These can never be granted by a functional group or an ordinary
    // per-account Allow override. Their existing Super Admin checks remain.
    'protected_permissions' => [
        'counsellors.offboard',
        'teams.view',
        'teams.manage',
        'target_management.view',
        'target_management.manage',
        'academic_years.view',
        'academic_years.manage',
        'application_reports.view',
        'application_reports.export',
        'users.view',
        'users.manage',
        'users.manage_status',
        'users.delete',
        'users.bulk_upload',
        'users.login_history.view',
        'users.login_history.export',
        'access_management.view',
        'access_management.manage',
        'access_management.export',
    ],
];
