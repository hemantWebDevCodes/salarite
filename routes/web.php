<?php

use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public home page (hero + search). Candidate dashboard is still /profile.
Route::view('/', 'pages.home.index')->name('home');

// Public EMPLOYER home page (separate from the candidate home above). Header: components/employer/home-header.
Route::view('/employers', 'pages.employer-home.index')->name('employer.home');

Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

// Candidate job listings (UI demo data; connect to the jobs table/API when available).
Route::view('/jobs', 'pages.jobs.index')->name('jobs.index');
Route::post('/profile/quick/{step}', [ProfileController::class, 'quick'])->whereIn('step', [1, 2])->name('profile.quick');
Route::post('/profile/section/{section}', [ProfileController::class, 'section'])->name('profile.section');
Route::post('/profile/parse-resume', [ProfileController::class, 'parseResume'])
    ->middleware('throttle:10,1')
    ->name('profile.parse-resume');

Route::get('/employer/registration', function () {
    return view('employer.registration.index');
})->name('employer.registration');

// Footer newsletter signup (candidate + employer pages)
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])
    ->middleware('throttle:6,1')
    ->name('newsletter.subscribe');

require __DIR__.'/employer.php';
