<?php


use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {


        Route::get('/jobs', [JobController::class, 'index']);
        Route::get('/job/categories', [CompanyController::class, 'show']);
        Route::get('/jobs/{job}', [JobController::class, 'show'])->whereNumber('job');
        Route::get('/company/logo/{id}', [CompanyController::class, 'showlogo']);
});