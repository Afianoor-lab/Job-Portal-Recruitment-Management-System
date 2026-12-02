<?php


use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\JobCategoriesController;
use App\Http\Controllers\Api\EmployerJobController;
use App\Http\Controllers\Api\EmployerApplicationController;
use App\Http\Controllers\Api\StatisticsController;
use App\Http\Middleware\EnsureIsEmployer;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {


    Route::middleware('auth.token')->group(function () {
        Route::middleware(EnsureIsEmployer::class)->group(function () {
        
        Route::post('/company/profile', [CompanyController::class, 'store']);
        Route::get('/company/profile', [CompanyController::class, 'show']);
        Route::get('/company/logo', [CompanyController::class, 'showlogo']);
        Route::delete('/company/logo', [CompanyController::class, 'remove']);


        Route::post('/job-categories', [JobCategoriesController::class, 'store']);
        //Route::get('/job/categories', [JobCategoriesController::class, 'index']);


        Route::get('/employer/jobs', [EmployerJobController::class, 'index']);
        Route::post('/employer/jobs', [EmployerJobController::class, 'store']);
        Route::get('/employer/jobs/{job}', [EmployerJobController::class, 'show'])->whereNumber('job');
        Route::put('/employer/jobs/{job}', [EmployerJobController::class, 'update'])->whereNumber('job');
        Route::delete('/employer/jobs/{job}', [EmployerJobController::class, 'destroy'])->whereNumber('job');
        Route::patch('/employer/jobs/{job}/close', [EmployerJobController::class, 'close'])->whereNumber('job');


        Route::get('/employer/jobs/{job}/applications', [EmployerApplicationController::class, 'index'])->whereNumber('job');
        Route::get('/employer/applications/{application}', [EmployerApplicationController::class, 'show'])->whereNumber('application');
        //Route::get('/employer/applications/{application}/cv', [EmployerApplicationController::class, 'downloadCv'])->whereNumber('application');
        Route::patch('/employer/applications/{application}/status', [EmployerApplicationController::class, 'changeStatus'])->whereNumber('application');

        Route::get('/employer/statistics', [StatisticsController::class, 'employer']);

        });
    });
});