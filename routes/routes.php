<?php

/**
 * Routes extraites pour la plateforme Traffic Hub
 * Ces routes peuvent être intégrées dans un nouveau projet Laravel
 * ou servir de base pour une application PHP standalone.
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrafficHub\PortalController;
use App\Http\Controllers\Api\TrafficHubApiController;
use App\Http\Middleware\TrafficHubAuth;

// ─── Portail Développeur (Web) ─────────────────────────────────────────────
Route::prefix('traffic-hub')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [PortalController::class, 'dashboard'])->name('traffic_hub.dashboard');
    Route::post('/generate', [PortalController::class, 'generateToken'])->name('traffic_hub.generate');
    Route::delete('/revoke/{id}', [PortalController::class, 'revokeToken'])->name('traffic_hub.revoke');
    Route::get('/docs', [PortalController::class, 'docs'])->name('traffic_hub.docs');
});

// ─── API Externe (REST) ───────────────────────────────────────────────────
Route::prefix('api/traffic-hub/v1')->middleware([TrafficHubAuth::class])->group(function () {
    Route::get('/traffic', [TrafficHubApiController::class, 'getTraffic']);
});
