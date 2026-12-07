<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Employer dashboard: job listing with status tabs, search, sort and filters.
 *
 * APNA DATABASE JODNE KE LIYE sirf account() aur jobs() badlein.
 * View ko wahi array keys chahiye jo yahan likhi hain.
 * Until then, only on your local machine (APP_ENV=local), SAMPLE data is shown.
 */
class DashboardController extends Controller
{
    private const PER_PAGE = 5;

    /** Status tabs: key => label. "all" shows every job, the others filter by the job's status. */
    public const TABS = [
        'all'      => 'All',
        'active'   => 'Activated',
        'inactive' => 'Not Active',
        'review'   => 'Under Review',
        'rejected' => 'Rejected',
        'hidden'   => 'Hidden',
        'draft'    => 'Drafts',
    ];

    /** Sort options: key => label. */
    public const SORTS = [
        'newest'     => 'Newest first',
        'oldest'     => 'Oldest first',
        'responses'  => 'Most responses',
        'candidates' => 'Most candidates in database',
        'title'      => 'Title A to Z',
        'salary'     => 'Highest salary',
    ];

    public function index(Request $request)
    {
        $all = $this->jobs();

        $tab = $request->query('tab');
        $tab = is_string($tab) && isset(self::TABS[$tab]) ? $tab : 'all';

        $q = $request->query('q');
        $q = is_string($q) ? trim(mb_substr($q, 0, 100)) : '';

        $sort = $request->query('sort');
        $sort = is_string($sort) && isset(self::SORTS[$sort]) ? $sort : 'newest';

        $types = array_values(array_unique(array_column($all, 'job_type')));
        sort($types);
        $type = $request->query('type');
        $type = is_string($type) && in_array($type, $types, true) ? $type : '';

        // number on each tab (search and type filter are applied, so the numbers match the list)
        $matches = fn (array $job) => $this->matches($job, $q, $type);
        $counts = array_fill_keys(array_keys(self::TABS), 0);
        foreach ($all as $job) {
            if (!$matches($job)) {
                continue;
            }
            $counts['all']++;
            $counts[$job['status']]++;
        }

        $found = array_values(array_filter($all, fn (array $job) => $matches($job) && ($tab === 'all' || $job['status'] === $tab)));
        usort($found, $this->sorter($sort));

        $lastPage = max(1, (int) ceil(count($found) / self::PER_PAGE));
        $page = min($lastPage, max(1, (int) $request->query('page', 1)));

        return view('pages.employer.dashboard', [
            'account'  => $this->account(),
            'stats'    => $this->stats($all),
            'jobs'     => array_slice($found, ($page - 1) * self::PER_PAGE, self::PER_PAGE),
            'found'    => count($found),
            'perPage'  => self::PER_PAGE,
            'page'     => $page,
            'lastPage' => $lastPage,
            'tabs'     => self::TABS,
            'counts'   => $counts,
            'tab'      => $tab,
            'sorts'    => self::SORTS,
            'sort'     => $sort,
            'types'    => $types,
            'type'     => $type,
            'q'        => $q,
            'isSample' => $this->sample(),
        ]);
    }


    /**
     * Job detail page ("View Details" button on every job card).
     * Sirf wahi fields dikhte hain jo job me hain: khali field ka section view me chhup jata hai.
     */
    public function show(int $id)
    {
        $job = collect($this->jobs())->firstWhere('id', $id);
        abort_if($job === null, 404);

        // local/demo me detail ke fields (industry, vacancies, description) sample se bharte hain.
        // Apne database se aayein to ye step hata dein.
        if ($this->sample()) {
            $job = array_merge($this->sampleDetail(), array_filter($job, fn ($v) => $v !== null && $v !== []));
        }

        return view('pages.employer.job-detail', [
            'account'  => $this->account(),
            'job'      => $job,
            'isSample' => $this->sample(),
        ]);
    }

    /** SAMPLE ONLY: extra detail fields. Database me: industry, vacancies, description (sections). */
    private function sampleDetail(): array
    {
        return [
            'industry'    => 'NBFC',
            'vacancies'   => 2,
            'description' => [
                ['title' => 'Role Purpose', 'text' => 'To manage end-to-end loan operations for the Builder Funding portfolio - from post-sanction documentation through disbursement, security creation, escrow monitoring and post-disbursement compliance - ensuring accuracy, timeliness and adherence to policy and regulatory requirements.'],
                ['title' => 'Key Responsibilities', 'items' => [
                    'Manage the complete post-sanction operations cycle for builder/construction finance loans: documentation, agreement execution, security creation (mortgage, charge registration, escrow), and disbursement.',
                    'Ensure disbursement is released strictly as per sanction terms, milestone-linked conditions, and RERA/escrow compliance requirements.',
                    'Coordinate with Legal/Technical teams for title due diligence, valuation reports, RERA registration checks, and charge/mortgage creation (CERSAI, ROC filings, etc.).',
                    'Monitor escrow accounts and project cash flows on an ongoing basis to track fund utilisation and milestone achievement.',
                    'Liaise with internal Credit, Sales, Legal, Finance and external stakeholders (developers, lawyers, valuers, RTOs/sub-registrars) for smooth transaction closure.',
                    'Maintain accurate loan data in the LOS/LMS, ensure complete and audit-ready documentation for every file.',
                    'Track and ensure timely renewal/review of insurance, RERA registration validity, and other recurring compliance requirements for live accounts.',
                    'Support internal, statutory and RBI audits/inspections by ensuring files and MIS are complete, accurate and readily retrievable.',
                    'Prepare and review periodic MIS on disbursements, pending documentation, and operational TATs for management reporting.',
                    'Identify and implement process improvements to reduce TAT and operational risk across the booking and disbursement cycle.',
                ]],
                ['title' => 'Desired Candidate Profile', 'items' => [
                    'Hands-on experience in loan operations for construction finance/LRD/developer funding or large-ticket secured lending at an NBFC, HFC or Bank.',
                    'Strong working knowledge of mortgage/charge creation, CERSAI registration, escrow mechanisms, and RERA-related documentation.',
                    'Experience coordinating cross-functionally with Credit, Legal, Technical/Valuation and Sales teams.',
                    'Comfortable working with LOS/LMS systems and generating operational MIS.',
                    'Prior exposure to RBI/statutory audits from an operations standpoint will be an advantage.',
                ]],
                ['title' => 'Key Skills & Competencies', 'items' => [
                    'Strong attention to detail and process discipline; low tolerance for documentation errors.',
                    'Sound understanding of loan documentation, security creation and regulatory/compliance requirements for secured lending.',
                    'Good coordination and stakeholder management skills across internal teams and external parties (lawyers, valuers, developers).',
                    'Proficiency with LOS/LMS platforms, MS Excel and MIS reporting.',
                    'Ability to manage multiple live transactions simultaneously under time pressure.',
                ]],
                ['title' => 'Qualification', 'text' => 'Graduate in any discipline; MBA/PGDM or professional certification in banking operations/finance preferred.'],
            ],
        ];
    }

    private function matches(array $job, string $q, string $type): bool
    {
        if ($type !== '' && $job['job_type'] !== $type) {
            return false;
        }
        if ($q === '') {
            return true;
        }
        $text = implode(' ', [$job['title'], $job['company'], $job['location'], $job['job_type'], $job['education'], implode(' ', $job['skills'])]);

        return mb_stripos($text, $q) !== false;
    }

    private function sorter(string $sort): \Closure
    {
        switch ($sort) {
            case 'oldest':
                return fn ($a, $b) => strcmp($a['posted_at'], $b['posted_at']);
            case 'responses':
                return fn ($a, $b) => $b['responses'] <=> $a['responses'];
            case 'candidates':
                return fn ($a, $b) => $b['candidates'] <=> $a['candidates'];
            case 'title':
                return fn ($a, $b) => strcasecmp($a['title'], $b['title']);
            case 'salary':
                return fn ($a, $b) => $b['salary_max'] <=> $a['salary_max'];
            default: // newest
                return fn ($a, $b) => strcmp($b['posted_at'], $a['posted_at']);
        }
    }

    /** Numbers for the four cards at the top. */
    private function stats(array $jobs): array
    {
        return [
            'active'       => count(array_filter($jobs, fn ($j) => $j['status'] === 'active')),
            'drafts'       => count(array_filter($jobs, fn ($j) => $j['status'] === 'draft')),
            'applications' => array_sum(array_column($jobs, 'responses')),
            'interviews'   => array_sum(array_column($jobs, 'interviews')),
            // Retained for any other existing view that uses these totals.
            'candidates'   => array_sum(array_column($jobs, 'candidates')),
            'relevant'     => array_sum(array_column($jobs, 'hot_leads')),
        ];
    }

    /** Sample data shows on local, or anywhere when SHOW_SAMPLE_DATA=true (live demo). */
    private function sample(): bool
    {
        return app()->environment('local') || (bool) config('employer.show_sample');
    }

    /** Logged in employer: name, logo and support number. */
    private function account(): array
    {
        // details typed in the registration form, if any
        $draft = session('employer_draft', []);
        $name = $draft['gst']['trade_name'] ?? $draft['data']['company_name'] ?? 'Your company';
        $logo = !empty($draft['data']['logo_path']) ? Storage::disk('public')->url($draft['data']['logo_path']) : null;

        return [
            'company_name'  => $name,
            'logo_url'      => $logo,
            'support_phone' => '+91 8905987208',
        ];
    }

    /**
     * All jobs of this employer.
     *
     * status: active | inactive | review | rejected | hidden | draft
     * posted_at: Y-m-d (used for sorting). Show it with date('jS F y', strtotime(...)).
     * salary_min / salary_max are per month, in rupees.
     * For a large table, filter, sort and paginate in the query instead of in index().
     */
    private function jobs(): array
    {
        if (!$this->sample()) {
            return [];
        }

        $company = $this->account()['company_name'];

        $rows = [
            // title, location, status, posted_at, experience, education, english, salary_min, salary_max, job_type,
            // responses, hot_leads, candidates, interviews, skills
            ['Secretary / Executive Assistant', 'Tonk Road, Jaipur', 'review', '2026-06-15', '1 year - 8 years', '12th Pass', 'Thoda English', 30000, 50000, 'Full Time', 0, 0, 37989, 0, ['MS Office', 'Communication']],
            ['PHP Laravel Developer', 'Malviya Nagar, Jaipur', 'active', '2026-11-20', '2 years - 5 years', 'Graduate', 'Good English', 40000, 70000, 'Full Time', 38, 9, 12840, 12, ['PHP', 'Laravel', 'MySQL']],
            ['UI/UX Designer', 'Vaishali Nagar, Jaipur', 'active', '2026-11-12', '1 year - 3 years', 'Graduate', 'Good English', 30000, 50000, 'Full Time', 24, 6, 8420, 8, ['Figma', 'Prototyping']],
            ['HR Executive', 'Sector 62, Gurugram', 'active', '2026-10-28', '0 years - 2 years', 'Graduate', 'Good English', 20000, 30000, 'Contract', 16, 3, 15210, 4, ['Recruitment']],
            ['Frontend Developer', 'Remote', 'active', '2026-10-05', '1 year - 4 years', 'Graduate', 'Good English', 35000, 60000, 'Full Time', 52, 14, 9760, 8, ['React', 'JavaScript']],
            ['Marketing Intern', 'C-Scheme, Jaipur', 'inactive', '2026-08-18', '0 years - 1 year', '12th Pass', 'Thoda English', 8000, 12000, 'Internship', 21, 2, 5120, 3, ['SEO', 'Social Media']],
            ['Accountant', 'Mansarovar, Jaipur', 'inactive', '2026-07-02', '2 years - 6 years', 'Graduate', 'Thoda English', 25000, 40000, 'Full Time', 9, 1, 20450, 1, ['Tally', 'GST']],
            ['Sales Executive', 'Tonk Road, Jaipur', 'review', '2026-11-30', '0 years - 3 years', '12th Pass', 'Thoda English', 18000, 28000, 'Full Time', 0, 0, 41200, 0, ['Field Sales']],
            ['Delivery Partner', 'Jhotwara, Jaipur', 'rejected', '2026-09-10', 'Fresher', '10th Pass', 'No English', 15000, 22000, 'Part Time', 0, 0, 0, 0, []],
            ['Graphic Designer', 'Bani Park, Jaipur', 'hidden', '2026-06-01', '1 year - 3 years', 'Graduate', 'Good English', 22000, 35000, 'Full Time', 14, 2, 6310, 2, ['Photoshop', 'Illustrator']],
            ['Customer Support', 'Noida', 'rejected', '2026-05-14', 'Fresher', '12th Pass', 'Good English', 16000, 24000, 'Full Time', 0, 0, 0, 0, ['Voice Process']],
            ['Data Analyst', 'Pune', 'draft', '2026-12-01', '1 year - 3 years', 'Graduate', 'Good English', 30000, 50000, 'Full Time', 0, 0, 0, 0, ['SQL', 'Excel']],
            ['Content Writer', 'Remote', 'draft', '2026-11-26', '1 year - 2 years', 'Graduate', 'Good English', 20000, 30000, 'Part Time', 0, 0, 0, 0, ['SEO Writing']],
            ['Receptionist', 'Tonk Road, Jaipur', 'draft', '2026-11-22', '0 years - 2 years', '12th Pass', 'Thoda English', 14000, 20000, 'Full Time', 0, 0, 0, 0, []],
            ['Digital Marketing Executive', 'Raja Park, Jaipur', 'active', '2026-09-25', '1 year - 4 years', 'Graduate', 'Good English', 25000, 45000, 'Full Time', 31, 5, 11300, 6, ['Google Ads', 'SEO']],
            ['Store Manager', 'Vidhyadhar Nagar, Jaipur', 'active', '2026-09-02', '3 years - 8 years', 'Graduate', 'Good English', 35000, 55000, 'Full Time', 17, 4, 7430, 5, ['Inventory']],
        ];

        return array_map(function (array $r, int $i) use ($company) {
            return [
                'id' => $i + 1, 'title' => $r[0], 'company' => $company, 'location' => $r[1], 'phone' => '+91- 9799003512',
                'status' => $r[2], 'posted_at' => $r[3], 'experience' => $r[4], 'education' => $r[5], 'english' => $r[6],
                'salary_min' => $r[7], 'salary_max' => $r[8], 'job_type' => $r[9],
                'responses' => $r[10], 'hot_leads' => $r[11], 'candidates' => $r[12], 'interviews' => $r[13],
                'skills' => $r[14], 'posted_by' => 'You',
                // SAMPLE: valid till = posted_at + 30 din. Database me apni valid_till date (Y-m-d) bhejiye.
                'valid_till' => date('Y-m-d', strtotime($r[3].' +30 days')),
                'industry' => null, 'vacancies' => null, 'description' => [],
            ];
        }, $rows, array_keys($rows));
    }
}
