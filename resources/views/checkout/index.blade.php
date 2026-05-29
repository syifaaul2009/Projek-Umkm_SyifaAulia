@extends('layouts.app')

@section('content')
@php
    // 1. Menghitung total awal di tingkat Blade teratas menggunakan logika diskon persentase database
    $total = 0;
    $itemsToLoop = (isset($checkoutItems) && count($checkoutItems) > 0) ? $checkoutItems : session('cart', []);
    
    foreach($itemsToLoop as $id => $details) {
        $produkDb = \App\Models\Produk::find($id);
        
        // Ambil harga dasar awal dari DB, jika tidak ada ambil dari session
        $hargaMSRP = $produkDb ? $produkDb->harga : ($details['harga'] ?? 0);
        
        // Hitung harga real setelah dipotong diskon persenan database
        if ($produkDb && $produkDb->diskon > 0) {
            $hargaReal = $hargaMSRP - ($hargaMSRP * $produkDb->diskon / 100);
        } else {
            $hargaReal = $hargaMSRP;
        }
        
        $total += $hargaReal * ($details['jumlah'] ?? 1);
    }
@endphp

<div class="min-h-screen bg-slate-950 py-12 md:py-20 selection:bg-lime-400 selection:text-black" 
     x-data="{ 
        payMethod: 'COD',
        shippingCost: 0,
        subTotal: {{ $total }},
        get grandTotal() {
            return this.subTotal + parseInt(this.shippingCost || 0);
        },
        formatRupiah(angka) {
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
     }">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-12 border-b border-slate-900 pb-8">
            <h1 class="text-4xl font-black text-white italic uppercase tracking-tighter">Final <span class="text-lime-400">Deployment</span></h1>
            <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[0.2em] mt-1">Secure your tactical gear and authorize the transaction</p>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" id="deployment-form">
            @csrf
            @if(request()->has('selected_items'))
                @foreach(request()->input('selected_items') as $itemId)
                    <input type="hidden" name="selected_items[]" value="{{ $itemId }}">
                @endforeach
            @endif
            
            <input type="hidden" name="metode_bayar" :value="payMethod">
            <input type="hidden" name="ongkir" :value="shippingCost">
            <input type="hidden" name="total_semua" :value="grandTotal">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                <div class="lg:col-span-2 space-y-8">
                    
                    <div class="bg-slate-900/20 rounded-3xl p-6 border border-slate-900 space-y-4">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2 flex items-center gap-2">
                            <span class="w-1.5 h-3 bg-lime-400 inline-block rounded-sm"></span>
                            1. Tactical Summary
                        </h3>
                        
                        <div class="space-y-3">
                            @if(isset($checkoutItems) && count($checkoutItems) > 0)
                                @foreach($checkoutItems as $id => $details)
                                    @php 
                                        $produkDb = \App\Models\Produk::find($id);
                                        $hargaMSRP = $produkDb ? $produkDb->harga : ($details['harga'] ?? 0);
                                        
                                        if ($produkDb && $produkDb->diskon > 0) {
                                            $hargaReal = $hargaMSRP - ($hargaMSRP * $produkDb->diskon / 100);
                                        } else {
                                            $hargaReal = $hargaMSRP;
                                        }
                                    @endphp
                                    <div class="flex items-center gap-4 bg-slate-900/40 backdrop-blur-md p-4 rounded-2xl border border-slate-900/60 group hover:border-slate-800 transition">
                                        <div class="w-14 h-14 bg-slate-950 rounded-xl overflow-hidden border border-slate-800 flex-shrink-0">
                                            <img src="{{ asset('storage/' . ($details['poto'] ?? 'default.jpg')) }}" class="w-full h-full object-cover">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h5 class="text-xs font-black text-white uppercase italic truncate group-hover:text-lime-400 transition">{{ $details['nama_produk'] }}</h5>
                                            <p class="text-[10px] font-bold text-slate-500 mt-0.5">
                                                @if($produkDb && $produkDb->diskon > 0)
                                                    <span class="text-rose-500 line-through mr-1 text-[9px]">Rp {{ number_format($hargaMSRP, 0, ',', '.') }}</span>
                                                    <span class="text-lime-400 font-black">PRICE: Rp {{ number_format($hargaReal, 0, ',', '.') }}</span>
                                                    <span class="text-[8px] bg-rose-500/10 text-rose-400 px-1 py-0.5 rounded ml-1">-{{ $produkDb->diskon }}%</span>
                                                @else
                                                    MSRP: Rp {{ number_format($hargaReal, 0, ',', '.') }}
                                                @endif
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-[10px] font-black text-slate-400 block">QTY: {{ $details['jumlah'] }}</span>
                                            <span class="text-xs font-black text-white italic">Rp {{ number_format($hargaReal * $details['jumlah'], 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                @foreach(session('cart', []) as $id => $details)
                                    @php 
                                        $produkDb = \App\Models\Produk::find($id);
                                        $hargaMSRP = $produkDb ? $produkDb->harga : ($details['harga'] ?? 0);
                                        
                                        if ($produkDb && $produkDb->diskon > 0) {
                                            $hargaReal = $hargaMSRP - ($hargaMSRP * $produkDb->diskon / 100);
                                        } else {
                                            $hargaReal = $hargaMSRP;
                                        }
                                    @endphp
                                    <div class="flex items-center gap-4 bg-slate-900/40 p-4 rounded-2xl border border-slate-900 group hover:border-slate-800 transition">
                                        <div class="w-14 h-14 bg-slate-950 rounded-xl overflow-hidden border border-slate-800 flex-shrink-0">
                                            <img src="{{ asset('storage/' . ($details['poto'] ?? 'default.jpg')) }}" class="w-full h-full object-cover">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h5 class="text-xs font-black text-white uppercase italic truncate group-hover:text-lime-400 transition">{{ $details['nama_produk'] }}</h5>
                                            <p class="text-[10px] font-bold text-slate-500 mt-0.5">
                                                {{ $details['jumlah'] }}x — 
                                                @if($produkDb && $produkDb->diskon > 0)
                                                    <span class="text-rose-500 line-through mr-1 text-[9px]">Rp {{ number_format($hargaMSRP, 0, ',', '.') }}</span>
                                                    <span class="text-lime-400 font-black">Rp {{ number_format($hargaReal, 0, ',', '.') }}</span>
                                                @else
                                                    Rp {{ number_format($hargaReal, 0, ',', '.') }}
                                                @endif
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-xs font-black text-white italic">Rp {{ number_format($hargaReal * $details['jumlah'], 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <div class="bg-slate-900/20 rounded-3xl p-6 border border-slate-900 space-y-6">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] flex items-center gap-2">
                            <span class="w-1.5 h-3 bg-lime-400 inline-block rounded-sm"></span>
                            2. Drop Zone Intel (Shipping)
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-2">Operative Name</label>
                                <input type="text" name="nama_penerima" required 
                                       value="{{ old('nama_penerima', auth()->user()->name ?? '') }}" 
                                       placeholder="e.g., John Doe" 
                                       class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-xs font-semibold text-white placeholder-slate-700 focus:outline-none focus:border-lime-400 transition">
                            </div>
                            <div>
                                <label class="block text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-2">Secure Line (Phone)</label>
                                <input type="tel" name="telepon" required 
                                       value="{{ old('telepon', auth()->user()->telepon ?? '') }}" 
                                       placeholder="e.g., 0812345678xx" 
                                       class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-xs font-semibold text-white placeholder-slate-700 focus:outline-none focus:border-lime-400 transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-2">Coordinates (Full Address)</label>
                            <textarea name="alamat" rows="3" required placeholder="Enter complete drop zone address..." 
                                      class="w-full bg-slate-950 border border-slate-800 rounded-xl p-4 text-xs font-semibold text-white placeholder-slate-700 focus:outline-none focus:border-lime-400 transition resize-none">{{ old('alamat', auth()->user()->alamat ?? '') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-3">Logistic Route (Shipping Method)</label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <label class="border rounded-2xl p-4 flex flex-col justify-between gap-4 cursor-pointer transition select-none"
                                       :class="shippingCost == 25000 ? 'border-lime-400 bg-lime-400/5 text-white' : 'border-slate-800 text-slate-400 hover:border-slate-700'">
                                    <input type="radio" name="kurir" value="Instant" @click="shippingCost = 25000" class="sr-only" required>
                                    <span class="text-xs font-black uppercase tracking-wide">Infiltrator (Instant)</span>
                                    <span class="text-xs font-bold text-lime-400 italic">Rp 25.000</span>
                                </label>
                                
                                <label class="border rounded-2xl p-4 flex flex-col justify-between gap-4 cursor-pointer transition select-none"
                                       :class="shippingCost == 10000 ? 'border-lime-400 bg-lime-400/5 text-white' : 'border-slate-800 text-slate-400 hover:border-slate-700'">
                                    <input type="radio" name="kurir" value="Regular" @click="shippingCost = 10000" class="sr-only">
                                    <span class="text-xs font-black uppercase tracking-wide">Standard Drop (Reguler)</span>
                                    <span class="text-xs font-bold text-lime-400 italic">Rp 10.000</span>
                                </label>

                                <label class="border rounded-2xl p-4 flex flex-col justify-between gap-4 cursor-pointer transition select-none"
                                       :class="shippingCost == 0 ? 'border-lime-400 bg-lime-400/5 text-white' : 'border-slate-800 text-slate-400 hover:border-slate-700'">
                                    <input type="radio" name="kurir" value="Pickup" @click="shippingCost = 0" class="sr-only">
                                    <span class="text-xs font-black uppercase tracking-wide">FOB Pickup (Ambil Sendiri)</span>
                                    <span class="text-xs font-bold text-lime-400 italic">Rp 0</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:sticky lg:top-6 space-y-6">
                    
                    <div class="bg-slate-900 border border-slate-800 rounded-[2.5rem] p-6 shadow-2xl space-y-6">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-800 pb-4 flex items-center gap-2">
                            <span class="w-1.5 h-3 bg-lime-400 inline-block rounded-sm"></span>
                            3. Secure Payment
                        </h3>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" @click="payMethod = 'COD'" 
                                    :class="payMethod === 'COD' ? 'border-lime-400 bg-lime-400/10 text-lime-400' : 'border-slate-800 text-slate-500 hover:border-slate-800'" 
                                    class="p-4 border rounded-2xl transition flex flex-col items-center justify-center gap-1 group">
                                <span class="text-xs font-black italic uppercase tracking-wider">COD</span>
                                <span class="text-[8px] font-bold uppercase opacity-50 text-slate-400">Hand Cash</span>
                            </button>
                            
                            <button type="button" @click="payMethod = 'QRIS'" 
                                    :class="payMethod === 'QRIS' ? 'border-lime-400 bg-lime-400/10 text-lime-400' : 'border-slate-800 text-slate-500 hover:border-slate-800'" 
                                    class="p-4 border rounded-2xl transition flex flex-col items-center justify-center gap-1 group">
                                <span class="text-xs font-black italic uppercase tracking-wider">QRIS</span>
                                <span class="text-[8px] font-bold uppercase opacity-50 text-slate-400">Instant Scan</span>
                            </button>
                        </div>

                        <div x-show="payMethod === 'QRIS'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" class="bg-slate-950 p-4 rounded-2xl border border-slate-800/80 text-center space-y-3">
                            <div class="w-36 h-36 bg-white mx-auto rounded-xl flex items-center justify-center p-2">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=TokoOnline-SecureDeployment" alt="QRIS Code" class="w-full h-full object-contain">
                            </div>
                            <p class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">Scan code above to finalize authorization</p>
                        </div>

                        <div class="border-t border-slate-800/60 pt-4 space-y-2">
                            <div class="flex justify-between text-xs text-slate-400">
                                <span>Subtotal Items</span>
                                <span class="font-bold text-white">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-xs text-slate-400">
                                <span>Logistics Fee</span>
                                <span class="font-bold text-white" x-text="formatRupiah(shippingCost)">Rp 0</span>
                            </div>
                            <div class="border-t border-slate-800/60 pt-4 mt-2 flex items-end justify-between">
                                <div>
                                    <span class="block text-[9px] font-bold text-slate-500 uppercase tracking-widest">Grand Total</span>
                                    <span class="text-2xl font-black text-lime-400 italic tracking-tight" x-text="formatRupiah(grandTotal)">
                                        Rp {{ number_format($total, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="group relative w-full flex items-center justify-center gap-3 bg-lime-400 text-black px-8 py-4 rounded-xl font-black uppercase italic text-sm hover:bg-white hover:shadow-[0_0_30px_rgba(163,230,53,0.25)] transition duration-300 transform active:scale-98">
                                Confirm Purchase — ⚡
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection