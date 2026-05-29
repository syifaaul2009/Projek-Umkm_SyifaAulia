<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SPORTSTORE ADMIN — CONTROL PANEL</title>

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

    {{-- NAVBAR ADMIN --}}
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

                    {{-- LOGO BRAND --}}
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 group">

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

                            <span class="text-[9px] uppercase tracking-[0.35em] text-lime-400 font-bold">
                                ADMIN PANEL
                            </span>

                        </div>

                    </a>

                    {{-- NAVBAR MENU ADMIN (Menggantikan menu utama) --}}
                    <div class="hidden lg:flex items-center gap-6 text-[11px] font-black uppercase tracking-[0.15em]">

                        <a href="{{ route('admin.dashboard') }}"
                           class="btn-sport py-10 {{ request()->routeIs('admin.dashboard') ? 'active-link' : 'text-slate-400 hover:text-white' }}">
                            Dashboard
                        </a>

                        <a href="{{ route('admin.kategori') }}"
                           class="btn-sport py-10 {{ request()->routeIs('kategori.*') ? 'active-link' : 'text-slate-400 hover:text-white' }}">
                            Kategori
                        </a>

                        <a href="{{ route('admin.produk') }}"
                           class="btn-sport py-10 {{ request()->routeIs('produk.*') ? 'active-link' : 'text-slate-400 hover:text-white' }}">
                            Produk
                        </a>

                        <a href="{{ route('admin.pelanggan') }}"
                           class="btn-sport py-10 {{ request()->routeIs('pelanggan.*') ? 'active-link' : 'text-slate-400 hover:text-white' }}">
                            Pelanggan
                        </a>

                        <a href="{{ route('admin.transaksi') }}"
                           class="btn-sport py-10 {{ request()->routeIs('transaksi.*') ? 'active-link' : 'text-slate-400 hover:text-white' }}">
                            Riwayat Transaksi
                        </a>

                    </div>

                    {{-- RIGHT CONTENT (Info Akun Admin & Logout) --}}
                    <div class="flex items-center gap-4">

                        @auth
                            <div class="text-right hidden sm:block">

                                <p class="text-xs font-black text-white uppercase italic">
                                    {{ Auth::user()->nama }}
                                </p>

                                <p class="text-[9px] text-lime-400 uppercase tracking-[0.25em] font-bold">
                                    {{ Auth::user()->role }}
                                </p>

                            </div>

                            {{-- FOTO ADMIN --}}
                            <div class="w-11 h-11 rounded-xl bg-lime-400 text-black font-black flex items-center justify-center overflow-hidden border border-slate-800">
                                @if(Auth::user()->foto)
                                    <img src="{{ asset('storage/profile_photos/' . Auth::user()->foto) }}"
                                         class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr(Auth::user()->nama, 0, 2)) }}
                                @endif
                            </div>

                            {{-- TOMBOL LOGOUT LANGSUNG --}}
                            <form method="POST" action="{{ route('logout') }}" class="ml-2">
                                @csrf
                                <button type="submit" 
                                        title="Log Out"
                                        class="p-3 bg-slate-950/80 border border-slate-800 rounded-2xl text-red-400 hover:bg-red-500/10 hover:text-red-500 transition flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                </button>
                            </form>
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

    {{-- FOOTER ADMIN --}}
    <footer class="bg-slate-950 border-t border-slate-900 py-8 mt-20">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

            <p class="text-[10px] uppercase tracking-[0.35em] text-slate-600 font-black">
                © 2026 SPORTSTORE GLOBAL MANAGEMENT — CONTROL PANEL
            </p>

        </div>

    </footer>

</body>
</html>