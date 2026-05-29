@extends('layouts.admin-sidebar')

@section('content')
<div class="min-h-screen bg-[#090d16] py-12 px-4 sm:px-6 lg:px-8 selection:bg-lime-400 selection:text-black relative overflow-hidden font-sans">
    
    <div class="absolute top-[-20%] left-[-10%] w-[600px] h-[600px] bg-gradient-to-br from-lime-500/10 to-transparent rounded-full blur-[140px] pointer-events-none"></div>
    <div class="absolute bottom-[-10%] right-[-5%] w-[500px] h-[500px] bg-gradient-to-tl from-cyan-500/10 to-transparent rounded-full blur-[130px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto relative z-10 space-y-6">
        
        {{-- BANNER NOTIFIKASI SUKSES --}}
        @if(session('success'))
        <div class="p-4 bg-gradient-to-r from-lime-500/10 to-emerald-500/5 border border-lime-400/20 text-lime-400 rounded-2xl shadow-[0_4px_30px_rgba(163,230,53,0.03)] backdrop-blur-md flex items-center gap-3 animate-fade-in">
            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-lime-400/20 text-sm">✓</span>
            <span class="font-bold text-xs uppercase tracking-wider">{{ session('success') }}</span>
        </div>
        @endif

        {{-- ROW STATISTIK RINGKAS (ALIGNED CENTER) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-2">
            <div class="bg-[#0f1524]/40 backdrop-blur-xl border border-slate-800/60 p-6 rounded-3xl flex flex-col items-center justify-center text-center group hover:border-slate-700/50 transition-all space-y-3">
                <div class="p-3 bg-[#070a12] border border-slate-800 text-lime-400 rounded-2xl text-lg w-fit">👥</div>
                <div class="space-y-0.5">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Total Pelanggan</p>
                    <p class="text-3xl font-mono font-black text-slate-100 group-hover:text-lime-400 transition-colors">{{ $pelanggan->count() }}</p>
                </div>
            </div>

            <div class="bg-[#0f1524]/40 backdrop-blur-xl border border-slate-800/60 p-6 rounded-3xl flex flex-col items-center justify-center text-center group hover:border-slate-700/50 transition-all space-y-3">
                <div class="p-3 bg-[#070a12] border border-slate-800 text-emerald-400 rounded-2xl text-lg w-fit">⚡</div>
                <div class="space-y-1.5 flex flex-col items-center">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Status Sinkronisasi</p>
                    <div class="flex items-center space-x-2 justify-center">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <p class="text-xs font-black text-emerald-400 uppercase tracking-wider">Terhubung</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- MAIN CONTAINER: TABEL PELANGGAN --}}
        <div class="bg-[#0f1524]/60 backdrop-blur-xl border border-slate-800/60 rounded-[2.5rem] shadow-[0_30px_70px_rgba(0,0,0,0.5)] overflow-hidden">
            
            {{-- HEADER CARD --}}
            <div class="px-8 py-6 bg-[#0b0f19]/80 border-b border-slate-800/80 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="flex items-center space-x-4">
                    <div class="p-2.5 bg-gradient-to-br from-cyan-400/20 to-cyan-500/5 rounded-2xl border border-cyan-400/20 text-cyan-400 text-sm shadow-[0_0_15px_rgba(34,211,238,0.1)]">
                        🗃️
                    </div>
                    <div>
                        <h3 class="font-black text-sm uppercase tracking-widest text-slate-100">Database Master User</h3>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-0.5">Daftar hak akses kredensial pelanggan</p>
                    </div>
                </div>
                
                {{-- SEARCH AKTIF --}}
                <div class="relative w-full sm:w-72">
                    <input type="text" id="customerSearch" placeholder="Cari nama atau username..." class="w-full bg-[#070a12] border border-slate-800 focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 outline-none text-xs font-semibold text-slate-200 pl-10 pr-4 py-2.5 rounded-xl transition-all placeholder-slate-600 shadow-inner">
                    <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-slate-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
            </div>

            {{-- ELEMEN TABEL --}}
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-800/60 text-left bg-[#070a12]/40">
                            <th class="px-8 py-5">Nama Pelanggan</th>
                            <th class="px-8 py-5">Identitas Akun</th>
                            <th class="px-8 py-5 text-center">No. Handphone</th>
                            <th class="px-8 py-5 text-center">Status Hubungan</th>
                            <th class="px-8 py-5 text-center">Otoritas Kunci</th>
                        </tr>
                    </thead>
                    <tbody id="customerTableBody" class="divide-y divide-slate-800/40">
                        @forelse($pelanggan as $p)
                        <tr class="customer-row hover:bg-[#070a12]/30 transition-all duration-200 group">
                            
                            {{-- Nama Pelanggan --}}
                            <td class="px-8 py-5">
                                <div class="flex items-center space-x-4">
                                    <div class="w-11 h-11 rounded-2xl border border-slate-800 bg-[#070a12] flex items-center justify-center text-lime-400 font-black text-xs uppercase group-hover:border-lime-400/40 transition-all duration-300 shadow-inner group-hover:shadow-[0_0_15px_rgba(163,230,53,0.1)]">
                                        {{ substr($p->nama, 0, 2) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="searchable-name font-bold text-sm text-slate-200 tracking-tight group-hover:text-white transition-colors">{{ $p->nama }}</span>
                                        <span class="text-[9px] font-black uppercase tracking-wider text-slate-600 mt-0.5 group-hover:text-slate-500 transition-colors">Verified Account</span>
                                    </div>
                                </div>
                            </td>
                            
                            {{-- Username & Email --}}
                            <td class="px-8 py-5">
                                <div class="flex flex-col space-y-0.5">
                                    <span class="searchable-username text-xs font-black text-cyan-400 font-mono">@__{{ $p->username }}</span>
                                    <span class="text-[11px] text-slate-500 font-medium tracking-wide">{{ $p->email }}</span>
                                </div>
                            </td>
                            
                            {{-- No HP --}}
                            <td class="px-8 py-5 text-center">
                                <span class="inline-block px-3 py-1.5 bg-[#070a12] border border-slate-800/80 text-slate-400 rounded-xl text-xs font-mono font-bold">
                                    {{ $p->hp }}
                                </span>
                            </td>
                            
                            {{-- Status Badge --}}
                            <td class="px-8 py-5 text-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-lime-500/5 border border-lime-400/10 text-lime-400 rounded-xl text-[10px] font-black uppercase tracking-wider">
                                    <span class="h-1.5 w-1.5 rounded-full bg-lime-400 animate-pulse"></span>
                                    Aktif
                                </span>
                            </td>
                            
                            {{-- Tombol Reset --}}
                            <td class="px-8 py-5 text-center">
                                <form action="{{ route('admin.pelanggan.reset', $p->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin meriset password pelanggan ini?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#070a12] border border-slate-800 text-rose-500 rounded-xl text-[10px] font-black uppercase tracking-wider hover:bg-rose-500 hover:text-white hover:border-rose-400 hover:shadow-[0_0_15px_rgba(244,63,94,0.2)] transition-all transform active:scale-95">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        Reset Password
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr id="emptyRow">
                            <td colspan="5" class="px-8 py-24 text-center">
                                <div class="flex flex-col items-center justify-center space-y-4 opacity-40">
                                    <span class="text-4xl bg-[#070a12] p-5 rounded-3xl border border-slate-800 text-slate-600 shadow-inner">👥</span>
                                    <p class="text-slate-500 font-bold italic text-xs uppercase tracking-widest">Belum ada pelanggan terdaftar dalam database.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                        
                        {{-- DEKORASI JIKA HASIL CARI KOSONG --}}
                        <tr id="noResultRow" class="hidden">
                            <td colspan="5" class="px-8 py-24 text-center">
                                <div class="flex flex-col items-center justify-center space-y-4 opacity-40">
                                    <span class="text-4xl bg-[#070a12] p-5 rounded-3xl border border-slate-800 text-slate-600 shadow-inner">🔍</span>
                                    <p class="text-slate-500 font-bold italic text-xs uppercase tracking-widest">Data pelanggan tidak ditemukan.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- LOGIC JAVASCRIPT LIVE FILTERING --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('customerSearch');
        const tableRows = document.querySelectorAll('.customer-row');
        const noResultRow = document.getElementById('noResultRow');

        if(searchInput) {
            searchInput.removeAttribute('disabled');
            
            searchInput.addEventListener('input', function(e) {
                const query = e.target.value.toLowerCase().trim();
                let hasResults = false;

                tableRows.forEach(row => {
                    const name = row.querySelector('.searchable-name').textContent.toLowerCase();
                    const username = row.querySelector('.searchable-username').textContent.toLowerCase();

                    if (name.includes(query) || username.includes(query)) {
                        row.classList.remove('hidden');
                        hasResults = true;
                    } else {
                        row.classList.add('hidden');
                    }
                });

                if (!hasResults && query !== "") {
                    noResultRow.classList.remove('hidden');
                } else {
                    noResultRow.classList.add('hidden');
                }
            });
        }
    });
</script>
@endsection