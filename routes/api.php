<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmployeeController;

// Employee REST API

Route::name("api.")->group(function () {
    Route::apiResource("employees", EmployeeController::class);
});
