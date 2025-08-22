<?php

namespace App\Providers;

use App\Models\Anggota;
use Illuminate\Support\Facades\Auth;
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

        View::composer('*', function ($view) {
            $isAvailable = false;

            if (Auth::check()) {
                $user = Auth::user();
                $isAvailable = Anggota::where('user_id', $user->id)->exists() || $user->role === 'admin';
            }

            $view->with('isAvailable', $isAvailable);
        });
    }
}
