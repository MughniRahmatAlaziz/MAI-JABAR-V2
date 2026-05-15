<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Partnership;
use App\Models\Post;
use App\Models\Product;
use App\Models\Production;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->latest()->take(8)->get();
        $posts = Post::where('is_published', true)->where('category', 'Berita')->latest()->take(4)->get();
        $innovations = Post::where('is_published', true)->where('category', 'Inovasi')->latest()->take(6)->get();
        $mainInnovation = $innovations->first();
        $sideInnovations = $innovations->skip(1);
        $agendas = Post::where('is_published', true)->where('category', 'Agenda')->latest()->take(4)->get();
        $partnerships = Partnership::where('is_visible', true)->latest()->get();
        $whatsappNumber = config('settings.whatsapp_number', '6281234567890');

        // --- PENGAMBILAN DATA BARU UNTUK GRAFIK ---

        // 1. Data Pie Chart (Total per komoditas, tetap sama)
        $konsumsiData = Production::join('user_profiles', 'productions.user_id', '=', 'user_profiles.user_id')
            ->where('user_profiles.profession', 'konsumsi')
            ->groupBy('productions.species')
            ->select('productions.species', DB::raw('SUM(productions.quantity_in_kg) as total_quantity'))
            ->pluck('total_quantity', 'species')
            ->toArray();

        $benihData = Production::join('user_profiles', 'productions.user_id', '=', 'user_profiles.user_id')
            ->where('user_profiles.profession', 'benih')
            ->groupBy('productions.species')
            ->select('productions.species', DB::raw('SUM(productions.quantity_in_kg) as total_quantity'))
            ->pluck('total_quantity', 'species')
            ->toArray();

        // 2. Data Line Chart (Total per bulan)
        $monthlyData = Production::join('user_profiles', 'productions.user_id', '=', 'user_profiles.user_id')
            ->select(
                DB::raw("DATE_FORMAT(productions.created_at, '%Y-%m') as month"), // <-- DIUBAH
                'user_profiles.profession',
                DB::raw('SUM(productions.quantity_in_kg) as total_quantity')
            )
            // Ambil data 12 bulan terakhir untuk tren
            ->where('productions.created_at', '>=', now()->subMonths(11)->startOfMonth()) // <-- DIUBAH
            ->groupBy('month', 'user_profiles.profession')
            ->orderBy('month', 'asc')
            ->get();

        // 3. Format data bulanan untuk JavaScript
        $lineChartData = [
            'labels' => [],
            'konsumsi' => [],
            'benih' => []
        ];

        // Buat daftar label 12 bulan terakhir (misal: "Okt 2024", "Nov 2024", ...)
        $period = now()->subMonths(11)->startOfMonth()->toPeriod(now()->endOfMonth(), '1 month');
        foreach ($period as $date) {
            $monthLabel = $date->translatedFormat('M Y');
            $monthKey = $date->format('Y-m');
            $lineChartData['labels'][] = $monthLabel;
            $lineChartData['konsumsi'][$monthKey] = 0;
            $lineChartData['benih'][$monthKey] = 0;
        }

        // Isi data dari query ke struktur yang sudah disiapkan
        foreach ($monthlyData as $data) {
            if ($data->profession === 'konsumsi') {
                $lineChartData['konsumsi'][$data->month] = (int)$data->total_quantity;
            } elseif ($data->profession === 'benih') {
                $lineChartData['benih'][$data->month] = (int)$data->total_quantity;
            }
        }

        // Ubah dari format [key => value] menjadi array value saja
        $lineChartData['konsumsi'] = array_values($lineChartData['konsumsi']);
        $lineChartData['benih'] = array_values($lineChartData['benih']);


        return view('public.index', compact(
            'whatsappNumber',
            'products',
            'posts',
            'agendas',
            'innovations',
            'mainInnovation',
            'sideInnovations',
            'partnerships',
            'konsumsiData',
            'benihData',
            'lineChartData' // Kirim data baru
        ));
    }
}
