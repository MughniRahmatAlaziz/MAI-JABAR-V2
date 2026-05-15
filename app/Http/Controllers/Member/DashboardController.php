<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Production;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard yang sesuai dengan profesi pengguna.
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Langsung arahkan admin ke panel admin
        if ($user->role === 'admin') {
            return redirect('/admin');
        }

        $whatsappNumber = config('settings.whatsapp_number', '6281234567890');

        // Daftar profesi untuk setiap tipe dashboard
        $usahaProfessions = ['Konsumsi', 'Pembibitan'];
        $risetProfessions = ['Guru', 'Dosen', 'Mahasiswa', 'Peneliti', 'Akademisi'];

        // Cek profesi pengguna dari profil mereka
        $userProfession = $user->profile?->profession;

        // Tampilkan dashboard USAHA jika profesi pengguna termasuk dalam daftar profesi usaha
        if (in_array($userProfession, $usahaProfessions)) {
            // Ambil semua kategori master untuk form 'Tambah Usaha'
            $species = Category::where('type', 'Kategori Produk')->get();
            $olahans = Category::where('type', 'Kategori Produk')->get();

            // Ambil kategori HANYA dari usaha yang statusnya sudah 'active'
            $memberCategories = $user->businesses()
                ->where('status', 'active')
                ->with('categories')
                ->get()
                ->pluck('categories')
                ->flatten()
                ->unique('id')
                ->pluck('name');

            return view('member.dashboard-usaha', compact('whatsappNumber', 'memberCategories', 'species', 'olahans'));
        }

        // Tampilkan dashboard RISET jika profesi pengguna termasuk dalam daftar profesi riset
        if (in_array($userProfession, $risetProfessions)) {
            $dataProduksi = Production::select('species', DB::raw('SUM(quantity_in_kg) as total_quantity'))
                ->groupBy('species')->orderBy('total_quantity', 'desc')->get();
            return view('member.dashboard-riset', compact('dataProduksi'));
        }

        // Tampilan default jika pengguna belum punya profil atau profesi yang cocok
        return view('member.dashboard-usaha', [
            'whatsappNumber' => $whatsappNumber,
            'memberCategories' => collect(),
            'species' => collect(),
            'olahans' => collect()
        ]);
    }

    /**
     * Menyimpan laporan produksi dari anggota usaha.
     */
    public function storeProduction(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $validated = $request->validate([
            'species' => 'required|string',
            'quantity_in_kg' => 'required|numeric|min:0',
        ]);

        $user->productions()->create($validated);
        return redirect()->route('member.dashboard')->with('status', 'Laporan produksi berhasil dikirim!');
    }

    /**
     * Menyimpan pengajuan usaha baru dari dashboard anggota.
     */
    public function storeNewBusiness(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:Konsumsi,Pembibitan',
            'regency' => 'required|string',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
        ]);
        $business = $user->businesses()->create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'regency' => $validated['regency'],
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'status' => 'pending', // Usaha baru dari dashboard selalu pending
        ]);
        $business->categories()->attach($validated['categories']);
        return redirect()->route('member.dashboard')->with('status', 'Usaha berhasil diajukan!');
    }
}
