<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Employer registration: 3 steps, saved one by one.
 *
 * DEFAULT: the draft is kept in the session so the flow works out of the box.
 * Save it to your employers table inside save() when step 3 is submitted.
 */
class OnboardingController extends Controller
{
    private const KEY = 'employer_draft';

    private const GSTIN = '/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/';

    public function show(Request $request)
    {
        // invite link: /employer/register?ref=EMP1
        $ref = $request->query('ref');
        if (is_string($ref) && preg_match('/^[A-Za-z0-9_-]{1,30}$/', $ref)) {
            session()->put(self::KEY.'.referral', $ref);
        }

        $draft = session(self::KEY, []);
        $data = $draft['data'] ?? [];
        $done = array_values(array_map('intval', $draft['done'] ?? []));
        $start = !in_array(1, $done, true) ? 1 : (!in_array(2, $done, true) ? 2 : 3);

        return view('pages.employer.onboarding', [
            'data'           => $data,
            'done'           => $done,
            'start'          => $start,
            'submitted'      => !empty($draft['submitted']),
            'gst'            => $draft['gst'] ?? [],
            'logoUrl'        => !empty($data['logo_path']) ? Storage::disk('public')->url($data['logo_path']) : null,
            'referral'       => $draft['referral'] ?? ($data['referral_code'] ?? ''),
            'referralLocked' => !empty($draft['referral']),
        ]);
    }

    /** "Verify" button next to the GST number. */
    public function verifyGst(Request $request)
    {
        $request->merge(['gst_number' => strtoupper(trim((string) $request->input('gst_number')))]);
        $input = $request->validate(
            ['gst_number' => ['required', 'regex:'.self::GSTIN]],
            ['gst_number.regex' => 'Enter a valid 15 character GST number.']
        );

        $company = $this->lookupGst($input['gst_number']);
        if ($company === null) {
            return response()->json(['message' => 'GST verification is not connected yet.'], 503);
        }

        // kept on the server: these values are never taken from the browser
        session()->put(self::KEY.'.gst', ['gst_number' => $input['gst_number']] + $company);

        return response()->json(['success' => true] + $company);
    }

    /**
     * CONNECT YOUR GST API HERE (jo aapke current employer form me chal rahi hai).
     * Return null when the number is not found.
     *
     * Until then, only on your local machine (APP_ENV=local), sample text is returned
     * so the screen can be tried. It is NOT real GST data.
     *
     * @return array{legal_name:string,trade_name:string,address_line1:string,address_line2:string}|null
     */
    private function lookupGst(string $gstin): ?array
    {
        if (app()->environment('local')) {
            return [
                'legal_name'    => 'SAMPLE COMPANY PRIVATE LIMITED',
                'trade_name'    => 'SAMPLE COMPANY',
                'address_line1' => 'Sample address line 1 (test data)',
                'address_line2' => 'Jaipur, Rajasthan, 302001',
            ];
        }

        return null;
    }

    public function save(Request $request, int $step)
    {
        abort_unless(in_array($step, [1, 2, 3], true), 404);

        $draft = session(self::KEY, []);
        $data = $draft['data'] ?? [];
        $done = $draft['done'] ?? [];

        for ($before = 1; $before < $step; $before++) {
            if (!in_array($before, $done, true)) {
                return $this->invalid('step', 'Please complete the earlier steps first.');
            }
        }

        if ($step === 1) {
            $data = array_merge($data, $request->validate([
                'company_name' => 'required|string|max:150',
                'contact_name' => 'required|string|max:150',
                'designation'  => 'nullable|string|max:100',
                'email'        => 'required|email|max:255',
                'phone'        => 'required|digits:10',
            ]));
        }

        if ($step === 2) {
            $type = $request->validate(['reg_type' => 'required|in:gst,pan'])['reg_type'];

            if ($type === 'gst') {
                $number = strtoupper(trim((string) $request->input('gst_number')));
                if ($number === '' || ($draft['gst']['gst_number'] ?? null) !== $number) {
                    return $this->invalid('gst_number', 'Please verify your GST number first.');
                }
            } else {
                $request->validate([
                    'pan_file' => (empty($data['pan_path']) ? 'required' : 'nullable').'|file|mimes:jpg,jpeg,png,pdf|max:2048',
                ]);
                if ($request->hasFile('pan_file')) {
                    if (!empty($data['pan_path'])) {
                        Storage::disk('local')->delete($data['pan_path']);
                    }
                    // PAN is private: stored outside the public folder
                    $data['pan_path'] = $request->file('pan_file')->store('employer/pan', 'local');
                    $data['pan_name'] = $request->file('pan_file')->getClientOriginalName();
                }
            }
            $data['reg_type'] = $type;
        }

        if ($step === 3) {
            $input = $request->validate([
                'logo'          => (empty($data['logo_path']) ? 'required' : 'nullable').'|image|mimes:jpg,jpeg,png|max:2048',
                'referral_code' => 'nullable|alpha_dash|max:30',
                'terms'         => 'accepted',
            ], [
                'terms.accepted' => 'Please agree to the terms and conditions.',
            ]);

            if ($request->hasFile('logo')) {
                if (!empty($data['logo_path'])) {
                    Storage::disk('public')->delete($data['logo_path']);
                }
                // needs once: php artisan storage:link
                $data['logo_path'] = $request->file('logo')->store('employer/logos', 'public');
                $data['logo_name'] = $request->file('logo')->getClientOriginalName();
            }
            $data['referral_code'] = $draft['referral'] ?? ($input['referral_code'] ?? null);
            $draft['submitted'] = true;

            // TODO: yahan apni database me employer save karein ($data aur $draft['gst'])
        }

        $draft['data'] = $data;
        $draft['done'] = array_values(array_unique(array_merge($done, [$step])));
        session()->put(self::KEY, $draft);

        return response()->json(['success' => true]);
    }

    private function invalid(string $field, string $message)
    {
        return response()->json(['message' => $message, 'errors' => [$field => [$message]]], 422);
    }
}
