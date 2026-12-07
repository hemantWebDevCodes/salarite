<?php

/*
| Employer routes (candidate routes se alag).
| routes/web.php ke end me ye ek line add karein:
|     require __DIR__.'/employer.php';
|
| Login zaroori ho to group par ->middleware('auth') laga dein.
*/

use App\Http\Controllers\Employer\DashboardController;
use App\Http\Controllers\Employer\OnboardingController;
use Illuminate\Support\Facades\Route;

Route::prefix('employer')->name('employer.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/jobs/{id}', [DashboardController::class, 'show'])->whereNumber('id')->name('jobs.show');
    Route::get('/register', [OnboardingController::class, 'show'])->name('register');
    Route::post('/verify-gst', [OnboardingController::class, 'verifyGst'])->middleware('throttle:10,1')->name('verify-gst');
    Route::post('/register/{step}', [OnboardingController::class, 'save'])->whereNumber('step')->name('save');
});
