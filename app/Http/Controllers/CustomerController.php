<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Testimoni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CustomerController extends Controller
{
    /**
     * HALAMAN HOME
     */
/**
     * HALAMAN HOME
     */
    public function index()
    {
        // =========================
        // PRODUK + KATEGORI
        // =========================
        $produk = Produk::with('kategori')->get();

        // =========================
        // SEMUA KATEGORI
        // =========================
        $kategori = Kategori::all();

        // =========================
        // TESTIMONI APPROVED
        // =========================
        $testimonials = Testimoni::where('status', 'approved')
                                 ->latest()
                                 ->take(3)
                                 ->get();

        // =========================
        // FLASH SALE (UPDATED)
        // =========================
        // Kita memfilter berdasarkan flag 'is_flashsale' dan waktu yang sedang berjalan
        $now = Carbon::now();
        
        $flashsaleProducts = Produk::where('is_flashsale', 1)
            ->where('flashsale_mulai', '<=', $now)
            ->where('flashsale_selesai', '>=', $now)
            ->get();

        // =========================
        // TIMER FLASH SALE
        // =========================
        $flashSaleEnd = null;

        if ($flashsaleProducts->count() > 0) {
            // Mengambil waktu selesai dari produk pertama yang muncul (atau bisa disesuaikan)
            $flashSaleEnd = Carbon::parse($flashsaleProducts->first()->flashsale_selesai)
                                  ->toIso8601String();
        }

        // =========================
        // RETURN VIEW
        // =========================
        return view('customer.index', compact(
            'produk',
            'kategori',
            'testimonials',
            'flashsaleProducts',
            'flashSaleEnd'
        ));
    }

    /**
     * SIMPAN TESTIMONI / CONTACT
     */
    public function storeContact(Request $request)
    {
        // =========================
        // VALIDASI
        // =========================
        $validated = $request->validate([
            'nama'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'rating'  => 'required|integer|min:1|max:5',
            'pesan'   => 'required|string',
        ]);

        // =========================
        // SIMPAN
        // =========================
        Testimoni::create([
            'nama'    => $validated['nama'],
            'email'   => $validated['email'],
            'subject' => $validated['subject'],
            'pesan'   => $validated['pesan'],
            'rating'  => $validated['rating'],
            'status'  => 'approved',
        ]);

        return redirect()->back()->with(
            'success',
            'Terima kasih! Testimoni kamu berhasil dikirim.'
        );
    }

    /**
     * DETAIL PRODUK
     */
    public function show($id)
    {
        $produk = Produk::with('kategori')->findOrFail($id);

        // =========================
        // HITUNG DISKON
        // =========================
        $diskon = $produk->diskon ?? 0;

        $harga_asli = $produk->harga;
        $harga_diskon = $harga_asli;

        if ($diskon > 0) {
            $harga_diskon = $harga_asli - ($harga_asli * $diskon / 100);
        }

        return view('customer.show', compact(
            'produk',
            'harga_asli',
            'harga_diskon',
            'diskon'
        ));
    }

    /**
     * HALAMAN CHECKOUT
     */
    public function checkout(Request $request)
    {
        // =========================
        // CART SESSION
        // =========================
        $cart = session()->get('cart', []);

        // =========================
        // ITEM TERCENTANG
        // =========================
        $selectedItems = $request->input('selected_items', []);

        if ($request->isMethod('post') || !empty($selectedItems)) {
            session()->put('selected_items', $selectedItems);
        } else {
            $selectedItems = session()->get('selected_items', []);
        }

        if (!$cart || empty($selectedItems)) {
            return redirect()->route('cart.index')
                             ->with(
                                 'error',
                                 'Pilih minimal satu produk di keranjang untuk dicekout!'
                             );
        }

        // =========================
        // FILTER ITEM CHECKOUT
        // =========================
        $checkoutItems = [];
        $totalSemuaTerpilih = 0;

        foreach ($selectedItems as $id) {

            if (isset($cart[$id])) {

                $produk = Produk::find($id);

                if ($produk) {

                    $harga = $produk->harga;

                    $diskon = $produk->diskon ?? 0;

                    $hargaFinal = $harga;

                    if ($diskon > 0) {
                        $hargaFinal = $harga - ($harga * $diskon / 100);
                    }

                    $checkoutItems[$id] = [
                        'id' => $id,
                        'nama_produk' => $cart[$id]['nama_produk'],
                        'jumlah' => $cart[$id]['jumlah'],
                        'harga' => $hargaFinal,
                        'harga_asli' => $harga,
                        'diskon' => $diskon,
                        'subtotal' => $hargaFinal * $cart[$id]['jumlah'],
                        'poto' => $cart[$id]['poto'] ?? 'default.jpg',
                        'stok' => $produk->stok
                    ];

                    $totalSemuaTerpilih += $checkoutItems[$id]['subtotal'];
                }
            }
        }

        $user = Auth::user();

        return view('checkout.index', compact(
            'checkoutItems',
            'totalSemuaTerpilih',
            'user',
            'selectedItems'
        ));
    }

    /**
     * PROSES CHECKOUT
     */
    public function storeCheckout(Request $request)
    {
        // =========================
        // CART
        // =========================
        $cart = session()->get('cart', []);

        // =========================
        // ITEM TERCENTANG
        // =========================
        $selectedItems = $request->input(
            'selected_items',
            session()->get('selected_items', [])
        );

        if (!$cart || empty($selectedItems)) {

            return redirect()->route('home')
                             ->with(
                                 'error',
                                 'Transaksi gagal karena tidak ada produk terpilih.'
                             );
        }

        $user = Auth::user();

        // =========================
        // TOTAL FINAL
        // =========================
        $totalFinal = 0;
        $checkoutItems = [];

        foreach ($selectedItems as $id) {

            if (isset($cart[$id])) {

                $produk = Produk::find($id);

                if ($produk) {

                    $harga = $produk->harga;

                    $diskon = $produk->diskon ?? 0;

                    $hargaFinal = $harga;

                    if ($diskon > 0) {
                        $hargaFinal = $harga - ($harga * $diskon / 100);
                    }

                    $subtotal = $hargaFinal * $cart[$id]['jumlah'];

                    $totalFinal += $subtotal;

                    $checkoutItems[$id] = [
                        'jumlah' => $cart[$id]['jumlah'],
                        'harga' => $hargaFinal,
                        'subtotal' => $subtotal,
                        'produk_model' => $produk
                    ];
                }
            }
        }

        // =========================
        // ONGKIR
        // =========================
        $ongkir = intval($request->input('ongkir', 0));

        $grandTotalFinal = $totalFinal + $ongkir;

        // =========================
        // SIMPAN TRANSAKSI
        // =========================
        $transaksi = Transaksi::create([
            'id_pelanggan'      => $user->id,
            'tanggal'           => now(),
            'total_harga'       => $grandTotalFinal,
            'metode_pembayaran' => $request->metode_bayar ?? 'COD',
            'status'            => 'pending',
            'alamat'            => $request->alamat
                                    ?? $user->alamat
                                    ?? 'Alamat belum diatur',
        ]);

        // =========================
        // DETAIL TRANSAKSI
        // =========================
        foreach ($checkoutItems as $id => $item) {

            DetailTransaksi::create([
                'id_transaksi' => $transaksi->id_transaksi,
                'id_produk'    => $id,
                'jumlah'       => $item['jumlah'],
                'harga'        => $item['harga'],
                'subtotal'     => $item['subtotal'],
            ]);

            // =====================
            // POTONG STOK
            // =====================
            $produkModel = $item['produk_model'];

            $produkModel->stok -= $item['jumlah'];

            $produkModel->save();

            // =====================
            // HAPUS DARI CART
            // =====================
            unset($cart[$id]);
        }

        // =========================
        // UPDATE SESSION
        // =========================
        session()->put('cart', $cart);

        session()->forget('selected_items');

        return redirect()->route('checkout.success')
                         ->with(
                             'success',
                             'Pesanan kamu berhasil diproses!'
                         );
    }

    /**
     * PROFILE
     */
    public function profile()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // =========================
        // RIWAYAT
        // =========================
        $riwayat = Transaksi::where('id_pelanggan', $user->id)
                            ->orderBy('tanggal', 'desc')
                            ->get();

        // =========================
        // TOTAL
        // =========================
        $total_belanja = $riwayat->sum('total_harga');

        $jumlah_pesanan = $riwayat->count();

        return view('profile.edit', compact(
            'user',
            'riwayat',
            'total_belanja',
            'jumlah_pesanan'
        ));
    }

    /**
     * TOGGLE WISHLIST
     */
    public function toggleWishlist($id)
    {
        $cart = session()->get('wishlist', []);

        if (isset($cart[$id])) {

            unset($cart[$id]);

            $status = 'removed';

            $message = 'Produk dihapus dari wishlist.';
        } else {

            $produk = Produk::findOrFail($id);

            $cart[$id] = [
                "nama_produk" => $produk->nama_produk,
                "harga" => $produk->harga,
                "poto" => $produk->poto
            ];

            $status = 'added';

            $message = 'Produk berhasil ditambahkan ke wishlist!';
        }

        session()->put('wishlist', $cart);

        return response()->json([
            'status' => $status,
            'message' => $message
        ]);
    }

    /**
     * HALAMAN INVOICE
     */
    public function invoice($id)
    {
        $transaksi = Transaksi::with([
                                'details.produk',
                                'pelanggan'
                            ])
                            ->where('id_transaksi', $id)
                            ->firstOrFail();

        // =========================
        // VALIDASI AKSES
        // =========================
        if (
            $transaksi->id_pelanggan !== Auth::id()
            && Auth::user()->role !== 'admin'
        ) {
            abort(403, 'Kamu tidak diizinkan melihat invoice ini.');
        }

        return view('customer.invoice', compact('transaksi'));
    }

    /**
     * CETAK INVOICE
     */
    public function cetak($id)
    {
        $transaksi = Transaksi::with([
                                'details.produk',
                                'pelanggan'
                            ])
                            ->where('id_transaksi', $id)
                            ->firstOrFail();

        return view('customer.invoice_print', compact('transaksi'));
    }

    /**
     * RIWAYAT TRANSAKSI CUSTOMER
     */
    public function riwayatTransaksi()
    {
        // =========================
        // CEK LOGIN
        // =========================
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // =========================
        // AMBIL TRANSAKSI USER
        // =========================
        $transaksi = Transaksi::where(
                            'id_pelanggan',
                            Auth::id()
                        )
                        ->latest()
                        ->get();

        // =========================
        // RETURN VIEW
        // =========================
        return view(
            'customer.riwayat_transaksi',
            compact('transaksi')
        );
    }
}