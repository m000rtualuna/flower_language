<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Notification;
use Illuminate\Support\Facades\View;
use Carbon\Carbon;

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
        Carbon::setLocale('ru');

        View::composer('layouts.main', function ($view) {
            $unreadCount = Notification::where('user_id', auth()->id())
                ->where('is_read', false)
                ->count();

            $view->with('unreadCount', $unreadCount);
        });
    }
}
