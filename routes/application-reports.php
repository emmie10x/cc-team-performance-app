<?php

use App\Http\Controllers\ApplicationReportsController;
use Illuminate\Support\Facades\Route;

// Super Admin-only Application Reports Center.
Route::middleware(['auth', 'role:super_admin'])
    ->prefix('application-reports')
    ->name('application-reports.')
    ->group(function () {
        Route::get('/', [ApplicationReportsController::class, 'index'])
            ->name('index');

        Route::get('/excel', [ApplicationReportsController::class, 'exportExcel'])
            ->name('excel');

        Route::get('/pdf', [ApplicationReportsController::class, 'exportPdf'])
            ->name('pdf');
    });
