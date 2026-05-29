@extends('layouts.admin-sidebar')

@section('content')
{{-- Pindahkan id="print-area" hanya membungkus struk --}}
<div class="max-w-2xl mx-auto px-4 py-10" id="print-area">
    
    {{-- Struk Header --}}
    <div class="bg-slate-900 border border-slate-800 p-8 rounded-t-3xl text-center border-b-2 border-dashed border-slate-700">
        <h1 class="text-3xl font-black italic text-lime-400 uppercase tracking-tighter">SPORTSTORE</h1>
        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-[0.2em] mt-2">Professional Athletic Equipment</p>
        <div class="mt-6 space-y-1">
            <p class="text-xs text-white font-bold">INVOICE #ORD-{{ $transaksi->id_transaksi }}</p>
            <p class="text-[10px] text-slate-500 uppercase">{{ $transaksi->created_at->format('d M Y | H:i') }}</p>
        </div>
    </div>

    {{-- Struk Body --}}
    <div class="bg-slate-900 border-x border-slate-800 p-8">
        <div class="space-y-4 mb-8">
            <div class="flex justify-between text-xs border-b border-slate-800 pb-2">
                <span class="text-slate-500 uppercase font-black">Athlete</span>
                <span class="text-white font-bold">{{ $transaksi->pelanggan->nama }}</span>
            </div>
            <div class="flex justify-between text-xs">
                <span class="text-slate-500 uppercase font-black">Address</span>
                <span class="text-slate-300 text-right max-w-[200px]">{{ $transaksi->pelanggan->alamat }}</span>
            </div>
        </div>

        <div class="space-y-4">
            @foreach($detail as $item)
            <div class="flex justify-between items-center text-sm">
                <div>
                    <p class="text-white font-black italic">{{ $item->produk->nama }}</p>
                    <p class="text-[10px] text-slate-500 font-bold">{{ $item->jumlah }} x Rp{{ number_format($item->harga, 0, ',', '.') }}</p>
                </div>
                <div class="text-white font-bold">
                    Rp{{ number_format($item->jumlah * $item->harga, 0, ',', '.') }}
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Struk Footer --}}
    <div class="bg-slate-900 border border-slate-800 p-8 rounded-b-3xl border-t-2 border-dashed border-slate-700">
        <div class="flex justify-between items-center pt-4 border-t border-slate-800">
            <span class="text-xs font-black text-slate-500 uppercase tracking-widest">Total Pay</span>
            <span class="text-2xl font-black text-lime-400 italic">Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
        </div>
        <p class="text-center text-[9px] text-slate-600 font-bold uppercase mt-8">Thank you for your performance investment!</p>
    </div>
</div> {{-- Tutup #print-area di sini! --}}

{{-- Tombol berada di luar #print-area sehingga tidak ikut ter-print --}}
<div class="mt-8 flex justify-center gap-4 print:hidden">
    <a href="{{ route('admin.transaksi') }}" class="px-6 py-2 bg-slate-800 text-white text-[10px] font-black rounded-full hover:bg-slate-700 uppercase tracking-widest">Back</a>
    <button onclick="window.print()" class="px-6 py-2 bg-lime-400 text-black text-[10px] font-black rounded-full hover:bg-white uppercase tracking-widest transition">Print Struk</button>
</div>

<style media="print">
    body * { visibility: hidden; }
    #print-area, #print-area * { visibility: visible; }
    
    #print-area {
        position: absolute;
        left: 50% !important;
        transform: translateX(-50%) !important;
        width: 80mm !important;
        margin: 0 !important;
        padding: 0 !important;
        display: block !important;
        background: white !important;
        color: black !important;
    }

    #print-area div { display: block !important; width: 100% !important; }
    #print-area .flex { display: flex !important; justify-content: space-between !important; }
    
    .bg-slate-900 { background: white !important; border: none !important; }
    .text-white, .text-slate-300, .text-slate-500 { color: black !important; }
    .text-lime-400 { color: black !important; }
</style>
@endsection