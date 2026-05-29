@extends('layouts.admin-sidebar')

@section('content')
<div class="min-h-screen bg-[#090d16] py-12 px-4 selection:bg-lime-400 selection:text-black font-sans">
    <div class="max-w-4xl mx-auto space-y-8">
        
        {{-- BACK BUTTON --}}
        <a href="{{ route('admin.produk') }}" class="inline-flex items-center text-xs font-black text-slate-500 hover:text-lime-400 uppercase tracking-widest transition-colors">
            <div class="bg-[#0f1524]/60 p-2.5 rounded-xl border border-slate-800 mr-3">←</div>
            Kembali ke Inventaris
        </a>

        {{-- MAIN CARD --}}
        <div class="bg-[#0f1524]/60 backdrop-blur-xl border border-slate-800/60 rounded-[2.5rem] p-8 lg:p-10">
            <h3 class="font-black text-sm uppercase tracking-widest text-slate-100 mb-8">Modifikasi Produk #{{ $produk->id }}</h3>

            <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data"
                  x-data="{
                    harga: {{ old('harga', $produk->harga ?? 0) }},
                    diskon: {{ old('diskon', $produk->diskon ?? 0) }},
                    isFlashsale: {{ old('is_flashsale', $produk->is_flashsale ? 1 : 0) }} === 1,
                    get hargaDiskon() {
                        return this.harga - (this.harga * this.diskon / 100)
                    }
                  }">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- NAMA --}}
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-1">Nama Produk</label>
                        <input type="text" name="nama" value="{{ old('nama', $produk->nama) }}" class="w-full bg-[#070a12] border border-slate-800 rounded-2xl p-4 text-slate-100 text-sm" required>
                    </div>

                    {{-- KATEGORI --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-1">Kategori</label>
                        <select name="kategori_id" class="w-full bg-[#070a12] border border-slate-800 rounded-2xl p-4 text-slate-300 text-sm">
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id }}" {{ old('kategori_id', $produk->kategori_id) == $kat->id ? 'selected' : '' }}>
                                    {{ strtoupper($kat->nama_kategori) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- HARGA --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-1">Harga Unit (Rp)</label>
                        <input type="number" name="harga" x-model.number="harga" class="w-full bg-[#070a12] border border-slate-800 rounded-2xl p-4 text-slate-100 text-sm" required>
                    </div>

                    {{-- STOK --}}
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-1">Stok</label>
                        <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}" class="w-full bg-[#070a12] border border-slate-800 rounded-2xl p-4 text-slate-100 text-sm" required>
                    </div>

                    {{-- SISTEM DISKON OPSIONAL --}}
                    <div class="md:col-span-2 bg-[#070a12] border border-slate-800 rounded-[2rem] p-6 space-y-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-black uppercase text-white">Sistem Diskon & Flash Sale</h3>
                            <label class="relative inline-flex items-center cursor-pointer">
                                {{-- HIDDEN INPUT UNTUK FALSE STATE --}}
                                <input type="hidden" name="is_flashsale" value="0">
                                <input type="checkbox" name="is_flashsale" value="1" x-model="isFlashsale" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-800 rounded-full peer-checked:bg-lime-400 transition-all after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-slate-400 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
                            </label>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6" x-show="isFlashsale" x-cloak>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase">Potongan Diskon (%)</label>
                                <input type="number" name="diskon" x-model.number="diskon" class="w-full bg-[#0b0f19] border border-slate-800 rounded-2xl p-4 text-lime-400 font-bold">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase">Harga Final Preview</label>
                                <div class="bg-[#0b0f19] border border-slate-800 rounded-2xl p-4 text-red-400 font-black">
                                    Rp <span x-text="Math.round(hargaDiskon).toLocaleString('id-ID')"></span>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase">Mulai</label>
                                <input type="datetime-local" name="flashsale_mulai" value="{{ old('flashsale_mulai', $produk->flashsale_mulai ? $produk->flashsale_mulai->format('Y-m-d\TH:i') : '') }}" class="w-full bg-[#0b0f19] border border-slate-800 rounded-2xl p-4 text-slate-300 text-xs">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase">Berakhir</label>
                                <input type="datetime-local" name="flashsale_selesai" value="{{ old('flashsale_selesai', $produk->flashsale_selesai ? $produk->flashsale_selesai->format('Y-m-d\TH:i') : '') }}" class="w-full bg-[#0b0f19] border border-slate-800 rounded-2xl p-4 text-slate-300 text-xs">
                            </div>
                        </div>
                    </div>

                    {{-- FOTO & DESKRIPSI --}}
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase">Visual Produk</label>
                        <input type="file" name="poto" class="w-full bg-[#070a12] border border-slate-800 rounded-2xl p-4 text-xs text-slate-400">
                    </div>

                    <div class="md:col-span-2 space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="w-full bg-[#070a12] border border-slate-800 rounded-2xl p-4 text-slate-300 text-sm">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    </div>

                    <button type="submit" class="md:col-span-2 bg-lime-400 text-slate-950 font-black py-4 rounded-2xl hover:bg-lime-300 transition-all">PERBARUI BLUEPRINT</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection