<?php

/*
| Employer routes (candidate routes se alag).
| routes/web.php ke end me ye ek line add karein:
|     require __DIR__.'/employer.php';
|
| Login zaroori ho to group par ->middleware('auth') laga dein.
*/

use App\Http\Controllers\Employer\BillingController;
use App\Http\Controllers\Employer\DashboardController;
use App\Http\Controllers\Employer\JobFormController;
use App\Http\Controllers\Employer\LeadController;
use App\Http\Controllers\Employer\UsersController;
use App\Http\Controllers\Employer\OnboardingController;
use App\Http\Controllers\Employer\PlansController;
use App\Http\Controllers\Employer\ServicePageController;
use App\Http\Controllers\Employer\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/billing-subscription', [SubscriptionController::class, 'index'])->name('employer.subscription');
Route::post('/billing-subscription/callback', [SubscriptionController::class, 'callback'])->name('employer.subscription.callback');
// "Get Connected Now" form on the employer home page
Route::post('/employer-lead/otp', [LeadController::class, 'sendOtp'])->middleware('throttle:5,1')->name('employer.lead.otp');
Route::post('/employer-lead/verify', [LeadController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('employer.lead.verify');

Route::get('/all-plans', [PlansController::class, 'index'])->name('employer.plans');
Route::post('/all-plans/checkout', [PlansController::class, 'checkout'])->name('employer.plans.checkout');

Route::get('/cart-page', [PlansController::class, 'cart'])->name('employer.cart');
Route::post('/cart-page/remove', [PlansController::class, 'cartRemove'])->name('employer.cart.remove');
Route::post('/cart-page/coupon', [PlansController::class, 'cartCoupon'])->name('employer.cart.coupon');

Route::prefix('employer')->name('employer.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/jobs/create', [JobFormController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobFormController::class, 'store'])->name('jobs.store');
    Route::post('/jobs/parse-document', [JobFormController::class, 'parseDocument'])->middleware('throttle:20,1')->name('jobs.parse-document');
    Route::get('/jobs/{id}', [DashboardController::class, 'show'])->whereNumber('id')->name('jobs.show');
    Route::get('/jobs/{id}/applications', [DashboardController::class, 'applications'])->whereNumber('id')->name('jobs.applications');
    Route::post('/jobs/{id}/applications/{candidateId}/status', [DashboardController::class, 'updateApplicationStatus'])->whereNumber('id')->whereNumber('candidateId')->name('applications.status');
    Route::get('/virtual-hr', [ServicePageController::class, 'virtualHr'])->name('virtual-hr');
    Route::get('/hr-strategy-setup', [ServicePageController::class, 'hrStrategy'])->name('hr-strategy');
    Route::get('/billing-payments', [BillingController::class, 'index'])->name('billing');
    Route::get('/billing-payments/{id}/invoice', [BillingController::class, 'invoice'])->whereNumber('id')->name('billing.invoice');
    Route::get('/billing-payments/{id}/pay', [BillingController::class, 'pay'])->whereNumber('id')->name('billing.pay');
    Route::get('/users', [UsersController::class, 'index'])->name('users');
    Route::post('/users', [UsersController::class, 'store'])->name('users.store');
    Route::get('/register', [OnboardingController::class, 'show'])->name('register');
    Route::post('/verify-gst', [OnboardingController::class, 'verifyGst'])->middleware('throttle:10,1')->name('verify-gst');
    Route::post('/register/{step}', [OnboardingController::class, 'save'])->whereNumber('step')->name('save');
});
