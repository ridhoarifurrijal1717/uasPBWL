<?php

namespace App\Providers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFive();
        Carbon::setLocale('id');

        // Badge jumlah pendaftar yang menunggu persetujuan (menu admin)
        View::composer('layouts.app', function ($view) {
            $pending = 0;
            if (auth()->check() && auth()->user()->isAdmin()) {
                $pending = User::where('role', 'anggota')->where('status', 'pending')->count();
            }
            $view->with('pendingCount', $pending);
        });
    }
}
