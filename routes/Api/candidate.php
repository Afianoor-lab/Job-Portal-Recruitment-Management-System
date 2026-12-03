<?php

use App\Http\Controllers\Api\CandidateProfileController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\JobController;
use App\Http\Controllers\Api\SavedJobController;
use App\Http\Controllers\Api\CandidateApplicationController;
use App\Http\Controllers\Api\JobReportController;
use App\Http\Middleware\EnsureIsCandidate;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {


    Route::middleware('auth.token')->group(function () {
        Route::middleware(EnsureIsCandidate::class)->group(function () {
        
        Route::post('/candidate/profile', [CandidateProfileController::class, 'save']);
        Route::get('/candidate/profile', [CandidateProfileController::class, 'show']);
        Route::delete('/candidate/profile', [CandidateProfileController::class, 'delete']);

        Route::post('/candidate/cv', [CandidateProfileController::class, 'upload']);
        Route::get('/candidate/cv/{id}', [CandidateProfileController::class, 'showcv']);
        Route::delete('/candidate/cv/{id}', [CandidateProfileController::class, 'remove']);
        Route::get('/candidate/cvs', [CandidateProfileController::class, 'cvlist']);
        Route::post('/candidate/cv/current/{id}', [CandidateProfileController::class, 'setCurrentCv']);

        // Route::get('/jobs', [JobController::class, 'index']);
        // Route::get('/jobs/{job}', [JobController::class, 'show'])->whereNumber('job');
        // Route::get('/company/logo/{id?}', [CompanyController::class, 'showlogo']);

        Route::get('/candidate/saved-jobs', [SavedJobController::class, 'index']);
        Route::post('/candidate/saved-jobs/{job}', [SavedJobController::class, 'store'])->whereNumber('job');
        Route::delete('/candidate/saved-jobs/{job}', [SavedJobController::class, 'destroy'])->whereNumber('job');


        Route::post('/jobs/{job}/apply', [CandidateApplicationController::class, 'apply'])->whereNumber('job');
        Route::post('/jobs/{job}/report', [JobReportController::class, 'store'])->whereNumber('job');
        Route::get('candidate/reports', [JobReportController::class, 'index']);
        Route::get('/candidate/applications', [CandidateApplicationController::class, 'index']);
        Route::get('/candidate/applications/{application}', [CandidateApplicationController::class, 'show'])->whereNumber('application');
        
        });
    });
});