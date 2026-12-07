<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Employer\Concerns\EmployerPage;
use App\Services\PlanCatalog;
use Illuminate\Http\Request;

/** View All Plans: Job Posting, Virtual HR and HR Strategy & Setup in one tabbed page. */
class PlansController extends Controller
{
    use EmployerPage;

    public const TABS = [
        'job-posting' => ['Job Posting Plans', 'bi-briefcase-fill'],
        'virtual-hr'  => ['Virtual HR Plans', 'bi-headset'],
        'hr-strategy' => ['HR Strategy & Setup', 'bi-diagram-3-fill'],
    ];

    public function index(Request $request)
    {
        $sample = $this->sample();
        $tab = array_key_exists($request->query('tab'), self::TABS) ? $request->query('tab') : 'job-posting';

        return view('pages.employer.plans', [
            'account' => $this->account(),
            'isSample' => $sample,
            'tabs' => self::TABS,
            'tab' => $tab,
            'plans' => [
                'job-posting' => PlanCatalog::jobPlans($sample),
                'virtual-hr' => PlanCatalog::consultPlans('virtual-hr', $sample),
                'hr-strategy' => PlanCatalog::consultPlans('hr-strategy', $sample),
            ],
        ]);
    }

    /** "Add To Cart" / "Buy Now" on a job posting plan. */
    public function checkout(Request $request)
    {
        $data = $request->validate([
            'plan_id' => ['required', 'integer'],
            'action' => ['required', 'in:cart,buy'],
        ]);

        abort_if(collect(PlanCatalog::jobPlans($this->sample()))->firstWhere('id', (int) $data['plan_id']) === null, 404);

        // TODO: cart me daalein / payment gateway par redirect karein.
        return back()->with('status', $data['action'] === 'buy'
            ? 'Payment gateway yahan connect karein.'
            : 'Cart yahan connect karein.');
    }
}
