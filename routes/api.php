<?php

use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyAuthController;
use App\Http\Controllers\Api\JobPostController;
use Illuminate\Support\Facades\Route;


// User Auth
Route::post('/user/register', [AuthController::class, 'register'])->name('user.register');
Route::post('/user/login', [AuthController::class, 'login'])->name('user.login');


// Company Auth
Route::post('/company/register', [CompanyAuthController::class, 'register'])->name('company.register');
Route::post('/company/login', [CompanyAuthController::class, 'login'])->name('company.login');

// Protected routes 
Route::middleware('auth:sanctum')->group(function() {
    // User routes
    Route::post('/user/logout', [AuthController::class, 'logout'])->name('user.logout');
    Route::apiResource('applications', ApplicationController::class);

    // Company routes
    Route::post('/company/logout', [CompanyAuthController::class, 'logout'])->name('company.logout');
    Route::apiResource('job-posts', JobPostController::class);
    Route::get('/company/applications', [CompanyAuthController::class, 'applications'])->name('company.applications');
});


// Public routes
Route::get('/jobs', [JobPostController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{jobPost}', [JobPostController::class, 'show'])->name('jobs.show');