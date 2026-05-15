<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Partnership;
use App\Models\Post;
use App\Models\Product;
use App\Models\Production;
use Illuminate\Http\Request; // 🔥 UDAH DITAMBAHIN
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\VisitorLog; // 🔥 UDAH DITAMBAHIN

class HomeController extends Controller
{
    /**
     * Tampilkan halaman utama (homepage)
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request) // 🔥 UDAH DITAMBAHIN
    {
        // --- KODE LAMA LO (Ambil Data Konten) ---
        $products = Product::where('is_active', true)->latest()->take(8)->get();
        $posts = Post::where('is_published', true)->where('category', 'Berita')->latest()->take(4)->get();
        $innovations = Post::where('is_published', true)->where('category', 'Inovasi')->latest()->take(6)->get();
        $mainInnovation = $innovations->first();
        $sideInnovations = $innovations->skip(1);
        $agendas = Post::where('is_published', true)->where('category', 'Agenda')->latest()->take(4)->get();
        $partnerships = Partnership::where('is_visible', true)->latest()->get();
        $whatsappNumber = config('settings.whatsapp_number', '6281234567890');

        // --- KODE LAMA LO (Ambil Data Grafik) ---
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

        $monthlyData = Production::join('user_profiles', 'productions.user_id', '=', 'user_profiles.user_id')
            ->select(
                DB::raw("DATE_FORMAT(productions.created_at, '%Y-%m') as month"),
                'user_profiles.profession',
                DB::raw('SUM(productions.quantity_in_kg) as total_quantity')
            )
            ->where('productions.created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('month', 'user_profiles.profession')
            ->orderBy('month', 'asc')
            ->get();

        $lineChartData = [
            'labels' => [],
            'konsumsi' => [],
            'benih' => []
        ];

        $period = now()->subMonths(11)->startOfMonth()->toPeriod(now()->endOfMonth(), '1 month');
        foreach ($period as $date) {
            $monthLabel = $date->translatedFormat('M Y');
            $monthKey = $date->format('Y-m');
            $lineChartData['labels'][] = $monthLabel;
            $lineChartData['konsumsi'][$monthKey] = 0;
            $lineChartData['benih'][$monthKey] = 0;
        }

        foreach ($monthlyData as $data) {
            if ($data->profession === 'konsumsi') {
                $lineChartData['konsumsi'][$data->month] = (int)$data->total_quantity;
            } elseif ($data->profession === 'benih') {
                $lineChartData['benih'][$data->month] = (int)$data->total_quantity;
            }
        }

        $lineChartData['konsumsi'] = array_values($lineChartData['konsumsi']);
        $lineChartData['benih'] = array_values($lineChartData['benih']);


        // 🔥 3. LOGIKA VISITOR BARU (UDAH DITAMBAHIN)
        try {
            // Catet IP address pengunjung
            VisitorLog::create([
                'ip_address' => $request->ip(), // Ini otomatis ambil IP asli (karena TrustProxies)
                'user_agent' => $request->userAgent(),
            ]);
        } catch (\Exception $e) {
            // Kalo database error (misal tabel belum dibuat), biarin aja. 
            // Jangan bikin website-nya crash.
        }

        // Hitung total pengunjung unik berdasarkan IP
        $visitorCount = VisitorLog::distinct('ip_address')->count('ip_address');


        // 🔥 4. RETURN VIEW (UDAH DITAMBAHIN 'visitorCount')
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
            'lineChartData',
            'visitorCount' // <-- Data baru dikirim ke view
        ));
    }
}
