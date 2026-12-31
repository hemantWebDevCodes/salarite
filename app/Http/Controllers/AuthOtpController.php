<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

/** Job seeker Sign In / Sign Up with mobile + 4 digit OTP (same pattern as Employer\LeadController). */
class AuthOtpController extends Controller
{
    private const KEY = 'auth_otp';
    private const EXPIRES = 300;   // OTP 5 minute tak valid
    private const WAIT = 30;       // itne second baad "Resend"
    private const TRIES = 5;       // ek OTP par galat attempts

    public function send(Request $request)
    {
        $data = $request->validate([
            'mode'   => ['required', 'in:signin,signup'],
            'mobile' => ['required', 'regex:/^[6-9][0-9]{9}$/'],
            'type'   => ['required_if:mode,signup', 'nullable', 'in:fresher,experienced,intern'],
        ], ['mobile.regex' => 'Enter a valid 10-digit mobile number.']);

        $old = $request->session()->get(self::KEY);
        if ($old && time() - $old['sent_at'] < self::WAIT) {
            return response()->json(['message' => 'Please wait a few seconds before asking for a new OTP.'], 429);
        }

        $otp = (string) random_int(1000, 9999);

        if (! $this->sendSms($data['mobile'], $otp)) {
            return response()->json(['message' => 'We could not send the OTP right now. Please try again later.'], 503);
        }

        $request->session()->put(self::KEY, $data + ['hash' => Hash::make($otp), 'sent_at' => time(), 'tries' => 0]);

        // test_otp sirf local machine par jata hai, taaki SMS provider ke bina test ho sake
        return response()->json(['wait' => self::WAIT, 'test_otp' => app()->environment('local') ? $otp : null]);
    }

    public function verify(Request $request)
    {
        $request->validate(['otp' => ['required', 'digits:4']]);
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

        $request->session()->forget(self::KEY);
        $request->session()->regenerate();

        // TODO: yahan database se user find (signin) / create (signup) karke Auth::login($user) lagayein.
        $request->session()->put('candidate', ['mobile' => $data['mobile'], 'type' => $data['type'] ?? null]);

        return response()->json(['redirect' => route('profile.show')]);
    }

    /** SMS provider (MSG91, Twilio ...) yahan jodein; SMS accept ho to true return karein. */
    private function sendSms(string $mobile, string $otp): bool
    {
        if (app()->environment('local')) {
            Log::info("Job seeker OTP for {$mobile}: {$otp}");

            return true;
        }

        return false;   // live server: provider jodne tak band
    }
}
