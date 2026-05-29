@extends('layouts.admin-sidebar')

@section('content')
<div class="min-h-screen bg-slate-950 py-12 md:py-16 selection:bg-lime-400 selection:text-black relative overflow-hidden">
    
    <div class="absolute top-0 right-1/4 w-96 h-96 bg-lime-400/5 rounded-full blur-[150px] pointer-events-none"></div>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 relative z-10 space-y-8">
        
        {{-- BACK LINK BUTTON --}}
        <div>
            <a href="{{ route('admin.kategori') }}" class="group inline-flex items-center text-xs font-black text-slate-500 hover:text-lime-400 uppercase tracking-widest transition-colors duration-300">
                <div class="bg-slate-900 p-2.5 rounded-xl border border-slate-800 mr-3 group-hover:border-lime-400/30 group-hover:bg-lime-400/10 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </div>
                Back to Categories
            </a>
        </div>

        {{-- FORM CONTAINER (Cyberpunk Card) --}}
        <div class="bg-slate-900/40 backdrop-blur-xl border border-slate-900 rounded-[2.5rem] shadow-[0_25px_60px_rgba(0,0,0,0.6)] overflow-hidden">
            
            {{-- HEADER CARD --}}
            <div class="px-8 py-6 md:px-10 bg-slate-950/60 border-b border-slate-800 relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="text-xl font-black text-white italic uppercase tracking-tight flex items-center">
                        <span class="bg-lime-400/10 text-lime-400 border border-lime-400/20 p-2.5 rounded-xl mr-4 text-base">🗂️</span>
                        Modify <span class="text-lime-400 ml-1.5">Category Class</span>
                    </h3>
                    <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[0.15em] mt-2">
                        Re-configuring sector parameters for ID #{{ $kategori->id }}
                    </p>
                </div>
            </div>
            
            {{-- FORM BODY --}}
            <div class="p-8 md:p-10">
                <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 gap-6">
                        
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Category Name</label>
                            <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" 
                                   class="w-full bg-slate-950 border border-slate-800 rounded-2xl p-4 focus:ring-1 focus:ring-lime-400 focus:border-lime-400 outline-none text-white font-semibold text-sm transition-all focus:shadow-[0_0_15px_rgba(163,230,53,0.05)]" required>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4 pt-4 border-t border-slate-900/60">
                            <button type="submit" class="flex-[2] bg-lime-400 hover:bg-lime-500 text-black px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-[0_0_30px_rgba(163,230,53,0.15)] transition-all transform active:scale-95 text-center">
                                Commit Category
                            </button>
                            <a href="{{ route('admin.kategori') }}" class="flex-1 bg-slate-950 border border-slate-800 text-slate-400 hover:text-white hover:border-slate-700 px-8 py-4 rounded-2xl font-bold text-xs uppercase tracking-widest text-center transition-all flex items-center justify-center transform active:scale-95">
                                Abort
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection