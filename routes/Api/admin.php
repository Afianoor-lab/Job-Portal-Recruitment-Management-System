<?php

use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\AdminJobController;
use App\Http\Controllers\Api\AdminJobReportController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\JobCategoriesController;
use App\Http\Middleware\EnsureIsAdmin;
use App\Http\Middleware\EnsureIsEmployer;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    

    Route::middleware('auth.token')->group(function () {
        
        Route::middleware(EnsureIsAdmin::class)->group(function () {

        Route::post('/job/categories', [JobCategoriesController::class, 'store']);
        //Route::get('/job/categories', [JobCategoriesController::class, 'index']);

        Route::get('/companies', [AdminJobController::class, 'companylist']);
        Route::patch('/company/{company}/status', [AdminJobController::class, 'updateCompanyStatus'])->whereNumber('company');

        Route::get('/reports', [AdminJobReportController::class, 'index']);
        Route::patch('/reports/{report}', [AdminJobReportController::class, 'update'])->whereNumber('report');

        Route::get('/users', [AdminJobController::class, 'users']);
        Route::get('/activity-logs', [ActivityLogController::class, 'index']);

    });
        
    });
});