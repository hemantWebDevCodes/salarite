<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Employer\Concerns\EmployerPage;
use App\Services\JobFormOptions as O;
use App\Services\PlanCatalog;
use App\Services\ResumeParser;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Create Job: one page form (Job details, Desired candidate, Visibility).
 *
 * DATABASE JODNE KE LIYE store() ke end me TODO wali jagah job save karein.
 * Dropdown lists App\Services\JobFormOptions se aati hain.
 */
class JobFormController extends Controller
{
    use EmployerPage;

    public function create()
    {
        return view('pages.employer.job-form', [
            'account' => $this->account(),
            'isSample' => $this->sample(),
            'slots' => PlanCatalog::subscriptions($this->sample())['job-posting'],
        ]);
    }

    /**
     * Upload a PDF / DOCX / TXT and return its text so the form can drop it into the Job description.
     * Nothing is stored: the file is only read.
     */
    public function parseDocument(Request $request, ResumeParser $parser)
    {
        $request->validate(['document' => ['required', 'file', 'max:4096', 'mimes:pdf,docx,txt']], [
            'document.max' => 'File must be 4 MB or less.',
            'document.mimes' => 'Please upload a PDF, DOCX or TXT file.',
            'document.uploaded' => 'Upload failed. The file may be bigger than the server limit (check upload_max_filesize in php.ini).',
        ]);

        $file = $request->file('document');
        $ext = strtolower($file->getClientOriginalExtension());

        if ($ext === 'pdf' && !class_exists(\Smalot\PdfParser\Parser::class)) {
            return response()->json(['success' => false, 'message' => 'PDF reader is not installed on the server. Run: composer require smalot/pdfparser'], 422);
        }

        try {
            $text = $ext === 'txt'
                ? trim((string) file_get_contents($file->getRealPath()))
                : $parser->extractText($file);
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['success' => false, 'message' => 'We could not read this file. Please try another one or type the description.'], 422);
        }

        $text = mb_convert_encoding($text, 'UTF-8', 'UTF-8');
        if (mb_strlen($text) < 20) {
            return response()->json(['success' => false, 'message' => 'No readable text found. It may be a scanned image. Please type the description.'], 422);
        }

        return response()->json(['success' => true, 'text' => mb_substr($text, 0, 8000), 'name' => $file->getClientOriginalName()]);
    }

    public function store(Request $request)
    {
        $draft = $request->input('action') === 'draft';

        // A draft only needs a title; posting needs the full form.
        $need = $draft ? 'nullable' : 'required';
        $in = fn (array $list) => Rule::in($list);
        $years = ['nullable', 'integer', 'between:0,30'];
        $months = ['nullable', 'integer', 'between:0,11'];

        $data = $request->validate([
            'action' => ['required', 'in:draft,post'],
            'title' => ['required', 'string', 'max:120'],
            'job_for' => [$need, 'array', 'min:1'],
            'job_for.*' => [Rule::in(array_keys(O::JOB_FOR))],
            'employment_type' => [$need, $in(O::employmentTypes())],
            'workplace_type' => [$need, $in(O::workplaceTypes())],
            'role' => [$need, 'string', 'max:120'],
            'functional_area' => [$need, 'string', 'max:120'],
            'industry' => [$need, 'string', 'max:120'],
            'qualification' => [$need, 'string', 'max:120'],
            'skills' => [$need, 'array', 'min:1', 'max:15'],
            'skills.*' => ['string', 'max:40'],
            'description' => [$need, 'string', 'min:30', 'max:8000'],
            'exp_min_years' => $years, 'exp_min_months' => $months, 'exp_max_years' => $years, 'exp_max_months' => $months,
            'salary_min' => [$need, 'integer', 'min:0'],
            'salary_max' => [$need, 'integer', 'gte:salary_min'],
            'location' => [$need, 'string', 'max:120'],
            'vacancies' => [$need, 'integer', 'between:1,999'],
            'phone' => [$need, 'regex:/^[6-9][0-9]{9}$/'],
            'female_pref' => ['nullable', 'boolean'],
            'cand_industry' => ['nullable', 'string', 'max:120'],
            'cand_role' => ['nullable', 'string', 'max:120'],
            'cand_functional_area' => ['nullable', 'string', 'max:120'],
            'cand_qualification' => ['nullable', 'string', 'max:120'],
            'notice_period' => ['nullable', $in(O::noticePeriods())],
            'cand_exp_min_years' => $years, 'cand_exp_min_months' => $months,
            'cand_exp_max_years' => $years, 'cand_exp_max_months' => $months,
            'cand_salary_min' => ['nullable', 'integer', 'min:0'],
            'cand_salary_max' => ['nullable', 'integer', 'gte:cand_salary_min'],
            'cand_locations' => ['nullable', 'array'],
            'cand_locations.*' => ['string', 'max:60'],   // any location, not only the suggested cities
            'show_contact' => ['nullable', 'boolean'],
            'show_salary' => ['nullable', 'boolean'],
        ], [
            'phone.regex' => 'Enter a valid 10-digit mobile number.',
            'salary_max.gte' => 'Maximum salary must be at least the minimum.',
            'cand_salary_max.gte' => 'Maximum salary must be at least the minimum.',
            'description.min' => 'Please write a little more about the job (at least 30 characters).',
        ]);

        // Description comes from a rich text box: keep only simple formatting tags.
        $data['description'] = strip_tags($data['description'] ?? '', '<p><br><b><strong><i><em><u><ul><ol><li><a>');
        $data['status'] = $draft ? 'draft' : 'active';

        // TODO: job ko database me save karein ($data) aur posting plan se 1 job kam karein.
        // Demo: sirf session me rakha ja raha hai.
        $request->session()->push('employer_jobs_demo', $data);

        return redirect()
            ->route('employer.dashboard')
            ->with('status', $draft ? 'Draft saved. You can finish it later.' : 'Your job has been posted.');
    }
}
