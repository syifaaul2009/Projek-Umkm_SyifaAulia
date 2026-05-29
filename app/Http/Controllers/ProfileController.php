<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use App\Models\User;
use App\Models\Transaksi;

class ProfileController extends Controller
{
    /**
     * Menampilkan profil customer beserta riwayat transaksi.
     */
    public function show(): View
    {
        $user = Auth::user();
        
        // MENGGANTI 'id_user' MENJADI 'user_id' 
        // Pastikan kolom di tabel tb_transaksi kamu adalah 'user_id'
        $riwayat = Transaksi::where('id_transaksi', $user->id)
                            ->orderBy('created_at', 'desc')
                            ->get();

        $total_belanja = $riwayat->sum('total_harga');
        $jumlah_pesanan = $riwayat->count();

        return view('customer.profile', compact('user', 'riwayat', 'total_belanja', 'jumlah_pesanan'));
    }

    /**
     * Menampilkan form edit profil.
     */
    public function editProfile(Request $request): View
    {
        return view('customer.edit', [
            'user' => $request->user()
        ]);
    }

    /**
     * Memperbarui data profil.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = User::find(Auth::id());
        $validated = $request->validated();

        $user->nama = $validated['nama'];
        $user->username = $validated['username'];
        $user->alamat = $validated['alamat'];
        $user->email = $validated['email'];

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $safeUsername = str_replace(' ', '', $user->username);
            $namaFile = time() . '_' . $safeUsername . '.' . $file->getClientOriginalExtension();

            if ($user->foto) {
                Storage::disk('public')->delete('profile_photos/' . $user->foto);
            }

            $file->storeAs('profile_photos', $namaFile, 'public');
            $user->foto = $namaFile;
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return Redirect::route('customer.profile')
            ->with('status', 'success')
            ->with('message', 'Profile updated successfully!');
    }

    /**
     * Menghapus akun.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if ($user->foto) {
            Storage::disk('public')->delete('profile_photos/' . $user->foto);
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}