<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // =========================================================================
    // HALAMAN CART
    // =========================================================================
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        // Sinkronisasi harga secara real-time saat membuka halaman keranjang
        foreach ($cart as $id => $item) {
            $produk = Produk::find($id);
            if ($produk) {
                // Selalu gunakan harga final terbaru dari database (mengantisipasi flash sale habis)
                $cart[$id]['harga'] = $produk->harga_final;
                $cart[$id]['harga_asli'] = $produk->harga;
                $cart[$id]['diskon'] = $produk->flashsale_aktif ? $produk->diskon : 0;
                $cart[$id]['subtotal'] = $cart[$id]['harga'] * $item['jumlah'];
                
                $total += $cart[$id]['subtotal'];
            } else {
                $total += $item['harga'] * $item['jumlah'];
            }
        }

        // Simpan kembali perubahan struktur harga terbaru ke session
        session()->put('cart', $cart);

        return view('cart.index', compact('cart', 'total'));
    }

    // =========================================================================
    // TAMBAH KE CART
    // =========================================================================
    public function store(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $cart = session()->get('cart', []);

        // Jumlah beli (default 1)
        $jumlah = $request->jumlah ?? 1;

        // Mengambil nilai kalkulasi harga & diskon langsung dari Model Produk
        $hargaFinal = $produk->harga_final;
        $hargaAsli  = $produk->harga;
        $diskon     = $produk->flashsale_aktif ? $produk->diskon : 0;

        // =========================
        // JIKA PRODUK SUDAH ADA
        // =========================
        if (isset($cart[$id])) {
            $cart[$id]['jumlah'] += $jumlah;
            // Update harga ke yang paling baru (jika status flash sale berubah)
            $cart[$id]['harga'] = $hargaFinal;
            $cart[$id]['diskon'] = $diskon;
        } else {
            // =========================
            // MASUKKAN PRODUK BARU
            // =========================
            $cart[$id] = [
                "id"          => $produk->id,
                "nama_produk" => $produk->nama, // Disesuaikan dengan fillable model: 'nama'
                "jumlah"      => $jumlah,
                "harga"       => $hargaFinal, // Otomatis Rp 174.000 jika flash sale aktif
                "harga_asli"  => $hargaAsli,  // MSRP Rp 200.000
                "diskon"      => $diskon,     // Persentase diskon aktif
                "subtotal"    => $hargaFinal * $jumlah,
                "poto"        => $produk->poto ?? 'default.jpg',
                "stok"        => $produk->stok,
            ];
        }

        // =========================
        // UPDATE TOTAL ITEM
        // =========================
        $cart[$id]['subtotal'] = $cart[$id]['harga'] * $cart[$id]['jumlah'];

        // Simpan ke session
        session()->put('cart', $cart);

        // Response handling
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Tactical gear locked down into vault!'
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Tactical gear locked down into vault!');
    }

    // =========================================================================
    // UPDATE JUMLAH (DARI TOMBOL PLUS / MINUS AJAX ATAU FORM)
    // =========================================================================
    public function update(Request $request)
    {
        if ($request->id && $request->jumlah) {
            $cart = session()->get('cart', []);

            if (isset($cart[$request->id])) {
                $produk = Produk::find($request->id);
                
                // Validasi pengaman stok
                $stokTersedia = $produk ? $produk->stok : $cart[$request->id]['stok'];
                if ($request->jumlah > $stokTersedia) {
                    if ($request->expectsJson()) {
                        return response()->json(['success' => false, 'message' => 'Jumlah melebihi stok tersedia!'], 400);
                    }
                    return back()->with('error', 'Jumlah melebihi stok tersedia!');
                }

                // Update jumlah kuantitas
                $cart[$request->id]['jumlah'] = $request->jumlah;

                // Hitung ulang subtotal menggunakan harga final terbaru dari DB jika ada
                $hargaAktif = $produk ? $produk->harga_final : $cart[$request->id]['harga'];
                $cart[$request->id]['harga'] = $hargaAktif;
                $cart[$request->id]['subtotal'] = $hargaAktif * $request->jumlah;

                session()->put('cart', $cart);

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => true, 
                        'message' => 'Vault dynamic allocation updated!',
                        'subtotal' => $cart[$request->id]['subtotal']
                    ]);
                }
            }

            return back()->with('success', 'Keranjang berhasil diperbarui!');
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => false, 'message' => 'Data tidak valid!'], 400);
        }
        return back()->with('error', 'Data tidak valid!');
    }

    // =========================================================================
    // HAPUS PRODUK
    // =========================================================================
    public function remove(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart', []);

            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }

            return back()->with('success', 'Produk berhasil dihapus!');
        }

        return back()->with('error', 'Produk tidak ditemukan!');
    }

    // =========================================================================
    // CLEAR CART
    // =========================================================================
    public function clear()
    {
        session()->forget('cart');

        return back()->with('success', 'Keranjang berhasil dikosongkan!');
    }
}