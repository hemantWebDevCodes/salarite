<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Employer\Concerns\EmployerPage;
use App\Services\PlanCatalog;

/** Virtual HR and HR Strategy & Setup pages (same layout, different content in PlanCatalog::service()). */
class ServicePageController extends Controller
{
    use EmployerPage;

    public function virtualHr()
    {
        return $this->page('virtual-hr');
    }

    public function hrStrategy()
    {
        return $this->page('hr-strategy');
    }

    private function page(string $key)
    {
        return view('pages.employer.service', [
            'account' => $this->account(),
            'isSample' => $this->sample(),
            'service' => PlanCatalog::service($key),
            'serviceName' => PlanCatalog::SERVICE_NAMES[$key],
            'sub' => PlanCatalog::subscriptions($this->sample())[$key],
            'plans' => PlanCatalog::consultPlans($key, $this->sample()),
        ]);
    }
}
