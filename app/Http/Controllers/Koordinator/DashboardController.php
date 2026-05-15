<?php

namespace App\Http\Controllers\Koordinator;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $koordinator */
        $koordinator = Auth::user();

        // 🔥 FIX 1: Ambil regency dari profile
        $koordinatorRegency = $koordinator->profile?->regency;

        // Ambil daftar anggota yang berada di wilayah koordinator
        $regionalMembers = User::where('role', 'member')
            ->whereHas('profile', function ($query) use ($koordinatorRegency) { // 🔥 FIX 2
                $query->where('regency', $koordinatorRegency);
            })
            ->with('profile') // Ambil juga profilnya
            ->latest()
            ->paginate(10); // Gunakan paginasi

        // Ambil data produksi HANYA dari wilayah koordinator untuk grafik
        $regionalProductionData = DB::table('productions')
            ->join('users', 'productions.user_id', '=', 'users.id')
            ->join('user_profiles', 'users.id', '=', 'user_profiles.user_id')
            ->where('user_profiles.regency', $koordinatorRegency) // 🔥 FIX 3
            ->select('productions.species', DB::raw('SUM(productions.quantity_in_kg) as total'))
            ->groupBy('productions.species')
            ->pluck('total', 'species');

        // Hitung total anggota di wilayah
        $regionalMembersCount = User::where('role', 'member')
            ->whereHas('profile', function ($query) use ($koordinatorRegency) { // 🔥 FIX 4
                $query->where('regency', $koordinatorRegency);
            })
            ->count();

        return view('koordinator.dashboard', [
            'koordinator' => $koordinator,
            'regionalMembers' => $regionalMembers,
            'regionalMembersCount' => $regionalMembersCount,
            'regionalProductionData' => $regionalProductionData,
        ]);
    }
}
