<?php

namespace App\Providers;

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
        // Share company profile data with all views
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            $profile = \Illuminate\Support\Facades\Schema::hasTable('company_profiles')
                ? \App\Models\CompanyProfile::find(1)
                : null;
            
            // Fallback object to prevent null pointer errors if table hasn't been seeded yet
            if (!$profile) {
                $profile = new \App\Models\CompanyProfile([
                    'name' => 'PT ALTO SENTOSA',
                    'email' => 'sales@alto-sentosa.com',
                    'phone' => '(021) - 5010 1875',
                    'address' => 'Alam Sutera, Tangerang',
                    'about' => 'Industrial Electronic Repair & maintenance bisnis',
                    'logo' => 'logo.png'
                ]);
            }
            
            $view->with('companyProfile', $profile);
        });
    }
}
