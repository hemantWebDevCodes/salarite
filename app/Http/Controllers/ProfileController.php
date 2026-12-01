<?php

namespace App\Http\Controllers;

use App\Services\ProfileStore;
use App\Services\ResumeParser;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    private ProfileStore $store;

    public function __construct(ProfileStore $store)
    {
        $this->store = $store;
    }

    public function show()
    {
        $done = $this->store->completed();
        $start = !in_array('basic', $done, true) ? 1 : (!in_array('work', $done, true) ? 2 : 3);

        return view('pages.profile', [
            'profile'  => $this->store->flat(),
            'done'     => $done,
            'start'    => $start,
            'strength' => $this->store->strength(),
            'weights'  => ProfileStore::WEIGHTS,
        ]);
    }

    /** Screen 1 and 2 (AJAX auto-save). */
    public function quick(Request $request, int $step)
    {
        if ($step === 1) {
            $data = $request->validate([
                'full_name' => 'required|string|max:255',
                'phone'     => 'required|digits:10',
                'email'     => 'required|email|max:255',
                'city'      => 'required|string|max:100',
            ]);
            $this->store->save('basic', $data);
        } else {
            $data = $request->validate([
                'work_status'        => 'required|in:fresher,experienced,intern',
                'experience_years'   => 'nullable|integer|min:0|max:60',
                'experience_months'  => 'nullable|integer|min:0|max:11',
                'job_role'           => 'required_if:work_status,experienced,intern|nullable|string|max:150',
                'company'            => 'required_if:work_status,experienced,intern|nullable|string|max:150',
                'notice_period'      => 'nullable|string|max:50',
                'preferred_location' => 'required|string|max:255',
            ]);
            if ($data['work_status'] === 'fresher') {
                // a fresher must never keep old experience values
                $data = array_merge($data, [
                    'experience_years' => 0, 'experience_months' => 0,
                    'job_role' => null, 'company' => null, 'notice_period' => null,
                ]);
            }
            $this->store->save('work', $data);
        }

        return $this->ok();
    }

    /** Optional cards on the last screen (AJAX). */
    public function section(Request $request, string $section)
    {
        $rules = $this->sectionRules($section);
        abort_if($rules === null, 404);

        $data = $request->validate($rules);

        if ($section === 'workextra') {
            $data['employment'] = array_values(array_filter($data['employment'] ?? [], function ($e) {
                return !empty($e['company']);
            }));
        }

        $this->store->save($section, $data);

        return $this->ok();
    }

    private function sectionRules(string $section): ?array
    {
        $txt = 'nullable|string|max:255';

        switch ($section) {
            case 'skills':
                return [
                    'key_skills'        => 'nullable|string|max:1000',
                    'functional_skills' => 'nullable|string|max:1000',
                    'languages'         => 'nullable|string|max:500',
                ];
            case 'education':
                return [
                    'hs_board'        => $txt,
                    'hs_medium'       => $txt,
                    'hs_passing_year' => 'nullable|string|max:7',
                    'ug'              => 'nullable|array',
                    'ug.*'            => $txt,
                    'pg'              => 'nullable|array',
                    'pg.*'            => $txt,
                ];
            case 'personal':
                return [
                    'dob'            => 'nullable|date|before:today',
                    'gender'         => 'nullable|in:Male,Female,Other',
                    'marital_status' => 'nullable|in:Single,Married,Divorced,Widowed',
                    'whatsapp'       => 'nullable|digits:10',
                    'linkedin'       => 'nullable|url|max:255',
                    'about'          => 'nullable|string|max:1000',
                    'address_line1'  => $txt,
                    'address_line2'  => $txt,
                    'pincode'        => 'nullable|digits:6',
                    'state'          => 'nullable|string|max:100',
                ];
            case 'workextra':
                return [
                    'industry'                => $txt,
                    'functional_area'         => $txt,
                    'annual_salary'           => 'nullable|numeric|min:0',
                    'preferred_salary'        => 'nullable|numeric|min:0',
                    'job_type'                => $txt,
                    'employment_type'         => $txt,
                    'employment'              => 'nullable|array',
                    'employment.*.company'    => $txt,
                    'employment.*.role'       => $txt,
                    'employment.*.industry'   => $txt,
                    'employment.*.location'   => $txt,
                    'employment.*.start_date' => 'nullable|date',
                    'employment.*.end_date'   => 'nullable|date|after_or_equal:employment.*.start_date',
                    'employment.*.is_current' => 'nullable|boolean',
                ];
            case 'certificates':
                return ['certifications' => 'nullable|string|max:2000'];
        }

        return null;
    }

    private function ok()
    {
        return response()->json([
            'success'  => true,
            'strength' => $this->store->strength(),
            'done'     => $this->store->completed(),
        ]);
    }

    /** Extension based check (Laravel "mimes" often rejects valid DOCX files detected as zip). */
    private function resumeRules(bool $required): array
    {
        return [
            $required ? 'required' : 'nullable',
            'bail',
            'file',
            'max:2048',
            function ($attribute, $value, $fail) {
                $ext = strtolower($value->getClientOriginalExtension());
                if (!in_array($ext, ['pdf', 'docx'], true)) {
                    $fail('Please upload a PDF or DOCX resume.');
                }
            },
        ];
    }

    /**
     * AJAX: read an uploaded resume and return values for the form fields (free, rule based).
     * The file is NOT stored here, only read from the temp upload.
     */
    public function parseResume(Request $request, ResumeParser $parser)
    {
        $request->validate(['resume' => $this->resumeRules(true)], [
            'resume.max'      => 'Resume must be 2 MB or less.',
            'resume.uploaded' => 'Upload failed. The file may be bigger than the server limit (check upload_max_filesize in php.ini).',
            'resume.file'     => 'Please upload a valid resume file.',
        ]);

        $file = $request->file('resume');
        $ext = strtolower($file->getClientOriginalExtension());

        if ($ext === 'pdf' && !class_exists(\Smalot\PdfParser\Parser::class)) {
            return response()->json([
                'success' => false,
                'message' => 'PDF reader is not installed on the server. Run: composer require smalot/pdfparser',
            ], 422);
        }

        try {
            $text = $parser->extractText($file);

            if (mb_strlen($text) < 80) {
                return response()->json([
                    'success' => false,
                    'message' => "We couldn't read text from this file. It may be a scanned image. Please fill the form manually.",
                ], 422);
            }

            $result = $parser->parse($text);

            $payload = ['success' => true, 'mode' => $result['mode'], 'data' => $result['data']];
            if (config('app.debug')) {
                // only in local/debug: see in the browser console what text was read from the resume
                $payload['debug'] = ['text' => mb_substr($text, 0, 6000)];
            }

            return response()->json($payload);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => "We couldn't read this resume. Please fill the form manually."
                    . (config('app.debug') ? ' [' . $e->getMessage() . ']' : ''),
            ], 422);
        }
    }
}
