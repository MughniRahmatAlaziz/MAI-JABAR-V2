<?php

namespace App\Http\Controllers\Koordinator;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class MemberRegistrationController extends Controller
{
    public function store(Request $request)
    {
        /** @var \App\Models\User $koordinator */
        $koordinator = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'member',
            'status' => 'pending',
        ]);

        $user->profile()->create([
            'address' => $validated['address'],
            'regency' => $koordinator->profile?->regency,
            'phone' => $validated['phone'],

            // 🔥 FIX DI SINI: Ambil profesi dari profil koordinator
            'profession' => $koordinator->profile?->profession ?? 'Belum Ditentukan',
        ]);

        return redirect()->route('koordinator.dashboard')->with('status', 'Anggota baru berhasil diajukan dan sedang menunggu persetujuan admin pusat.');
    }
}
