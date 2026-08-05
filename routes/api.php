<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmployeeController;

// Employee REST API

Route::apiResource('employees', EmployeeController::class);