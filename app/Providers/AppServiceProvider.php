<?php

namespace App\Providers;

use App\Models\User;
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
          view()->composer('*', function ($view) {
            $view->with('doctors', User::where('type', 'doctor')->get());
        });
        view()->composer('*', function ($view){
            $view->with('hospital', 'Perfect Cure');
        });
    }
}
