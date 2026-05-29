@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-slate-950 text-white py-10 px-4">

    <div class="max-w-7xl mx-auto">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-10">

            <div>
                <h1 class="text-4xl font-black italic uppercase tracking-tight">
                    Transaction
                    <span class="text-lime-400">History</span>
                </h1>

                <p class="text-slate-500 text-sm mt-2 font-semibold">
                    All purchase activity records
                </p>
            </div>

            <a href="{{ route('home') }}"
               class="px-6 py-3 bg-lime-400 text-black rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-white transition">

                Back To Shop

            </a>

        </div>

        {{-- TABLE CARD --}}
        <div class="bg-slate-900 border border-slate-800 rounded-[2rem] overflow-hidden shadow-2xl">

            {{-- TOP BAR --}}
            <div class="p-6 border-b border-slate-800 flex items-center justify-between">

                <div>
                    <h2 class="text-xl font-black italic">
                        Transaction Data
                    </h2>

                    <p class="text-slate-500 text-sm mt-1">
                        Latest customer orders
                    </p>
                </div>

                <div class="hidden md:flex items-center gap-2 text-lime-400 text-sm font-bold">
                    <div class="w-2 h-2 bg-lime-400 rounded-full animate-pulse"></div>
                    Live Data
                </div>

            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-slate-950 border-b border-slate-800">

                        <tr class="text-left">

                            <th class="px-6 py-5 text-[11px] uppercase tracking-widest text-slate-500">
                                ID
                            </th>

                            <th class="px-6 py-5 text-[11px] uppercase tracking-widest text-slate-500">
                                Date
                            </th>

                            <th class="px-6 py-5 text-[11px] uppercase tracking-widest text-slate-500">
                                Total
                            </th>

                            <th class="px-6 py-5 text-[11px] uppercase tracking-widest text-slate-500">
                                Payment
                            </th>

                            <th class="px-6 py-5 text-[11px] uppercase tracking-widest text-slate-500">
                                Address
                            </th>

                            <th class="px-6 py-5 text-[11px] uppercase tracking-widest text-slate-500">
                                Status
                            </th>

                            <th class="px-6 py-5 text-[11px] uppercase tracking-widest text-slate-500 text-center">
                                Action
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($transaksi as $item)

                        <tr class="border-b border-slate-800 hover:bg-slate-800/40 transition">

                            {{-- ID --}}
                            <td class="px-6 py-5">

                                <div class="font-black text-lime-400">
                                    #{{ $item->id_transaksi }}
                                </div>

                            </td>

                            {{-- DATE --}}
                            <td class="px-6 py-5">

                                <div class="font-bold">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                </div>

                                <div class="text-xs text-slate-500 mt-1">
                                    {{ $item->created_at->format('H:i') }}
                                </div>

                            </td>

                            {{-- TOTAL --}}
                            <td class="px-6 py-5">

                                <div class="font-black text-white">
                                    Rp {{ number_format($item->total_harga,0,',','.') }}
                                </div>

                            </td>

                            {{-- PAYMENT --}}
                            <td class="px-6 py-5">

                                @if($item->metode_pembayaran == 'COD')

                                    <span class="px-3 py-1 rounded-xl bg-orange-500/20 text-orange-400 text-xs font-bold uppercase">
                                        COD
                                    </span>

                                @else

                                    <span class="px-3 py-1 rounded-xl bg-cyan-500/20 text-cyan-400 text-xs font-bold uppercase">
                                        QRIS
                                    </span>

                                @endif

                            </td>

                            {{-- ADDRESS --}}
                            <td class="px-6 py-5 max-w-[250px]">

                                <div class="text-sm text-slate-300 truncate">
                                    {{ $item->alamat }}
                                </div>

                            </td>

                            {{-- STATUS --}}
                            <td class="px-6 py-5">

                                @if($item->status == 'pending')

                                    <span class="px-3 py-1 rounded-xl bg-yellow-500/20 text-yellow-400 text-xs font-bold uppercase">
                                        Pending
                                    </span>

                                @elseif($item->status == 'selesai')

                                    <span class="px-3 py-1 rounded-xl bg-lime-500/20 text-lime-400 text-xs font-bold uppercase">
                                        Success
                                    </span>

                                @else

                                    <span class="px-3 py-1 rounded-xl bg-red-500/20 text-red-400 text-xs font-bold uppercase">
                                        Cancel
                                    </span>

                                @endif

                            </td>

                            {{-- ACTION --}}
                            <td class="px-6 py-5 text-center">

                                <a href="{{ route('invoice.show', $item->id_transaksi) }}"
                                   class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-lime-400 text-black hover:bg-white transition">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M9 5l7 7-7 7" />

                                    </svg>

                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="7" class="py-20 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="w-20 h-20 rounded-full bg-slate-800 flex items-center justify-center mb-5">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-10 w-10 text-slate-600"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M20 13V7a2 2 0 00-2-2h-3V3H9v2H6a2 2 0 00-2 2v6m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4" />

                                        </svg>

                                    </div>

                                    <h3 class="text-2xl font-black italic mb-2">
                                        No Transactions Yet
                                    </h3>

                                    <p class="text-slate-500 mb-6">
                                        You haven't made any purchases.
                                    </p>

                                    <a href="{{ route('home') }}"
                                       class="px-6 py-3 bg-lime-400 text-black rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-white transition">

                                        Start Shopping

                                    </a>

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

@endsection