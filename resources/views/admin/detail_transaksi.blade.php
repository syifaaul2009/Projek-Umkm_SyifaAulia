@extends('layouts.admin-sidebar')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
        <div>
            <h2 class="text-3xl font-black italic text-white uppercase tracking-tighter">
                Transaction <span class="text-lime-400">Detail</span>
            </h2>
            <p class="text-slate-500 text-sm font-bold uppercase tracking-widest mt-1">Invoice: #ORD-{{ $transaksi->id_transaksi }}</p>
        </div>
        <a href="{{ route('admin.transaksi') }}" class="flex items-center gap-2 text-xs font-black text-slate-400 hover:text-white transition uppercase italic">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Orders
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Athlete Info (Customer) -->
        <div class="space-y-6">
            <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-xl">
                <h3 class="text-[10px] font-black text-lime-400 uppercase tracking-[0.3em] mb-4">Athlete Info</h3>
                <div class="flex items-center gap-4 mb-6">
                    <div class="h-12 w-12 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-lime-400 font-black">
                        {{ strtoupper(substr($transaksi->pelanggan->nama, 0, 2)) }}
                    </div>
                    <div>
                        <!-- Menggunakan ->nama sesuai kolom tb_users di gambar kamu -->
                        <p class="text-white font-bold">{{ $transaksi->pelanggan->nama }}</p> 
                        <p class="text-slate-500 text-xs">{{ $transaksi->pelanggan->email }}</p>
                    </div>
                </div>
                <div class="space-y-3 border-t border-slate-800 pt-4">
                    <div>
                        <p class="text-[9px] font-black text-slate-500 uppercase">Shipping Address</p>
                        <p class="text-slate-300 text-sm leading-relaxed">{{ $transaksi->pelanggan->alamat }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-xl">
                <h3 class="text-[10px] font-black text-cyan-400 uppercase tracking-[0.3em] mb-4">Status Summary</h3>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs text-slate-500 font-bold uppercase">Date</span>
                    <span class="text-xs text-slate-200 font-bold">{{ $transaksi->created_at->format('d M Y, H:i') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-slate-500 font-bold uppercase">Payment</span>
                    <span class="px-3 py-1 bg-lime-400/10 text-lime-400 text-[10px] font-black rounded-full uppercase italic">Paid Success</span>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="lg:col-span-2">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-xl overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800/50">
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Equipment Name</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Qty</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Price</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($detail as $item)
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="px-6 py-6">
                                <div class="flex flex-col">
                                    <span class="text-base font-black text-white uppercase italic tracking-tighter">
                                        {{-- 
                                           KODE INI: Sesuaikan 'nama_produk' dengan nama kolom 
                                           yang ada di tabel 'tb_produk' kamu. 
                                        --}}
                                        {{ $item->produk->nama }}
                                    </span>
                                    
                                </div>
                            </td>
                            <td class="px-6 py-6 text-center text-sm font-bold text-slate-300">{{ $item->jumlah }}</td>
                            <td class="px-6 py-6 text-right text-sm font-bold text-slate-300">Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-6 text-right text-sm font-black text-white italic">Rp{{ number_format($item->jumlah * $item->harga, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-800/20">
                            <td colspan="3" class="px-6 py-8 text-right text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">Total Performance Investment</td>
                            <td class="px-6 py-8 text-right text-xl font-black text-lime-400 italic">
                                Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

          <div class="mt-6 flex justify-end">
    <a href="{{ route('admin.invoice', $transaksi->id_transaksi) }}" 
       class="px-8 py-3 bg-white text-black text-[11px] font-black rounded-full hover:bg-cyan-400 transition transform hover:-translate-y-1 shadow-lg uppercase tracking-widest italic text-center">
        View & Print Invoice
    </a>
</div>
@endsection