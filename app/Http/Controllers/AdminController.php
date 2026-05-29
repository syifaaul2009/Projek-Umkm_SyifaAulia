<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\DetailTransaksi;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash; 

class AdminController extends Controller
{
    /**
     * Dashboard Utama
     */
    public function index()
    {
        $kategori = Kategori::all();
        $produk = Produk::all();
        $transaksi = Transaksi::all();
        $pelanggan = User::all();

        return view('admin.dashboard', compact('produk', 'kategori', 'transaksi', 'pelanggan'));
    }

    /**
     * Halaman Manajemen Produk
     */
    public function produk()
    {
        $produk = Produk::with('kategori')->orderBy('id', 'desc')->get();
        $kategori = Kategori::all();
        return view('admin.produk', compact('produk', 'kategori'));
    }

    /**
     * Form Edit Produk
     */
    public function editProduk($id)
    {
        $produk = Produk::findOrFail($id);
        $kategori = Kategori::all();
        return view('admin.edit_produk', compact('produk', 'kategori'));
    }

    /**
     * Proses Update Produk
     */
   // ... (method lainnya tetap sama)

public function updateProduk(Request $request, $id)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'harga' => 'required|numeric',
        'stok' => 'required|integer',
        'kategori_id' => 'required',
        'diskon' => 'nullable|numeric|min:0|max:100', 
        'flashsale_mulai' => 'nullable|date',      
        'flashsale_selesai' => 'nullable|date',    
        'poto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $produk = Produk::findOrFail($id);
    $path = $produk->poto; 

    if ($request->hasFile('poto')) {
        if ($produk->poto && Storage::disk('public')->exists($produk->poto)) {
            Storage::disk('public')->delete($produk->poto);
        }
        $path = $request->file('poto')->store('produk', 'public');
    }

    // Ambil data checkbox (default 0 jika tidak ada)
    $isFlashsale = $request->input('is_flashsale', 0);

    $produk->update([
        'nama' => $request->nama,
        'harga' => $request->harga,
        'stok' => $request->stok,
        'poto' => $path,
        'kategori_id' => $request->kategori_id,
        'diskon' => $request->diskon ?? 0, 
        'is_flashsale' => $isFlashsale,
        'flashsale_mulai' => $request->flashsale_mulai,     
        'flashsale_selesai' => $request->flashsale_selesai, 
        'deskripsi' => $request->deskripsi ?? '-',
    ]);

    return redirect()->route('admin.produk')->with('success', 'Produk berhasil diperbarui!');
}

    /**
     * Halaman Manajemen Kategori
     */
    public function kategori()
    {
        $kategori = Kategori::orderBy('id', 'desc')->get();
        return view('admin.kategori', compact('kategori'));
    }

    /**
     * Proses Simpan Kategori Baru
     */
    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Tampilkan Halaman Edit Kategori
     */
    public function editKategori($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.edit_kategori', compact('kategori'));
    }

    /**
     * Proses Update Kategori
     */
    public function updateKategori(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Proses Hapus Kategori
     */
public function destroyKategori($id)
{
    try {
        $kategori = Kategori::findOrFail($id);
        
        // Matikan pengecekan foreign key untuk sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        $kategori->delete();
        
        // Nyalakan kembali pengecekan foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil dihapus!');

    } catch (\Exception $e) {
        DB::statement('SET FOREIGN_KEY_CHECKS=1;'); // Pastikan nyala kembali jika error
        return redirect()->route('admin.kategori')->with('error', 'Gagal menghapus kategori: ' . $e->getMessage());
    }
}

    /**
     * Proses Simpan Produk Baru
     */
  public function storeProduk(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'harga' => 'required|numeric',
        'stok' => 'required|integer',
        'kategori_id' => 'required',
        // Tambahkan validasi jika perlu
        'is_flashsale' => 'nullable|boolean', 
        'diskon' => 'nullable|numeric|min:0|max:100', 
        'flashsale_mulai' => 'nullable|date',      
        'flashsale_selesai' => 'nullable|date',    
        'poto' => 'image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $path = null;
    if ($request->hasFile('poto')) {
        $path = $request->file('poto')->store('produk', 'public');
    }

    // Ambil nilai checkbox (default 0 jika tidak dicentang)
    $isFlashsale = $request->has('is_flashsale') ? 1 : 0;

    Produk::create([
        'nama' => $request->nama,
        'harga' => $request->harga,
        'stok' => $request->stok,
        'poto' => $path,
        'kategori_id' => $request->kategori_id,
        'diskon' => $request->diskon ?? 0, 
        'is_flashsale' => $isFlashsale, // <-- TAMBAHKAN BARIS INI
        'flashsale_mulai' => $request->flashsale_mulai,     
        'flashsale_selesai' => $request->flashsale_selesai, 
        'deskripsi' => $request->deskripsi ?? '-',
    ]);

    return redirect()->back()->with('success', 'Produk berhasil disimpan!');
}

    /**
     * Menghapus Produk
     */
    public function destroyProduk($id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->poto && Storage::disk('public')->exists($produk->poto)) {
            Storage::disk('public')->delete($produk->poto);
        }

        $produk->delete();
        
        return redirect()->back()->with('success', 'Produk berhasil dihapus!');
    }

    /**
     * Menampilkan Riwayat Transaksi
     */
    public function transaksi()
    {
        $transaksi = Transaksi::with('pelanggan')->orderBy('id_transaksi', 'desc')->get();
        return view('admin.transaksi', compact('transaksi'));
    }

    /**
     * Menampilkan Detail Transaksi
     */
    public function detailTransaksi($id)
    {
        $transaksi = Transaksi::with('pelanggan')->findOrFail($id);
        $detail = DetailTransaksi::with('produk')->where('id_transaksi', $id)->get();

        return view('admin.detail_transaksi', compact('transaksi', 'detail'));
    }

    /**
     * Menampilkan Invoice Admin (TAMBAHAN)
     */
    public function invoice($id)
    {
        $transaksi = Transaksi::with('pelanggan')->findOrFail($id);
        $detail = DetailTransaksi::with('produk')->where('id_transaksi', $id)->get();

        return view('admin.invoice', compact('transaksi', 'detail'));
    }
public function destroyTransaksi($id)
{
    $transaksi = \App\Models\Transaksi::findOrFail($id);

    // Hapus detail transaksi terlebih dahulu (penting!)
    $transaksi->details()->delete(); 

    // Hapus transaksi utama
    $transaksi->delete();

    return redirect()->route('admin.transaksi')->with('success', 'Transaksi berhasil dihapus!');
}
    /**
     * Menampilkan Daftar Pelanggan
     */
    public function pelanggan()
    {
        $pelanggan = User::all();
        return view('admin.pelanggan', compact('pelanggan'));
    }

    /**
     * Reset Password Pelanggan
     */
    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        
        $user->update([
            'password' => Hash::make('password123')
        ]);

        return redirect()->back()->with('success', 'Password akun ' . $user->nama . ' berhasil direset menjadi: password123');
    }
}