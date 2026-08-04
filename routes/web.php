<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Login Page
Route::get('/', [LoginController::class, 'index'])->name('login');
// Login Submit
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

// Registration
Route::get('/register', [\App\Http\Controllers\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [\App\Http\Controllers\RegisterController::class, 'register'])->name('register.submit');

// Forgot Password
Route::get('/forgot-password', [\App\Http\Controllers\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [\App\Http\Controllers\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [\App\Http\Controllers\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [\App\Http\Controllers\ResetPasswordController::class, 'reset'])->name('password.reset.update');

/*
|--------------------------------------------------------------------------
| Protected Routes (All Logged-in Users)
|--------------------------------------------------------------------------
*/
Route::middleware(['check.login'])->group(function () {
    // Dashboard (Admin, HR, Employee)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');
        
    // Change Password
    Route::get('/change-password', [\App\Http\Controllers\PasswordController::class, 'edit'])->name('password.change');
    Route::put('/change-password', [\App\Http\Controllers\PasswordController::class, 'update'])->name('password.update');

    Route::get('/employee/my-profile', [EmployeeController::class, 'myProfile'])
        ->name('employee.profile');
    Route::get('/employee/my-profile/edit', [EmployeeController::class, 'editProfile'])
        ->name('employee.profile.edit');
    Route::put('/employee/my-profile/update', [EmployeeController::class, 'updateProfile'])
        ->name('employee.profile.update');
});

/*
|--------------------------------------------------------------------------
| Admin & HR Shared View Group
|--------------------------------------------------------------------------
*/
Route::middleware(['check.login', 'role:Admin,HR'])->group(function () {
    Route::resource('employees', EmployeeController::class)->except(['destroy']);
    Route::resource('departments', DepartmentController::class)->except(['destroy']);
    Route::resource('designations', DesignationController::class)->except(['destroy']);
    Route::resource('users', UserController::class)->except(['destroy']);
});

/*
|--------------------------------------------------------------------------
| Admin Only Group
|--------------------------------------------------------------------------
*/
Route::middleware(['check.login', 'role:Admin'])->group(function () {
    Route::delete('employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::delete('departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');
    Route::delete('designations/{designation}', [DesignationController::class, 'destroy'])->name('designations.destroy');
});


    
?>