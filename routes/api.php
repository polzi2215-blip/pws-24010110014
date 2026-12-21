<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProvinceController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\DistrictController;


// ===============================
// API AUTHENTICATION (JWT)
// ===============================

Route::prefix('auth')->group(function () {

    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::post('refresh', [AuthController::class, 'refresh']);

    Route::middleware('auth:api')->group(function () {

        Route::get('me', [AuthController::class, 'me']);

        Route::post('logout', [AuthController::class, 'logout']);

    });

});


// ===============================
// API PROVINCE
// ===============================

Route::middleware('auth:api')->group(function () {

    // Semua pengguna yang login boleh membaca
    Route::apiResource('provinces', ProvinceController::class)
        ->only(['index', 'show']);

    // Hanya Admin boleh mengelola Province
    Route::apiResource('provinces', ProvinceController::class)
        ->except(['index', 'show'])
        ->middleware('can:manage-provinces');


    // ===============================
    // API CITY
    // ===============================

    // Semua pengguna yang login boleh membaca
    Route::get(
        'provinces/{province}/cities',
        [CityController::class, 'byProvince']
    );

    Route::apiResource('cities', CityController::class)
        ->only(['index', 'show']);

    // Admin dan Operator boleh mengelola City
    Route::apiResource('cities', CityController::class)
        ->except(['index', 'show'])
        ->middleware('can:manage-regions');

    // Restore City hanya Admin
    Route::post('cities/{id}/restore', [CityController::class, 'restore'])
        ->middleware('can:restore-regions');


    // ===============================
    // API DISTRICT
    // ===============================

    // Semua pengguna yang login boleh membaca
    Route::get(
        'cities/{city}/districts',
        [DistrictController::class, 'byCity']
    );

    Route::apiResource('districts', DistrictController::class)
        ->only(['index', 'show']);

    // Admin dan Operator boleh mengelola District
    Route::apiResource('districts', DistrictController::class)
        ->except(['index', 'show'])
        ->middleware('can:manage-regions');

    // Restore District hanya Admin
    Route::post('districts/{id}/restore', [DistrictController::class, 'restore'])
        ->middleware('can:restore-regions');

});