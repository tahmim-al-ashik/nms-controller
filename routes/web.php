<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\IspController;
use App\Http\Controllers\MinistryAdminController;
use App\Http\Controllers\MinistryManagerController;
use App\Http\Controllers\ProjectAdminController;
use App\Http\Controllers\ProjectManagerController;
use App\Http\Controllers\ProjectSupervisorController;
use App\Http\Controllers\QcController;
use App\Http\Controllers\ReportController; // Ensure this is imported
use App\Http\Controllers\RouterController;
use App\Http\Controllers\SupervisorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BulkImportController;
// GUEST ROUTES
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login');
    Route::get('/', fn () => redirect()->route('login.form'));
});

// AUTHENTICATED ROUTES
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::name('edc.')->prefix('edcpanel')->group(function () {
        Route::get('/pending-activation', fn () => view('edcpanel.pending'))->name('pending');
    });

    // Main Application Panel
    Route::middleware('activated')->name('edc.')->prefix('edcpanel')->group(function () {

        Route::controller(BulkImportController::class)->prefix('bulk-import')->name('bulk-import.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/isps', 'importIsps')->name('isps');
            Route::post('/users', 'importUsers')->name('users');
            Route::post('/institutions', 'importInstitutions')->name('institutions');
            Route::get('/template/isps', 'downloadIspTemplate')->name('template.isps');
            Route::get('/template/users', 'downloadUserTemplate')->name('template.users');
            Route::get('/template/institutions', 'downloadInstitutionTemplate')->name('template.institutions');
        });
       Route::get('/routers/{router}/live-counters', [RouterController::class, 'getLiveCounters'])
    ->name('routers.api.live_counters'); 
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', fn() => view('edcpanel.profile.show', ['user' => auth()->user()]))->name('profile.show');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
        
        // User & Role Management
        Route::get('/admins/bulk-add', [AdminUserController::class, 'showBulkAddForm'])->name('admins.bulk.add.form'); // <-- ADD THIS
        Route::post('/admins/bulk-add', [AdminUserController::class, 'handleBulkAdd'])->name('admins.bulk.add.handle'); // <-- ADD THIS
        Route::get('/admins/bulk-add/template', [AdminUserController::class, 'downloadUserTemplate'])->name('admins.bulk.add.template'); // <-- ADD THIS
        Route::resource('admins', AdminUserController::class);
        Route::patch('/admins/{user}/activation', [AdminUserController::class, 'toggleActivation'])->name('admins.activation.toggle');
        Route::get('/admins/{user}/permissions', [AdminUserController::class, 'editPermissions'])->name('admins.permissions.edit');
        Route::put('/admins/{user}/permissions', [AdminUserController::class, 'updatePermissions'])->name('admins.permissions.update');
        Route::resource('project-admins', ProjectAdminController::class)->only(['index', 'create', 'store']);
        Route::resource('ministry-admins', MinistryAdminController::class)->only(['index', 'create', 'store']);
        Route::resource('project-managers', ProjectManagerController::class)->only(['index', 'create', 'store']);
        Route::patch('/project-managers/{user}/activation', [ProjectManagerController::class, 'toggleActivation'])->name('project-managers.activation.toggle');
        Route::resource('ministry-managers', MinistryManagerController::class)->only(['index', 'create', 'store']);
        Route::get('/get-ministry-admins/{projectAdminId}', [MinistryManagerController::class, 'getMinistryAdminsByProjectAdmin'])->name('ministry-managers.get-by-project-admin');
        Route::resource('project-supervisors', ProjectSupervisorController::class)->only(['index', 'create', 'store']);
        Route::resource('supervisors', SupervisorController::class)->only(['index', 'create', 'store']);
        Route::post('/isps', [IspController::class, 'store'])->name('isps.store');

        // Institution Management (User-Facing Pages)
        Route::get('/institutions/bulk-add', [InstitutionController::class, 'showBulkAddForm'])->name('institutions.bulk.add.form');
        Route::post('/institutions/bulk-add', [InstitutionController::class, 'handleBulkAdd'])->name('institutions.bulk.add.handle');
        Route::get('/institutions/bulk-add/template', [InstitutionController::class, 'downloadTemplate'])->name('institutions.bulk.add.template');
        Route::resource('institutions', InstitutionController::class);
        Route::patch('/institutions/{institution}/toggle-activation', [InstitutionController::class, 'toggleActivation'])->name('institutions.toggleActivation');
        Route::get('/institutions/{router}/pdf', [InstitutionController::class, 'downloadPdf'])->name('institutions.pdf');

        // Router Management (User-Facing Pages)
        Route::get('/routers', [RouterController::class, 'index'])->name('routers.index');
        Route::get('/routers/search-by-edc-sl', [RouterController::class, 'showByEdcSlNo'])->name('routers.showByEdcSlNo');
        Route::get('/routers/by-mac', [RouterController::class, 'showByMacQuery'])->name('routers.show_by_mac_query');
        Route::get('/routers/by-mac/{mac}', [RouterController::class, 'showByMac'])->name('routers.show_by_mac');
        Route::get('/routers/{router}', [RouterController::class, 'show'])->name('routers.show');
        Route::get('/routers/{router}/graph', [RouterController::class, 'graph'])->name('routers.graph');
        Route::get('/routers/{router}/live-graph', [RouterController::class, 'liveGraph'])->name('routers.live-graph');
        Route::post('/routers/{router}/submit-qc', [RouterController::class, 'submitQc'])->name('routers.submitQc');

        Route::prefix('api/routers/{router}')->name('routers.api.')->group(function() {
            Route::get('/telemetry-data', [RouterController::class, 'getTelemetryData'])->name('telemetryData');
            Route::post('/fetch-live-data', [RouterController::class, 'fetchLiveData'])->name('fetch_live_data');
            Route::get('/latest-data', [RouterController::class, 'getLatestData'])->name('latest_data');
            Route::get('/direct-acs-poll', [RouterController::class, 'directAcsPoll'])->name('direct_acs_poll');
            Route::post('/refresh-acs-object', [RouterController::class, 'refreshAcsObject'])->name('refresh_acs_object');
        });

        Route::get('/routers/{router}/session-log', [App\Http\Controllers\RouterSessionController::class, 'show'])
    ->name('routers.session-log.show');
Route::get('/api/routers/{router}/session-log/data', [App\Http\Controllers\RouterSessionController::class, 'getData'])
    ->name('routers.api.session-log.data');

    Route::post('/routers/{router}/start-speed-test', [App\Http\Controllers\RouterController::class, 'startSpeedTest'])
        ->name('routers.api.start-speed-test');
    Route::get('/routers/{router}/get-speed-test-result', [App\Http\Controllers\RouterController::class, 'getSpeedTestResult'])
        ->name('routers.api.get-speed-result');

        // Other main sections
        Route::get('/qos', [RouterController::class, 'qosIndex'])->name('qos.index');
        Route::get('/qc/internal', [QcController::class, 'internalIndex'])->name('qc.internal.index');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index'); // <-- CORRECTED THIS LINE
    });
});
