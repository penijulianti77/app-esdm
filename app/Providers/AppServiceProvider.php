<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
        // Define authorization gates
        Gate::define('lowongan.verify', function ($user) {
            return in_array(
                optional($user->pegawai)->role,
                ['admin_eselon3', 'admin_eselon2', 'admin_eselon1']
            );
        });

        Gate::define('lowongan.approve', function ($user) {
            return in_array(
                optional($user->pegawai)->role,
                ['admin_eselon2', 'admin_eselon1']
            );
        });

        Gate::define('lowongan.publish', function ($user) {
            return in_array(
                optional($user->pegawai)->role,
                ['admin_eselon1']
            );
        });
    }
}
