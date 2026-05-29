@extends('layouts.admin-sidebar')

@section('content')
<div class="min-h-screen bg-[#090d16] py-12 px-4 sm:px-6 lg:px-8 selection:bg-lime-400 selection:text-black relative overflow-hidden font-sans">

    {{-- BACKGROUND --}}
    <div class="absolute top-[-20%] left-[-10%] w-[600px] h-[600px] bg-gradient-to-br from-lime-500/10 to-transparent rounded-full blur-[140px] pointer-events-none"></div>
    <div class="absolute bottom-[-10%] right-[-5%] w-[500px] h-[500px] bg-gradient-to-tl from-cyan-500/10 to-transparent rounded-full blur-[130px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto relative z-10 space-y-10">

        {{-- SUCCESS --}}
        @if(session('success'))
        <div class="p-4 bg-gradient-to-r from-lime-500/10 to-emerald-500/5 border border-lime-400/20 text-lime-400 rounded-2xl flex items-center gap-3">
            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-lime-400/20 text-sm">
                ✓
            </span>
            <span class="font-bold text-xs uppercase tracking-wider">
                {{ session('success') }}
            </span>
        </div>
        @endif

        {{-- FORM --}}
        <div class="bg-[#0f1524]/60 backdrop-blur-xl border border-slate-800/60 rounded-[2.5rem] overflow-hidden shadow-[0_30px_70px_rgba(0,0,0,0.5)]">

            {{-- HEADER --}}
            <div class="px-8 py-6 bg-[#0b0f19]/80 border-b border-slate-800/80 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="p-2.5 bg-gradient-to-br from-lime-400/20 to-lime-500/5 rounded-2xl border border-lime-400/20 text-lime-400">
                        📂
                    </div>
                    <div>
                        <h3 class="font-black text-sm uppercase tracking-widest text-slate-100">
                            Tambah Produk
                        </h3>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-1">
                            Tambah Produk + Flash Sale Engine
                        </p>
                    </div>
                </div>
            </div>

            {{-- BODY --}}
            <div class="p-8 lg:p-10">

                <form action="{{ route('admin.produk.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      x-data="{
                        harga: 0,
                        diskon: 0,
                        isFlashSale: false,
                        get hargaDiskon() {
                            return this.harga - (this.harga * this.diskon / 100)
                        }
                      }">

                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">

                        {{-- NAMA --}}
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">
                                Nama Produk
                            </label>
                            <input type="text"
                                   name="nama"
                                   class="w-full bg-[#070a12] border border-slate-800 rounded-2xl p-4 text-slate-100 font-semibold text-sm focus:ring-1 focus:ring-lime-400 outline-none"
                                   placeholder="Nama produk..."
                                   required>
                        </div>

                        {{-- KATEGORI --}}
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">
                                Kategori
                            </label>
                            <select name="kategori_id"
                                    class="w-full bg-[#070a12] border border-slate-800 rounded-2xl p-4 text-slate-300 font-semibold text-sm outline-none"
                                    required>
                                <option value="">Pilih kategori</option>
                                @foreach($kategori as $kat)
                                <option value="{{ $kat->id }}">
                                    {{ strtoupper($kat->nama_kategori) }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- HARGA --}}
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">
                                Harga (Rupiah)
                            </label>
                            <input type="number"
                                   name="harga"
                                   x-model="harga"
                                   class="w-full bg-[#070a12] border border-slate-800 rounded-2xl p-4 text-slate-100 font-semibold text-sm outline-none"
                                   placeholder="0"
                                   required>
                        </div>

                        {{-- STOK --}}
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">
                                Stok Produk
                            </label>
                            <input type="number"
                                   name="stok"
                                   class="w-full bg-[#070a12] border border-slate-800 rounded-2xl p-4 text-white font-semibold text-sm outline-none"
                                   placeholder="0"
                                   required>
                        </div>

                        {{-- STATUS IS FLASH SALE --}}
<div class="space-y-2 flex flex-col justify-center">
    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 mb-2">
        Status Penjualan
    </label>
    <label class="relative inline-flex items-center cursor-pointer select-none">
        <input type="hidden" name="is_flashsale" value="0">
        <input type="checkbox" name="is_flashsale" value="1" x-model="isFlashSale" class="sr-only peer">
        <div class="w-14 h-7 bg-slate-900 border border-slate-800 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-slate-600 peer-checked:after:bg-black after:border-transparent after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-lime-400"></div>
        <span class="ml-3 text-xs font-bold uppercase tracking-wider transition" :class="isFlashSale ? 'text-lime-400' : 'text-slate-500'">
            ⚡ Flash Sale
        </span>
    </label>
</div>

                        {{-- DISKON --}}
                        <div class="space-y-2" x-show="isFlashSale" x-transition>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">
                                Diskon Flash Sale (%)
                            </label>
                            <input type="number"
                                   name="diskon"
                                   min="0"
                                   max="100"
                                   x-model="diskon"
                                   class="w-full bg-[#070a12] border border-slate-800 rounded-2xl p-4 text-lime-400 font-black text-sm outline-none"
                                   placeholder="0"
                                   :required="isFlashSale">
                        </div>

                        {{-- FLASH SALE START & END (Dinamis Berdasarkan Checkbox) --}}
                        <div class="space-y-2 md:col-span-1" x-show="isFlashSale" x-transition>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">
                                Flash Sale Mulai
                            </label>
                            <input type="datetime-local"
                                   name="flashsale_mulai"
                                   class="w-full bg-[#070a12] border border-slate-800 rounded-2xl p-4 text-slate-300 font-semibold text-sm outline-none"
                                   :required="isFlashSale">
                        </div>

                        <div class="space-y-2 md:col-span-1" x-show="isFlashSale" x-transition>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">
                                Flash Sale Selesai
                            </label>
                            <input type="datetime-local"
                                   name="flashsale_selesai"
                                   class="w-full bg-[#070a12] border border-slate-800 rounded-2xl p-4 text-slate-300 font-semibold text-sm outline-none"
                                   :required="isFlashSale">
                        </div>

                        {{-- PREVIEW CARD --}}
                        <div class="md:col-span-3 bg-gradient-to-br from-lime-400/5 to-transparent border border-lime-400/10 rounded-[2rem] p-6">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h3 class="text-sm font-black uppercase tracking-widest text-white">
                                        Ringkasan Harga Kalkulator
                                    </h3>
                                    <p class="text-[10px] text-slate-500 uppercase tracking-wider mt-1">
                                        Harga final yang akan tampil di aplikasi pembeli
                                    </p>
                                </div>
                                <div x-show="isFlashSale" class="bg-red-500/10 border border-red-500/20 px-4 py-2 rounded-2xl text-red-400 text-xs font-black uppercase tracking-widest animate-pulse">
                                    ⏰ Flash Sale Active
                                </div>
                            </div>

                            <div class="space-y-2">
                                <template x-if="isFlashSale && diskon > 0">
                                    <div>
                                        <div class="text-sm text-slate-500 line-through font-bold">
                                            Rp <span x-text="Number(harga).toLocaleString('id-ID')"></span>
                                        </div>
                                        <div class="text-3xl font-black text-lime-400">
                                            Rp <span x-text="Math.round(hargaDiskon).toLocaleString('id-ID')"></span>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="!isFlashSale || diskon <= 0">
                                    <div class="text-3xl font-black text-white">
                                        Rp <span x-text="Number(harga).toLocaleString('id-ID')"></span>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- FOTO --}}
                        <div class="space-y-2 md:col-span-3">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">
                                Gambar Produk
                            </label>
                            <input type="file"
                                   name="poto"
                                   class="w-full text-xs text-slate-500 file:mr-5 file:py-3 file:px-6 file:rounded-xl file:border file:border-slate-800 file:bg-[#070a12] file:text-slate-400 bg-[#070a12] border border-slate-800 p-2 rounded-2xl"
                                   required>
                        </div>

                        {{-- DESKRIPSI --}}
                        <div class="space-y-2 md:col-span-3">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">
                                Deskripsi
                            </label>
                            <textarea name="deskripsi"
                                      rows="4"
                                      class="w-full bg-[#070a12] border border-slate-800 rounded-2xl p-4 text-slate-300 font-semibold text-sm outline-none"
                                      placeholder="Deskripsi produk..."></textarea>
                        </div>

                        {{-- BUTTON --}}
                        <div class="md:col-span-3 flex justify-end pt-4">
                            <button type="submit"
                                    class="w-full md:w-[240px] bg-gradient-to-r from-lime-400 to-lime-500 hover:from-lime-300 hover:to-lime-400 text-slate-950 font-black py-4 rounded-2xl uppercase tracking-widest text-[11px] transition-all">
                                Simpan Produk
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

    {{-- NOTIFIKASI --}}
    <div class="max-w-7xl mx-auto space-y-4 mb-8">
        @if(session('success'))
        <div class="p-4 bg-lime-500/10 border border-lime-400/20 text-lime-400 rounded-2xl text-xs font-bold uppercase tracking-widest text-center">
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-2xl text-xs font-bold uppercase tracking-widest text-center">
            {{ session('error') }}
        </div>
        @endif
    </div>

    <div class="max-w-7xl mx-auto relative z-10 space-y-10">
        {{-- [FORM tetap sama seperti milik Anda sebelumnya, saya lewatkan agar tidak terlalu panjang] --}}

        {{-- TABLE --}}
        <div class="bg-[#0f1524]/60 backdrop-blur-xl border border-slate-800/60 rounded-[2.5rem] overflow-hidden shadow-[0_30px_70px_rgba(0,0,0,0.5)]">
            <div class="px-8 py-6 bg-[#0b0f19]/80 border-b border-slate-800/80 flex justify-between items-center">
                <h3 class="font-black text-sm uppercase tracking-widest text-slate-100">Daftar Produk</h3>
                <span class="bg-[#070a12] border border-slate-800 text-slate-400 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest">
                    {{ $produk->count() }} Items
                </span>
            </div>

            <div class="overflow-x-auto">
            <table class="w-full">
    <thead>
        <tr class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-800/60 bg-[#070a12]/40">
            <th class="px-4 py-4 text-left">ID</th>
            <th class="px-4 py-4 text-left">Foto & Nama</th>
            <th class="px-4 py-4 text-center">Kategori ID</th>
            <th class="px-4 py-4 text-center">Harga</th>
            <th class="px-4 py-4 text-center">Diskon</th>
            <th class="px-4 py-4 text-center">Flash Sale Time</th>
            <th class="px-4 py-4 text-center">Stok</th>
            <th class="px-4 py-4 text-center">Deskripsi</th>
            <th class="px-4 py-4 text-center">Aksi</th>
        </tr>
    </thead>
   <tbody class="divide-y divide-slate-800/40">
    @forelse($produk as $p)
    <tr class="hover:bg-[#070a12]/30 transition-all text-[11px] text-slate-300">
        <td class="px-4 py-4 font-bold text-slate-500">#{{ $p->id }}</td>
        <td class="px-4 py-4">
            <div class="flex items-center gap-3">
                <img src="{{ asset('storage/'.$p->poto) }}" class="w-10 h-10 rounded-lg object-cover border border-slate-800">
                <span class="font-bold text-white">{{ $p->nama }}</span>
            </div>
        </td>
        <td class="px-4 py-4 text-center">{{ $p->kategori_id }}</td>
        <td class="px-4 py-4 text-right font-mono">Rp{{ number_format($p->harga, 0, ',', '.') }}</td>
        <td class="px-4 py-4 text-center text-lime-400 font-bold">{{ $p->diskon > 0 ? $p->diskon.'%' : '-' }}</td>
        
        {{-- LOGIKA STATUS FLASH SALE --}}
        <td class="px-4 py-4 text-center">
            @if($p->is_flashsale == 1 && $p->flashsale_selesai >= now())
                <div class="inline-block px-2 py-1 bg-lime-500/10 border border-lime-500/20 rounded-lg">
                    <span class="text-[9px] font-black text-lime-400 uppercase">
                        {{ $p->flashsale_mulai <= now() ? 'RUNNING' : 'SCHEDULED' }}
                    </span>
                    <div class="text-[9px] text-slate-500 mt-1">
                        {{ \Carbon\Carbon::parse($p->flashsale_selesai)->format('d M, H:i') }}
                    </div>
                </div>
            @else
                <span class="text-slate-600 italic text-[10px]">Non-aktif</span>
            @endif
        </td>

        <td class="px-4 py-4 text-center font-bold">{{ $p->stok }}</td>
        <td class="px-4 py-4 truncate max-w-[150px]" title="{{ $p->deskripsi }}">
            {{ Str::limit($p->deskripsi, 30) }}
        </td>
        <td class="px-4 py-4">
            <div class="flex justify-center gap-2">
                <a href="{{ route('admin.produk.edit', $p->id) }}" class="p-2 bg-[#070a12] border border-slate-800 text-amber-500 rounded-lg hover:bg-amber-500 hover:text-white">✏️</a>
                <form action="{{ route('admin.produk.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus produk ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-2 bg-[#070a12] border border-slate-800 text-rose-500 rounded-lg hover:bg-rose-500 hover:text-white">🗑️</button>
                </form>
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="9" class="text-center py-10 text-slate-500 uppercase tracking-widest text-xs">Belum ada produk yang ditambahkan</td>
    </tr>
    @endforelse
</tbody>
</table>
            </div>
        </div>
    </div>
</div>
@endsection