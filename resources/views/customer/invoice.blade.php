@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10 min-h-screen">
    {{-- Action Buttons --}}
    <div class="flex justify-between items-center mb-8 no-print">
        <a href="{{ route('customer.riwayat') }}" class="flex items-center gap-2 text-slate-400 hover:text-lime-400 font-black uppercase italic text-xs transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back To Transaction History
        </a>
        <button onclick="window.print()" class="bg-lime-400 px-6 py-2.5 rounded-xl font-black text-xs text-black shadow-lg shadow-lime-400/20 hover:bg-white transition flex items-center gap-2 uppercase italic">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Print Receipt
        </button>
    </div>

    {{-- Invoice Card (Layar: Tactical, Print: Struk) --}}
    <div class="printable-area bg-slate-900 rounded-[3rem] shadow-2xl border border-slate-800 overflow-hidden text-white">
        
        {{-- Tampilan Branding Tengah (Hanya muncul pas di-print) --}}
        <div class="only-print text-center mb-4">
            <h2 class="text-xl font-bold uppercase tracking-tighter text-black">SportStore.</h2>
            <p class="text-[9px] text-black uppercase tracking-widest leading-none">Official Mission Receipt</p>
            <p class="text-[9px] text-black italic">----------------------------------------</p>
        </div>

        {{-- Header Layar --}}
        <div class="header-section bg-lime-400 p-10 text-black relative overflow-hidden no-print">
            <div class="relative z-10 flex justify-between items-start">
                <div>
                    <h1 class="text-5xl font-black italic tracking-tighter mb-2 uppercase">Invoice</h1>
                    <p class="font-black uppercase tracking-widest text-[10px] opacity-70">Operation ID: #TRX-{{ $transaksi->id_transaksi }}</p>
                </div>
                <div class="text-right">
                    <h2 class="text-2xl font-black italic uppercase tracking-tighter italic">SportStore.</h2>
                    <p class="text-[10px] font-bold opacity-70 uppercase tracking-widest">{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d/m/Y H:i') }}</p>
                </div>
            </div>
            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-black/5 rounded-full"></div>
        </div>

        <div class="p-10 receipt-content">
            {{-- Info Customer & Date (Disesuaikan untuk Print) --}}
            <div class="grid grid-cols-2 gap-10 mb-12 print-info-grid">
                <div class="print-text-black">
                    <h3 class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-4 italic no-print">Recipient Info</h3>
                    <p class="text-[10px] only-print font-bold text-black uppercase">Customer: {{ Auth::user()->nama }}</p>
                    <p class="font-black text-white text-xl italic uppercase no-print">{{ Auth::user()->nama }}</p>
                    <p class="text-slate-400 text-sm italic no-print">{{ $transaksi->alamat }}</p>
                    <p class="text-[9px] only-print text-black italic mb-2">Ref: #TRX-{{ $transaksi->id_transaksi }}</p>
                </div>
                <div class="text-right print-text-black">
                    <h3 class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-4 italic no-print">Payment</h3>
                    <p class="text-[10px] only-print text-black font-bold uppercase">{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d/m/y H:i') }}</p>
                    <span class="inline-block bg-slate-800 text-lime-400 border border-lime-400/20 px-4 py-1.5 rounded-full font-black text-[10px] uppercase tracking-widest italic no-print">
                        {{ $transaksi->metode_pembayaran }}
                    </span>
                    <p class="text-white font-black text-lg italic uppercase no-print">{{ $transaksi->status }}</p>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-hidden border border-slate-800 rounded-3xl mb-10 print-no-border">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-800/50 print-header-bg">
                        <tr>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest only-print text-black text-center w-8">No</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest print-text-black">Gear Details</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest text-center print-text-black">Qty</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest text-right print-text-black no-print">Price</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest text-right print-text-black">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 print-divide-black">
                        @foreach($transaksi->details as $index => $detail)
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="px-6 py-4 text-sm font-bold text-slate-500 text-center only-print text-black">{{ $index + 1 }}</td>
                            <td class="px-6 py-5">
                                <p class="font-black text-white italic uppercase text-sm print-text-black print-text-xs leading-none">{{ $detail->produk->nama_produk }}</p>
                                <p class="text-[9px] text-lime-400/70 font-bold uppercase print-text-black opacity-60">{{ $detail->produk->kategori->nama_kategori ?? 'Gear' }}</p>
                            </td>
                            <td class="px-6 py-5 text-sm font-black text-slate-400 text-center print-text-black">{{ $detail->jumlah }}</td>
                            <td class="px-6 py-5 text-sm font-bold text-slate-400 text-right uppercase no-print italic">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-5 text-sm font-black text-lime-400 text-right uppercase italic print-text-black">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Summary --}}
            <div class="flex justify-end border-t-2 border-dashed border-slate-800 pt-8 print-border-black">
                <div class="w-full max-w-[280px] space-y-3 print-max-w-full">
                    <div class="flex justify-between items-center text-slate-500 italic only-print text-black">
                        <span class="text-[9px] font-bold uppercase">----------------------------------------</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-500 italic no-print">
                        <span class="text-[10px] font-black uppercase tracking-widest">Subtotal</span>
                        <span class="font-bold text-sm text-white">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center pt-2 print-text-black">
                        <span class="text-xs font-black text-white uppercase tracking-widest italic print-text-black print-text-xs">TOTAL AMOUNT</span>
                        <span class="text-3xl font-black text-lime-400 tracking-tighter italic print-text-black print-text-sm">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="bg-slate-800/30 p-8 text-center border-t border-slate-800 print-no-bg print-border-black">
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] italic no-print">Gear up and dominate.</p>
            <p class="text-[9px] only-print text-black uppercase font-bold tracking-widest mt-2 italic">--- THANK YOU ---</p>
        </div>
    </div>
</div>

<style>
    /* Elemen yang hanya muncul saat print */
    .only-print { display: none; }

    @media print {
        /* 1. Setup Kertas Struk (Thermal Receipt Style) */
        @page {
            size: 80mm auto; /* Lebar standar struk belanja */
            margin: 0;
        }

        /* 2. Sembunyikan elemen UI website */
        .no-print, nav, footer, aside { display: none !important; }
        .only-print { display: block !important; }

        /* 3. Reset Body & Container */
        body { background: white !important; padding: 10mm !important; margin: 0; font-family: 'Courier New', Courier, monospace; }
        .max-w-4xl { max-width: 100% !important; width: 100% !important; margin: 0 !important; }

        /* 4. Reset Card jadi Putih Polos */
        .printable-area {
            background: white !important;
            border: none !important;
            box-shadow: none !important;
            color: black !important;
            border-radius: 0 !important;
            width: 100% !important;
        }

        .receipt-content { padding: 0 !important; }

        /* 5. Paksa Semua Teks jadi Hitam */
        .print-text-black, .print-text-black p, .print-text-black span {
            color: black !important;
        }

        /* 6. Atur Tabel Struk Belanja */
        .print-no-border { border: none !important; }
        table { width: 100% !important; }
        .print-header-bg { background: transparent !important; border-bottom: 1px dashed black !important; }
        .print-divide-black tr { border-bottom: 1px dotted #ccc !important; }
        
        th, td { 
            padding: 4px 0 !important; 
            color: black !important; 
        }

        /* 7. Tipografi Struk */
        .print-text-xs { font-size: 10px !important; }
        .print-text-sm { font-size: 12px !important; }
        .print-border-black { border-color: black !important; border-top-style: dashed !important; }
        .print-info-grid { grid-template-columns: 1fr !important; gap: 0 !important; margin-bottom: 10px !important; }
        
        .print-max-w-full { max-width: 100% !important; }
        .print-no-bg { background: transparent !important; }
    }
</style>
@endsection