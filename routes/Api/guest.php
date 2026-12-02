<?php


use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\JobCategoriesController;
use App\Http\Controllers\Api\JobController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {


        Route::get('/jobs', [JobController::class, 'index']);
        Route::get('/job/categories', [JobCategoriesController::class, 'index']);
        Route::get('/jobs/{job}', [JobController::class, 'show'])->whereNumber('job');
        Route::get('/company/logo/{id?}', [CompanyController::class, 'showlogo']);

        Route::get('guest/companies', [JobController::class, 'companylist']);
});