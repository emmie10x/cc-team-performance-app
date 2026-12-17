<?php

use App\Http\Controllers\SupportCentreController;
use App\Http\Controllers\CallToDeskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Support Centre - separate from the existing Notifications Centre
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Counsellor Assistance Requests
|--------------------------------------------------------------------------
|
| Counsellors can create assistance requests for administration members.
|
*/

Route::middleware(['auth', 'role:counsellor'])->group(function () {

    Route::get('/support/assistance/create', [SupportCentreController::class, 'createAssistance'])
        ->name('support.assistance.create');

    Route::post('/support/assistance', [SupportCentreController::class, 'storeAssistance'])
        ->middleware('throttle:10,1')
        ->name('support.assistance.store');

});


/*
|--------------------------------------------------------------------------
| Administration Assistance Requests
|--------------------------------------------------------------------------
|
| Super Admin, Admin/TL, MIS and QA can manage assistance requests.
|
*/

Route::middleware(['auth', 'role:super_admin,admin,mis,qa'])->group(function () {

    Route::get('/support/assistance', [SupportCentreController::class, 'assistanceIndex'])
        ->name('support.assistance.index');

    Route::get('/support/assistance/{assistanceRequest}', [SupportCentreController::class, 'showAssistance'])
        ->whereNumber('assistanceRequest')
        ->name('support.assistance.show');

    Route::patch('/support/assistance/{assistanceRequest}/status', [SupportCentreController::class, 'updateAssistanceStatus'])
        ->whereNumber('assistanceRequest')
        ->name('support.assistance.status');

});


/*
|--------------------------------------------------------------------------
| Private assistance screenshot access
|--------------------------------------------------------------------------
|
| Access is checked against the parent request in the controller. Only the
| requester, assigned recipient and Super Admin can view or download images.
|
*/

Route::middleware(['auth', 'role:super_admin,admin,mis,qa,counsellor'])->group(function () {

    Route::get('/support/assistance/attachments/{attachment}', [SupportCentreController::class, 'viewAssistanceAttachment'])
        ->whereNumber('attachment')
        ->name('support.attachments.view');

    Route::get('/support/assistance/attachments/{attachment}/download', [SupportCentreController::class, 'downloadAssistanceAttachment'])
        ->whereNumber('attachment')
        ->name('support.attachments.download');

});


/*
|--------------------------------------------------------------------------
| Private One-to-One Chats
|--------------------------------------------------------------------------
|
| Eligible participants:
|
| 1. Super Admin
| 2. Admin / Team Leader
| 3. QA
| 4. MIS
| 5. Counsellors
|
| Administration members can message other administration members
| and active counsellors.
|
| Counsellors can message administration members.
| Counsellor-to-counsellor messaging remains prohibited by the controller.
|
| Each message retains its existing 72-hour expiry policy.
|
*/

Route::middleware(['auth', 'role:super_admin,admin,mis,qa,counsellor'])->group(function () {

    // Private chat directory
    Route::get('/support/chats', [SupportCentreController::class, 'chatsIndex'])
        ->name('support.chats.index');

    // Start a new private conversation
    Route::post('/support/chats/start', [SupportCentreController::class, 'startChat'])
        ->middleware('throttle:10,1')
        ->name('support.chats.start');

    // Open an existing private conversation
    Route::get('/support/chats/{conversation}', [SupportCentreController::class, 'showChat'])
        ->whereNumber('conversation')
        ->name('support.chats.show');

    // Fetch messages for the conversation
    Route::get('/support/chats/{conversation}/messages', [SupportCentreController::class, 'chatMessages'])
        ->whereNumber('conversation')
        ->name('support.chats.messages');

    // Send a private message
    Route::post('/support/chats/{conversation}/messages', [SupportCentreController::class, 'storeChatMessage'])
        ->whereNumber('conversation')
        ->middleware('throttle:60,1')
        ->name('support.chats.messages.store');

    // Star or unstar a conversation
    Route::patch('/support/chats/{conversation}/star', [SupportCentreController::class, 'toggleStar'])
        ->whereNumber('conversation')
        ->name('support.chats.star');

});


/*
|--------------------------------------------------------------------------
| Dedicated Call to Desk workspace
|--------------------------------------------------------------------------
|
| Reuses qa_notifications and the existing counsellor response workflow.
| Existing QA Live Audit desk-call routes remain separate and unchanged.
|
*/
Route::middleware(['auth', 'role:super_admin,admin,mis'])
    ->prefix('support/call-to-desk')
    ->name('support.call-to-desk.')
    ->group(function () {
        Route::get('/', [CallToDeskController::class, 'index'])->name('index');
        Route::post('/bulk', [CallToDeskController::class, 'sendBulkDeskCall'])->name('bulk');
        Route::post('/{counsellor}', [CallToDeskController::class, 'sendDeskCall'])
            ->whereNumber('counsellor')
            ->name('send');
        Route::get('/statuses', [CallToDeskController::class, 'activityStatuses'])->name('statuses');
    });
