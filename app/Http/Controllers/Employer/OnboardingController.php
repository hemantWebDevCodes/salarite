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
                'employer_type' => 'required|in:Sole Proprietorship,Partnership,Limited Liability Partnership,Private Limited Companies,Public Limited Companies,One-Person Companies,Section 8 Company,Joint-Venture Company,Non-Government Organization (NGO)',
                'website'       => 'nullable|url|max:255',
                'company_name'  => 'required|string|max:150',
                'contact_name'  => 'required|string|max:150',
                'phone'         => 'required|digits:10',
                'pincode'       => 'required|in:302017',
                'locality'      => 'required|in:Dantli,MREC Jaipur,Malviya Nagar (Jaipur),Jagatpura',
                'city'          => 'required|string|max:100',
                'email'         => 'required|email|max:255',
            ]));
        }

        if ($step === 2) {
            $type = $request->validate(['reg_type' => 'required|in:gst,pan'])['reg_type'];

            if ($type === 'gst') {
                $number = strtoupper(trim((string) $request->input('gst_number')));
                if ($number === '' || ($draft['gst']['gst_number'] ?? null) !== $number) {
                    return $this->invalid('gst_number', 'Please verify your GST number first.');
                }
                $gstFields = $request->validate([
                    'legal_name'    => 'required|string|max:180',
                    'trade_name'    => 'nullable|string|max:180',
                    'address_line1' => 'required|string|max:255',
                    'address_line2' => 'nullable|string|max:255',
                ]);
                $data = array_merge($data, $gstFields, ['gst_number' => $number]);
            } else {
                $request->merge([
                    'pan_number' => strtoupper(trim((string) $request->input('pan_number'))),
                    'tan_number' => strtoupper(trim((string) $request->input('tan_number'))),
                ]);
                $panFields = $request->validate([
                    'pan_number'  => ['required', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/'],
                    'tan_number'  => ['nullable', 'regex:/^[A-Z]{4}[0-9]{5}[A-Z]$/'],
                    'udyog_aadhar'=> 'nullable|string|max:30',
                    'pan_document' => (empty($data['pan_document_path']) ? 'required|' : 'nullable|').'file|mimes:pdf,jpg,jpeg,png|max:2048',
                ], [
                    'pan_number.regex' => 'Enter a valid 10 character PAN number.',
                    'tan_number.regex' => 'Enter a valid TAN number.',
                ]);
                $data = array_merge($data, $panFields);
                if ($request->hasFile('pan_document')) {
                    if (!empty($data['pan_document_path'])) Storage::disk('public')->delete($data['pan_document_path']);
                    $data['pan_document_path'] = $request->file('pan_document')->store('employer/pan-documents', 'public');
                    $data['pan_document_name'] = $request->file('pan_document')->getClientOriginalName();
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
