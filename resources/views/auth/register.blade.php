@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-black py-12 px-4 flex items-center justify-center">
    <div class="max-w-xl w-full">
        {{-- Header Section --}}
        <div class="text-center mb-10">
            <div class="inline-block bg-lime-400 p-3 rounded-2xl skew-x-12 mb-4 shadow-[0_0_30px_rgba(163,230,53,0.3)]">
                <svg class="h-8 w-8 text-black -skew-x-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            
            @if(session('cart') && count(session('cart')) > 0)
                <h1 class="text-4xl font-black italic text-white uppercase tracking-tighter">Secure Your <span class="text-lime-400">Order</span></h1>
                <p class="text-[10px] font-bold text-cyan-400 uppercase tracking-[0.3em] mt-2">Register to complete your purchase</p>
            @else
                <h1 class="text-5xl font-black italic text-white uppercase tracking-tighter">Join The <span class="text-lime-400">Elite</span></h1>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.5em] mt-2">Become a certified performance athlete</p>
            @endif
        </div>

        <div class="bg-slate-900 rounded-[2.5rem] shadow-2xl border border-slate-800 overflow-hidden">
            <div class="h-2 bg-lime-400 w-full opacity-80"></div>

            <form method="POST" action="{{ route('register') }}" class="p-10 space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Nama --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Full Name</label>
                        <input type="text" name="nama" value="{{ old('nama') }}" required autofocus
                            class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-5 py-4 text-white font-bold focus:outline-none focus:border-lime-400 transition italic shadow-inner">
                        @error('nama') <p class="text-red-500 text-[10px] font-bold mt-2 italic uppercase">{{ $message }}</p> @enderror
                    </div>

                    {{-- Username --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Operative ID (Username)</label>
                        <input type="text" name="username" value="{{ old('username') }}" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-5 py-4 text-white font-bold focus:outline-none focus:border-lime-400 transition italic shadow-inner">
                        @error('username') <p class="text-red-500 text-[10px] font-bold mt-2 italic uppercase">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Email Connection</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-5 py-4 text-white font-bold focus:outline-none focus:border-lime-400 transition italic shadow-inner">
                    @error('email') <p class="text-red-500 text-[10px] font-bold mt-2 italic uppercase">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- No HP --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Comm-Link (Phone)</label>
                        <input type="text" name="hp" value="{{ old('hp') }}" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-5 py-4 text-white font-bold focus:outline-none focus:border-lime-400 transition italic shadow-inner">
                        @error('hp') <p class="text-red-500 text-[10px] font-bold mt-2 italic uppercase">{{ $message }}</p> @enderror
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Home Base (Address)</label>
                        <input type="text" name="alamat" value="{{ old('alamat') }}" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-5 py-4 text-white font-bold focus:outline-none focus:border-lime-400 transition italic shadow-inner">
                        @error('alamat') <p class="text-red-500 text-[10px] font-bold mt-2 italic uppercase">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-slate-800 pt-6">
                    {{-- Password --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Security Key</label>
                        <input type="password" name="password" required autocomplete="new-password"
                            class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-5 py-4 text-white font-bold focus:outline-none focus:border-lime-400 transition italic shadow-inner">
                        @error('password') <p class="text-red-500 text-[10px] font-bold mt-2 italic uppercase">{{ $message }}</p> @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Verify Key</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-5 py-4 text-white font-bold focus:outline-none focus:border-lime-400 transition italic shadow-inner">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-lime-400 hover:bg-white text-black font-black py-5 rounded-2xl shadow-lg shadow-lime-400/20 transition duration-300 flex items-center justify-center gap-3 uppercase italic tracking-tighter">
                        <span>
                            @if(session('cart') && count(session('cart')) > 0)
                                Register & Checkout
                            @else
                                Initiate Registration
                            @endif
                        </span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                    
                    <div class="mt-6 text-center">
                        <a href="{{ route('login') }}" class="text-[10px] font-black text-slate-500 hover:text-white uppercase tracking-widest transition">
                            Already a member? <span class="text-lime-400">Login Here</span>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection