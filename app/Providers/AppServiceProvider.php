<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Data mockup (config/baliyoni.php) dibagikan ke semua view.
        View::share([
            'brand' => config('baliyoni.brand'),
            'contact' => config('baliyoni.contact'),
            'navigation' => config('baliyoni.navigation'),
            'companies' => config('baliyoni.companies'),
            'lorem' => config('baliyoni.lorem'),
        ]);
    }
}
