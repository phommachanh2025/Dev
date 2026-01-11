<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SettingsController as ApiSettingsController;
use App\Http\Controllers\Api\QuickCreateController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Settings API - Using sanctum auth for API calls
Route::middleware(['auth:sanctum'])->prefix('settings')->group(function () {
    Route::get('/', [ApiSettingsController::class, 'index']);
    Route::get('/group/{group}', [ApiSettingsController::class, 'getByGroup']);
    Route::put('/bulk', [ApiSettingsController::class, 'updateBulk']);
    Route::put('/{key}', [ApiSettingsController::class, 'updateSingle']);
});

// Location data - No auth required (read-only)
Route::get('/provinces', [QuickCreateController::class, 'getProvinces']);
Route::get('/districts', [QuickCreateController::class, 'getDistricts']);

// Quick Create API - Requires web auth (session-based)
Route::middleware(['auth:web'])->group(function () {
    Route::post('/job-titles', [QuickCreateController::class, 'createJobTitle']);
    Route::post('/employment-types', [QuickCreateController::class, 'createEmploymentType']);
    Route::post('/departments', [QuickCreateController::class, 'createDepartment']);
});