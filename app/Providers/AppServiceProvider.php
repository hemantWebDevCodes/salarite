<?php

namespace App\Providers;

use App\Services\PlanCatalog;
use App\Services\ProfileStore;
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

        // Candidate sidebar: naam + Work Status har page par chahiye (profile page aur jobs page dono),
        // isliye controller se pass karne ki jagah yahin se de rahe hain.
        View::composer('components.sidebar', function ($view) {
            $view->with('sidebarProfile', app(ProfileStore::class)->flat());
        });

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
