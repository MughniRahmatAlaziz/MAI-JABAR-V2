<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        $species = Category::where('type', 'Kategori Produk')->pluck('name', 'name');
        $olahans = Category::where('type', 'Kategori Produk')->pluck('name', 'name');

        return view('public.register', compact('species', 'olahans'));
    }

    public function store(Request $request)
    {
        // Gabungkan dua input spesies/olahan menjadi satu field 'species'
        if ($request->filled('species_konsumsi')) {
            $request->merge(['species' => $request->input('species_konsumsi')]);
        } elseif ($request->filled('species_benih')) {
            $request->merge(['species' => $request->input('species_benih')]);
        }

        // --- MULAI PERUBAHAN DI SINI ---

        // 1. Tentukan aturan validasi
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'address' => 'required|string',
            'regency' => 'required|string',
            'phone' => 'required|string|max:20',
            'profession' => 'required|string',
            'document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'business_name' => 'required_if:profession,Konsumsi,Benih|nullable|string|max:255',
            'species' => 'required_if:profession,Konsumsi,Benih|nullable|string|max:255',
            'production_capacity' => 'required_if:profession,Konsumsi,Benih|nullable|numeric|min:0',
            'institution_name' => 'required_if:profession,Guru,Dosen,Mahasiswa,Peneliti|nullable|string|max:255',
        ];

        // 2. Buat pesan error kustom yang lebih jelas
        $messages = [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'address.required' => 'Alamat wajib diisi.',
            'regency.required' => 'Kota / Kabupaten wajib dipilih.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'profession.required' => 'Kategori profesi wajib dipilih.',
            'document.required' => 'Dokumen KTP wajib di-upload.',
            'document.mimes' => 'Format dokumen harus JPG, PNG, atau PDF.',
            'document.max' => 'Ukuran dokumen maksimal 2MB.',

            // Pesan untuk field kondisional
            'business_name.required_if' => 'Nama usaha wajib diisi untuk profesi ini.',
            'species.required_if' => 'Spesies atau jenis olahan wajib dipilih untuk profesi ini.',
            'production_capacity.required_if' => 'Kapasitas produksi wajib diisi untuk profesi ini.',
            'institution_name.required_if' => 'Asal lembaga/instansi wajib diisi untuk profesi ini.',
        ];

        // 3. Jalankan validasi
        $validated = $request->validate($rules, $messages);

        $documentPath = $request->file('document')->store('documents', 'public');

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'member',
            'status' => 'pending',
        ]);

        $user->profile()->create([
            'address' => $validated['address'],
            'regency' => $validated['regency'],
            'phone' => $validated['phone'],
            'profession' => $validated['profession'],
            'document_path' => $documentPath,
            'business_name' => $validated['business_name'] ?? null,
            'institution_name' => $validated['institution_name'] ?? null,
            'production_capacity' => $validated['production_capacity'] ?? null,
            'species' => $validated['species'] ?? null,
        ]);

        $adminNumber = config('settings.whatsapp_number'); // Ambil dari config/settings.php
        $message = urlencode('Halo Admin, saya sudah mendaftar. Mohon aktivasi akun saya.'); // Pesan otomatis
        $waLink = "https://wa.me/{$adminNumber}?text={$message}";

        return redirect()->route('login')->with(
            'status',
            'Pendaftaran berhasil! Silakan tunggu persetujuan dari admin. <br>
     Laporan produksi hanya dapat diisi oleh anggota dengan status <b>Aktif</b>.<br><br>
     <a href="' . $waLink . '" target="_blank" style="color:#16a34a; font-weight:bold;">Chat Admin untuk Aktivasi Klik Disini</a>'
        );
    }
}
