<?php

use App\Http\Controllers\AuthOtpController;
use App\Http\Controllers\CandidateJobController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public home page (hero + search). Candidate dashboard is still /profile.
Route::view('/', 'pages.home.index')->name('home');

// Public EMPLOYER home page (separate from the candidate home above). Header: components/employer/home-header.
Route::view('/employers', 'pages.employer-home.index')->name('employer.home');

Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

// Candidate job listings (demo data: app/Services/JobCatalog.php) + saved / applied jobs
Route::get('/jobs', [CandidateJobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/saved', [CandidateJobController::class, 'saved'])->name('jobs.saved');
Route::get('/jobs/applied', [CandidateJobController::class, 'applied'])->name('jobs.applied');
Route::get('/jobs/{job}', [CandidateJobController::class, 'show'])->whereNumber('job')->name('jobs.show');
Route::post('/jobs/{job}/save', [CandidateJobController::class, 'toggleSave'])->whereNumber('job')->name('jobs.save');
Route::post('/jobs/{job}/apply', [CandidateJobController::class, 'apply'])->whereNumber('job')->name('jobs.apply');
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

// Job seeker Sign In / Sign Up (ek hi page, panel slide hota hai)
Route::view('/login', 'pages.auth.index', ['mode' => 'signin'])->name('login');
Route::view('/job-seeker-registration', 'pages.auth.index', ['mode' => 'signup'])->name('candidate.register');
Route::post('/auth/otp', [AuthOtpController::class, 'send'])->middleware('throttle:5,1')->name('auth.otp');
Route::post('/auth/verify', [AuthOtpController::class, 'verify'])->middleware('throttle:10,1')->name('auth.verify');

require __DIR__.'/employer.php';
