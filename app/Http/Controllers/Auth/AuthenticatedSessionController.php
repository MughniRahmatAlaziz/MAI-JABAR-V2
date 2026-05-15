<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            /** @var \App\Models\User $user */
            $user = Auth::user();

            // 🔥 DISINI PERUBAHANNYA BRO
            // 1. Cek Admin -> kirim ke /admin (Filament)
            if ($user->role === 'admin') {
                // Asumsi panel admin lo ada di /admin
                return redirect()->intended('/admin');
            }

            // 2. Cek Koordinator -> kirim ke koordinator.dashboard
            if ($user->role === 'koordinator') {
                return redirect()->intended(route('koordinator.dashboard'));
            }

            // 3. Cek Member -> kirim ke dashboard member
            if ($user->role === 'member') {
                // Pastiin nama route-nya 'member.dashboard' ya
                // Sesuaikan 'member.dashboard' kalo nama route lo beda
                return redirect()->intended(route('member.dashboard'));
            }
            // 🔥 SELESAI PERUBAHAN

            // Fallback kalo ada role lain atau gak jelas
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
