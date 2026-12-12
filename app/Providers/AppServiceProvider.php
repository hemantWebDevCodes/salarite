<?php

namespace App\Providers;

use App\Services\PlanCatalog;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (app()->environment('production')) {
           URL::forceScheme('https');
        }

        // Employer header ka cart: Add To Cart me jo plan dala wahi dikhta hai
        View::composer('components.employer.header', function ($view) {
            $plan = PlanCatalog::cartPlan(app()->environment('local') || (bool) config('employer.show_sample'));

            $view->with('cart', [
                'plan' => $plan,
                'count' => $plan ? 1 : 0,
                'total' => $plan ? PlanCatalog::cartTotals($plan)['total'] : 0,
            ]);
        });
    }
}
