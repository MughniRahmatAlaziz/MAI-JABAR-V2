<?php

namespace App\Providers;

use Filament\Facades\Filament;
// UBAH BARIS INI:
// use Illuminate\Support\Facades\View;
// MENJADI INI:
use Filament\Support\Facades\FilamentView;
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
        Filament::serving(function () {
            // DAN UBAH PANGGILAN METHODNYA DI SINI
            FilamentView::registerRenderHook(
                'panels::head.end',
                fn(): string => '<link rel="stylesheet" href="' . asset('css/custom-admin.css') . '">',
            );
        });
    }
}
