<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Jobs listing for candidates (opens from "Show Jobs" after the profile is finished).
 * jobs() returns sample data. Replace it with your database query when ready.
 */
class JobsController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $jobs = array_values(array_filter($this->jobs(), function (array $job) use ($q) {
            return $q === '' || mb_stripos($job['title'].' '.$job['company'].' '.$job['location'].' '.implode(' ', $job['skills']), $q) !== false;
        }));

        return view('pages.jobs', ['jobs' => $jobs, 'q' => $q]);
    }

    private function jobs(): array
    {
        $rows = [
            ['PHP Laravel Developer', 'Dream Tech Solutions', 'Jaipur', '2 - 5 years', '4,00,000 - 7,00,000', 'Full Time', 'Work from Office', ['PHP', 'Laravel', 'MySQL'], '2 days ago'],
            ['UI/UX Designer', 'Pixel Studio', 'Remote', '1 - 3 years', '3,00,000 - 5,00,000', 'Full Time', 'Work from home', ['Figma', 'Prototyping'], '3 days ago'],
            ['Digital Marketing Intern', 'GrowthHub', 'Delhi NCR', '0 - 1 years', '10,000 / month', 'Internship', 'Hybrid', ['SEO', 'Social Media'], '1 week ago'],
            ['HR Executive', 'PeopleFirst', 'Pune', '0 - 2 years', '2,00,000 - 3,00,000', 'Full Time', 'Work from Office', ['Recruitment', 'Onboarding'], '1 week ago'],
            ['Data Analyst', 'Insight Labs', 'Bengaluru', '1 - 3 years', '3,50,000 - 6,00,000', 'Full Time', 'Hybrid', ['SQL', 'Excel', 'Power BI'], '2 weeks ago'],
            ['Customer Support Executive', 'HelpDesk Pro', 'Mumbai', 'Fresher', '1,80,000 - 2,50,000', 'Full Time', 'Work from Office', ['Communication', 'CRM'], '2 weeks ago'],
        ];

        return array_map(fn ($r) => [
            'title' => $r[0], 'company' => $r[1], 'location' => $r[2], 'experience' => $r[3], 'salary' => $r[4],
            'type' => $r[5], 'mode' => $r[6], 'skills' => $r[7], 'posted' => $r[8],
        ], $rows);
    }
}
