<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SPORTSTORE — BREAK YOUR LIMITS</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            background:#030712;
        }

        .btn-sport{
            position:relative;
            overflow:hidden;
            transition:.3s;
        }

        .btn-sport::after{
            content:'';
            position:absolute;
            left:0;
            bottom:0;
            width:100%;
            height:2px;
            background:#A3E635;
            transform:translateX(-100%);
            transition:.3s;
        }

        .btn-sport:hover::after{
            transform:translateX(0);
        }

        .active-link{
            color:#A3E635 !important;
        }

        .active-link::after{
            transform:translateX(0) !important;
        }

        html{
            scroll-behavior:smooth;
        }
    </style>
</head>

<body class="bg-slate-950 text-slate-200 antialiased overflow-x-hidden">

    {{-- NAVBAR --}}
    <header class="fixed top-0 left-0 w-full z-[9999] pointer-events-none">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">

            {{-- NAVBAR CAPSULE --}}
            <nav class="pointer-events-auto
                        rounded-[2rem]
                        border border-slate-800/80
                        bg-slate-900/60
                        backdrop-blur-2xl
                        shadow-[0_20px_50px_rgba(0,0,0,0.45)]">

                <div class="flex items-center justify-between h-24 px-8">

                    {{-- LOGO --}}
                    <a href="{{ route('home') }}" class="flex items-center gap-4 group">

                        <div class="bg-lime-400 p-3 rounded-2xl shadow-[0_0_30px_rgba(163,230,53,0.3)] group-hover:rotate-6 transition">

                            <svg class="h-6 w-6 text-black"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="3"
                                      d="M13 10V3L4 14h7v7l9-11h-7z"/>

                            </svg>

                        </div>

                        <div class="flex flex-col">

                            <span class="text-2xl font-black italic uppercase tracking-tight text-white">
                                SPORT<span class="text-lime-400">STORE</span>
                            </span>

                            <span class="text-[9px] uppercase tracking-[0.35em] text-slate-500 font-bold">
                                NO EXCUSES
                            </span>

                        </div>

                    </a>

                    {{-- MENU --}}
                    <div x-data="{ active: 'home' }"
                         class="hidden lg:flex items-center gap-8 text-[11px] font-black uppercase tracking-[0.2em]">

                        {{-- HOME --}}
                        <a href="{{ route('home') }}"
                           @click="active='home'"
                           :class="active === 'home' ? 'active-link text-lime-400' : 'text-slate-400 hover:text-white'"
                           class="btn-sport py-10 transition">
                             Home
                        </a>

                        {{-- PRODUCTS --}}
                        <a href="#products"
                           @click="active='products'"
                           :class="active === 'products' ? 'active-link text-lime-400' : 'text-slate-400 hover:text-white'"
                           class="btn-sport py-10 transition">
                             Products
                        </a>

                        {{-- TESTIMONIALS --}}
                        <a href="#testimonials"
                           @click="active='testimonials'"
                           :class="active === 'testimonials' ? 'active-link text-lime-400' : 'text-slate-400 hover:text-white'"
                           class="btn-sport py-10 transition">
                             Testimonials
                        </a>

                        {{-- CONTACT --}}
                        <a href="#contact"
                           @click="active='contact'"
                           :class="active === 'contact' ? 'active-link text-lime-400' : 'text-slate-400 hover:text-white'"
                           class="btn-sport py-10 transition">
                             Contact
                        </a>

                    </div>
                

                    {{-- RIGHT --}}
                    <div class="flex items-center gap-5">

                        {{-- CART --}}
                        <a href="{{ route('cart.index') }}"
                           class="relative p-3 bg-slate-950/80 border border-slate-800 rounded-2xl text-slate-400 hover:text-lime-400 transition">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2.5"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>

                            </svg>

                            <span class="absolute -top-1 -right-1 bg-lime-400 text-black text-[9px] font-black h-5 w-5 rounded-full flex items-center justify-center">
                                {{ session('cart') ? count(session('cart')) : 0 }}
                            </span>

                        </a>

                        @guest

                            <a href="{{ route('login') }}"
                               class="px-7 py-3 bg-white hover:bg-lime-400 text-black rounded-2xl text-xs font-black uppercase tracking-wider transition">
                                Login
                            </a>

                        @endguest

                        @auth

                            <div x-data="{ open: false }" class="relative flex items-center gap-3 cursor-pointer" @click="open = !open" @click.outside="open = false">

                                <div class="text-right hidden sm:block">

                                    <p class="text-xs font-black text-white uppercase italic">
                                        {{ Auth::user()->nama }}
                                    </p>

                                    <p class="text-[9px] text-lime-400 uppercase tracking-[0.25em] font-bold flex items-center justify-end gap-1">
                                        {{ Auth::user()->role }}
                                        <svg class="w-2.5 h-2.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                                    </p>

                                </div>

                                <div class="w-11 h-11 rounded-xl bg-lime-400 text-black font-black flex items-center justify-center overflow-hidden border border-transparent hover:border-lime-400 transition">

                                    @if(Auth::user()->foto)
                                        <img src="{{ asset('storage/profile_photos/' . Auth::user()->foto) }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        {{ strtoupper(substr(Auth::user()->nama,0,2)) }}
                                    @endif

                                </div>

                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     class="absolute right-0 top-14 w-48 bg-slate-900 border border-slate-800 rounded-2xl p-2 shadow-2xl z-[10000]"
                                     x-cloak>
                                    
                                    <a href="{{ route('customer.profile') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs font-bold text-slate-300 hover:bg-slate-950 hover:text-lime-400 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        My Profile
                                    </a>
                                       <a href="{{ route('customer.riwayat') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs font-bold text-slate-300 hover:bg-slate-950 hover:text-lime-400 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        Riwayat Transaksi
                                    </a>

                                    <div class="border-t border-slate-800/60 my-1"></div>

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-xs font-bold text-red-400 hover:bg-red-500/10 transition text-left">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                            Log Out
                                        </button>
                                    </form>

                                </div>

                            </div>

                        @endauth

                    </div>

                </div>

            </nav>

        </div>

    </header>

    {{-- MAIN CONTENT --}}
    <main class="relative z-10 pt-40">

        @yield('content')

    </main>

    {{-- FOOTER --}}
    <footer id="contact" class="bg-slate-950 border-t border-slate-900 py-16 mt-20">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid md:grid-cols-3 gap-12 mb-14">

                <div>

                    <h3 class="text-2xl font-black italic text-white mb-5 uppercase">
                        SPORT<span class="text-lime-400">STORE</span>
                    </h3>

                    <p class="text-slate-500 text-sm leading-relaxed">
                        The ultimate destination for champions and athletes.
                    </p>

                </div>

                <div>

                    <h4 class="text-[10px] uppercase tracking-[0.35em] text-slate-500 font-black mb-6">
                        Quick Links
                    </h4>

                    <ul class="space-y-4 text-sm text-slate-400">

                        <li>
                            <a href="#products"
                               class="hover:text-lime-400 transition">
                                 Products
                            </a>
                        </li>

                        <li>
                            <a href="#testimonials"
                               class="hover:text-lime-400 transition">
                                 Testimonials
                            </a>
                        </li>

                        <li>
                            <a href="#contact"
                               class="hover:text-lime-400 transition">
                                 Contact
                            </a>
                        </li>

                    </ul>

                </div>

                <div>

                    <h4 class="text-[10px] uppercase tracking-[0.35em] text-slate-500 font-black mb-6">
                        Newsletter
                    </h4>

                    <div class="flex">

                        <input type="text"
                               placeholder="Your Email"
                               class="w-full bg-slate-900 border border-slate-800 rounded-l-2xl px-4 py-3 text-sm outline-none focus:border-lime-400">

                        <button class="bg-lime-400 hover:bg-white text-black px-6 rounded-r-2xl text-xs font-black uppercase transition">
                            Join
                        </button>

                    </div>

                </div>

            </div>

            <div class="border-t border-slate-900 pt-8 text-center">

                <p class="text-[10px] uppercase tracking-[0.35em] text-slate-600 font-black">
                    © 2026 SPORTSTORE — NO EXCUSES
                </p>

            </div>

        </div>

    </footer>

</body>
</html>