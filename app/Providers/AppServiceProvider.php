<?php

namespace App\Providers;

use App\Models\Expense;
use App\Models\MealPlan;
use App\Models\ShoppingItem;
use App\Policies\OwnerPolicy;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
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
        Carbon::setLocale(config('app.locale'));
        Paginator::useBootstrapFive();

        Gate::policy(MealPlan::class, OwnerPolicy::class);
        Gate::policy(ShoppingItem::class, OwnerPolicy::class);
        Gate::policy(Expense::class, OwnerPolicy::class);
    }
}
