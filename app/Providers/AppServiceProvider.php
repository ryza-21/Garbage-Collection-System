<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\CollectionProblemReport;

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
        View::composer('admin.*', function ($view) {

            $unreadCount = 0;

            if (Auth::check() && Auth::user()->role === 'admin') {
                $unreadCount = CollectionProblemReport::whereNull('notification_read_at')
                    ->count();
            }

            $view->with('unreadCount', $unreadCount);
        });
    }
}
