@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-950 py-12 md:py-20 selection:bg-lime-400 selection:text-black">
    <div class="max-w-6xl mx-auto px-4">

        @php
            $diskon = $produk->diskon ?? 0;
            $hargaAsli = $produk->harga;
            $hargaDiskon = $hargaAsli;

            if($diskon > 0){
                $hargaDiskon = $hargaAsli - ($hargaAsli * $diskon / 100);
            }

            // Flash sale diset dinamis (misal 6 jam dari sekarang)
            $flashSaleEnds = now()->addHours(6)->timestamp * 1000;
        @endphp

        {{-- BREADCRUMB --}}
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-3 text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">
                <li>
                    <a href="{{ route('home') }}" class="hover:text-lime-400 transition-colors duration-300 italic flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Shop
                    </a>
                </li>
                <li>
                    <svg class="w-3 h-3 text-slate-800" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"></path>
                    </svg>
                </li>
                <li class="text-lime-400 italic bg-lime-400/10 px-2.5 py-0.5 rounded border border-lime-400/20">
                    Product Detail
                </li>
            </ol>
        </nav>

        {{-- MAIN CARD --}}
        <div class="bg-slate-900 rounded-[2rem] shadow-[0_0_50px_rgba(0,0,0,0.8)] border border-slate-800/80 overflow-hidden backdrop-blur-md">
            <div class="flex flex-col lg:flex-row">

                {{-- LEFT SIDE: IMAGE SHOWCASE --}}
                <div class="lg:w-1/2 bg-slate-950 p-6 md:p-12 flex flex-col justify-between relative overflow-hidden border-b lg:border-b-0 lg:border-r border-slate-800/60">
                    
                    {{-- Badges --}}
                    <div class="absolute top-6 left-6 z-20">
                        <span class="bg-gradient-to-r from-lime-400 to-lime-500 text-black text-[10px] font-black px-4 py-2 rounded-lg italic uppercase tracking-[0.15em] shadow-lg shadow-lime-400/10 block skew-x-[-10deg]">
                            {{ $produk->kategori->nama_kategori ?? 'Authentic Gear' }}
                        </span>
                    </div>

                    @if($diskon > 0)
                    <div class="absolute top-6 right-6 z-20">
                        <span class="bg-red-500 text-white text-[11px] font-black px-4 py-2 rounded-xl uppercase tracking-widest animate-pulse shadow-[0_0_30px_rgba(239,68,68,0.4)]">
                            -{{ $diskon }}% OFF
                        </span>
                    </div>
                    @endif

                    {{-- Ambient Glow Effects --}}
                    <div class="absolute -top-40 -left-40 w-80 h-80 bg-lime-400/10 rounded-full filter blur-[100px] pointer-events-none"></div>
                    <div class="absolute -bottom-40 -right-40 w-80 h-80 bg-red-500/5 rounded-full filter blur-[100px] pointer-events-none"></div>

                    {{-- Main Image Container --}}
                    <div class="my-auto py-8 flex items-center justify-center min-h-[350px] md:min-h-[420px]" x-data="{ zoomed: false }">
                        <img src="{{ asset('storage/' . ($produk->foto ?? $produk->poto ?? $produk->gambar)) }}"
                             @click="zoomed = !zoomed"
                             :class="zoomed ? 'scale-125 cursor-zoom-out' : 'scale-100 hover:scale-105 cursor-zoom-in'"
                             class="relative z-10 max-w-full max-h-[400px] object-contain transition-all duration-500 ease-out filter drop-shadow-[0_25px_35px_rgba(163,230,53,0.15)]"
                             alt="{{ $produk->nama_produk }}">
                    </div>

                    {{-- Image Hint --}}
                    <div class="text-center text-[10px] text-slate-600 font-bold tracking-widest uppercase mt-4 relative z-20">
                        ⚡ Click image to inspect gear
                    </div>
                </div>

                {{-- RIGHT SIDE: PRODUCT DETAILS --}}
                <div class="lg:w-1/2 p-8 md:p-12 lg:p-16 flex flex-col justify-between bg-gradient-to-b from-slate-900 to-slate-900/40">
                    
                    <div>
                        {{-- Title --}}
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-6 leading-tight italic uppercase tracking-tighter bg-gradient-to-r from-white via-white to-slate-400 bg-clip-text text-transparent">
                            {{ $produk->nama_produk }}
                        </h1>

                        {{-- Pricing Area --}}
                        <div class="mb-8 p-6 bg-slate-950/60 rounded-2xl border border-slate-800/50 backdrop-blur-sm">
                            @if($diskon > 0)
                                <div class="flex items-baseline gap-4 flex-wrap">
                                    <p class="text-4xl md:text-5xl font-black text-red-400 italic tracking-tight">
                                        Rp {{ number_format($hargaDiskon, 0, ',', '.') }}
                                    </p>
                                    <p class="text-lg line-through text-slate-500 font-black">
                                        Rp {{ number_format($hargaAsli, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="mt-3 inline-flex items-center gap-2 bg-red-500/10 border border-red-500/20 px-3 py-1 rounded-md">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-ping"></span>
                                    <span class="text-red-400 text-[10px] font-black uppercase tracking-widest">
                                        PROMO HEMAT {{ $diskon }}%
                                    </span>
                                </div>
                            @else
                                <p class="text-4xl md:text-5xl font-black text-lime-400 italic tracking-tight">
                                    Rp {{ number_format($hargaAsli, 0, ',', '.') }}
                                </p>
                            @endif

                            {{-- Stock & Timer Info --}}
                            <div class="mt-5 pt-5 border-t border-slate-800/60 flex flex-wrap items-center justify-between gap-4">
                                <div class="flex items-center gap-2">
                                    <span class="w-2延 h-2 rounded-full {{ $produk->stok > 0 ? 'bg-lime-400 animate-pulse' : 'bg-red-500' }}"></span>
                                    <span class="text-slate-400 text-xs font-black uppercase tracking-widest">
                                        STOK SYNCED: <span class="{{ $produk->stok > 0 ? 'text-white' : 'text-red-400' }}">{{ $produk->stok }} UNITS</span>
                                    </span>
                                </div>

                                @if($diskon > 0)
                                {{-- ALPINE CLOCK TIMER --}}
                                <div x-data="{
                                        time: {{ $flashSaleEnds }},
                                        hours: '00', minutes: '00', seconds: '00',
                                        init() {
                                            setInterval(() => {
                                                const distance = this.time - new Date().getTime();
                                                if(distance < 0) return;
                                                this.hours = String(Math.floor((distance % (1000*60*60*24)) / (1000*60*60))).padStart(2, '0');
                                                this.minutes = String(Math.floor((distance % (1000*60*60)) / (1000*60))).padStart(2, '0');
                                                this.seconds = String(Math.floor((distance % (1000*60)) / 1000)).padStart(2, '0');
                                            }, 1000);
                                        }
                                     }"
                                     class="flex items-center gap-2 bg-red-950/30 border border-red-500/20 rounded-xl px-3 py-1.5">
                                    <span class="text-red-400 text-[9px] font-black uppercase tracking-wider">LOCKING IN:</span>
                                    <div class="flex items-center gap-0.5 font-black text-xs text-red-400 font-mono tracking-wider">
                                        <span x-text="hours">00</span>:
                                        <span x-text="minutes">00</span>:
                                        <span x-text="seconds">00</span>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- Info Tabs (Description) --}}
                        <div class="mb-10" x-data="{ activeTab: 'desc' }">
                            <div class="flex border-b border-slate-800 gap-6 mb-4">
                                <button @click="activeTab = 'desc'" :class="activeTab === 'desc' ? 'text-lime-400 border-b-2 border-lime-400' : 'text-slate-500'" class="pb-2 text-[11px] font-black uppercase tracking-widest transition-all duration-200">
                                    Specification
                                </button>
                                <button @click="activeTab = 'warranty'" :class="activeTab === 'warranty' ? 'text-lime-400 border-b-2 border-lime-400' : 'text-slate-500'" class="pb-2 text-[11px] font-black uppercase tracking-widest transition-all duration-200">
                                    System Notes
                                </button>
                            </div>
                            
                            <div x-show="activeTab === 'desc'" x-transition class="text-slate-400 text-sm leading-relaxed font-medium min-h-[60px]">
                                <p class="border-l-2 border-slate-800 pl-4 italic text-slate-300">
                                    "{{ $produk->deskripsi ?? 'No engineering notes provided for this asset.' }}"
                                </p>
                            </div>
                            
                            <div x-show="activeTab === 'warranty'" x-transition class="text-slate-500 text-xs leading-relaxed min-h-[60px]" style="display: none;">
                                <ul class="space-y-1.5 font-mono">
                                    <li>• AUTHENTICITY_LOCK: 100% Genuine Asset</li>
                                    <li>• RETURN_WINDOW: 7 Days secure handshake verification</li>
                                    <li>• SUPPORT_NODE: 24/7 Core Developer dispatch</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- ORDER FORM AREA --}}
                    <div class="mt-auto pt-6 border-t border-slate-800/80" x-data="{ qty: 1, max: {{ $produk->stok ?? 1 }} }">
                        <form action="{{ route('cart.store', $produk->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="harga_diskon" value="{{ $hargaDiskon }}">
                            <input type="hidden" name="jumlah" :value="qty">

                            <div class="flex flex-col sm:flex-row items-stretch gap-4">
                                
                                {{-- Custom Interactive Counter --}}
                                <div class="w-full sm:w-36 flex flex-col justify-end relative">
                                    <label class="absolute -top-5 left-0 text-[9px] font-black text-slate-500 uppercase tracking-widest">
                                        Quantity
                                    </label>
                                    <div class="flex items-center justify-between bg-slate-950 border border-slate-800 rounded-xl p-1 h-[56px]">
                                        <button type="button" @click="if(qty > 1) qty--" class="w-10 h-10 flex items-center justify-center rounded-lg text-slate-400 hover:text-white hover:bg-slate-900 transition font-black text-lg">-</button>
                                        <span x-text="qty" class="text-white font-black text-base font-mono">1</span>
                                        <button type="button" @click="if(qty < max) qty++" class="w-10 h-10 flex items-center justify-center rounded-lg text-slate-400 hover:text-white hover:bg-slate-900 transition font-black text-lg">+</button>
                                    </div>
                                </div>

                                {{-- Main Action Button --}}
                                <div class="flex-1 flex flex-col justify-end">
                                    <button type="submit" 
                                            @if($produk->stok <= 0) disabled @endif
                                            class="w-full h-[56px] bg-white text-black rounded-xl font-black hover:bg-lime-400 transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 shadow-lg hover:shadow-lime-400/20 uppercase italic tracking-wider text-xs md:text-sm flex items-center justify-center gap-2 disabled:bg-slate-800 disabled:text-slate-600 disabled:cursor-not-allowed disabled:transform-none">
                                        
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                        @if($produk->stok <= 0)
                                            OUT OF STOCK
                                        @elseif($diskon > 0)
                                            Buy Now — Flash Sale
                                        @else
                                            Deploy to Cart — Add Now
                                        @endif
                                    </button>
                                </div>

                            </div>
                        </form>

                        {{-- Footer Action Link --}}
                        <div class="flex items-center gap-6 mt-8">
                            <a href="{{ route('home') }}"
                               class="text-[10px] font-black text-slate-500 hover:text-lime-400 transition-colors duration-300 uppercase tracking-[0.2em] flex items-center gap-2 group">
                                <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Return to Arena
                            </a>
                            <div class="h-[1px] flex-1 bg-slate-800/60"></div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        {{-- FEATURES CARD FOOTER --}}
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
           
            @php
                $features = [
                    ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'High Performance', 'desc' => 'Dirancang untuk kecepatan dan daya tahan maksimal di setiap medan.'],
                    ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.040L4 14.504c0 4.444 2.488 8.366 6.5 10.523 4.012-2.157 6.5-6.079 6.5-10.523l-.382-8.48z', 'title' => 'Authentic Gear', 'desc' => 'Jaminan produk original 100% dengan standar kualitas internasional.'],
                    ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Swift Delivery', 'desc' => 'Pengiriman cepat ke seluruh Indonesia agar Anda siap beraksi lebih awal.']
                ];
            @endphp

            @foreach($features as $f)
            <div class="p-6 bg-slate-900/40 border border-slate-800/80 rounded-2xl flex items-start gap-4 hover:border-slate-700/60 transition-colors duration-300">
                <div class="text-lime-400 bg-lime-400/5 p-2.5 rounded-xl border border-lime-400/10 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $f['icon'] }}"></path>
                    </svg>
                </div>
                <div>
                    <h5 class="text-white font-black uppercase italic text-xs mb-1 tracking-wider">
                        {{ $f['title'] }}
                    </h5>
                    <p class="text-slate-500 text-[11px] leading-relaxed">
                        {{ $f['desc'] }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>
@endsection