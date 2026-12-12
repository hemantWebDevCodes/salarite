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
        'draft'    => 'Drafts',
    ];

    /** Sort options: key => label. */
    public const SORTS = [
        'newest' => 'Latest',
        'oldest' => 'Oldest',
        'title'  => 'Title A to Z',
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
            if (array_key_exists($job['status'], $counts)) {
                $counts[$job['status']]++;
            }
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
     * Applicants for one specific job. The current ZIP uses demo job data,
     * so candidate records below are presentation fixtures until the real
     * applications table/API is connected.
     */
    public function applications(Request $request, int $id)
    {
        $job = collect($this->jobs())->firstWhere('id', $id);
        abort_if($job === null, 404);
        abort_unless($job['status'] === 'active' || $job['status'] === 'inactive', 404);

        $candidates = $this->sampleApplications($id);
        $savedStatuses = session("employer_application_statuses.{$id}", []);
        foreach ($candidates as &$candidate) {
            $candidate['status'] = $savedStatuses[$candidate['id']] ?? $candidate['status'];
            $skillDepth = min(18, count($candidate['skills']) * 3);
            $candidate['match_score'] = min(98, ($candidate['relevant'] ? 72 : 48) + $skillDepth);
        }
        unset($candidate);

        usort($candidates, fn (array $a, array $b) => $b['match_score'] <=> $a['match_score']);

        $scope = $request->query('scope', 'all');
        $scope = in_array($scope, ['all', 'relevant', 'shortlisted', 'hold', 'rejected'], true) ? $scope : 'all';
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', 'all');

        $filtered = array_values(array_filter($candidates, function (array $candidate) use ($scope, $search, $statusFilter) {
            if ($scope === 'relevant' && !$candidate['relevant']) return false;
            if ($scope === 'shortlisted' && $candidate['status'] !== 'shortlisted') return false;
            if ($scope === 'hold' && $candidate['status'] !== 'hold') return false;
            if ($scope === 'rejected' && $candidate['status'] !== 'rejected') return false;
            if ($statusFilter !== 'all' && $candidate['status'] !== $statusFilter) return false;
            if ($search !== '') {
                $haystack = mb_strtolower($candidate['name'].' '.$candidate['role'].' '.$candidate['location'].' '.implode(' ', $candidate['skills']));
                if (!str_contains($haystack, mb_strtolower($search))) return false;
            }
            return true;
        }));

        $counts = [
            'all' => count($candidates),
            'relevant' => count(array_filter($candidates, fn ($c) => $c['relevant'])),
            'shortlisted' => count(array_filter($candidates, fn ($c) => $c['status'] === 'shortlisted')),
            'hold' => count(array_filter($candidates, fn ($c) => $c['status'] === 'hold')),
            'rejected' => count(array_filter($candidates, fn ($c) => $c['status'] === 'rejected')),
        ];

        $selectedId = (int) $request->query('candidate', $filtered[0]['id'] ?? 0);
        $selected = collect($filtered)->firstWhere('id', $selectedId) ?? ($filtered[0] ?? null);

        return view('pages.employer.applications', [
            'account' => $this->account(),
            'job' => $job,
            'candidates' => $filtered,
            'allCandidates' => $candidates,
            'counts' => $counts,
            'scope' => $scope,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'selected' => $selected,
            'isSample' => $this->sample(),
        ]);
    }

    /** Demo-only status interaction. Replace with an Application model update when backend is ready. */
    public function updateApplicationStatus(Request $request, int $id, int $candidateId)
    {
        $status = $request->validate([
            'status' => ['required', 'in:shortlisted,hold,rejected,applied'],
            'scope' => ['nullable', 'in:all,relevant,shortlisted,hold,rejected'],
        ])['status'];

        $validCandidate = collect($this->sampleApplications($id))->contains('id', $candidateId);
        abort_unless($validCandidate, 404);

        $statuses = session("employer_application_statuses.{$id}", []);
        $statuses[$candidateId] = $status;
        session(["employer_application_statuses.{$id}" => $statuses]);

        return redirect()->route('employer.jobs.applications', [
            'id' => $id,
            'scope' => $request->input('scope', 'all'),
            'candidate' => $candidateId,
        ])->with('application_status_message', 'Candidate status updated.');
    }

    /** Sample applicants grouped by job ID. Connect this to your applications/candidates tables later. */
    private function sampleApplications(int $jobId): array
    {
        $common = [
            2 => [
                ['Hemant Saini','Laravel Developer','2+ Years','BCA','Jaipur, Rajasthan','2 days ago',true,'shortlisted',['PHP','Laravel','MySQL','REST API'],'Builds Laravel applications and REST APIs; has worked on authentication, CRUD and database-driven modules.','Kuchoriya TechSoft','Full Stack Developer Intern','2026-09','Present','S. S. G. P. G. Pareek College','BCA','2024','2027','₹4,00,000 – ₹5,00,000 / year'],
                ['Amit Sharma','PHP Developer','3 Years','B.Tech','Jaipur, Rajasthan','3 days ago',true,'applied',['PHP','Laravel','JavaScript','MySQL'],'Experienced in backend development, API integrations and maintaining business applications.','WebWorks Pvt. Ltd.','PHP Developer','2023-04','2026-10','Rajasthan Technical University','B.Tech','2019','2023','₹5,00,000 – ₹6,00,000 / year'],
                ['Pooja Verma','Full Stack Developer','2 Years','MCA','Ajmer, Rajasthan','4 days ago',true,'applied',['Laravel','React','JavaScript','Bootstrap'],'Full stack developer with experience building responsive interfaces and integrating APIs.','PixelCraft','Junior Developer','2024-01','Present','University of Rajasthan','MCA','2022','2024','₹4,50,000 – ₹5,50,000 / year'],
                ['Rahul Meena','Backend Developer','1 Year','BCA','Jaipur, Rajasthan','5 days ago',false,'hold',['PHP','MySQL','Node.js'],'Interested in backend engineering and database design, with practical project experience.','Freelance','Web Developer','2025-01','Present','University of Rajasthan','BCA','2021','2024','₹3,00,000 – ₹4,00,000 / year'],
                ['Neha Joshi','Laravel Developer','4 Years','MCA','Kota, Rajasthan','6 days ago',true,'shortlisted',['Laravel','PHP','Redis','REST API'],'Backend specialist with experience in Laravel queues, API development and application performance.','CodeSphere','Software Developer','2022-06','Present','Rajasthan Technical University','MCA','2019','2021','₹6,00,000 – ₹7,00,000 / year'],
                ['Karan Singh','PHP Developer','Fresher','BCA','Jaipur, Rajasthan','1 week ago',false,'rejected',['PHP','HTML','CSS','MySQL'],'Recent graduate with academic projects in PHP and MySQL.','Academic Projects','Developer','2025-01','2025-05','S. S. G. P. G. Pareek College','BCA','2022','2025','₹2,00,000 – ₹3,00,000 / year'],
                ['Isha Gupta','Software Developer','2.5 Years','B.Tech','Gurugram, Haryana','1 week ago',true,'applied',['PHP','Laravel','AWS','Git'],'Develops and supports web applications with a focus on maintainable backend code.','TechNova','Software Engineer','2023-05','Present','JECRC University','B.Tech','2018','2022','₹5,00,000 – ₹6,50,000 / year'],
                ['Mohit Jain','Web Developer','1.5 Years','BCA','Jaipur, Rajasthan','8 days ago',false,'hold',['PHP','JavaScript','jQuery'],'Web developer with experience in CMS updates, frontend fixes and PHP modules.','Digital Hub','Web Developer','2024-06','Present','University of Rajasthan','BCA','2021','2024','₹3,00,000 – ₹4,00,000 / year'],
            ],
            3 => [
                ['Pooja Sharma','UI/UX Designer','3 Years','B.Des','Jaipur, Rajasthan','1 day ago',true,'applied',['Figma','Prototyping','Wireframes','UX Research'],'Product designer focused on clear user flows, accessible interfaces and design systems.','DesignNest','UI/UX Designer','2023-02','Present','Pearl Academy','B.Des','2019','2023','₹5,00,000 – ₹6,00,000 / year'],
                ['Ritika Jain','Visual Designer','2 Years','BFA','Jaipur, Rajasthan','3 days ago',true,'shortlisted',['Figma','Adobe XD','UI Design'],'Creates web and mobile interfaces with strong visual consistency.','Studio Mint','Visual Designer','2024-01','Present','University of Rajasthan','BFA','2020','2023','₹4,00,000 – ₹5,00,000 / year'],
                ['Arjun Rathore','Product Designer','4 Years','M.Des','Delhi, India','5 days ago',false,'applied',['Figma','Design Systems','Research'],'Experienced in product discovery, wireframing and cross-functional design delivery.','Product Labs','Product Designer','2022-01','Present','NID','M.Des','2020','2022','₹7,00,000 – ₹8,00,000 / year'],
            ],
            4 => [
                ['Kavita Sharma','HR Executive','2 Years','MBA HR','Jaipur, Rajasthan','1 day ago',true,'applied',['Recruitment','HRMS','Onboarding'],'HR professional experienced in recruitment coordination, employee records and onboarding.','TalentBridge','HR Executive','2024-01','Present','Jaipur National University','MBA HR','2022','2024','₹3,00,000 – ₹4,00,000 / year'],
                ['Sonal Mehta','Talent Acquisition Associate','3 Years','MBA','Jaipur, Rajasthan','3 days ago',true,'shortlisted',['Sourcing','Interviewing','ATS'],'Experienced in candidate sourcing, screening and interview scheduling.','PeopleFirst','Recruiter','2023-02','Present','Amity University','MBA','2020','2022','₹4,00,000 – ₹5,00,000 / year'],
                ['Deepak Yadav','HR Coordinator','1 Year','BBA','Ajmer, Rajasthan','5 days ago',false,'applied',['HR Operations','Excel','Communication'],'Supports employee documentation, attendance and HR operations.','WorkHive','HR Assistant','2025-01','Present','University of Rajasthan','BBA','2021','2024','₹2,50,000 – ₹3,50,000 / year'],
            ],
            5 => [
                ['Rohit Verma','Frontend Developer','3 Years','B.Tech','Jaipur, Rajasthan','1 day ago',true,'applied',['React','JavaScript','CSS','REST API'],'Frontend engineer experienced in responsive React applications and API integration.','WebWorks','Frontend Developer','2023-01','Present','JECRC University','B.Tech','2018','2022','₹5,00,000 – ₹6,00,000 / year'],
                ['Anjali Saini','React Developer','2 Years','MCA','Jaipur, Rajasthan','2 days ago',true,'shortlisted',['React','Redux','Tailwind CSS'],'Builds reusable React components and accessible responsive user interfaces.','AppMakers','React Developer','2024-01','Present','Rajasthan Technical University','MCA','2022','2024','₹4,50,000 – ₹5,50,000 / year'],
                ['Vikas Kumar','Web Developer','1 Year','BCA','Kota, Rajasthan','4 days ago',false,'applied',['HTML','CSS','JavaScript'],'Junior web developer with project experience in frontend development.','Freelance','Web Developer','2025-01','Present','University of Rajasthan','BCA','2021','2024','₹2,50,000 – ₹3,50,000 / year'],
            ],
            15 => [
                ['Priya Agarwal','Digital Marketing Executive','3 Years','MBA','Jaipur, Rajasthan','2 days ago',true,'applied',['SEO','Google Ads','Analytics'],'Plans digital campaigns and tracks performance across search and social channels.','MarketPro','Marketing Executive','2023-02','Present','Jaipur National University','MBA','2020','2022','₹4,00,000 – ₹5,00,000 / year'],
                ['Nikhil Jain','SEO Specialist','2 Years','B.Com','Jaipur, Rajasthan','4 days ago',true,'shortlisted',['SEO','Keyword Research','GSC'],'Experienced in on-page SEO, keyword research and reporting.','RankUp','SEO Analyst','2024-01','Present','University of Rajasthan','B.Com','2019','2022','₹3,00,000 – ₹4,00,000 / year'],
            ],
            16 => [
                ['Manish Sharma','Store Manager','5 Years','Graduate','Jaipur, Rajasthan','1 day ago',true,'applied',['Inventory','Team Management','Billing'],'Retail operations professional with experience managing inventory and store teams.','Retail Point','Assistant Store Manager','2021-01','Present','University of Rajasthan','BA','2017','2020','₹4,00,000 – ₹5,00,000 / year'],
                ['Rakesh Singh','Floor Supervisor','3 Years','12th Pass','Jaipur, Rajasthan','3 days ago',true,'shortlisted',['Customer Service','Stock Control','POS'],'Experienced in daily store operations, customer support and stock handling.','City Mart','Floor Supervisor','2023-01','Present','RBSE','Senior Secondary','2017','2019','₹3,00,000 – ₹4,00,000 / year'],
            ],
        ];

        $rows = $common[$jobId] ?? $common[2];
        return array_map(function (array $r, int $index) {
            return [
                'id' => $index + 1, 'name' => $r[0], 'role' => $r[1], 'experience' => $r[2], 'education' => $r[3],
                'location' => $r[4], 'applied' => $r[5], 'relevant' => $r[6], 'status' => $r[7], 'skills' => $r[8],
                'about' => $r[9], 'company' => $r[10], 'designation' => $r[11], 'from' => $r[12], 'to' => $r[13],
                'college' => $r[14], 'degree' => $r[15], 'education_from' => $r[16], 'education_to' => $r[17],
                'salary' => $r[18], 'email' => strtolower(str_replace(' ', '.', $r[0])).'@example.com',
                'phone' => '+91 98XX-XX'.str_pad((string) (1200 + $index), 4, '0', STR_PAD_LEFT),
                'resume' => null,
            ];
        }, $rows, array_keys($rows));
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
            case 'title':
                return fn ($a, $b) => strcasecmp($a['title'], $b['title']);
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
            'shortlisted'  => array_sum(array_column($jobs, 'shortlisted')),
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
            'support_phone' => config('employer.support_phone'),
        ];
    }

    /**
     * All jobs of this employer.
     *
     * status: active | inactive | draft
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
            ['Secretary / Executive Assistant', 'Tonk Road, Jaipur', 'inactive', '2026-06-15', '1 year - 8 years', '12th Pass', 'Thoda English', 30000, 50000, 'Full Time', 0, 0, 37989, 0, ['MS Office', 'Communication']],
            ['PHP Laravel Developer', 'Malviya Nagar, Jaipur', 'active', '2026-11-20', '2 years - 5 years', 'Graduate', 'Good English', 40000, 70000, 'Full Time', 38, 9, 12840, 12, ['PHP', 'Laravel', 'MySQL']],
            ['UI/UX Designer', 'Vaishali Nagar, Jaipur', 'active', '2026-11-12', '1 year - 3 years', 'Graduate', 'Good English', 30000, 50000, 'Full Time', 24, 6, 8420, 8, ['Figma', 'Prototyping']],
            ['HR Executive', 'Sector 62, Gurugram', 'active', '2026-10-28', '0 years - 2 years', 'Graduate', 'Good English', 20000, 30000, 'Contract', 16, 3, 15210, 4, ['Recruitment']],
            ['Frontend Developer', 'Remote', 'active', '2026-10-05', '1 year - 4 years', 'Graduate', 'Good English', 35000, 60000, 'Full Time', 52, 14, 9760, 8, ['React', 'JavaScript']],
            ['Marketing Intern', 'C-Scheme, Jaipur', 'inactive', '2026-08-18', '0 years - 1 year', '12th Pass', 'Thoda English', 8000, 12000, 'Internship', 21, 2, 5120, 3, ['SEO', 'Social Media']],
            ['Accountant', 'Mansarovar, Jaipur', 'inactive', '2026-07-02', '2 years - 6 years', 'Graduate', 'Thoda English', 25000, 40000, 'Full Time', 9, 1, 20450, 1, ['Tally', 'GST']],
            ['Sales Executive', 'Tonk Road, Jaipur', 'inactive', '2026-11-30', '0 years - 3 years', '12th Pass', 'Thoda English', 18000, 28000, 'Full Time', 0, 0, 41200, 0, ['Field Sales']],
            ['Delivery Partner', 'Jhotwara, Jaipur', 'inactive', '2026-09-10', 'Fresher', '10th Pass', 'No English', 15000, 22000, 'Part Time', 0, 0, 0, 0, []],
            ['Graphic Designer', 'Bani Park, Jaipur', 'inactive', '2026-06-01', '1 year - 3 years', 'Graduate', 'Good English', 22000, 35000, 'Full Time', 14, 2, 6310, 2, ['Photoshop', 'Illustrator']],
            ['Customer Support', 'Noida', 'inactive', '2026-05-14', 'Fresher', '12th Pass', 'Good English', 16000, 24000, 'Full Time', 0, 0, 0, 0, ['Voice Process']],
            ['Data Analyst', 'Pune', 'draft', '2026-12-01', '1 year - 3 years', 'Graduate', 'Good English', 30000, 50000, 'Full Time', 0, 0, 0, 0, ['SQL', 'Excel']],
            ['Content Writer', 'Remote', 'draft', '2026-11-26', '1 year - 2 years', 'Graduate', 'Good English', 20000, 30000, 'Part Time', 0, 0, 0, 0, ['SEO Writing']],
            ['Receptionist', 'Tonk Road, Jaipur', 'draft', '2026-11-22', '0 years - 2 years', '12th Pass', 'Thoda English', 14000, 20000, 'Full Time', 0, 0, 0, 0, []],
            ['Digital Marketing Executive', 'Raja Park, Jaipur', 'active', '2026-09-25', '1 year - 4 years', 'Graduate', 'Good English', 25000, 45000, 'Full Time', 31, 5, 11300, 6, ['Google Ads', 'SEO']],
            ['Store Manager', 'Vidhyadhar Nagar, Jaipur', 'active', '2026-09-02', '3 years - 8 years', 'Graduate', 'Good English', 35000, 55000, 'Full Time', 17, 4, 7430, 5, ['Inventory']],
        ];

        return array_map(function (array $r, int $i) use ($company) {
            $statusCounts = ['shortlisted' => 0, 'hold' => 0, 'rejected' => 0];
            $savedStatuses = session('employer_application_statuses.'.($i + 1), []);
            foreach ($this->sampleApplications($i + 1) as $candidate) {
                $candidateStatus = $savedStatuses[$candidate['id']] ?? $candidate['status'];
                if (array_key_exists($candidateStatus, $statusCounts)) $statusCounts[$candidateStatus]++;
            }
            return [
                'id' => $i + 1, 'title' => $r[0], 'company' => $company, 'location' => $r[1], 'phone' => '+91- 9799003512',
                'status' => $r[2], 'posted_at' => $r[3], 'experience' => $r[4], 'education' => $r[5], 'english' => $r[6],
                'salary_min' => $r[7], 'salary_max' => $r[8], 'job_type' => $r[9],
                'responses' => $r[10], 'hot_leads' => $r[11], 'candidates' => $r[12], 'interviews' => $r[13],
                'shortlisted' => $statusCounts['shortlisted'], 'on_hold' => $statusCounts['hold'], 'rejected_applications' => $statusCounts['rejected'],
                'skills' => $r[14], 'posted_by' => 'You',
                // SAMPLE: valid till = posted_at + 30 din. Database me apni valid_till date (Y-m-d) bhejiye.
                'valid_till' => date('Y-m-d', strtotime($r[3].' +30 days')),
                'industry' => null, 'vacancies' => null, 'description' => [],
            ];
        }, $rows, array_keys($rows));
    }
}
