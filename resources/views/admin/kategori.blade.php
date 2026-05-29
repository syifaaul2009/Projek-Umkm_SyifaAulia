@extends('layouts.admin-sidebar')

@section('content')
<div class="min-h-screen bg-slate-950 py-12 md:py-16 selection:bg-lime-400 selection:text-black relative overflow-hidden">
    
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-lime-400/5 rounded-full blur-[150px] pointer-events-none"></div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-10">
        
        {{-- ALERTS / SUCCESS NOTIFICATION --}}
        @if(session('success'))
        <div class="p-4 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-2xl shadow-[0_0_20px_rgba(16,185,129,0.05)] flex items-center gap-3 backdrop-blur-xl">
            <span class="text-lg">✨</span>
            <span class="font-bold text-xs uppercase tracking-wider">{{ session('success') }}</span>
        </div>
        @endif

        {{-- PAGE HEADER (Cyberpunk Style) --}}
        <div class="flex items-center justify-between border-b border-slate-900 pb-6">
            <div>
                <h1 class="text-3xl font-black text-white italic uppercase tracking-tight">Category <span class="text-lime-400">Matrix</span></h1>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-[0.1em] mt-1">Classify and segment deployment gear packs.</p>
            </div>
            <div class="bg-lime-400/10 p-3.5 rounded-2xl border border-lime-400/20 text-lime-400 shadow-md">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                </svg>
            </div>
        </div>

        {{-- FORM TAMBAH KATEGORI (Upgraded Visuals) --}}
        <div class="bg-slate-900/40 backdrop-blur-xl border border-slate-900 rounded-[2rem] shadow-xl overflow-hidden">
            <div class="px-6 py-4 bg-slate-950/60 border-b border-slate-800">
                <h3 class="font-black text-white text-xs uppercase tracking-widest flex items-center gap-2">
                    <span class="text-lime-400">➕</span> Initialize New Category Registry
                </h3>
            </div>
            <div class="p-6 md:p-8">
                <form action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf
                    <div class="flex flex-col md:flex-row gap-5 items-end">
                        <div class="flex-1 w-full text-left space-y-2">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Category Name</label>
                            <input type="text" name="nama_kategori" 
                                   class="w-full bg-slate-950 border border-slate-800 rounded-2xl focus:ring-1 focus:ring-lime-400 focus:border-lime-400 p-4 text-white placeholder-slate-700 font-medium text-sm transition-all focus:shadow-[0_0_15px_rgba(163,230,53,0.05)]" 
                                   placeholder="" required>
                        </div>
                        <button type="submit" class="w-full md:w-auto bg-lime-400 hover:bg-lime-500 text-black px-10 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all transform active:scale-95 shadow-[0_0_30px_rgba(163,230,53,0.15)]">
                            Commit Entry
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- TABEL DATA KATEGORI (Upgraded Visuals) --}}
        <div class="bg-slate-900/40 backdrop-blur-xl border border-slate-900 rounded-[2rem] shadow-[0_25px_60px_rgba(0,0,0,0.6)] overflow-hidden">
            <div class="px-6 py-5 md:px-8 bg-slate-950/60 border-b border-slate-800 flex justify-between items-center">
                <h3 class="font-black text-white text-xs uppercase tracking-widest flex items-center gap-2">
                    <span class="text-lime-400">📖</span> Category Database Core
                </h3>
                <span class="text-[10px] font-black bg-lime-400/10 border border-lime-400/20 text-lime-400 px-4 py-1.5 rounded-xl uppercase tracking-widest">
                    {{ $kategori->count() }} Total Items
                </span>
            </div>
            
            <div class="overflow-x-auto no-scrollbar">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-800 bg-slate-950/40">
                            <th class="px-6 py-4 md:px-8 md:py-5">ID</th>
                            <th class="px-6 py-4 md:px-8 md:py-5">Category Matrix Label</th>
                            <th class="px-6 py-4 md:px-8 md:py-5">Timestamp</th>
                            <th class="px-6 py-4 md:px-8 md:py-5 text-center">Operation</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-900 text-xs font-semibold text-slate-300">
                        @forelse($kategori as $kat)
                        <tr class="hover:bg-slate-900/30 transition group">
                            <td class="px-6 py-4 md:px-8 md:py-5 font-mono text-slate-500 italic">#{{ $kat->id }}</td>
                            
                            <td class="px-6 py-4 md:px-8 md:py-5">
                                <span class="bg-slate-950 text-slate-300 border border-slate-800 text-[10px] font-black px-3.5 py-2 rounded-xl uppercase tracking-wider group-hover:border-lime-400/30 group-hover:text-lime-400 transition-all duration-300">
                                    {{ $kat->nama_kategori }}
                                </span>
                            </td>
                            
                            <td class="px-6 py-4 md:px-8 md:py-5 text-slate-500 font-bold uppercase tracking-wide text-[10px]">
                                {{ \Carbon\Carbon::parse($kat->created_at)->diffForHumans() }}
                            </td>
                            
                            <td class="px-6 py-4 md:px-8 md:py-5">
                                <div class="flex justify-center items-center gap-2">
                                    <a href="{{ route('admin.kategori.edit', $kat->id) }}" 
                                       class="p-2.5 bg-slate-950 text-amber-500 hover:text-black border border-slate-800 hover:border-amber-500 hover:bg-amber-500 rounded-xl transition-all shadow-sm transform active:scale-95" 
                                       title="Modify Entry">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>

                                    <form action="{{ route('admin.kategori.destroy', $kat->id) }}" method="POST" onsubmit="return confirm('Menghapus kategori ini mungkin akan memengaruhi data produk terkait. Yakin?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-2.5 bg-slate-950 text-rose-500 hover:text-white border border-slate-800 hover:border-rose-600 hover:bg-rose-600 rounded-xl transition-all shadow-sm transform active:scale-95" 
                                                title="Purge Data">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        {{-- Keadaan Kosong (Empty State) --}}
                        <tr>
                            <td colspan="4" class="px-8 py-16 text-center">
                                <div class="flex flex-col items-center justify-center space-y-3">
                                    <span class="text-4xl opacity-40">📁</span>
                                    <p class="text-slate-600 font-bold italic text-xs uppercase tracking-widest">No category logs found in system database</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Sembunyikan horizontal scrollbar bawaan browser pada tabel --}}
<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endsection