<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ProvinceController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\DistrictController;

// ===============================
// API PROVINCE
// ===============================

Route::apiResource('provinces', ProvinceController::class);


// ===============================
// API CITY
// ===============================

Route::get(
    'provinces/{province}/cities',
    [CityController::class, 'byProvince']
);

Route::apiResource('cities', CityController::class);


// ===============================
// API DISTRICT
// ===============================

Route::get(
    'cities/{city}/districts',
    [DistrictController::class, 'byCity']
);

Route::apiResource('districts', DistrictController::class);
