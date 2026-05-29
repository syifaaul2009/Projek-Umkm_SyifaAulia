@extends('layouts.admin-sidebar')

@section('content')
<div class="min-h-screen bg-slate-950 py-12 md:py-16 selection:bg-lime-400 selection:text-black relative overflow-hidden">
    
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-lime-400/5 rounded-full blur-[150px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-6">
        
        {{-- ROW STATISTIK RINGKAS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-slate-900/40 backdrop-blur-xl border border-slate-900 p-6 rounded-3xl flex flex-col items-center justify-center text-center group hover:border-slate-800 transition-all space-y-3 shadow-[0_15px_40px_rgba(0,0,0,0.4)]">
                <div class="p-3 bg-slate-950 border border-slate-800 text-lime-400 rounded-2xl text-lg w-fit shadow-inner">📦</div>
                <div class="space-y-0.5">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Total Pesanan Masuk</p>
                    <p class="text-3xl font-mono font-black text-white group-hover:text-lime-400 transition-colors">{{ $transaksi->count() }}</p>
                </div>
            </div>

            <div class="bg-slate-900/40 backdrop-blur-xl border border-slate-900 p-6 rounded-3xl flex flex-col items-center justify-center text-center group hover:border-lime-400/20 transition-all space-y-3 shadow-[0_15px_40px_rgba(0,0,0,0.4)]">
                <div class="p-3 bg-lime-400/10 border border-lime-400/20 text-lime-400 rounded-2xl text-lg w-fit shadow-[0_0_15px_rgba(163,230,53,0.1)]">💰</div>
                <div class="space-y-0.5">
                    <p class="text-[10px] font-black text-lime-400/70 uppercase tracking-widest">Total Pendapatan Toko</p>
                    <p class="text-3xl font-mono font-black text-white tracking-tight group-hover:text-lime-400 transition-colors">
                        Rp {{ number_format($transaksi->sum('total_harga'), 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- CONTAINER UTAMA TABEL --}}
        <div class="bg-slate-900/40 backdrop-blur-xl border border-slate-900 rounded-[2.5rem] shadow-[0_25px_60px_rgba(0,0,0,0.6)] overflow-hidden">
            
            <div class="px-6 py-5 md:px-8 md:py-6 border-b border-slate-800 bg-slate-950/60 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                <div class="flex items-center">
                    <span class="mr-3 text-xl bg-lime-400/10 p-2.5 rounded-xl border border-lime-400/20 text-lime-400">📊</span>
                    <div>
                        <h3 class="font-black text-white text-lg uppercase italic tracking-tight">Deployment <span class="text-lime-400">Logs</span></h3>
                        <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[0.15em] mt-0.5">Live sales stream and database core</p>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto no-scrollbar">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-800 bg-slate-950/40">
                            <th class="px-6 py-4 md:px-8 md:py-5">ID Transaksi</th>
                            <th class="px-6 py-4 md:px-8 md:py-5">Tanggal</th>
                            <th class="px-6 py-4 md:px-8 md:py-5 text-center">Total Harga</th>
                            <th class="px-6 py-4 md:px-8 md:py-5 text-center">Status</th>
                            <th class="px-6 py-4 md:px-8 md:py-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-900 text-xs font-semibold text-slate-300">
                        @forelse($transaksi as $t)
                        <tr class="hover:bg-slate-900/30 transition group">
                            
                            <td class="px-6 py-4 md:px-8 md:py-5">
                                <span class="font-mono text-xs font-bold text-lime-400 bg-lime-400/10 border border-lime-400/20 px-3 py-1.5 rounded-lg italic">
                                    #{{ $t->id_transaksi }}
                                </span>
                            </td>
                            
                            <td class="px-6 py-4 md:px-8 md:py-5">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-white">{{ $t->created_at->format('d M Y') }}</span>
                                    <span class="text-[10px] text-slate-500 font-bold mt-0.5">{{ $t->created_at->format('H:i') }} WIB</span>
                                </div>
                            </td>
                            
                            <td class="px-6 py-4 md:px-8 md:py-5 text-center font-black text-white text-sm">
                                Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                            </td>
                            
                            <td class="px-6 py-4 md:px-8 md:py-5 text-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[9px] font-black uppercase tracking-wider bg-emerald-400/10 text-emerald-400 rounded-md border border-emerald-400/20">
                                    Selesai
                                </span>
                            </td>
                            
                            <td class="px-6 py-4 md:px-8 md:py-5 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.transaksi.detail', $t->id_transaksi) }}" 
                                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-950 hover:bg-lime-400 text-slate-400 hover:text-black border border-slate-800 hover:border-lime-400 rounded-xl text-[10px] font-black tracking-widest transition-all">
                                        DETAIL
                                    </a>

                                    <form action="{{ route('admin.transaksi.destroy', $t->id_transaksi) }}" method="POST" 
                                          onsubmit="return confirm('Yakin ingin menghapus transaksi #{{ $t->id_transaksi }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="px-4 py-2.5 bg-slate-950 hover:bg-rose-500 text-slate-400 hover:text-white border border-slate-800 hover:border-rose-500 rounded-xl text-[10px] font-black tracking-widest transition-all">
                                            HAPUS
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-8 py-16 text-center text-slate-500 font-bold italic text-xs uppercase tracking-widest">
                                Belum ada transaksi masuk saat ini
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection