@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-black text-white overflow-hidden relative">

    {{-- Background Glow --}}
    <div class="absolute top-0 left-0 w-96 h-96 bg-lime-400/10 blur-[120px] rounded-full"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-lime-500/10 blur-[120px] rounded-full"></div>

    <div class="relative z-10 py-12 px-4">
        <div class="max-w-6xl mx-auto">

            {{-- Flash Message --}}
            @if (session('status') || session('success'))
                <div class="mb-8">
                    <div class="bg-lime-400/10 border border-lime-400/20 text-lime-300 px-6 py-4 rounded-3xl flex items-center gap-3 shadow-lg backdrop-blur-xl">
                        <div class="w-10 h-10 rounded-2xl bg-lime-400 flex items-center justify-center text-black">
                            ✓
                        </div>
                        <div>
                            <p class="font-black uppercase tracking-widest text-xs italic">
                                Success Notification
                            </p>
                            <p class="text-sm font-semibold">
                                {{ session('status') ?? session('success') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- PROFILE HERO --}}
            <div class="relative mb-10">

                {{-- Card --}}
                <div class="bg-slate-900/70 backdrop-blur-2xl border border-slate-800 rounded-[3rem] overflow-hidden shadow-[0_0_80px_rgba(132,204,22,0.08)]">

                    {{-- Cover --}}
                    <div class="relative h-56 overflow-hidden">

                        <div class="absolute inset-0 bg-gradient-to-r from-lime-400 via-lime-500 to-lime-600"></div>

                        <div class="absolute inset-0 opacity-20">
                            <div class="absolute top-10 left-10 w-32 h-32 border border-white rounded-full"></div>
                            <div class="absolute bottom-0 right-10 w-52 h-52 border border-white rounded-full"></div>
                        </div>

                        <div class="absolute bottom-6 left-8">
                            <p class="text-black/60 text-xs font-black uppercase tracking-[0.3em] italic">
                                Profile Dashboard
                            </p>

                            <h1 class="text-4xl md:text-5xl font-black text-black uppercase italic tracking-tighter leading-none mt-2">
                                {{ Auth::user()->nama }}
                            </h1>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="px-8 pb-8">

                        <div class="flex flex-col lg:flex-row lg:items-end gap-8 -mt-20">

                            {{-- Profile Photo --}}
                            <div class="relative">

                                <div class="p-2 rounded-[2.5rem] bg-slate-950 border border-slate-800 shadow-2xl">
                                    <div class="w-40 h-40 rounded-[2rem] overflow-hidden border border-slate-700 bg-slate-900 flex items-center justify-center">

                                        @if(Auth::user()->foto)
                                            <img 
                                                src="{{ asset('storage/profile_photos/' . Auth::user()->foto) }}"
                                                alt="{{ Auth::user()->nama }}"
                                                class="w-full h-full object-cover"
                                            >
                                        @else
                                            <div class="flex flex-col items-center justify-center">
                                                <span class="text-5xl font-black text-lime-400 italic tracking-tighter">
                                                    {{ strtoupper(substr(Auth::user()->nama, 0, 2)) }}
                                                </span>

                                                <div class="w-10 h-1 bg-lime-400/30 rounded-full mt-2"></div>
                                            </div>
                                        @endif

                                    </div>
                                </div>

                                {{-- Online Badge --}}
                                <div class="absolute bottom-4 right-4 w-6 h-6 bg-lime-400 border-4 border-slate-950 rounded-full animate-pulse"></div>
                            </div>

                            {{-- Info --}}
                            <div class="flex-1">

                                <div class="flex flex-wrap items-center gap-3 mb-4">

                                    <span class="px-4 py-2 rounded-2xl bg-lime-400 text-black text-[10px] font-black uppercase tracking-[0.2em] shadow-lg italic">
                                        {{ Auth::user()->role }}
                                    </span>

                                    <span class="px-4 py-2 rounded-2xl bg-slate-800 border border-slate-700 text-slate-300 text-[10px] font-black uppercase tracking-[0.2em] italic">
                                        Active Account
                                    </span>

                                </div>

                                <div class="grid md:grid-cols-2 gap-4">

                                    {{-- Email --}}
                                    <div class="bg-slate-900/80 border border-slate-800 rounded-3xl p-5 hover:border-lime-400/40 transition duration-300">
                                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 font-black mb-2">
                                            Email Address
                                        </p>

                                        <p class="text-sm text-white font-bold break-all">
                                            {{ Auth::user()->email }}
                                        </p>
                                    </div>

                                    {{-- Phone --}}
                                    <div class="bg-slate-900/80 border border-slate-800 rounded-3xl p-5 hover:border-lime-400/40 transition duration-300">
                                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 font-black mb-2">
                                            Phone Number
                                        </p>

                                        <p class="text-sm text-white font-bold">
                                            {{ Auth::user()->hp ?? 'No Signal' }}
                                        </p>
                                    </div>

                                </div>
                            </div>

                            {{-- Buttons --}}
                            <div class="flex flex-col gap-3 w-full lg:w-auto">

                                @if(Auth::user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}"
                                       class="px-8 py-4 rounded-3xl bg-lime-400 text-black text-xs font-black uppercase tracking-[0.2em] italic hover:scale-105 transition duration-300 text-center shadow-[0_0_30px_rgba(132,204,22,0.3)]">
                                        Admin Panel
                                    </a>
                                @endif

                             

                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- GRID CONTENT --}}
            <div class="grid lg:grid-cols-3 gap-8">

                {{-- LEFT CONTENT --}}
                <div class="lg:col-span-2 space-y-8">

                    {{-- Address --}}
                    <div class="bg-slate-900/60 backdrop-blur-2xl border border-slate-800 rounded-[2.5rem] p-8 hover:border-lime-400/30 transition duration-500">

                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.3em] text-lime-400/60 font-black italic">
                                    Delivery Coordinates
                                </p>

                                <h2 class="text-2xl font-black italic tracking-tight mt-2">
                                    Shipping Address
                                </h2>
                            </div>

                            <div class="w-14 h-14 rounded-2xl bg-lime-400/10 border border-lime-400/20 flex items-center justify-center text-lime-400 text-2xl">
                                📍
                            </div>
                        </div>

                        <div class="bg-slate-950/60 border border-slate-800 rounded-3xl p-6">
                            <p class="text-sm leading-relaxed text-slate-300 font-semibold italic">
                                {{ Auth::user()->alamat ?? 'Alamat pengiriman belum diatur. Silakan update di menu Edit Profil.' }}
                            </p>
                        </div>

                    </div>

                    {{-- Stats --}}
                    <div class="grid md:grid-cols-3 gap-5">

                        {{-- Member Since --}}
                        <div class="bg-slate-900/60 border border-slate-800 rounded-[2rem] p-6 hover:-translate-y-1 transition duration-300">
                            <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 font-black mb-3">
                                Member Since
                            </p>

                            <h3 class="text-2xl font-black italic text-white">
                                {{ Auth::user()->created_at->format('M Y') }}
                            </h3>
                        </div>

                        {{-- Status --}}
                        <div class="bg-slate-900/60 border border-slate-800 rounded-[2rem] p-6 hover:-translate-y-1 transition duration-300">
                            <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 font-black mb-3">
                                Status
                            </p>

                            <h3 class="text-2xl font-black italic text-lime-400">
                                Active
                            </h3>
                        </div>

                        {{-- Role --}}
                        <div class="bg-slate-900/60 border border-slate-800 rounded-[2rem] p-6 hover:-translate-y-1 transition duration-300">
                            <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 font-black mb-3">
                                User Role
                            </p>

                            <h3 class="text-2xl font-black italic text-white uppercase">
                                {{ Auth::user()->role }}
                            </h3>
                        </div>

                    </div>

                </div>

                {{-- RIGHT SIDE --}}
                <div class="space-y-6">

                    {{-- Quick Actions --}}
                    <div class="bg-slate-900/60 border border-slate-800 rounded-[2.5rem] p-7 backdrop-blur-xl">

                        <p class="text-[10px] uppercase tracking-[0.3em] text-lime-400/60 font-black italic mb-6">
                            Quick Actions
                        </p>

                        <div class="space-y-4">

                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center justify-between bg-slate-950 border border-slate-800 rounded-2xl px-5 py-4 hover:border-lime-400/30 hover:bg-slate-900 transition duration-300">

                                <div>
                                    <p class="font-black italic text-sm">
                                        Edit Profile
                                    </p>

                                    <span class="text-xs text-slate-500">
                                        Update your information
                                    </span>
                                </div>

                                <span class="text-lime-400 text-xl">→</span>
                            </a>

                            <a href="/"
                               class="flex items-center justify-between bg-slate-950 border border-slate-800 rounded-2xl px-5 py-4 hover:border-lime-400/30 hover:bg-slate-900 transition duration-300">

                                <div>
                                    <p class="font-black italic text-sm">
                                        Back To Shop
                                    </p>

                                    <span class="text-xs text-slate-500">
                                        Explore products
                                    </span>
                                </div>

                                <span class="text-lime-400 text-xl">→</span>
                            </a>

                        </div>
                    </div>

                 
@endsection