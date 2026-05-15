<?php

namespace App\Http\Controllers\Koordinator;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class UsahaController extends Controller
{
    public function create()
    {
        // Ambil semua member yang bisa dipilih
        $members = User::where('role', 'member')->get();

        // Ambil kategori & olahan sama kayak di member dashboard
        $species = Category::where('type', 'Spesies Budidaya')->get();
        $olahans = Category::where('type', 'Jenis Olahan')->get();

        return view('koordinator.tambah-usaha', compact('members', 'species', 'olahans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:Konsumsi,Pembibitan',
            'regency' => 'required|string',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
        ]);

        $member = User::findOrFail($validated['member_id']);

        $business = $member->businesses()->create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'regency' => $validated['regency'],
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'status' => 'pending',
        ]);

        $business->categories()->attach($validated['categories']);

        return redirect()->route('koordinator.usaha.create')->with('status', 'Usaha berhasil ditambahkan untuk member!');
    }
}
