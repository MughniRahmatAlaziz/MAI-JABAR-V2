<?php

namespace App\Filament\Widgets;

use App\Models\Production;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ProductionChart extends ChartWidget
{
    protected static ?string $heading = 'Grafik Laporan Produksi';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $pollingInterval = '30s';

    // UBAH INI: Set default filter ke 'all' agar langsung menampilkan semua data
    public ?string $filter = 'all';

    protected function getFilters(): ?array
    {
        $speciesOptions = Production::query()->whereNotNull('species')->distinct()->pluck('species');

        $filters = ['all' => 'Semua Spesies'];
        foreach ($speciesOptions as $species) {
            if (!empty($species)) {
                $filters[$species] = $species;
            }
        }

        return $filters;
    }

    protected function getData(): array
    {
        $activeFilter = $this->filter;

        // Tentukan spesies mana yang akan digambar di chart
        if ($activeFilter === 'all') {
            $speciesToPlot = Production::query()->whereNotNull('species')->distinct()->pluck('species')->toArray();
        } else {
            $speciesToPlot = [$activeFilter];
        }

        // Ambil data produksi selama 30 hari terakhir, dikelompokkan per hari DAN per spesies
        $thirtyDaysAgo = Carbon::now()->subDays(29)->startOfDay();
        $productionData = Production::query()
            ->select(DB::raw('DATE(created_at) as date'), 'species', DB::raw('SUM(quantity_in_kg) as aggregate'))
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->whereIn('species', $speciesToPlot)
            ->groupBy('date', 'species')
            ->orderBy('date', 'asc')
            ->get();

        // Siapkan label untuk sumbu X (30 hari terakhir)
        $labels = [];
        for ($i = 29; $i >= 0; $i--) {
            $labels[] = Carbon::now()->subDays($i)->translatedFormat('d M');
        }

        // Siapkan array untuk menampung semua dataset (garis)
        $datasets = [];

        // Siapkan palet warna untuk setiap garis
        $colors = ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'];

        // Loop untuk setiap spesies yang akan kita gambar
        foreach ($speciesToPlot as $index => $species) {
            $data = [];
            // Loop untuk setiap hari dalam 30 hari terakhir
            for ($i = 29; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i)->format('Y-m-d');
                // Cari data produksi untuk tanggal dan spesies ini
                $productionForDate = $productionData->first(function ($item) use ($date, $species) {
                    return $item->date == $date && $item->species == $species;
                });
                $data[] = $productionForDate ? $productionForDate->aggregate : 0;
            }

            // Tentukan warna untuk garis ini
            $color = $colors[$index % count($colors)]; // Pakai modulo agar warna berulang jika spesies lebih banyak

            // Tambahkan dataset baru untuk spesies ini
            $datasets[] = [
                'label' => $species,
                'data' => $data,
                'borderColor' => $color,
                'backgroundColor' => $color . '33', // Warna area di bawah garis (dengan transparansi)
                'tension' => 0.3,
            ];
        }

        return [
            'datasets' => $datasets,
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
