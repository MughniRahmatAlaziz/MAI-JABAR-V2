<?php

namespace App\Filament\Widgets;

use App\Models\Business;
use App\Models\Post;
use App\Models\Production;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{

    protected static ?int $sort = 1;
    protected function getStats(): array
    {
        // --- 1. DATA PERTUMBUHAN ANGGOTA ---
        $newMembersThisMonth = User::where('role', 'member')->where('created_at', '>=', Carbon::now()->startOfMonth())->count();
        $newMembersLastMonth = User::where('role', 'member')
            ->whereBetween('created_at', [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()])
            ->count();
        $memberIncreaseDescription = 'Anggota baru bulan ini';
        $memberIncreaseColor = 'success';
        if ($newMembersLastMonth > 0) {
            $percentageChange = (($newMembersThisMonth - $newMembersLastMonth) / $newMembersLastMonth) * 100;
            $icon = $percentageChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down';
            $memberIncreaseColor = $percentageChange >= 0 ? 'success' : 'danger';
            $memberIncreaseDescription = number_format($percentageChange, 2) . '% vs bulan lalu';
        }

        // --- 2. DATA TOTAL PRODUKSI (KPI UTAMA) ---
        $totalProduction = Production::sum('quantity_in_kg');

        return [
            Stat::make('Total Anggota', User::where('role', 'member')->count())
                ->description($memberIncreaseDescription)
                ->descriptionIcon($icon ?? 'heroicon-m-arrow-trending-up')
                ->color($memberIncreaseColor)
                ->icon('heroicon-o-user-group'),

            Stat::make('Bisnis Menunggu Persetujuan', Business::where('status', 'pending')->count())
                ->description('Perlu ditinjau dan disetujui')
                ->color('warning') // Warna kuning untuk menarik perhatian
                ->icon('heroicon-o-clock'),

            Stat::make('Total Produksi', number_format($totalProduction, 0, ',', '.') . ' Kg')
                ->description('Total produksi yang dilaporkan anggota')
                ->color('success')
                ->icon('heroicon-o-archive-box'),

            Stat::make('Postingan Terpublikasi', Post::where('is_published', true)->count())
                ->description('Total berita, agenda, dan inovasi')
                ->icon('heroicon-o-newspaper'),
        ];
    }
}
