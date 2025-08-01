<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\MasterModuleCategory;
use Illuminate\Support\Facades\View;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('layouts.sidebar', function ($view) {
            $categories = MasterModuleCategory::with('form')->get();
            $view->with('sidebarCategories', $categories);
        });
    }
}
