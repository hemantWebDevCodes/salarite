<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Employer\Concerns\EmployerPage;
use App\Services\PlanCatalog;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    use EmployerPage;

    public function index()
    {
        return view('pages.employer.subscription', [
            'account' => $this->account(),
            'isSample' => $this->sample(),
            'subs' => PlanCatalog::subscriptions($this->sample()),
            'services' => array_map(fn ($k) => PlanCatalog::service($k), ['virtual-hr', 'hr-strategy']),
        ]);
    }

    public function callback(Request $request)
    {
        $validated = $request->validate([
            'service' => ['required', 'in:Job Posting,Virtual HR,HR Strategy & Setup'],
            'plan' => ['nullable', 'string', 'max:80'],
            'contact_number' => ['required', 'regex:/^[6-9][0-9]{9}$/'],
        ], [
            'contact_number.regex' => 'Enter a valid 10-digit Indian mobile number.',
        ]);

        // Demo behaviour: requests are kept in the current Laravel session only.
        // Connect this to a CRM/database notification workflow for production.
        $request->session()->push('subscription_callback_requests', [
            'service' => $validated['service'],
            'plan' => $validated['plan'] ?? null,
            'contact_number' => $validated['contact_number'],
            'requested_at' => now()->toDateTimeString(),
        ]);

        // Modal kisi bhi plan page par khul sakta hai, isliye usi page par wapas bhejte hain.
        return redirect()
            ->back()
            ->with('status', 'Thank you! Your callback request has been received.');
    }
}
