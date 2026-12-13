<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\DoctorController;

Route::apiResource('patients', PatientController::class);
Route::apiResource('doctors', DoctorController::class);