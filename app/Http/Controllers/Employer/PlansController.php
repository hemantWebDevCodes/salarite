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

        // Add To Cart: remember the plan and open the cart page.
        if ($data['action'] === 'cart') {
            $request->session()->put('employer_cart_plan', (int) $data['plan_id']);

            return redirect()->route('employer.cart');
        }

        // TODO: payment gateway par redirect karein.
        return back()->with('status', 'Payment gateway yahan connect karein.');
    }

    /** Cart page: the plan added with "Add To Cart", price breakup and coupon box. */
    public function cart(Request $request)
    {
        $plan = collect(PlanCatalog::jobPlans($this->sample()))
            ->firstWhere('id', (int) $request->session()->get('employer_cart_plan'));

        $bill = null;
        if ($plan) {
            $price = (float) $plan['price'];
            $mrp = max((float) $plan['mrp'], $price);
            $gst = round($price * 0.18, 2);   // GST 18% on the selling price
            $bill = [
                'sub_total' => $mrp,
                'discount' => $mrp - $price,
                'gst' => $gst,
                'total' => $price + $gst,
                'percent' => PlanCatalog::discount($plan),
            ];
        }

        return view('pages.employer.cart', [
            'account' => $this->account(),
            'plan' => $plan,
            'bill' => $bill,
        ]);
    }

    /** Remove the plan from the cart. */
    public function cartRemove(Request $request)
    {
        $request->session()->forget('employer_cart_plan');

        return redirect()->route('employer.cart')->with('status', 'Plan removed from your cart.');
    }

    /** Coupon box. TODO: coupon ko apne database se check karein. */
    public function cartCoupon(Request $request)
    {
        $request->validate(['coupon' => ['required', 'string', 'max:30']], ['coupon.required' => 'Enter a coupon code.']);

        return back()->withInput()->withErrors(['coupon' => 'This coupon is not valid.']);
    }
}
