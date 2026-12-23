<?php

namespace App\Services;

/**
 * Plans + service-page content for the employer side
 * (My Subscription, Virtual HR, HR Strategy & Setup, View All Plans).
 *
 * DATABASE JODNE KE LIYE sirf jobPlans(), consultPlans() aur subscriptions() badlein.
 * Return arrays ke keys wahi rakhein, views kuch nahi badalna padega.
 *
 * Plan keys:
 *   id, name, price, mrp, tag (optional), featured (bool),
 *   specs    => [[icon, label, value], ...]   (job posting plans)
 *   features => ['text', ...]                  (Virtual HR / HR Strategy plans)
 *
 * Price ya MRP galat ho (mrp <= price) to discount badge apne aap chhup jata hai.
 */
class PlanCatalog
{
    public const SERVICES = ['job-posting', 'virtual-hr', 'hr-strategy'];

    /** Tab key => name used in the callback form (must match SubscriptionController::callback validation). */
    public const SERVICE_NAMES = [
        'job-posting' => 'Job Posting',
        'virtual-hr'  => 'Virtual HR',
        'hr-strategy' => 'HR Strategy & Setup',
    ];

    /** 1999 -> "1,999", 199999 -> "1,99,999" (Indian digit grouping). */
    public static function inr(float|int $n): string
    {
        $n = (int) round($n);
        $s = (string) abs($n);
        if (strlen($s) > 3) {
            $s = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', substr($s, 0, -3)).','.substr($s, -3);
        }

        return ($n < 0 ? '-' : '').$s;
    }

    /** Whole-number discount %, 0 when there is no real discount. */
    public static function discount(array $plan): int
    {
        $price = (float) ($plan['price'] ?? 0);
        $mrp = (float) ($plan['mrp'] ?? 0);

        return ($mrp > 0 && $mrp > $price) ? (int) round(($mrp - $price) / $mrp * 100) : 0;
    }

    /** The plan added with "Add To Cart" (kept in the session), or null when the cart is empty. */
    public static function cartPlan(bool $sample): ?array
    {
        $id = (int) session('employer_cart_plan');

        return $id ? collect(self::jobPlans($sample))->firstWhere('id', $id) : null;
    }

    /** Price breakup of one plan: sub_total (MRP), discount, 18% GST and the total to pay. */
    public static function cartTotals(array $plan): array
    {
        $price = (float) $plan['price'];
        $mrp = max((float) $plan['mrp'], $price);
        $gst = round($price * 0.18, 2);

        return [
            'sub_total' => $mrp,
            'discount' => $mrp - $price,
            'gst' => $gst,
            'total' => $price + $gst,
            'percent' => self::discount($plan),
        ];
    }

    /** Job posting plans (sample rows only on local; baaki jagah database se). */
    public static function jobPlans(bool $sample): array
    {
        if (! $sample) {
            return []; // TODO: apne database se
        }

        $specs = fn (string $validity, int $jobs) => [
            ['bi-calendar3', 'Validity', $validity],
            ['bi-briefcase', 'No. of jobs', (string) $jobs],
            ['bi-people', 'User access', 'Unlimited'],
            ['bi-clock-history', 'Job stays active', '30 days from posting'],
        ];

        return [
            ['id' => 1, 'name' => 'QuickHire', 'price' => 0, 'mrp' => 1999, 'featured' => false, 'specs' => $specs('1 Month', 2)],
            ['id' => 2, 'name' => 'SwiftHire', 'price' => 2549, 'mrp' => 2999, 'featured' => true, 'specs' => $specs('2 Months', 4)],
            ['id' => 3, 'name' => 'PowerHire', 'price' => 2999, 'mrp' => 3999, 'featured' => false, 'specs' => $specs('3 Months', 5)],
        ];
    }

    /** Virtual HR ('virtual-hr') and HR Strategy & Setup ('hr-strategy') packages. */
    public static function consultPlans(string $key, bool $sample): array
    {
        if (! $sample) {
            return []; // TODO: apne database se
        }

        return match ($key) {
            'virtual-hr' => [
                ['id' => 11, 'name' => 'Virtual HR 1-10', 'tag' => null, 'price' => 15000, 'mrp' => 17999, 'featured' => false,
                    'features' => ['Dedicated HR executive', 'Recruitment support for open roles', 'Onboarding and employee files', 'Monthly HR summary']],
                ['id' => 12, 'name' => 'Virtual HR 10-15', 'tag' => 'HireNOW', 'price' => 25000, 'mrp' => 29999, 'featured' => true,
                    'features' => ['Everything in Virtual HR 1-10', 'Attendance and leave tracking', 'HR policy upkeep', 'Priority support on call']],
                ['id' => 13, 'name' => 'Virtual HR 15-50', 'tag' => null, 'price' => 45000, 'mrp' => 54999, 'featured' => false,
                    'features' => ['Everything in Virtual HR 10-15', 'Dedicated HR team, not one person', 'Employee engagement activities', 'Quarterly HR review']],
            ],
            'hr-strategy' => [
                ['id' => 21, 'name' => 'HR Setup Essentials', 'tag' => null, 'price' => 24999, 'mrp' => 29999, 'featured' => false,
                    'features' => ['HR policy handbook', 'Offer and appointment letter templates', 'Leave and attendance rules', 'Handover session for your team']],
                ['id' => 22, 'name' => 'HR Strategy Pro', 'tag' => 'Complete setup', 'price' => 49999, 'mrp' => 59999, 'featured' => true,
                    'features' => ['Everything in Essentials', 'Org structure and role definitions', 'Performance and appraisal framework', 'Compliance roadmap', '30 days of post-setup support']],
            ],
            default => [],
        };
    }

    /**
     * What the My Subscription page shows for each service.
     * valid_until: Y-m-d or null. total / remaining only matter for job-posting.
     */
    public static function subscriptions(bool $sample): array
    {
        $job = $sample
            ? ['active' => true, 'total' => 4, 'remaining' => 3, 'valid_until' => '2027-01-25']
            : ['active' => false, 'total' => null, 'remaining' => null, 'valid_until' => null];

        $none = ['active' => false, 'total' => null, 'remaining' => null, 'valid_until' => null];

        $out = ['job-posting' => $job, 'virtual-hr' => $none, 'hr-strategy' => $none];
        foreach ($out as $key => &$row) {
            $row['days_left'] = self::daysLeft($row['valid_until']);
            $row['valid_label'] = $row['valid_until'] ? date('j M Y', strtotime($row['valid_until'])) : null;
        }

        return $out;
    }

    public static function daysLeft(?string $date): ?int
    {
        if (! $date) {
            return null;
        }
        $diff = (new \DateTime('today'))->diff(new \DateTime($date));

        return $diff->invert ? 0 : $diff->days;
    }

    /** Text for the Virtual HR / HR Strategy & Setup pages. Copy yahin se edit karein. */
    public static function service(string $key): array
    {
        $all = [
            'virtual-hr' => [
                'key' => 'virtual-hr',
                'title' => 'Virtual HR',
                'eyebrow' => 'Managed HR service',
                'icon' => 'bi-headset',
                'tagline' => 'A dedicated HR partner for your team, without the cost of building a full in-house HR department.',
                'points' => ['Dedicated HR executive', 'Hiring to onboarding, covered', 'Everyday people operations handled'],
                'features_title' => 'What your Virtual HR takes care of',
                'features' => [
                    ['bi-person-plus', 'Recruitment support', 'Sourcing, screening and interview coordination for your open roles.'],
                    ['bi-file-earmark-check', 'Onboarding and documents', 'Offer letters, joining formalities and employee files, organised from day one.'],
                    ['bi-calendar-check', 'Attendance and leave', 'Track attendance, leaves and holidays with clear monthly reports.'],
                    ['bi-shield-check', 'Policies and compliance', 'HR policies and statutory checklists kept current and easy to follow.'],
                    ['bi-chat-dots', 'Employee engagement', 'Regular check-ins and activities that keep your team motivated.'],
                    ['bi-bar-chart-line', 'Reports and reviews', 'Simple HR summaries so you always know where your team stands.'],
                ],
                'steps_title' => 'Up and running in three steps',
                'steps' => [
                    ['Tell us about your team', 'Share your team size, hiring needs and current HR gaps on a short call.'],
                    ['Meet your HR partner', 'We assign a dedicated HR executive and agree on what they will handle.'],
                    ['Let HR run smoothly', 'Your partner works with you every week and shares regular progress reports.'],
                ],
                'plans_title' => 'Virtual HR plans',
                'plans_text' => 'Pick the size that matches your team. Not sure? Request a call back and we will help you choose.',
                'faqs' => [
                    ['Who is Virtual HR for?', 'Growing companies that need dependable HR support but are not ready to hire a full HR team.'],
                    ['Can I change my plan later?', 'Yes. As your team grows you can move to a bigger plan. Our team will help you with the switch.'],
                    ['How soon can we start?', 'After the first call we agree on scope and assign your HR partner. Our team will confirm the exact start date with you.'],
                    ['Can I get something customised?', 'Of course. Share your requirement on a call and we will put together a plan around it.'],
                ],
                'cta_title' => 'Ready to hand over the HR work?',
                'cta_text' => 'Leave your number and our team will call you back to understand what you need.',
            ],
            'hr-strategy' => [
                'key' => 'hr-strategy',
                'title' => 'HR Strategy & Setup',
                'eyebrow' => 'Consulting and setup',
                'icon' => 'bi-diagram-3-fill',
                'tagline' => 'Build the policies, structure and processes your company needs to grow with confidence.',
                'points' => ['Policies written for your company', 'Clear roles and structure', 'Handover your team can run with'],
                'features_title' => 'What we set up for you',
                'features' => [
                    ['bi-journal-text', 'HR policy handbook', 'Leave, conduct, attendance and more, written in plain language for your team.'],
                    ['bi-diagram-3', 'Org structure and roles', 'Clear reporting lines and role descriptions for every position.'],
                    ['bi-person-check', 'Hiring and onboarding', 'Repeatable steps and templates, from job post to first-day induction.'],
                    ['bi-graph-up-arrow', 'Performance framework', 'Goals, reviews and appraisal cycles that are fair and easy to run.'],
                    ['bi-shield-check', 'Compliance roadmap', 'A practical checklist of what applies to your business and when.'],
                    ['bi-currency-rupee', 'Salary and leave structure', 'Pay bands, leave rules and benefits designed to attract and keep talent.'],
                ],
                'steps_title' => 'How the setup works',
                'steps' => [
                    ['Discovery call', 'We learn about your business, team size and what is not working today.'],
                    ['Design', 'We draft your HR structure, policies and processes for your review.'],
                    ['Implement', 'We refine with your feedback and put everything in place.'],
                    ['Handover and support', 'We train your team and stay available while you get started.'],
                ],
                'plans_title' => 'HR Strategy & Setup packages',
                'plans_text' => 'Start with the essentials or go for a complete setup. We can also tailor a package for you.',
                'faqs' => [
                    ['Do I need an HR team already?', 'No. Many of our clients are building HR for the first time. We set things up so a small team can manage them.'],
                    ['How long does a setup take?', 'It depends on your size and scope. We will share a clear timeline after the discovery call.'],
                    ['Will the policies be specific to my company?', 'Yes. Everything is drafted around your business, not copied from a generic template.'],
                    ['Can I combine this with Virtual HR?', 'Yes. Many companies set up with us first and then continue with a Virtual HR partner.'],
                ],
                'cta_title' => 'Let us design your HR foundation',
                'cta_text' => 'Leave your number and our team will call you to talk through your goals.',
            ],
        ];

        return $all[$key] ?? abort(404);
    }
}
