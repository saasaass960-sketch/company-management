<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HR\DepartmentController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\JobPositionController;
use App\Http\Controllers\HR\EmployeeController;
use App\Http\Controllers\HR\EmployeeDocumentController;

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Admin Routes
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');
                 Route::resource('branches', BranchController::class);
                Route::resource('job-positions', JobPositionController::class);
        });

    // HR Manager Routes
    Route::prefix('hr')
        ->name('hr.')
        ->middleware('role:admin,hr_manager')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');
            Route::resource('departments', DepartmentController::class);
            Route::resource('employees', EmployeeController::class);
            Route::post(
    'employees/{employee}/documents',
    [EmployeeDocumentController::class, 'store']
)->name('employees.documents.store');

Route::delete(
    'employees/{employee}/documents/{document}',
    [EmployeeDocumentController::class, 'destroy']
)->name('employees.documents.destroy');

Route::get(
    'employees/{employee}/documents/{document}/download',
    [EmployeeDocumentController::class, 'download']
)->name('employees.documents.download');
        });

    // Accountant Routes
    Route::prefix('accountant')
        ->name('accountant.')
        ->middleware('role:admin,accountant')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

        });

    // Employee Routes
    Route::prefix('employee')
        ->name('employee.')
        ->middleware('role:admin,employee')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

        });

});