<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        // Memastikan jika akses dashboard dialirkan ke route yang benar
        // Ini membantu jika ada redirect yang 'nyangkut'
        if (request()->is('dashboard') && auth()->check()) {
            if (auth()->user()->role === 'admin') {
                redirect()->route('admin.dashboard')->send();
            }
        }
    }
}