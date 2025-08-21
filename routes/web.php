<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Auth\CompanyAuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ApplicationStatusController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Company\JobPostController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;

// Public routes    
Route::get('/', [JobController::class, 'index'])->name('jobs.index');

// User authentication (UNCHANGED)
Route::prefix('user')->group(function () {
    Route::get('/login', [UserAuthController::class, 'showLoginForm'])->name('user.login');
    Route::post('/login', [UserAuthController::class, 'login']);
    Route::get('/register', [UserAuthController::class, 'showRegisterForm'])->name('user.register');
    Route::post('/register', [UserAuthController::class, 'register']);

    Route::middleware('auth:web')->group(function () {
        Route::post('/logout', [UserAuthController::class, 'logout'])->name('user.logout');
        Route::get('/dashboard', [UserAuthController::class, 'dashboard'])->name('user.dashboard');


        // User profile management
        Route::get('/profile/edit', [UserController::class, 'edit'])->name('user.profile.edit');

        Route::put('/profile/update', [UserController::class, 'update'])->name('user.profile.update');
    });
});


//admin authenticatoin 
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    //user management
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('admin.user_dashboard');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('user.delete');


    // company management 
    Route::get('/companies', [AdminController::class, 'companiesIndex'])->name('admin.company_dashboard');
    Route::patch('/companies/{company}/verify', [AdminController::class, 'verifyCompany'])->name('admin.companies.verify');
    Route::patch('/companies/{company}/unverify', [AdminController::class, 'unverifyCompany'])->name('admin.companies.unverify');


    // feedback management
    Route::get('/feedbacks', [AdminController::class, 'feedbacksIndex'])->name('admin.feedback_dashboard');
    Route::delete('/feedbacks/{feedback}', [AdminController::class, 'deleteFeedback'])->name('admin.feedbacks.delete');
});

// Company authentication (UNCHANGED)
Route::prefix('company')->group(function () {


    Route::get('/login', [CompanyAuthController::class, 'showLoginForm'])->name('company.login');
    Route::post('/login', [CompanyAuthController::class, 'login']);
    Route::get('/register', [CompanyAuthController::class, 'showRegisterForm'])->name('company.register');
    Route::post('/register', [CompanyAuthController::class, 'register']);


    Route::middleware('auth:company')->group(function () {
        Route::post('/logout', [CompanyAuthController::class, 'logout'])->name('company.logout');
        Route::get('/dashboard', [CompanyAuthController::class, 'dashboard'])->name('company.dashboard');
        Route::get('/applications', [CompanyAuthController::class, 'applications'])->name('company.applications.index');
        Route::get('/applications/{application}', [CompanyAuthController::class, 'showApplications'])->name('company.applications.show');

        // Changed from PUT to POST for status updates
        Route::post('/applications/{application}/status', [CompanyAuthController::class, 'updateStatus'])
            ->name('company.applications.updateStatus');



        // Job Post Routes


        Route::get('/job-posts/create', [JobPostController::class, 'create'])->name('job-posts.create');
        Route::get('/job-posts/{jobPost}', [JobPostController::class, 'show'])
            ->name('job-posts.show');
        Route::get('/job-posts/{jobPost}/edit', [JobPostController::class, 'edit'])
            ->name('job-posts.edit');
        Route::get('/job-posts/{jobPost}/delete', [JobPostController::class, 'destroy'])->name('job-posts.delete');
        Route::resource('job-posts', JobPostController::class)->except(['show', 'edit']);
        Route::put('/job-posts/{jobPost}', [JobPostController::class, 'update'])
            ->name('job-posts.update');


        // Company profile management
        Route::get('/profile/edit', [CompanyController::class, 'edit'])->name('company.profile.edit');

        Route::put('/profile/update', [CompanyController::class, 'update'])->name('company.profile.update');
    });

    // Public company route
    Route::get('/companies', [CompanyController::class, 'index'])->name('company.all_companies');
    Route::get('/{company}', [CompanyController::class, 'show'])->name('company.show');
});

// Public job routes (UNCHANGED)
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/all', [JobController::class, 'allJobs'])->name('jobs.all');
Route::get('/jobs/{jobPost}', [JobController::class, 'show'])->name('jobs.show');

// Public job search
Route::get('/jobs/category/{category}', [JobController::class, 'showByCategory'])
    ->name('jobs.by_category');


// Public contactus routes 
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
Route::get('/aboutus', [ContactController::class, 'about'])->name('aboutus.show');


// Application routes - UPDATED VERSION
Route::middleware('auth:web')->group(function () {
    // View all applications (user's applications)
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');

    // View single application
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');

    // Application creation process
    Route::get('/jobs/{jobPost}/applications/create', [ApplicationController::class, 'create'])
        ->name('applications.create');
    Route::post('/jobs/{jobPost}/applications', [ApplicationController::class, 'store'])
        ->name('applications.store');
    Route::delete('/applications/{application}', [ApplicationController::class, 'destroy'])
        ->name('applications.destroy');
});
