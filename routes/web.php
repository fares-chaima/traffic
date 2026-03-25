<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrafficHub\PortalController;
use App\Http\Controllers\Auth\AuthController;

Route::get('/', function () {
    return redirect('/traffic-hub/dashboard');
});

// ─── Authentication Routes ──────────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Portail Développeur (Web) ─────────────────────────────────────────────
Route::prefix('traffic-hub')->middleware(['auth'])->group(function () {
    // User routes
    Route::get('/dashboard', [PortalController::class, 'dashboard'])->name('traffic_hub.dashboard');
    Route::get('/signals', [PortalController::class, 'signals'])->name('traffic_hub.signals');
    Route::post('/generate', [PortalController::class, 'generateToken'])->name('traffic_hub.generate');
    Route::delete('/revoke/{id}', [PortalController::class, 'revokeToken'])->name('traffic_hub.revoke');
    Route::get('/docs', [PortalController::class, 'docs'])->name('traffic_hub.docs');
    
    // Profile routes
    Route::get('/profile', [PortalController::class, 'profile'])->name('traffic_hub.profile');
    Route::put('/profile/update', [PortalController::class, 'updateProfile'])->name('traffic_hub.profile.update');
    Route::put('/profile/password', [PortalController::class, 'updatePassword'])->name('traffic_hub.profile.password');

    // Admin routes (only for admin role)
    Route::prefix('admin')->middleware(['role:admin'])->group(function () {
        Route::get('/', [PortalController::class, 'adminPanel'])->name('traffic_hub.admin');
        
        // User management
        Route::get('/users', [PortalController::class, 'users'])->name('traffic_hub.admin.users');
        Route::get('/users/{id}', [PortalController::class, 'userDetails'])->name('traffic_hub.admin.users.details');
        Route::post('/users/{id}/approve', [PortalController::class, 'approveUser'])->name('traffic_hub.admin.users.approve');
        Route::post('/users/{id}/toggle', [PortalController::class, 'toggleUserStatus'])->name('traffic_hub.admin.users.toggle');
        Route::post('/users/{id}/toggle-traffic-hub', [PortalController::class, 'toggleTrafficHubAccess'])->name('traffic_hub.admin.users.toggle_th');
        Route::post('/users/{id}/toggle-fleet', [PortalController::class, 'toggleFleetAccess'])->name('traffic_hub.admin.users.toggle_fleet');
        Route::delete('/users/{id}', [PortalController::class, 'deleteUser'])->name('traffic_hub.admin.users.delete');
        Route::get('/users/{id}/activity', [PortalController::class, 'userActivityLogs'])->name('traffic_hub.admin.users.activity');
        
        // API Keys history
        Route::get('/api-keys', [PortalController::class, 'apiKeysHistory'])->name('traffic_hub.admin.api_keys');
        
        // Worker routes
        Route::post('/worker/start', [PortalController::class, 'startWorker'])->name('traffic_hub.worker.start');
        Route::post('/worker/stop', [PortalController::class, 'stopWorker'])->name('traffic_hub.worker.stop');
        Route::post('/worker/restart', [PortalController::class, 'restartWorker'])->name('traffic_hub.worker.restart');
        Route::get('/worker/status', [PortalController::class, 'getWorkerStatusAjax'])->name('traffic_hub.worker.status');
        Route::get('/worker/logs', [PortalController::class, 'getWorkerLogsAjax'])->name('traffic_hub.worker.logs');
        Route::delete('/worker/logs/clear', [PortalController::class, 'clearWorkerLogs'])->name('traffic_hub.worker.logs.clear');
        
        // Signal management
        Route::delete('/signals/clear', [PortalController::class, 'clearAllSignals'])->name('traffic_hub.signals.clear');
        Route::delete('/signals/{id}', [PortalController::class, 'deleteSignal'])->name('traffic_hub.signals.delete');
        Route::post('/signals/{id}/resolve', [PortalController::class, 'resolveSignal'])->name('traffic_hub.signals.resolve');
        
        // Data management
        Route::delete('/data/clear', [PortalController::class, 'clearAllTrackingData'])->name('traffic_hub.data.clear');
        
        // Configuration
        Route::post('/config', [PortalController::class, 'updateConfig'])->name('traffic_hub.config.update');
        Route::get('/config', [PortalController::class, 'getConfigAjax'])->name('traffic_hub.config.get');
        
        // Stats
        Route::get('/signals/count', [PortalController::class, 'getSignalsCountAjax'])->name('traffic_hub.signals.count');
    });
});
