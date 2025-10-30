<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController; // Assumed you might have one, otherwise remove
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\IspController;
use App\Http\Controllers\MinistryAdminController;
use App\Http\Controllers\MinistryManagerController;
use App\Http\Controllers\ProjectAdminController;
use App\Http\Controllers\ProjectManagerController;
use App\Http\Controllers\ProjectSupervisorController;
use App\Http\Controllers\RouterController;
use App\Http\Controllers\SupervisorController;
use Illuminate\Support\Facades\Route;
// In routes/web.php
use App\Http\Controllers\QcController; // <-- Add this at the top

// ... inside your Route::middleware('activated')... group

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- GUEST ROUTES (Login, etc.) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login');
    Route::get('/', fn () => redirect()->route('login.form'));
});

// --- AUTHENTICATED ROUTES ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::name('edc.')->prefix('edcpanel')->group(function () {
        // Page for users whose accounts are not yet activated
        Route::get('/pending-activation', fn () => view('edcpanel.pending'))->name('pending');
    });

    // --- ACTIVATED USER ROUTES (Main Application Panel) ---
    Route::middleware('activated')->name('edc.')->prefix('edcpanel')->group(function () {
        
        // Dashboard & Profile
        Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', fn () => view('edcpanel.profile.show'))->name('profile.show');
        Route::get('/profile/edit', fn () => view('edcpanel.profile.edit'))->name('profile.edit');
        
        // --- User & Role Management ---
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
        
        // AJAX route for creating ISPs from a modal
        Route::post('/isps', [IspController::class, 'store'])->name('isps.store');

        // --- Institution & Router Management ---
        Route::get('/institutions', [InstitutionController::class, 'index'])->name('institutions.index');
        Route::get('/institutions/create', [InstitutionController::class, 'create'])->name('institutions.create');
        Route::post('/institutions', [InstitutionController::class, 'store'])->name('institutions.store');
        Route::get('/institutions/{router}/edit', [InstitutionController::class, 'edit'])->name('institutions.edit');
        Route::put('/institutions/{router}', [InstitutionController::class, 'update'])->name('institutions.update');
        Route::delete('/institutions/{router}', [InstitutionController::class, 'destroy'])->name('institutions.destroy');
        Route::get('/institutions/{router}/pdf', [InstitutionController::class, 'downloadPdf'])->name('institutions.pdf');
        

            // Search routes

              Route::get('/routers/search-by-edc-sl', [RouterController::class, 'showByEdcSlNo'])->name('routers.showByEdcSlNo');
        Route::get('/routers/by-mac/{mac}', [RouterController::class, 'showByMac'])->name('routers.show_by_mac');
        Route::get('/routers/by-mac', [RouterController::class, 'showByMacQuery'])->name('routers.show_by_mac_query');
      

        // Technical Router Views & Data Endpoints
        Route::get('/routers', [RouterController::class, 'index'])->name('routers.index');
        Route::get('/routers/{router}', [RouterController::class, 'show'])->name('routers.show');
        Route::get('/routers/{router}/graph', [RouterController::class, 'graph'])->name('routers.graph');
        
    
        // Live Data & Diagnostics API
        Route::get('/routers/{router}/live-data', [RouterController::class, 'getLiveData'])->name('routers.get_live_data');
        Route::post('/routers/{router}/fetch-live-data', [RouterController::class, 'fetchLiveData'])->name('routers.fetch_live_data');
        Route::post('/routers/{router}/start-speed-test', [RouterController::class, 'startSpeedTest'])->name('routers.speedtest.start');
        Route::get('/routers/{router}/get-speed-test-result', [RouterController::class, 'getSpeedTestResult'])->name('routers.speedtest.result');
        Route::get('/routers/{router}/uptime-series', [RouterController::class, 'getUptimeSeries'])->name('routers.uptime.series');
        Route::get('/routers/{router}/telemetry-data', [RouterController::class, 'getTelemetryData'])->name('routers.telemetryData');
       Route::get('/routers/{router}/telemetry-data', [RouterController::class, 'getTelemetryData'])->name('routers.telemetryData');

    // [ADD THIS NEW ROUTE]
    Route::get('/routers/{router}/live-graph', [RouterController::class, 'liveGraph'])->name('routers.live-graph');
    
    // Other routes...
    Route::get('/reports', fn () => 'Reports landing')->name('reports.index');


        //QOS Testing

        Route::get('/qos', [RouterController::class, 'qosIndex'])->name('qos.index');

        Route::get('/qc/internal', [QcController::class, 'internalIndex'])->name('qc.internal.index');
        Route::get('/routers/{router}/live-bandwidth', [RouterController::class, 'getLiveBandwidth'])->name('routers.live-bandwidth');

        
     });
});