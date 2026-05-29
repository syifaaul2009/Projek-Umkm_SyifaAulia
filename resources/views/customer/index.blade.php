@extends('layouts.app')

@section('content')

@php
    $safeProduk = $produk ?? collect();
@endphp
<div class="min-h-screen bg-slate-950 selection:bg-lime-400 selection:text-black overflow-x-hidden"
     x-data='{
        animate: false,
        category: "Semua",
        searchQuery: "",
        sortBy: "default",
        activeSlide: 1,

        slides: [
            @forelse($safeProduk->where("stok", ">", 0)->take(3) as $index => $item)
            {
                id: {{ $index + 1 }},
                title: @json(strtoupper($item->nama ?? "PRODUCT")),
                sub: @json(($item->kategori->nama_kategori ?? "Premium Gear") . " Collection"),
                img: @json(asset("storage/" . ($item->poto ?? "default.png")))
            }@if(!$loop->last),@endif
            @empty
            {
                id: 1,
                title: "BREAK YOUR LIMITS",
                sub: "High Performance Gear",
                img: "https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=1470&auto=format&fit=crop"
            }
            @endforelse
        ],

        init() {
            setTimeout(() => this.animate = true, 100);

            if(this.slides.length > 1){
                setInterval(() => {
                    this.activeSlide = this.activeSlide === this.slides.length ? 1 : this.activeSlide + 1;
                }, 5000);
            }
        }
     }'>
{{-- HERO CAROUSEL PREMIUM MODERN --}}
<header 
x-data="{
    activeSlide: 0,
    autoplay: null,

    slides: [
        {
            title: 'CREATINE X SERIES',
            subtitle: 'BUILD RAW POWER',
            desc: 'Supplement premium untuk meningkatkan strength, explosive power, dan performa latihan maksimal.',
            image: 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=1400&auto=format&fit=crop',
            product: 'https://images.unsplash.com/photo-1579758629938-03607ccdbaba?q=80&w=700&auto=format&fit=crop',
            color: 'from-lime-400/20'
        },
        {
            title: 'WHEY PRO ISOLATE',
            subtitle: 'RECOVERY FASTER',
            desc: 'Protein isolate kualitas tinggi untuk pembentukan massa otot lean dan recovery super cepat.',
            image: 'https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=1400&auto=format&fit=crop',
            product: 'https://images.unsplash.com/photo-1605296867304-46d5465a13f1?q=80&w=700&auto=format&fit=crop',
            color: 'from-cyan-400/20'
        },
        {
            title: 'PRE WORKOUT ELITE',
            subtitle: 'UNLOCK ENERGY',
            desc: 'Formula fokus dan energi ekstrem untuk workout intens tanpa kehilangan stamina.',
            image: 'https://images.unsplash.com/photo-1517963879433-6ad2b056d712?q=80&w=1400&auto=format&fit=crop',
            product: 'https://images.unsplash.com/photo-1594737625785-a6cbdabd333c?q=80&w=700&auto=format&fit=crop',
            color: 'from-red-500/20'
        }
    ],

    next() {
        this.activeSlide = (this.activeSlide + 1) % this.slides.length
    },

    prev() {
        this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length
    },

    startAuto() {
        this.autoplay = setInterval(() => {
            this.next()
        }, 5000)
    },

    init() {
        this.startAuto()
    }
}"
class="relative h-[100svh] overflow-hidden bg-black border-b border-slate-800"
>

    {{-- BACKGROUND IMAGES --}}
    <template x-for="(slide,index) in slides" :key="index">
        <div 
            x-show="activeSlide === index"
            x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0 scale-110"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-700 absolute inset-0"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0"
        >

            {{-- BG IMAGE --}}
            <img 
                :src="slide.image"
                class="absolute inset-0 w-full h-full object-cover scale-105"
            >

            {{-- OVERLAY --}}
            <div class="absolute inset-0 bg-black/70"></div>

            {{-- GLOW --}}
            <div class="absolute inset-0 bg-gradient-to-r"
                 :class="slide.color + ' to-transparent'">
            </div>

            {{-- GRID --}}
            <div class="absolute inset-0 opacity-[0.06]"
                 style="background-image: linear-gradient(to right, white 1px, transparent 1px), linear-gradient(to bottom, white 1px, transparent 1px); background-size: 80px 80px;">
            </div>
        </div>
    </template>

    {{-- CONTENT --}}
    <div class="relative z-20 h-full max-w-7xl mx-auto px-6 lg:px-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center h-full">

            {{-- LEFT --}}
            <div class="space-y-8">

                <template x-for="(slide,index) in slides" :key="'text-'+index">
                    <div 
                        x-show="activeSlide === index"
                        x-transition:enter="transition ease-out duration-700 delay-200"
                        x-transition:enter-start="opacity-0 translate-y-10"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-300 absolute"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0 -translate-y-10"
                    >

                        {{-- SUBTITLE --}}
                        <div class="inline-flex items-center gap-3 mb-5">
                            <div class="w-12 h-[2px] bg-lime-400"></div>
                            <span class="text-lime-400 font-black tracking-[0.35em] text-xs uppercase"
                                  x-text="slide.subtitle"></span>
                        </div>

                        {{-- TITLE --}}
                        <h1 class="text-5xl sm:text-6xl md:text-7xl lg:text-8xl font-black uppercase leading-[0.9] tracking-tight text-white max-w-3xl">
                            <span x-text="slide.title"></span>
                        </h1>

                        {{-- DESC --}}
                        <p class="text-slate-300 text-sm md:text-lg max-w-xl leading-relaxed mt-6"
                           x-text="slide.desc">
                        </p>

                        {{-- BUTTON --}}
                        <div class="flex flex-wrap gap-4 mt-10">

                            <a href="#products"
                               class="group px-8 py-4 bg-lime-400 text-black rounded-2xl font-black uppercase tracking-wider hover:bg-white transition-all duration-300 shadow-[0_0_40px_rgba(163,230,53,0.3)]">
                                Shop Now
                            </a>

                            <a href="#products-grid"
                               class="px-8 py-4 border border-white/20 bg-white/5 backdrop-blur-xl text-white rounded-2xl font-black uppercase tracking-wider hover:bg-white hover:text-black transition-all duration-300">
                                Explore
                            </a>

                        </div>

                    </div>
                </template>

            </div>

            {{-- RIGHT PRODUCT IMAGE --}}
            <div class="relative hidden lg:flex items-center justify-center">

                <template x-for="(slide,index) in slides" :key="'product-'+index">
                    <div
                        x-show="activeSlide === index"
                        x-transition:enter="transition ease-out duration-1000"
                        x-transition:enter-start="opacity-0 scale-75 rotate-12"
                        x-transition:enter-end="opacity-100 scale-100 rotate-0"
                        x-transition:leave="transition ease-in duration-500 absolute"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0 scale-75"
                        class="relative"
                    >

                        {{-- GLOW --}}
                        <div class="absolute inset-0 bg-lime-400/20 blur-[120px] rounded-full scale-150"></div>

                        {{-- PRODUCT IMAGE --}}
                        <img 
                            :src="slide.product"
                            class="relative z-10 w-[420px] h-[520px] object-cover rounded-[3rem] border border-white/10 shadow-[0_30px_80px_rgba(0,0,0,0.8)]"
                        >

                        {{-- FLOATING CARD --}}
                        <div class="absolute -bottom-6 -left-8 bg-black/70 backdrop-blur-2xl border border-white/10 rounded-3xl p-5 shadow-2xl">
                            <div class="text-slate-400 text-[10px] uppercase tracking-[0.3em] font-black mb-2">
                                Premium Nutrition
                            </div>

                            <div class="text-2xl font-black text-white">
                                +100K
                            </div>

                            <div class="text-xs text-slate-400 mt-1">
                                Active Athletes
                            </div>
                        </div>

                    </div>
                </template>

            </div>

        </div>
    </div>

    {{-- SIDE TEXT --}}
    <div class="absolute left-8 top-1/2 -translate-y-1/2 hidden xl:flex flex-col items-center gap-4 z-30">
        <div class="w-px h-28 bg-white/10"></div>
        <span class="[writing-mode:vertical-rl] rotate-180 text-[10px] tracking-[0.5em] uppercase text-slate-500 font-black">
            FITNESS STORE
        </span>
        <div class="w-px h-28 bg-white/10"></div>
    </div>

    {{-- SLIDER DOTS --}}
    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-30 flex items-center gap-4">
        <template x-for="(slide,index) in slides" :key="'dot-'+index">
            <button 
                @click="activeSlide=index"
                class="transition-all duration-300"
                :class="activeSlide === index 
                    ? 'w-14 h-3 rounded-full bg-lime-400' 
                    : 'w-3 h-3 rounded-full bg-white/30 hover:bg-white/60'"
            ></button>
        </template>
    </div>

    {{-- NAVIGATION --}}
    <div class="absolute bottom-10 right-10 z-30 flex gap-3">

        <button 
            @click="prev()"
            class="w-14 h-14 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xl text-white hover:bg-lime-400 hover:text-black transition-all duration-300 flex items-center justify-center"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        <button 
            @click="next()"
            class="w-14 h-14 rounded-2xl bg-lime-400 text-black hover:bg-white transition-all duration-300 flex items-center justify-center"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </button>

    </div>

    {{-- SCROLL INDICATOR --}}
    <div class="absolute bottom-8 left-8 z-30 hidden md:flex items-center gap-3">
        <span class="text-[10px] tracking-[0.3em] uppercase text-slate-500 font-black">
            Scroll Down
        </span>

        <div class="w-6 h-10 rounded-full border border-white/20 flex justify-center p-1">
            <div class="w-1 h-2 rounded-full bg-lime-400 animate-bounce"></div>
        </div>
    </div>

</header>
{{-- MAIN CONTAINER INTERAKTIF --}}
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-40 pb-24" id="products">

  {{-- ───────────────────────────────────────────── --}}
{{-- PREMIUM 3D PRODUCT VAULT SLIDER FULL --}}
{{-- ───────────────────────────────────────────── --}}
<section class="relative mb-32 px-4 overflow-hidden"
         x-data="{
            activeGuide: null,
            activeCategory: 'Semua',

            guides: [
                @foreach($safeProduk as $item)
                {
                    id: {{ $item->id }},
                    cat: '{{ $item->kategori->nama_kategori ?? 'Umum' }}',
                    name: '{{ $item->nama }}',
                    stok: {{ $item->stok ?? 0 }},
                    desc: `{{ $item->deskripsi }}`,
                    price: 'Rp {{ number_format($item->harga,0,',','.') }}',
                    img: '{{ asset('storage/' . $item->poto) }}'
                },
                @endforeach
            ],

            get filteredGuides() {
                let result = this.guides;

                if(this.activeCategory !== 'Semua') {
                    result = result.filter(g => g.cat === this.activeCategory)
                }

                return result.sort((a,b) => (b.stok > 0) - (a.stok > 0))
            },

            next() {
                let idx = this.filteredGuides.findIndex(g => g.id === this.activeGuide)

                if(idx !== -1) {
                    this.activeGuide = this.filteredGuides[(idx + 1) % this.filteredGuides.length].id
                }
            },

            prev() {
                let idx = this.filteredGuides.findIndex(g => g.id === this.activeGuide)

                if(idx !== -1) {
                    this.activeGuide = this.filteredGuides[
                        (idx - 1 + this.filteredGuides.length) %
                        this.filteredGuides.length
                    ].id
                }
            },

            init() {
                if(this.filteredGuides.length > 0) {
                    this.activeGuide = this.filteredGuides[0].id
                }

                setInterval(() => {
                    this.next()
                }, 4500)

                this.$watch('category', value => {
                    if(this.activeCategory !== value) {
                        this.activeCategory = value
                        if(this.filteredGuides.length > 0) {
                            this.activeGuide = this.filteredGuides[0].id
                        }
                    }
                })
            }
         }">

    {{-- BACKGROUND EFFECT --}}
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[900px] h-[900px] bg-lime-400/5 blur-[160px] rounded-full"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-cyan-400/5 blur-[120px] rounded-full"></div>
    </div>

    {{-- TITLE --}}
    <div class="relative text-center mb-16 z-20">
        <h2 class="text-4xl md:text-6xl font-black italic uppercase tracking-tight text-white leading-none">
            Product <span class="text-lime-400">Vault</span>
        </h2>

        <p class="text-slate-500 max-w-xl mx-auto mt-5 text-sm leading-relaxed">
            Temukan suplemen, whey protein, creatine, dan gear fitness terbaik dengan desain premium modern.
        </p>
    </div>

    {{-- CATEGORY FILTER PREMIUM --}}
    <div class="relative flex flex-wrap justify-center gap-3 mb-20 z-20">

        {{-- BACKGROUND GLOW --}}
        <div class="absolute inset-0 blur-3xl opacity-20 bg-lime-400/10 rounded-full"></div>

        <div class="relative flex flex-wrap justify-center gap-3 bg-[#0b0f17]/70 border border-white/10 backdrop-blur-2xl p-3 rounded-[2rem] shadow-[0_20px_60px_rgba(0,0,0,0.45)]">

            {{-- BUTTON SEMUA --}}
            <button
                @click="category='Semua'"
                :class="category === 'Semua' ? 'bg-lime-400 text-black shadow-[0_0_30px_rgba(163,230,53,0.45)] scale-105' : 'bg-transparent text-slate-400 hover:text-white hover:bg-white/5'"
                class="group relative overflow-hidden px-6 py-3 rounded-2xl text-[11px] uppercase tracking-[0.25em] font-black transition-all duration-300">
                <span class="relative z-10 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-current"></span>
                    Semua
                </span>
            </button>

            {{-- CATEGORY DYNAMIC --}}
            @foreach($kategori as $kat)
            <button
                @click="category='{{ $kat->nama_kategori }}'"
                :class="category === '{{ $kat->nama_kategori }}' ? 'bg-lime-400 text-black shadow-[0_0_30px_rgba(163,230,53,0.45)] scale-105' : 'bg-transparent text-slate-400 hover:text-white hover:bg-white/5'"
                class="group relative overflow-hidden px-6 py-3 rounded-2xl text-[11px] uppercase tracking-[0.25em] font-black transition-all duration-300">
                
                {{-- HOVER EFFECT --}}
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-r from-white/5 to-transparent transition duration-300"></div>

                <span class="relative z-10 flex items-center gap-2">
                    {{-- DOT --}}
                    <span class="w-2 h-2 rounded-full"
                          :class="category === '{{ $kat->nama_kategori }}' ? 'bg-black' : 'bg-slate-500 group-hover:bg-white'">
                    </span>
                    {{ $kat->nama_kategori }}
                </span>
            </button>
            @endforeach

        </div>
    </div>

    {{-- SLIDER (Tinggi kontainer diatur ke h-[750px] agar aman menampung tinggi kartu baru saat berotasi 3D) --}}
    <div class="relative max-w-7xl mx-auto h-[750px] flex items-center justify-center perspective-[2500px]">

        {{-- LEFT BUTTON --}}
        <button
            @click="prev()"
            class="absolute left-0 md:left-10 z-50 w-14 h-14 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xl flex items-center justify-center text-white hover:bg-lime-400 hover:text-black transition-all duration-300 shadow-2xl">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        {{-- CARDS --}}
        <div class="relative w-full h-full flex items-center justify-center">

            <template x-for="(guide,index) in filteredGuides" :key="guide.id">

                <div
                    x-data="{
                        get position() {
                            let current = filteredGuides.findIndex(g => g.id === activeGuide)
                            let mine = filteredGuides.findIndex(g => g.id === guide.id)
                            let diff = mine - current

                            if(diff < -1) diff += filteredGuides.length
                            if(diff > 1) diff -= filteredGuides.length

                            return diff
                        }
                    }"
                    x-show="position >= -2 && position <= 2"
                    :class="{
                        'z-50 scale-100 opacity-100 translate-x-0 rotate-y-0': position === 0,
                        'z-40 scale-90 opacity-50 -translate-x-[280px] rotate-y-[25deg] blur-[1px]': position === -1,
                        'z-40 scale-90 opacity-50 translate-x-[280px] -rotate-y-[25deg] blur-[1px]': position === 1,
                        'z-30 scale-75 opacity-10 -translate-x-[520px] rotate-y-[35deg]': position === -2,
                        'z-30 scale-75 opacity-10 translate-x-[520px] -rotate-y-[35deg]': position === 2
                    }"
                    class="absolute transition-all duration-700 ease-[cubic-bezier(.25,.8,.25,1)]">

                    {{-- CARD STRUKTUR FLEX-COL BARU --}}
                    <div class="group relative w-[340px] md:w-[420px] flex flex-col rounded-[3rem] overflow-hidden bg-[#090b12]/80 border border-white/10 backdrop-blur-2xl shadow-[0_30px_80px_rgba(0,0,0,0.7)]">

                        {{-- CONTAINER FOTO PRODUK (Tinggi dibatasi rata h-[300px]) --}}
                        <div class="relative h-[260px] md:h-[300px] overflow-hidden bg-slate-950">

                            {{-- OVERLAY GRADASI TIPIS --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent z-10"></div>

                            <img
                                :src="guide.img"
                                :alt="guide.name"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-1000"
                                :class="guide.stok === 0 ? 'grayscale brightness-50' : ''">

                            {{-- BADGE KATEGORI --}}
                            <div class="absolute top-6 left-6 z-20">
                                <span class="px-4 py-2 rounded-full bg-lime-400 text-black text-[10px] font-black uppercase tracking-[0.25em] shadow-lg"
                                      x-text="guide.cat">
                                </span>
                            </div>

                            {{-- BADGE STOK --}}
                            <div class="absolute top-6 right-6 z-20">
                                <template x-if="guide.stok > 0">
                                    <span class="px-4 py-2 rounded-full bg-emerald-500 text-white text-[10px] font-black uppercase tracking-[0.2em]">
                                        Ready
                                    </span>
                                </template>

                                <template x-if="guide.stok === 0">
                                    <span class="px-4 py-2 rounded-full bg-red-500 text-white text-[10px] font-black uppercase tracking-[0.2em]">
                                        Sold Out
                                    </span>
                                </template>
                            </div>

                        </div> {{-- Penutup elemen Box Foto --}}

                        {{-- CONTAINER KONTEN (Sekarang berdiri sendiri di bawah foto) --}}
                        <div class="p-8 bg-[#06080e] flex flex-col justify-between flex-1">

                            <div>
                                <h3 class="text-2xl font-black uppercase text-white leading-tight mb-2 truncate"
                                    :class="guide.stok === 0 ? 'line-through text-slate-600' : ''"
                                    x-text="guide.name">
                                </h3>

                                {{-- Menggunakan line-clamp-2 agar tinggi deskripsi produk tetap seragam --}}
                                <p class="text-slate-400 text-sm leading-relaxed mb-6 h-10 line-clamp-2"
                                   x-text="guide.desc">
                                </p>
                            </div>

                            {{-- FOOTER INFO HARGA & TOMBOL DETAIL --}}
                            <div class="flex items-center justify-between border-t border-white/5 pt-4">
                                <div>
                                    <div class="text-[10px] uppercase tracking-[0.25em] text-slate-500 font-black mb-1">
                                        Price
                                    </div>
                                    <div class="text-2xl font-black text-lime-400"
                                         x-text="guide.price">
                                    </div>
                                </div>

                                <a :href="'/produk/' + guide.id"
                                   class="w-14 h-14 rounded-2xl bg-lime-400 text-black flex items-center justify-center hover:scale-110 transition-all duration-300 shadow-[0_0_25px_rgba(163,230,53,0.5)]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </a>
                            </div>

                        </div> {{-- Penutup elemen Box Konten --}}

                    </div>

                </div>

            </template>

        </div>

        {{-- RIGHT BUTTON --}}
        <button
            @click="next()"
            class="absolute right-0 md:right-10 z-50 w-14 h-14 rounded-2xl bg-lime-400 text-black flex items-center justify-center hover:bg-white transition-all duration-300 shadow-[0_0_35px_rgba(163,230,53,0.4)]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </button>

    </div>

</section>
        


    {{-- SEARCH BAR & SORT SELECTION --}}
    <div class="flex flex-col md:flex-row gap-4 items-center justify-between mb-12 bg-slate-900/20 border border-slate-900 p-4 rounded-2xl">
        <div class="w-full md:max-w-md relative">
            <input type="text" x-model="searchQuery" placeholder="Search product..." class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 pl-11 text-xs font-semibold text-white outline-none focus:border-lime-400 transition shadow-inner">
            <svg class="w-4 h-4 text-slate-500 absolute left-4 top-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        <div class="flex items-center gap-2 w-full md:w-auto">
            <span class="text-[10px] text-slate-500 font-black uppercase tracking-wider whitespace-nowrap">Sort Order:</span>
            <select x-model="sortBy" class="w-full md:w-48 bg-slate-900 border border-slate-800 text-slate-400 font-bold text-xs rounded-xl p-3 outline-none focus:border-lime-400 transition cursor-pointer">
                <option value="default">Default Filter</option>
                <option value="price-low">Price: Low to High</option>
                <option value="price-high">Price: High to Low</option>
            </select>
        </div>
    </div>

  {{-- FLASH SALE SECTION --}}
<section class="mb-20">
    <div class="bg-gradient-to-r from-red-950/40 via-black to-orange-950/40 border border-red-500/20 rounded-[2.5rem] p-6 md:p-8 relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,0,0,0.08),transparent_40%)]"></div>

        <div class="relative z-10 flex flex-col sm:flex-row justify-between items-center gap-6 mb-8">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></div>
                    <span class="text-red-400 uppercase tracking-[0.3em] text-[10px] font-black">Limited Drop</span>
                </div>
                <h2 class="text-3xl md:text-4xl font-black italic uppercase text-white">Flash <span class="text-red-500">Sale</span></h2>
            </div>
        </div>

        {{-- PERBAIKAN LOGIKA DI SINI --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 relative z-10">
            @foreach($safeProduk as $item)
                {{-- Kita gunakan atribut 'flashsale_aktif' dari model --}}
                @if($item->flashsale_aktif && $item->stok > 0)
                    <div class="group bg-[#050816] border border-slate-800 rounded-[1.5rem] overflow-hidden hover:border-red-500/40 transition duration-500 flex flex-col justify-between"
                         x-data="{ btnText: 'ADD TO CART', isAdding: false }">
                        
                        <div class="relative overflow-hidden aspect-square">
                            <img src="{{ asset('storage/' . $item->poto) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $item->nama }}">
                            <div class="absolute top-3 left-3 bg-red-500 text-white px-2 py-0.5 rounded-lg font-black text-[10px] shadow-lg">-{{ $item->diskon }}%</div>
                            
                            {{-- ... (Tombol Add to Cart Anda tetap sama) ... --}}
                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center p-4 z-30">
                                <button @click="/* ... logic Anda ... */" 
                                        :disabled="isAdding"
                                        class="w-full py-2.5 rounded-xl font-black italic tracking-wider uppercase transition duration-300 transform translate-y-4 group-hover:translate-y-0 shadow-lg text-xs bg-red-500 text-white hover:bg-white hover:text-black">
                                    <span x-text="btnText"></span>
                                </button>
                            </div>
                        </div>

                        <div class="p-4 flex-grow flex flex-col justify-between">
                            <div>
                                <p class="text-[10px] uppercase text-slate-500 font-black mb-1">{{ $item->kategori->nama_kategori ?? 'Product' }}</p>
                                <h3 class="text-base font-black uppercase text-white mb-2 line-clamp-1">{{ $item->nama }}</h3>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-slate-800/40 mt-2">
                                <div>
                                    <div class="text-slate-500 line-through text-xs">Rp {{ number_format($item->harga,0,',','.') }}</div>
                                    {{-- Gunakan harga_final yang sudah di-handle di Model --}}
                                    <div class="text-red-400 text-xl font-black">Rp {{ number_format($item->harga_final,0,',','.') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
    {{-- MAIN PRODUCT GRID SECTION --}}
    <section id="products-grid" class="mb-28">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($safeProduk->sortBy(function($p) { return $p->stok == 0 ? 1 : 0; }) as $index => $item)
            @php
                $isDiskon = $item->diskon > 0;
                $finalPrice = $isDiskon ? ($item->harga - ($item->harga * $item->diskon / 100)) : $item->harga;
            @endphp
            
            <div x-data="{ 
                    price: {{ $finalPrice }}, 
                    stok: {{ $item->stok ?? 0 }},
                    btnText: 'ADD TO CART',
                    isAdding: false
                 }"
                 x-show="(category === 'Semua' || category === '{{ $item->kategori->nama_kategori ?? '' }}') && '{{ strtolower($item->nama) }}'.includes(searchQuery.toLowerCase())"
                 :style="sortBy === 'price-low' ? 'order: ' + price : (sortBy === 'price-high' ? 'order: ' + (99999999 - price) : 'order: ' + (stok === 0 ? 999999 : {{ $index }}))"
                 class="group bg-slate-900 border border-slate-800 rounded-[2rem] overflow-hidden hover:border-lime-400/40 transition duration-500 flex flex-col justify-between relative">
                
                <div class="relative overflow-hidden aspect-[4/5] bg-slate-950">
                    <img src="{{ asset('storage/' . $item->poto) }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-700 opacity-90 group-hover:opacity-100"
                         :class="stok === 0 ? 'grayscale opacity-25 contrast-75' : ''"
                         alt="{{ $item->nama }}">

                    <div class="absolute top-4 left-4 flex flex-col gap-1.5 z-20">
                        <span class="bg-black/70 text-lime-400 text-[10px] font-black uppercase px-3 py-1 rounded-xl">
                            {{ $item->kategori->nama_kategori ?? 'Product' }}
                        </span>
                        
                        <template x-if="stok === 0">
                            <span class="bg-red-600 text-white text-[9px] font-black px-3 py-1.5 rounded-lg uppercase tracking-wider shadow-md">
                                Out Of Stock
                            </span>
                        </template>
                        <template x-if="stok > 0 && stok <= 5">
                            <span class="bg-amber-500 text-black text-[9px] font-black px-3 py-1.5 rounded-lg uppercase tracking-wider">
                                Sisa <span x-text="stok"></span> Pcs!
                            </span>
                        </template>
                    </div>

                    <template x-if="stok > 0">
                        <div class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col gap-3 items-center justify-center p-6 z-10">
                            <button @click="
                                if(!isAdding) {
                                    isAdding = true;
                                    btnText = 'ADDING...';
                                    fetch('{{ route('cart.store', $item->id) }}', {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Content-Type': 'application/json'
                                        },
                                        body: JSON.stringify({ jumlah: 1 })
                                    }).then(() => {
                                        btnText = 'ADDED! ✓';
                                        setTimeout(() => { btnText = 'ADD TO CART'; isAdding = false; }, 2000);
                                    }).catch(() => {
                                        btnText = 'ERROR!';
                                        setTimeout(() => { btnText = 'ADD TO CART'; isAdding = false; }, 2000);
                                    });
                                }
                            " 
                            :disabled="isAdding"
                            :class="btnText === 'ADDED! ✓' ? 'bg-green-500 text-white' : 'bg-lime-400 text-black hover:bg-white'"
                            class="w-full py-3.5 rounded-xl font-black italic tracking-wider uppercase transition duration-300 transform translate-y-4 group-hover:translate-y-0 shadow-lg text-xs">
                                <span x-text="btnText"></span>
                            </button>

                            <a href="{{ route('customer.produk.show', $item->id) }}"
                               class="w-full py-3 bg-slate-800 text-slate-200 hover:bg-slate-700 text-center rounded-xl font-bold uppercase text-[11px] tracking-wide transition transform translate-y-4 group-hover:translate-y-0 duration-300 delay-75">
                                View Info
                            </a>
                        </div>
                    </template>
                </div>

                <div class="p-5 flex-grow flex flex-col justify-between">
                    <h3 class="text-xl font-black uppercase mb-4 line-clamp-2 leading-tight"
                        :class="stok === 0 ? 'text-slate-600 line-through' : 'text-white'">
                        {{ $item->nama }}
                    </h3>

                    <div class="flex items-center justify-between pt-2 border-t border-slate-800/40">
                        <div>
                            @if($isDiskon)
                                <div class="text-slate-500 line-through text-sm">Rp {{ number_format($item->harga,0,',','.') }}</div>
                                <div class="text-lime-400 text-2xl font-black">Rp {{ number_format($finalPrice,0,',','.') }}</div>
                            @else
                                <div class="text-2xl font-black" :class="stok === 0 ? 'text-slate-600' : 'text-white'">
                                    Rp {{ number_format($item->harga,0,',','.') }}
                                </div>
                            @endif

                            <div class="text-xs uppercase tracking-widest text-slate-500 mt-1">
                                Stock {{ $item->stok }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    {{-- TESTIMONIAL SECTION --}}
<section id="testimonials" class="mb-28">

    @php
        $testimonis = DB::table('testimonis')
                        ->where('status', 'approved')
                        ->latest()
                        ->take(6)
                        ->get();
    @endphp

    <div class="text-center mb-14">
        <div class="inline-flex items-center gap-3 px-5 py-2 rounded-full border border-lime-400/20 bg-lime-400/5 backdrop-blur-xl mb-6">
            <span class="w-2 h-2 rounded-full bg-lime-400 animate-pulse"></span>

            <span class="text-lime-400 text-[10px] font-black uppercase tracking-[0.4em]">
                Testimonials
            </span>
        </div>

        <h2 class="text-4xl md:text-6xl font-black italic uppercase tracking-tight text-white leading-none">
            Athlete <span class="text-lime-400">Reviews</span>
        </h2>

        <p class="text-slate-500 max-w-2xl mx-auto mt-5 text-sm leading-relaxed">
            Testimoni asli dari customer SPORTSTORE yang sudah mencoba produk premium kami.
        </p>
    </div>

    {{-- TESTIMONI GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-20">

        @forelse($testimonis as $testi)

        <div class="bg-slate-900 border border-slate-800 rounded-[2rem] p-7 hover:border-lime-400/30 transition duration-500 relative overflow-hidden">

            {{-- GLOW --}}
            <div class="absolute top-0 right-0 w-32 h-32 bg-lime-400/10 blur-3xl rounded-full"></div>

            {{-- PROFILE --}}
            <div class="flex items-center gap-4 mb-6 relative z-10">

                <div class="w-14 h-14 rounded-2xl bg-lime-400 text-black flex items-center justify-center font-black text-lg shadow-lg">
                    {{ strtoupper(substr($testi->nama,0,1)) }}
                </div>

                <div>
                    <h3 class="text-white font-black uppercase text-sm">
                        {{ $testi->nama }}
                    </h3>

                    <p class="text-slate-500 text-[11px] uppercase tracking-wider">
                        {{ $testi->subject }}
                    </p>
                </div>

            </div>

            {{-- RATING --}}
            <div class="flex items-center gap-1 mb-5 relative z-10">

                @for($i = 1; $i <= 5; $i++)

                    <svg class="w-4 h-4 {{ $i <= $testi->rating ? 'text-yellow-400' : 'text-slate-700' }}"
                         fill="currentColor"
                         viewBox="0 0 20 20">
                        <path d="M9.049 2.927C9.348 2.006 10.652 2.006 10.951 2.927L12.469 7.59H17.37C18.339 7.59 18.742 8.83 17.958 9.4L13.993 12.28L15.511 16.944C15.81 17.865 14.755 18.632 13.971 18.062L10 15.182L6.029 18.062C5.245 18.632 4.19 17.865 4.489 16.944L6.007 12.28L2.042 9.4C1.258 8.83 1.661 7.59 2.63 7.59H7.531L9.049 2.927Z"/>
                    </svg>

                @endfor

            </div>

            {{-- PESAN --}}
            <p class="text-slate-300 text-sm leading-relaxed relative z-10">
                "{{ $testi->pesan }}"
            </p>

        </div>

        @empty

        <div class="col-span-full text-center py-20 border border-dashed border-slate-800 rounded-[2rem] bg-slate-900/30">
            <h3 class="text-white font-black text-2xl mb-3 uppercase">
                Belum Ada Testimoni
            </h3>

            <p class="text-slate-500 text-sm">
                Jadilah customer pertama yang memberikan review.
            </p>
        </div>

        @endforelse

    </div>

  {{-- FORM TESTIMONI --}}
<section class="py-12">
    <div class="max-w-3xl mx-auto bg-slate-900 border border-slate-800 rounded-[2.5rem] p-8 md:p-12">

        <div class="text-center mb-10">
            <h3 class="text-3xl md:text-4xl font-black italic uppercase text-white">
                Give Your <span class="text-lime-400">Review</span>
            </h3>
            <p class="text-slate-500 text-sm mt-4">
                Bagikan pengalaman kamu setelah memakai produk SPORTSTORE.
            </p>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-lime-400/10 border border-lime-400/30 text-lime-400 px-5 py-4 rounded-2xl text-sm font-bold">
                {{ session('success') }}
            </div>
        @endif

        {{-- FORM DIBERSIHKAN: Hanya satu tag form, mengarah ke route contact.store --}}
        <form action="{{ route('contact.store') }}" method="POST">
            @csrf
            
            <input type="hidden" name="proses_testimoni" value="1">

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="text-xs uppercase tracking-widest text-slate-500 font-black mb-3 block">Nama</label>
                    <input type="text" name="nama" required class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-5 py-4 text-white outline-none focus:border-lime-400 transition">
                </div>

                <div>
                    <label class="text-xs uppercase tracking-widest text-slate-500 font-black mb-3 block">Email</label>
                    <input type="email" name="email" required class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-5 py-4 text-white outline-none focus:border-lime-400 transition">
                </div>
            </div>

            <div class="mt-6">
                <label class="text-xs uppercase tracking-widest text-slate-500 font-black mb-3 block">Subject</label>
                <input type="text" name="subject" required class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-5 py-4 text-white outline-none focus:border-lime-400 transition">
            </div>

            <div class="mt-6">
                <label class="text-xs uppercase tracking-widest text-slate-500 font-black mb-3 block">Rating</label>
                <select name="rating" class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-5 py-4 text-white outline-none focus:border-lime-400 transition">
                    <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                    <option value="4">⭐⭐⭐⭐ (4)</option>
                    <option value="3">⭐⭐⭐ (3)</option>
                    <option value="2">⭐⭐ (2)</option>
                    <option value="1">⭐ (1)</option>
                </select>
            </div>

            <div class="mt-6">
                <label class="text-xs uppercase tracking-widest text-slate-500 font-black mb-3 block">Pesan</label>
                <textarea name="pesan" rows="5" required class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-5 py-4 text-white outline-none focus:border-lime-400 transition resize-none"></textarea>
            </div>

            <button type="submit" class="w-full mt-8 bg-lime-400 hover:bg-white text-black py-4 rounded-2xl font-black uppercase tracking-[0.25em] transition duration-300 shadow-[0_0_30px_rgba(163,230,53,0.35)]">
                Submit Review
            </button>
        </form>

    </div>
</section>