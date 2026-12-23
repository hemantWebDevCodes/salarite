<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/** "Get Connected Now" form: send OTP -> verify OTP -> save the lead. */
class LeadController extends Controller
{
    private const KEY = 'employer_lead';
    private const EXPIRES = 300;   // OTP is valid for 5 minutes
    private const WAIT = 30;       // seconds before "Resend" is allowed
    private const TRIES = 5;       // wrong attempts allowed per OTP

    public function sendOtp(Request $request)
    {
        $lead = $request->validate([
            'organisation' => ['required', 'string', 'max:120'],
            'website' => ['nullable', 'string', 'max:150'],
            'name' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'regex:/^[6-9][0-9]{9}$/'],
        ], ['phone.regex' => 'Enter a valid 10-digit mobile number.']);

        $old = $request->session()->get(self::KEY);
        if ($old && time() - $old['sent_at'] < self::WAIT) {
            return response()->json(['message' => 'Please wait a few seconds before asking for a new OTP.'], 429);
        }

        $otp = (string) random_int(100000, 999999);

        if (! $this->sendSms($lead['phone'], $otp)) {
            return response()->json(['message' => 'We could not send the OTP right now. Please call us instead.'], 503);
        }

        $request->session()->put(self::KEY, ['lead' => $lead, 'hash' => Hash::make($otp), 'sent_at' => time(), 'tries' => 0]);

        // test_otp is returned ONLY on a local machine, so the flow can be tried without an SMS provider
        return response()->json(['wait' => self::WAIT, 'test_otp' => app()->environment('local') ? $otp : null]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => ['required', 'digits:6']]);
        $data = $request->session()->get(self::KEY);

        if (! $data || time() - $data['sent_at'] > self::EXPIRES) {
            return response()->json(['message' => 'This OTP has expired. Please resend it.'], 422);
        }
        if ($data['tries'] >= self::TRIES) {
            return response()->json(['message' => 'Too many wrong attempts. Please resend the OTP.'], 422);
        }
        if (! Hash::check($request->input('otp'), $data['hash'])) {
            $data['tries']++;
            $request->session()->put(self::KEY, $data);

            return response()->json(['message' => 'That OTP is not correct.'], 422);
        }

        // TODO: save to your database / CRM. For now each lead is one line in storage/app.
        Storage::append('employer-leads.jsonl', json_encode($data['lead'] + ['verified_at' => now()->toDateTimeString()]));
        $request->session()->forget(self::KEY);

        return response()->json(['ok' => true]);
    }

    /** Connect your SMS provider (MSG91, Twilio ...) here and return true when the SMS is accepted. */
    private function sendSms(string $phone, string $otp): bool
    {
        if (app()->environment('local')) {
            Log::info("Employer lead OTP for {$phone}: {$otp}");

            return true;
        }

        return false;   // live server: stays off until a provider is added above
    }
}
