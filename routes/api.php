<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TrafficHubApiController;

// ─── TOUTES LES ROUTES API SONT PUBLIQUES (SANS CLÉ API) ────────────────────
Route::prefix('v1')->group(function () {
    Route::get('/traffic', [TrafficHubApiController::class, 'getTraffic']);    // Récupérer le trafic
    Route::post('/report', [TrafficHubApiController::class, 'reportIncident']); // Signaler un incident
});
