<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi semua input yang dikirim dari blade
        $request->validate([
            'nama'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'hp'       => ['required', 'string', 'max:20'],
            'alamat'   => ['required', 'string', 'max:500'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Simpan data ke database dengan role otomatis 'pelanggan'
        $user = User::create([
            'nama'     => $request->nama,
            'username' => $request->username,
            'email'    => $request->email,
            'hp'       => $request->hp,
            'alamat'   => $request->alamat,
            'password' => Hash::make($request->password),
            'role'     => 'pelanggan', // Menjamin user baru bukan admin
        ]);

        event(new Registered($user));

        Auth::login($user);

        // ============================================================
        // 🚀 LOGIKA REDIRECT DINAMIS (KERANJANG VS REGIS BIASA)
        // ============================================================
        
        // Cek apakah ada item di dalam session keranjang
        if (Session::has('cart') && count(Session::get('cart')) > 0) {
            // Jika ada isinya, langsung arahkan kembali ke halaman keranjang kamu
            return redirect()->route('cart.index')->with('success', 'Registrasi berhasil! Silakan lanjutkan checkout.');
        }

        // Jika keranjang kosong (regis biasa), kembalikan ke alur default dashboard kamu
        return redirect(route('dashboard', absolute: false));
    }
}