<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Employer dashboard.
 *
 * APNA DATABASE JODNE KE LIYE sirf account() aur jobs() badlein.
 * View ko wahi array keys chahiye jo yahan likhi hain.
 * Until then, only on your local machine (APP_ENV=local), SAMPLE data is shown.
 */
class DashboardController extends Controller
{
    private const PER_PAGE = 5;

    public function index(Request $request)
    {
        $tab = $request->query('tab') === 'draft' ? 'draft' : 'posted';

        $q = $request->query('q');
        $q = is_string($q) ? trim(mb_substr($q, 0, 100)) : '';

        $status = $request->query('status');
        $status = $tab === 'posted' && in_array($status, ['live', 'expired'], true) ? $status : 'all';

        $found = array_values(array_filter($this->jobs(), function (array $job) use ($tab, $q, $status) {
            if (($job['status'] === 'draft') !== ($tab === 'draft')) {
                return false;
            }
            if ($status !== 'all' && $job['status'] !== $status) {
                return false;
            }
            if ($q === '') {
                return true;
            }
            $text = $job['title'].' '.$job['location'].' '.implode(' ', $job['skills']);

            return mb_stripos($text, $q) !== false;
        }));

        $lastPage = max(1, (int) ceil(count($found) / self::PER_PAGE));
        $page = min($lastPage, max(1, (int) $request->query('page', 1)));

        return view('pages.employer.dashboard', [
            'account'  => $this->account(),
            'jobs'     => array_slice($found, ($page - 1) * self::PER_PAGE, self::PER_PAGE),
            'found'    => count($found),
            'page'     => $page,
            'lastPage' => $lastPage,
            'tab'      => $tab,
            'q'        => $q,
            'status'   => $status,
            'isSample' => $this->sample(),
        ]);
    }

    /** Sample data shows on local, or anywhere when SHOW_SAMPLE_DATA=true (live demo). */
    private function sample(): bool
    {
        return app()->environment('local') || (bool) config('employer.show_sample');
    }

    /** Logged in employer: name, plan and limits. */
    private function account(): array
    {
        // details typed in the registration form, if any
        $draft = session('employer_draft', []);
        $name = $draft['gst']['trade_name'] ?? $draft['data']['company_name'] ?? 'Your company';
        $logo = !empty($draft['data']['logo_path']) ? Storage::disk('public')->url($draft['data']['logo_path']) : null;

        $sample = $this->sample();
        $validTill = $sample ? new \DateTimeImmutable('+55 days') : null;
        $today = new \DateTimeImmutable('today');

        return [
            'company_name'  => $name,
            'logo_url'      => $logo,
            'total_jobs'    => $sample ? count($this->jobs()) : 0,
            'job_limit'     => ['used' => $sample ? 1 : 0, 'total' => $sample ? 4 : 0],
            'valid_till'    => $validTill ? $validTill->format('d-M-Y') : null,
            'days_left'     => $validTill ? (int) $today->diff($validTill->setTime(0, 0))->format('%r%a') : null,
            'support_phone' => '+91 8905987208',
        ];
    }

    /**
     * All jobs of this employer, newest first.
     *
     * status: live | expired | draft. "posted" is ready-made text, e.g. $job->created_at->diffForHumans().
     * For a large table, filter and paginate in the query instead of in index().
     */
    private function jobs(): array
    {
        if (!$this->sample()) {
            return [];
        }

        $rows = [
            // title, location, experience, posted, status, skills, vacancies, type, salary, applications,
            // views (null = hide), days_left (live jobs only, null = hide), is_new (posted in the last few days)
            ['AI Specialist', 'Panipat', '1.2 - 10.1 years', '2 days ago', 'live', ['Artificial Intelligence', 'Python', 'Machine Learning', 'NLP', 'TensorFlow'], 4, 'Full Time', '1,00,000 - 3,00,000', 1, 128, 23, true],
            ['UI/UX Designer', 'Jaipur', '1 - 3 years', '1 week ago', 'live', ['Figma', 'Prototyping'], 2, 'Full Time', '3,00,000 - 5,00,000', 0, 64, 5, false],
            ['3D Modeling Designer', '', '2 - 4 years', '1 year ago', 'expired', [], 1, 'Permanent', '2,40,000 - 4,00,000', 2, 310, null, false],
            ['PHP Laravel Developer', 'Jaipur', '2 - 5 years', '1 year ago', 'expired', ['PHP', 'Laravel', 'MySQL', 'REST APIs'], 3, 'Full Time', '4,00,000 - 7,00,000', 12, 1240, null, false],
            ['HR Executive', 'Delhi NCR', '0 - 2 years', '1 year ago', 'expired', ['Recruitment'], 1, 'Full Time', '2,00,000 - 3,00,000', 5, 540, null, false],
            ['Marketing Intern', 'Remote', '0 - 1 years', '2 years ago', 'expired', ['SEO', 'Social Media'], 2, 'Internship', '1,00,000 - 1,50,000', 8, 722, null, false],
            ['Data Analyst', 'Pune', '1 - 3 years', 'Saved 3 days ago', 'draft', ['SQL', 'Excel'], 2, 'Full Time', '3,50,000 - 6,00,000', 0, null, null, false],
        ];

        return array_map(function (array $r, int $i) {
            return [
                'id' => $i + 1, 'title' => $r[0], 'location' => $r[1], 'experience' => $r[2], 'posted' => $r[3],
                'status' => $r[4], 'skills' => $r[5], 'vacancies' => $r[6], 'job_type' => $r[7],
                'salary' => $r[8], 'hr_contact' => '9000000000', 'applications' => $r[9],
                'views' => $r[10], 'days_left' => $r[11], 'is_new' => $r[12],
            ];
        }, $rows, array_keys($rows));
    }
}
