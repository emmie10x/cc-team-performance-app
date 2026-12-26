<?php

use App\Http\Controllers\CounsellorsController;

use App\Http\Controllers\DashboardController;

use App\Http\Controllers\PerformanceController;

use App\Http\Controllers\ReportsController;

use App\Http\Controllers\UploadController;

use App\Http\Controllers\ProfileController;

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DailyApplicationController;

use App\Http\Controllers\MisDashboardController;

use App\Http\Controllers\CounsellorDashboardController;

use App\Http\Controllers\CounsellorNotificationsController;

use App\Http\Controllers\BulkCounsellorController;

use App\Http\Controllers\QALiveAuditScheduleController;

use App\Http\Controllers\LiveAuditRescheduleController;

use App\Http\Controllers\NotificationsCenterController;

use App\Http\Controllers\CounsellorUnassignedBalanceController;
use App\Http\Controllers\UserLoginHistoryController;

/*

|--------------------------------------------------------------------------

| Protected Application Routes

|--------------------------------------------------------------------------

|

| All CC Team Performance pages require authentication.

|

*/

Route::middleware('auth')->group(function () {

    /*

    |--------------------------------------------------------------------------

    | DASHBOARD

    |--------------------------------------------------------------------------

    */

    // Role-based dashboards

Route::middleware(['auth'])->group(function () {

    Route::get(

        '/',

        [\App\Http\Controllers\RoleDashboardController::class, 'index']

    )->name('dashboard');

    Route::get(

        '/dashboard/super-admin',

        [\App\Http\Controllers\RoleDashboardController::class, 'superAdmin']

    )

        ->middleware('role:super_admin')

        ->name('dashboard.super-admin');

    Route::get(

        '/dashboard/admin',

        [\App\Http\Controllers\RoleDashboardController::class, 'admin']

    )

        ->middleware('role:admin')

        ->name('dashboard.admin');

    Route::get(

    '/dashboard/mis',

    [MisDashboardController::class, 'index']

)

    ->middleware('role:mis')

    ->name('dashboard.mis');

    Route::get('/dashboard/mis/export', [MisDashboardController::class, 'export'])

    ->middleware('role:mis')

    ->name('dashboard.mis.export');

    Route::get('/dashboard/counsellor', [CounsellorDashboardController::class, 'index'])

    ->middleware(['auth', 'role:counsellor'])

    ->name('dashboard.counsellor');

    Route::post(

        '/dashboard/counsellor/qa-notifications/{notification}/acknowledge',

        [CounsellorDashboardController::class, 'acknowledgeQaNotification']

    )

        ->middleware(['auth', 'role:counsellor'])

        ->name('counsellor.qa.notification.acknowledge');

    // Counsellor Notifications page

    Route::get(

        '/counsellor/notifications',

        [CounsellorNotificationsController::class, 'index']

    )

        ->middleware(['auth', 'role:counsellor'])

        ->name('counsellor.notifications.index');

    // Mark an individual notification as read

    Route::post(

        '/counsellor/notifications/{notification}/read',

        [CounsellorNotificationsController::class, 'markRead']

    )

        ->middleware(['auth', 'role:counsellor'])

        ->name('counsellor.notifications.read');

    // Submit a reschedule request for a Live Audit notification

    Route::post(

        '/counsellor/notifications/{notification}/reschedule',

        [LiveAuditRescheduleController::class, 'store']

    )->whereNumber('notification')

     ->name('counsellor.notifications.reschedule');

});

    Route::middleware(['auth', 'role:qa'])->group(function () {

    Route::get(

        '/qa-dashboard',

        [\App\Http\Controllers\QADashboardController::class, 'index']

    )->name('qa.dashboard');


    Route::get(

        '/qa-dashboard/audit/{counsellor}',

        [\App\Http\Controllers\QAAuditController::class, 'create']

    )->name('qa.audit.create');

       Route::post(

    '/qa-dashboard/audit/{counsellor}',

    [\App\Http\Controllers\QAAuditController::class, 'store']

)->name('qa.audit.store');

        Route::post(

    '/qa-dashboard/audit/{counsellor}/notification',

    [\App\Http\Controllers\QAAuditController::class, 'sendNotification']

)->name('qa.audit.notification');

        Route::post(

    '/qa-dashboard/live-audit/{counsellor}/notification',

    [\App\Http\Controllers\QAAuditController::class, 'sendLiveAuditNotification']

)->name('qa.audit.live.notification');

        Route::get(

    '/qa-dashboard/live-audit/{counsellor}/status',

    [\App\Http\Controllers\QAAuditController::class, 'liveAuditStatus']

)->name('qa.audit.live.status');

        Route::get(

    '/qa-dashboard/audit/{audit}/edit',

    [\App\Http\Controllers\QAAuditController::class, 'edit']

)->whereNumber('audit')->name('qa.audit.edit');

Route::patch(

    '/qa-dashboard/audit/{audit}',

    [\App\Http\Controllers\QAAuditController::class, 'updateAudit']

)->whereNumber('audit')->name('qa.audit.update');

        Route::delete(

    '/qa-dashboard/audit/{audit}',

    [\App\Http\Controllers\QAAuditController::class, 'destroy']

)->name('qa.audit.destroy');

Route::patch(

    '/qa-dashboard/audit/{audit}/action-items',

    [\App\Http\Controllers\QAAuditController::class, 'updateActionItems']

)->name('qa.audit.action-items.update');

        Route::post(

    '/qa-dashboard/audit/{audit}/extra-audit',

    [\App\Http\Controllers\QAAuditController::class, 'requestExtraAudit']

)->name('qa.audit.extra.request');

        Route::get(

    '/qa-dashboard/audit-history',

    [\App\Http\Controllers\QAAuditController::class, 'history']

)->name('qa.audit.history');

        Route::get(

    '/qa-dashboard/audit-history/export',

    [\App\Http\Controllers\QAAuditController::class, 'exportHistory']

)->name('qa.audit.history.export');

        Route::get(

    '/qa-dashboard/audit/{counsellor}/extra/{extraAuditRequest}',

    [\App\Http\Controllers\QAAuditController::class, 'extraAuditCreate']

)->name('qa.audit.extra.create');

Route::get(

    '/qa-dashboard/live-audit-schedules',

    [QALiveAuditScheduleController::class, 'index']

)->name('qa.live-audit-schedules.index');

Route::post(

    '/qa-dashboard/live-audit-schedules',

    [QALiveAuditScheduleController::class, 'store']

)->name('qa.live-audit-schedules.store');

Route::get(

    '/qa-dashboard/live-audit-schedules/status',

    [QALiveAuditScheduleController::class, 'status']

)->name('qa.live-audit-schedules.status');

Route::post(

    '/qa-dashboard/live-audit-schedules/{liveAuditRequest}/escalate',

    [QALiveAuditScheduleController::class, 'escalateNow']

)->name('qa.live-audit-schedules.escalate');

    // Review counsellor Live Audit reschedule requests

    Route::get(

        '/qa-dashboard/live-audit-reschedules',

        [LiveAuditRescheduleController::class, 'index']

    )->name('qa.live-audit-reschedules.index');

    Route::post(

        '/qa-dashboard/live-audit-reschedules/{rescheduleRequest}/review',

        [LiveAuditRescheduleController::class, 'review']

    )->whereNumber('rescheduleRequest')

     ->name('qa.live-audit-reschedules.review');

     Route::post(

    '/qa-dashboard/audit/{counsellor}/desk-call',

    [\App\Http\Controllers\QAAuditController::class, 'sendDeskCall']

)->whereNumber('counsellor')->name('qa.audit.desk-call');

Route::get(

    '/qa-dashboard/audit/{counsellor}/desk-call/status',

    [\App\Http\Controllers\QAAuditController::class, 'deskCallStatus']

)->whereNumber('counsellor')

  ->name('qa.audit.desk-call.status');

// Keep the existing POST route that sends the Call to Desk request:

// Route::post('/qa-dashboard/audit/{counsellor}/desk-call', ...)

//     ->name('qa.audit.desk-call');

});

// QA Reports: accessible to QA and Super Admin (read-only for Super Admin)

Route::middleware(['auth', 'role:qa,super_admin'])->group(function () {

    Route::get(

        '/qa-dashboard/audit/{audit}/result',

        [\App\Http\Controllers\QAAuditController::class, 'result']

    )->name('qa.audit.result');

    Route::get(

        '/qa-dashboard/reports',

        [\App\Http\Controllers\QAReportController::class, 'index']

    )->name('qa.reports');

});

Route::middleware(['auth', 'role:super_admin,admin,qa'])->group(function () {

    Route::get(

        '/live-audit-alerts',

        [QALiveAuditScheduleController::class, 'alerts']

    )->name('qa.live-audit-schedules.alerts');

    Route::post(

        '/live-audit-alerts/{alert}/read',

        [QALiveAuditScheduleController::class, 'markAlertRead']

    )->name('qa.live-audit-schedules.alerts.read');

});

// Counsellor: My QA Reports

Route::middleware(['auth', 'role:counsellor'])->group(function () {

    Route::get(

        '/counsellor/qa-reports',

        [\App\Http\Controllers\CounsellorQAReportController::class, 'index']

    )->name('counsellor.qa-reports.index');

    Route::get(

        '/counsellor/qa-reports/{audit}',

        [\App\Http\Controllers\CounsellorQAReportController::class, 'show']

    )->whereNumber('audit')

     ->name('counsellor.qa-reports.show');


});

    /*

    |--------------------------------------------------------------------------

    | PERFORMANCE / INCENTIVES

    |--------------------------------------------------------------------------

    */

    Route::get('/performance', [PerformanceController::class, 'index'])

        ->name('performance');

/*

    |--------------------------------------------------------------------------

    | COUNSELLORS

    |--------------------------------------------------------------------------

    */

    Route::middleware(['auth', 'role:super_admin,admin,mis'])->group(function () {

    Route::get('/counsellors/export', [CounsellorsController::class, 'index'])

        ->name('counsellors.export');

    Route::get('/counsellors', [CounsellorsController::class, 'index'])

        ->name('counsellors');

    Route::patch('/counsellors/{counsellor}/toggle-status', [

        CounsellorsController::class,

        'toggleStatus',

    ])->name('counsellors.toggle-status');

});

/*

|--------------------------------------------------------------------------

| COUNSELLOR OFFBOARDING

|--------------------------------------------------------------------------

|

| Only Super Admin can offboard a counsellor.

|

*/

Route::middleware(['auth', 'role:super_admin'])->group(function () {

    Route::post(

        '/counsellors/{counsellor}/offboard',

        [CounsellorsController::class, 'offboard']

    )

    ->whereNumber('counsellor')

    ->name('counsellors.offboard');

});

/*

|--------------------------------------------------------------------------

| UNASSIGNED TARGET & ACHIEVEMENT MANAGEMENT

|--------------------------------------------------------------------------

|

| Both Super Admin and MIS can view and allocate balances.

|

*/

Route::middleware(['auth', 'role:super_admin,mis'])

    ->prefix('unassigned-balances')

    ->name('unassigned-balances.')

    ->group(function () {

        // Team-wise unassigned balances.

        Route::get(

            '/',

            [CounsellorUnassignedBalanceController::class, 'index']

        )->name('index');

        // Allocate target or achievement balance.

        Route::post(

            '/{balance}/allocate',

            [CounsellorUnassignedBalanceController::class, 'allocate']

        )->whereNumber('balance')

         ->name('allocate');

        // View allocation history.

        Route::get(

            '/{balance}/history',

            [CounsellorUnassignedBalanceController::class, 'history']

        )->whereNumber('balance')

         ->name('history');

    });

// Call one or multiple counsellors to the Admin's, Super Admin's or MIS desk.

Route::middleware(['auth', 'role:super_admin,admin,mis'])->group(function () {

    // Latest response status for counsellors displayed on the shared page.
    Route::get(
        '/counsellors/desk-call-statuses',
        [CounsellorsController::class, 'deskCallStatuses']
    )->name('counsellors.desk-call-statuses');

    // Single counsellor desk call.

    Route::post(

        '/counsellors/{counsellor}/desk-call',

        [CounsellorsController::class, 'sendDeskCall']

    )->whereNumber('counsellor')

     ->name('counsellors.desk-call');

    // Bulk desk call.

    Route::post(

        '/counsellors/bulk-desk-call',

        [CounsellorsController::class, 'sendBulkDeskCall']

    )->name('counsellors.bulk-desk-call');

});

    // CC Teams - View

Route::middleware(['auth', 'role:super_admin'])->group(function () {

    Route::get(

        '/teams',

        [\App\Http\Controllers\TeamsController::class, 'index']

    )->name('teams');

});

// CC Teams - Management

Route::middleware(['auth', 'role:super_admin'])->group(function () {

    Route::post(

        '/teams',

        [\App\Http\Controllers\TeamsController::class, 'store']

    )->name('teams.store');

    Route::patch(

        '/teams/{team}/toggle-status',

        [\App\Http\Controllers\TeamsController::class, 'toggleStatus']

    )->name('teams.toggle-status');

    Route::patch(

        '/teams/{team}',

        [\App\Http\Controllers\TeamsController::class, 'update']

    )->name('teams.update');

});

    /*

    |--------------------------------------------------------------------------

    | UPLOAD CENTER

    |--------------------------------------------------------------------------

    */

    // Data Uploads - Super Admin + MIS only

Route::middleware(['auth', 'role:super_admin,mis'])->group(function () {

    Route::get(

        '/uploads',

        [\App\Http\Controllers\UploadController::class, 'index']

    )->name('uploads');

    Route::post(

        '/uploads',

        [\App\Http\Controllers\UploadController::class, 'store']

    )->name('uploads.store');

    Route::delete(

        '/uploads/{uploadBatch}',

        [\App\Http\Controllers\UploadController::class, 'destroy']

    )->name('uploads.destroy');

});

    /*

    |--------------------------------------------------------------------------

    | REPORTS

    |--------------------------------------------------------------------------

    */

    Route::middleware(['auth', 'role:super_admin,mis'])->group(function () {

    Route::get('/reports', [

        ReportsController::class,

        'index',

    ])->name('reports');

    Route::get('/reports/pdf', [

        ReportsController::class,

        'exportPdf',

    ])->name('reports.pdf');

});

    // Performance & Target Management

Route::middleware(['auth', 'role:super_admin'])->group(function () {

    Route::get(

        '/target-management',

        [\App\Http\Controllers\TargetManagementController::class, 'index']

    )->name('target-management');

    Route::post(

        '/target-management',

        [\App\Http\Controllers\TargetManagementController::class, 'store']

    )->name('target-management.store');

});

// Academic Year Management

Route::middleware(['auth', 'role:super_admin'])->group(function () {

    Route::get(

        '/academic-years',

        [\App\Http\Controllers\AcademicYearsController::class, 'index']

    )->name('academic-years');

    Route::post(

        '/academic-years',

        [\App\Http\Controllers\AcademicYearsController::class, 'store']

    )->name('academic-years.store');

});

    /*

    |--------------------------------------------------------------------------

    | PROFILE

    |--------------------------------------------------------------------------

    */

    Route::get('/profile', [

        ProfileController::class,

        'edit',

    ])->name('profile.edit');

    Route::patch('/profile', [

        ProfileController::class,

        'update',

    ])->middleware('throttle:10,1')->name('profile.update');

    Route::delete('/profile', [

        ProfileController::class,

        'destroy',

    ])->name('profile.destroy');

    // User Management

// User Management

Route::middleware(['auth', 'role:super_admin'])->group(function () {

    Route::get(

        '/users',

        [\App\Http\Controllers\UsersController::class, 'index']

    )->name('users');

    Route::get(

        '/users/create',

        [\App\Http\Controllers\UsersController::class, 'create']

    )->name('users.create');

    Route::post(

        '/users',

        [\App\Http\Controllers\UsersController::class, 'store']

    )->name('users.store');

    Route::get(

        '/users/{user}/edit',

        [\App\Http\Controllers\UsersController::class, 'edit']

    )->name('users.edit');

    Route::put(

        '/users/{user}',

        [\App\Http\Controllers\UsersController::class, 'update']

    )->name('users.update');

    Route::patch(

        '/users/{user}/toggle-status',

        [\App\Http\Controllers\UsersController::class, 'toggleStatus']

    )->name('users.toggle-status');

    Route::patch(

        '/users/{user}/reset-password',

        [\App\Http\Controllers\UsersController::class, 'resetPassword']

    )->name('users.reset-password');

    /*

    |--------------------------------------------------------------------------

    | BULK COUNSELLOR UPLOAD

    |--------------------------------------------------------------------------

    */

    Route::get(

        '/users/bulk-upload',

        [BulkCounsellorController::class, 'index']

    )->name('users.bulk-upload');

    Route::post(

        '/users/bulk-upload',

        [BulkCounsellorController::class, 'store']

    )->name('users.bulk-upload.store');

    Route::get(

        '/users/bulk-upload/template',

        [BulkCounsellorController::class, 'template']

    )->name('users.bulk-upload.template');

    Route::get(

    '/users/bulk-upload/credentials',

    [BulkCounsellorController::class, 'credentials']

)->name('users.bulk-upload.credentials');

   Route::get(

    '/users/export-counsellors',

    [BulkCounsellorController::class, 'counsellors']

)->name('users.export-counsellors');

Route::delete(

    '/users/{user}',

    [\App\Http\Controllers\UsersController::class, 'destroy']

)->name('users.destroy');

});

Route::middleware('role:super_admin,mis')->group(function () {

    Route::get(

        '/daily-applications',

        [DailyApplicationController::class, 'index']

    )->name('daily-applications.index');

    Route::post(

        '/daily-applications',

        [DailyApplicationController::class, 'store']

    )->name('daily-applications.store');

    // Save or update daily applications that are not assigned to a counsellor.
    Route::post(

        '/daily-applications/unassigned',

        [DailyApplicationController::class, 'storeUnassigned']

    )->name('daily-applications.unassigned.store');

});

});

/*

|--------------------------------------------------------------------------

| Authentication Routes

|--------------------------------------------------------------------------

*/

Route::get(

    '/counsellor/team-performance',

    [\App\Http\Controllers\TeamPerformanceController::class, 'index']

)

    ->middleware(['auth', 'role:counsellor'])

    ->name('counsellor.team-performance');

Route::get('/reports/admin-tl/excel', [

    \App\Http\Controllers\AdminTLReportController::class,

    'exportExcel',

])->middleware(['auth', 'role:admin'])

  ->name('dashboard.admin.export');

// Unified Notifications Center for authorised dashboard roles

Route::get(

    '/notifications',

    [NotificationsCenterController::class, 'index']

)->middleware([

    'auth',

    'role:super_admin,admin,mis,qa,counsellor',

])->name('notifications.center.index');

// Background notification polling for authenticated dashboard users.

Route::get(

    '/notifications/poll',

    [NotificationsCenterController::class, 'poll']

)

    ->middleware([

        'auth',

        'role:super_admin,admin,mis,qa,counsellor',

    ])

    ->name('notifications.poll');

 // Acknowledge responsibility for a Live Audit escalation

Route::post(

    '/notifications/escalations/{alert}/acknowledge',

    [NotificationsCenterController::class, 'acknowledgeEscalation']

)->whereNumber('alert')

 ->middleware(['auth', 'role:super_admin,admin'])

 ->name('notifications.escalations.acknowledge');

// Resolve a Live Audit escalation after follow-up

Route::post(

    '/notifications/escalations/{alert}/resolve',

    [NotificationsCenterController::class, 'resolveEscalation']

)->whereNumber('alert')

 ->middleware(['auth', 'role:super_admin,admin'])

 ->name('notifications.escalations.resolve');

Route::post(

    '/notifications/desk-call-responses/{alert}/read',

    [\App\Http\Controllers\NotificationsCenterController::class, 'markDeskCallResponseRead']

)->whereNumber('alert')

  ->middleware(['auth', 'role:super_admin,admin,mis,qa'])

  ->name('notifications.desk-call-response.read');



// Login activity heartbeat: all five active application roles.
Route::post('/login-activity/heartbeat', [UserLoginHistoryController::class, 'heartbeat'])
    ->middleware(['auth', 'role:super_admin,admin,mis,qa,counsellor', 'throttle:120,1'])
    ->name('login-activity.heartbeat');

// Login history and exports are restricted to Super Admin.
Route::middleware(['auth', 'role:super_admin'])
    ->prefix('users')
    ->name('users.')
    ->group(function () {
        Route::get('/login-history', [UserLoginHistoryController::class, 'index'])
            ->name('login-history.index');

        Route::get('/login-history/export', [UserLoginHistoryController::class, 'export'])
            ->name('login-history.export');

        Route::get('/{user}/login-history', [UserLoginHistoryController::class, 'show'])
            ->whereNumber('user')
            ->name('login-history.show');
    });

// Central Application Assignment Rules: visible to all active roles; edit/publish is MIS and Super Admin only.
Route::middleware(['auth'])->prefix('application-rules')->name('application-rules.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ApplicationRulesController::class, 'index'])
        ->name('index');
    Route::get('/history', [\App\Http\Controllers\ApplicationRulesController::class, 'history'])
        ->name('history');
    Route::get('/history/{version}', [\App\Http\Controllers\ApplicationRulesController::class, 'showVersion'])
        ->whereNumber('version')->name('history.show');

    Route::middleware(['role:super_admin,mis'])->group(function () {
        Route::get('/edit', [\App\Http\Controllers\ApplicationRulesController::class, 'edit'])
            ->name('edit');
        Route::post('/publish', [\App\Http\Controllers\ApplicationRulesController::class, 'publish'])
            ->name('publish');
        Route::post('/history/{version}/restore', [\App\Http\Controllers\ApplicationRulesController::class, 'restore'])
            ->whereNumber('version')->name('history.restore');
    });
});

// Private Personal Notes Pad. Every request is scoped to the signed-in account.
Route::middleware(['auth', 'throttle:180,1'])
    ->prefix('my-notes')
    ->name('my-notes.')
    ->group(function () {
        Route::get('/', [\App\Http\Controllers\PersonalNotesController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\PersonalNotesController::class, 'store'])->name('store');
        Route::patch('/{note}', [\App\Http\Controllers\PersonalNotesController::class, 'update'])
            ->whereNumber('note')
            ->name('update');
        Route::delete('/{note}', [\App\Http\Controllers\PersonalNotesController::class, 'destroy'])
            ->whereNumber('note')
            ->name('destroy');
    });

// Super Admin-only granular access administration. Existing User Management
// remains responsible for account creation, role changes and team assignment.
Route::middleware(['auth', 'role:super_admin'])
    ->prefix('access-management')
    ->name('access-management.')
    ->group(function () {
        Route::get('/', [\App\Http\Controllers\AccessManagementController::class, 'index'])
            ->name('index');

        Route::get('/users/{user}/edit', [\App\Http\Controllers\AccessManagementController::class, 'edit'])
            ->whereNumber('user')
            ->name('users.edit');

        Route::patch('/users/{user}', [\App\Http\Controllers\AccessManagementController::class, 'update'])
            ->whereNumber('user')
            ->name('users.update');

        Route::patch('/users/{user}/functional-groups', [\App\Http\Controllers\AccessManagementController::class, 'updateFunctionalGroup'])
            ->whereNumber('user')
            ->name('users.functional-groups.update');

        Route::post('/users/{user}/reset-overrides', [\App\Http\Controllers\AccessManagementController::class, 'resetOverrides'])
            ->whereNumber('user')
            ->name('users.reset-overrides');

        Route::put('/role-templates', [\App\Http\Controllers\AccessManagementController::class, 'updateRoleTemplates'])
            ->name('role-templates.update');

        Route::get('/export/register', [\App\Http\Controllers\AccessReportController::class, 'register'])
            ->name('export.register');

        Route::get('/export/audit', [\App\Http\Controllers\AccessReportController::class, 'audit'])
            ->name('export.audit');
    });

require __DIR__ . '/support.php';

require __DIR__ . '/application-reports.php';

require __DIR__ . '/auth.php';

