@extends('layouts.admin-sidebar')

@section('content')
<div class="min-h-screen bg-slate-950 py-12 md:py-20 selection:bg-lime-400 selection:text-black relative overflow-hidden flex items-center">
    
    <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-lime-400/[0.03] rounded-full blur-[150px] pointer-events-none animate-pulse"></div>
    <div class="absolute bottom-0 right-1/4 w-[400px] h-[400px] bg-blue-500/[0.02] rounded-full blur-[130px] pointer-events-none"></div>

    {{-- MAIN CONTENT CONTAINER --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full space-y-12">
        
        {{-- BANNER WELCOME --}}
        <div class="relative bg-gradient-to-br from-slate-900/60 to-slate-900/20 backdrop-blur-2xl border border-slate-900 rounded-[2.5rem] p-8 md:p-12 overflow-hidden shadow-[0_24px_60px_rgba(0,0,0,0.6)]">
            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-80 h-80 bg-lime-400/[0.04] rounded-full blur-[100px]"></div>
            
            <div class="relative z-10 flex flex-col lg:flex-row justify-between items-center gap-8">
                <div class="text-center lg:text-left space-y-3">
                    <div class="inline-flex items-center gap-2 py-1.5 px-3.5 rounded-full bg-lime-400/10 border border-lime-400/20">
                        <span class="w-2 h-2 rounded-full bg-lime-400 animate-ping"></span>
                        <span class="text-lime-400 text-[10px] font-black uppercase tracking-widest">HQ Terminal Authorized</span>
                    </div>
                    <h1 class="text-4xl md:text-6xl font-black text-white italic uppercase tracking-tighter leading-none">
                        Welcome Back, <span class="text-lime-400 drop-shadow-[0_0_15px_rgba(163,230,53,0.3)]">{{ Auth::user()->nama }}</span>! ⚡
                    </h1>
                    <p class="text-slate-400 text-xs md:text-sm font-semibold uppercase tracking-wider">
                        Central Command Panel is fully operational.
                    </p>
                </div>
                
                <div class="bg-slate-950/90 border border-slate-800/80 p-6 rounded-2xl min-w-[260px] backdrop-blur-md shadow-inner">
                    <div class="text-[9px] font-black uppercase tracking-[0.25em] text-slate-500 mb-1.5">System Core Status</div>
                    <div class="flex items-center text-md font-black text-white italic uppercase tracking-wide">
                        <div class="w-3 h-3 bg-lime-400 rounded-full mr-3 animate-pulse shadow-[0_0_12px_rgba(163,230,53,0.6)]"></div>
                        Online & Secured
                    </div>
                </div>
            </div>
        </div>

        {{-- DASHBOARD CARDS GRID (UPGRADED VISUALS) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            
            {{-- KATEGORI --}}
            <a href="{{ route('admin.kategori') }}" class="group relative bg-slate-900/20 p-8 rounded-[2rem] border border-slate-900/80 hover:border-lime-400/30 hover:bg-slate-900/40 shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden flex flex-col justify-between min-h-[250px]">
                <div class="absolute inset-0 bg-gradient-to-br from-lime-400/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                
                <div class="flex items-start justify-between relative z-10">
                    <div class="bg-slate-950 text-lime-400 p-4 rounded-2xl border border-slate-800/80 group-hover:border-lime-400/40 group-hover:bg-lime-400 group-hover:text-black group-hover:shadow-[0_0_25px_rgba(163,230,53,0.3)] transition-all duration-500">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    </div>
                    <div class="text-slate-800 group-hover:text-lime-400 transform group-hover:translate-x-1 transition-all duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>
                
                <div class="mt-8 relative z-10 space-y-2">
                    <div class="flex items-center gap-2">
                        <h3 class="text-xl font-black text-white uppercase italic tracking-wide group-hover:text-lime-400 transition-colors">Category Matrix</h3>
                        <span class="text-[9px] bg-slate-950 text-slate-500 px-2 py-0.5 rounded font-mono border border-slate-900 group-hover:border-lime-400/20 group-hover:text-lime-400 transition-all">DB-01</span>
                    </div>
                    <p class="text-slate-400 text-xs font-medium leading-relaxed">Classify, segment, and structures core deployment gear packs cleanly.</p>
                </div>
            </a>

            {{-- PRODUK --}}
            <a href="{{ route('admin.produk') }}" class="group relative bg-slate-900/20 p-8 rounded-[2rem] border border-slate-900/80 hover:border-lime-400/30 hover:bg-slate-900/40 shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden flex flex-col justify-between min-h-[250px]">
                <div class="absolute inset-0 bg-gradient-to-br from-lime-400/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                
                <div class="flex items-start justify-between relative z-10">
                    <div class="bg-slate-950 text-lime-400 p-4 rounded-2xl border border-slate-800/80 group-hover:border-lime-400/40 group-hover:bg-lime-400 group-hover:text-black group-hover:shadow-[0_0_25px_rgba(163,230,53,0.3)] transition-all duration-500">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <div class="text-slate-800 group-hover:text-lime-400 transform group-hover:translate-x-1 transition-all duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>
                
                <div class="mt-8 relative z-10 space-y-2">
                    <div class="flex items-center gap-2">
                        <h3 class="text-xl font-black text-white uppercase italic tracking-wide group-hover:text-lime-400 transition-colors">Arsenal Stocks</h3>
                        <span class="text-[9px] bg-slate-950 text-slate-500 px-2 py-0.5 rounded font-mono border border-slate-900 group-hover:border-lime-400/20 group-hover:text-lime-400 transition-all">DB-02</span>
                    </div>
                    <p class="text-slate-400 text-xs font-medium leading-relaxed">Manage specifications, tactical pricing tiers, and strict inventory quantities.</p>
                </div>
            </a>

            {{-- PELANGGAN --}}
            <a href="{{ route('admin.pelanggan') }}" class="group relative bg-slate-900/20 p-8 rounded-[2rem] border border-slate-900/80 hover:border-lime-400/30 hover:bg-slate-900/40 shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden flex flex-col justify-between min-h-[250px]">
                <div class="absolute inset-0 bg-gradient-to-br from-lime-400/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                
                <div class="flex items-start justify-between relative z-10">
                    <div class="bg-slate-950 text-lime-400 p-4 rounded-2xl border border-slate-800/80 group-hover:border-lime-400/40 group-hover:bg-lime-400 group-hover:text-black group-hover:shadow-[0_0_25px_rgba(163,230,53,0.3)] transition-all duration-500">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <div class="text-slate-800 group-hover:text-lime-400 transform group-hover:translate-x-1 transition-all duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>
                
                <div class="mt-8 relative z-10 space-y-2">
                    <div class="flex items-center gap-2">
                        <h3 class="text-xl font-black text-white uppercase italic tracking-wide group-hover:text-lime-400 transition-colors">Operative Registry</h3>
                        <span class="text-[9px] bg-slate-950 text-slate-500 px-2 py-0.5 rounded font-mono border border-slate-900 group-hover:border-lime-400/20 group-hover:text-lime-400 transition-all">DB-03</span>
                    </div>
                    <p class="text-slate-400 text-xs font-medium leading-relaxed">Review comprehensive tactical member profiles, activity logs, and clearances.</p>
                </div>
            </a>
        </div>

    </div>
</div>
@endsection