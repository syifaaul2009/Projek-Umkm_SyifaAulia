@extends('layouts.app')

@section('content')
@php
    // PERBAIKAN: Mengurutkan berdasarkan id_transaksi agar yang muncul selalu mutlak transaksi paling baru
    $transaksiTerakhir = \App\Models\Transaksi::with(['details.produk'])
        ->where('id_pelanggan', Auth::id())
        ->latest('id_transaksi') 
        ->first();
@endphp

<div class="min-h-screen bg-slate-950 flex items-center justify-center py-12">
    <div class="max-w-md w-full px-6 text-center">
        <div class="w-24 h-24 bg-lime-400 rounded-[2rem] flex items-center justify-center mx-auto mb-8 shadow-2xl shadow-lime-400/20 rotate-12">
            <svg class="w-12 h-12 text-black -rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        
        <h1 class="text-4xl font-black text-white italic uppercase tracking-tighter mb-2">Order <span class="text-lime-400">Deployed!</span></h1>
        <p class="text-slate-500 text-sm font-bold uppercase tracking-widest mb-6">Your gear is being prepared for shipping.</p>

        @if($transaksiTerakhir)
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 text-left mb-8 space-y-4 shadow-xl">
                <div class="flex justify-between items-center border-b border-slate-800 pb-3">
                    <span class="text-[10px] font-black text-slate-500 uppercase tracking-wider">Invoice ID</span>
                    <span class="text-xs font-mono text-lime-400 font-bold">#{{ $transaksiTerakhir->id_transaksi }}</span>
                </div>

                <div class="space-y-3 max-h-40 overflow-y-auto pr-1">
                    @foreach($transaksiTerakhir->details as $detail)
                        <div class="flex justify-between items-start text-xs">
                            <div class="max-w-[70%]">
                                <p class="text-white font-bold truncate">{{ $detail->produk->nama_produk }}</p>
                                <p class="text-slate-500 text-[10px]">{{ $detail->jumlah }}x @ Rp{{ number_format($detail->harga, 0, ',', '.') }}</p>
                            </div>
                            <span class="text-slate-300 font-mono font-bold">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-slate-800 pt-3 space-y-2">
                    <div class="text-[11px] text-slate-400 mb-2 bg-slate-950/50 p-2.5 rounded-lg border border-slate-800/50">
                        <span class="font-black text-slate-500 uppercase block text-[9px] tracking-wider mb-0.5">Shipping Address:</span>
                        <p class="truncate font-medium text-slate-300">{{ $transaksiTerakhir->alamat }}</p>
                    </div>

                    <div class="flex justify-between items-center pt-1">
                        <span class="text-xs font-black text-white uppercase tracking-wide">Grand Total</span>
                        <span class="text-lg font-black text-lime-400 font-mono">Rp{{ number_format($transaksiTerakhir->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        @endif

        <div class="space-y-3">
            <a href="{{ route('customer.riwayat') }}" class="block w-full bg-lime-400 text-black py-4 rounded-xl font-black uppercase italic text-xs hover:bg-white transition shadow-lg shadow-lime-400/20 tracking-wider">
                Check Order History —>
            </a>

            <a href="{{ route('home') }}" class="block w-full bg-transparent text-slate-500 py-2 rounded-xl font-black uppercase italic text-[10px] hover:text-white transition tracking-widest">
                Continue Scouting
            </a>

            <p class="text-[9px] font-bold text-slate-700 uppercase tracking-[0.3em] pt-4">SportStore Global Management</p>
        </div>
    </div>
</div>
@endsection