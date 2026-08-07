<?php

namespace App\Providers;

use App\Models\ExpenseCategory;
use App\Models\Festival;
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
        View::composer(['expenses.*', 'dashboard'], function ($view) {
            $view->with('expenseCategories', ExpenseCategory::options());
        });

        View::composer(['donations.*', 'expenses.*'], function ($view) {
            $view->with('festivals', Festival::options());
        });
    }
}
