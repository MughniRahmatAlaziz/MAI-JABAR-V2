<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\ProductionChart;
use Filament\Pages\Dashboard as BasePage;

class Dashboard extends BasePage
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'DASHBOARD'; // Teks untuk di sidebar
    protected static ?string $title = 'DASHBOARD UTAMA';

    protected static bool $isDiscovered = false;

    public function getWidgets(): array
    {
        return [
            StatsOverview::class,
            ProductionChart::class,
        ];
    }
}
