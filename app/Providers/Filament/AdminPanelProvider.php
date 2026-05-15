<?php

namespace App\Providers\Filament;

// Pastikan semua class yang dibutuhkan di-import
use App\Filament\Pages\Dashboard;
use App\Filament\Widgets\StatsOverview;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
        

            // --- Konfigurasi Tampilan & Branding ---
            ->brandName('DASHBOARD ADMIN')
            // Path disarankan dari folder `public/images` agar lebih mudah diakses
            ->brandLogo(asset('storage/images/logo.png'))
            ->brandLogoHeight('4rem')
            ->favicon(asset('images/favicon.png')) // Path juga disarankan dari `public/images`
            ->colors([
                'primary' => Color::Amber,
                'gray' => Color::Slate,
            ])
            
            ->darkMode(false)

            // --- Registrasi Halaman & Widget ---
            // Mendaftarkan Dashboard secara manual (ini sudah benar)
            ->pages([
                Dashboard::class,
            ])
            // Menemukan Resource, Page, dan Widget lain secara otomatis
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')

            // Mendaftarkan widget global yang berguna
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])

            // --- Pengaturan Navigasi ---
            ->navigationGroups([
                NavigationGroup::make()->label('Manajemen Konten'),
                NavigationGroup::make()->label('Manajemen Pengguna'),
                NavigationGroup::make()->label('Pengaturan'),
            ])

            // --- Fitur & Middleware ---
            // Konfigurasi logout ini sudah benar menggunakan helper Filament
            ->userMenuItems([
                'logout' => MenuItem::make()
                    ->label('Log out')
                    ->url(fn(): string => route('logout'))
                    ->icon('heroicon-o-arrow-left-on-rectangle'),
            ])

            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
