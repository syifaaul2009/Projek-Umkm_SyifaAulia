@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-950 py-12 md:py-20 selection:bg-lime-400 selection:text-black">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-12 border-b border-slate-900 pb-8 gap-4">
            <div>
                <h1 class="text-4xl font-black text-white italic uppercase tracking-tighter">Your <span class="text-lime-400">Vault</span></h1>
                <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[0.2em] mt-1">Review your selected gear before deployment</p>
            </div>
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-black text-lime-400 hover:text-white transition uppercase tracking-wider bg-slate-900/50 border border-slate-800 px-5 py-3 rounded-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Scout More Gear
                </a>
            </div>
        </div>

        @if(session('cart') && count(session('cart')) > 0)
        <form action="{{ route('checkout.index') }}" method="POST" id="cart-form">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                <div class="lg:col-span-2 space-y-4">
                    
                    <div class="flex items-center justify-between bg-slate-900/20 p-4 rounded-2xl border border-slate-900/60 px-6">
                        <label class="flex items-center gap-3 cursor-pointer select-none">
                            <input type="checkbox" id="select-all" checked class="w-4 h-4 rounded border-slate-800 text-lime-400 bg-slate-950 focus:ring-lime-400 focus:ring-offset-slate-950">
                            <span class="text-xs font-black text-slate-400 uppercase tracking-wider">Select All Gear</span>
                        </label>
                    </div>

                    @php $total = 0; @endphp
                    @foreach(session('cart') as $id => $details)
                        @php 
                            $produkDb = \App\Models\Produk::find($id);
                            
                            // 1. Ambil harga dasar awal dari database (MSRP), jika tidak ada ambil dari session
                            $hargaMSRP = $produkDb ? $produkDb->harga : ($details['harga'] ?? 0);
                            
                            // 2. Cek apakah produk ini memiliki diskon flash sale aktif di database tb_produk
                            $isDiscounted = ($produkDb && $produkDb->diskon > 0);
                            
                            // 3. Hitung harga real setelah dipotong diskon persenan database
                            if ($isDiscounted) {
                                // Rumus: Harga Normal - (Harga Normal * Persen Diskon / 100)
                                $hargaReal = $hargaMSRP - ($hargaMSRP * $produkDb->diskon / 100);
                            } else {
                                $hargaReal = $hargaMSRP;
                            }

                            // 4. Tambahkan nilai subtotal produk ini ke akumulator total keranjang
                            $total += $hargaReal * $details['jumlah']; 
                        @endphp
                        
                        <div class="bg-slate-900/40 backdrop-blur-md rounded-3xl p-5 border border-slate-900 flex flex-col sm:flex-row items-center gap-5 group transition-all duration-300 hover:border-slate-800 hover:bg-slate-900/80" 
                             data-id="{{ $id }}" data-harga="{{ $hargaReal }}">
                            
                            <div class="flex items-center justify-center sm:pl-2">
                                <input type="checkbox" name="selected_items[]" value="{{ $id }}" checked
                                       class="item-checkbox w-5 h-5 rounded-lg border-slate-800 text-lime-400 bg-slate-950 focus:ring-lime-400 focus:ring-offset-slate-950 cursor-pointer">
                            </div>

                            <div class="w-24 h-24 sm:w-20 sm:h-20 flex-shrink-0 bg-slate-950 rounded-2xl overflow-hidden border border-slate-800/80 relative">
                                <img src="{{ asset('storage/' . ($details['poto'] ?? 'default.jpg')) }}" 
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                     alt="{{ $details['nama_produk'] }}">
                            </div>

                            <div class="flex-1 text-center sm:text-left space-y-1">
                                <h4 class="font-bold text-white uppercase tracking-wide text-md group-hover:text-lime-400 transition duration-300">
                                    {{ $details['nama_produk'] }}
                                </h4>
                                <p class="text-xs font-semibold text-slate-500">
                                    @if($isDiscounted)
                                        <span class="text-rose-500 line-through mr-1 text-[10px]">Rp {{ number_format($hargaMSRP, 0, ',', '.') }}</span>
                                        PRICE: <span class="text-lime-400 font-black">Rp {{ number_format($hargaReal, 0, ',', '.') }}</span>
                                        <span class="text-[9px] bg-rose-500/10 text-rose-400 px-1.5 py-0.5 rounded-md font-black ml-1">-{{ $produkDb->diskon }}%</span>
                                    @else
                                        MSRP: <span class="text-slate-300">Rp {{ number_format($hargaReal, 0, ',', '.') }}</span>
                                    @endif
                                </p>
                            </div>

                            <div class="flex flex-col sm:flex-row items-center justify-between sm:justify-end gap-6 w-full sm:w-auto border-t sm:border-t-0 border-slate-900 pt-4 sm:pt-0">
                                
                                <div class="flex items-center bg-slate-950 border border-slate-800 rounded-xl p-1 shadow-inner">
                                    <button type="button" class="btn-minus w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:text-white hover:bg-slate-900 font-bold transition disabled:opacity-30" 
                                            {{ $details['jumlah'] <= 1 ? 'disabled' : '' }}>
                                        —
                                    </button>
                                    
                                    <input type="text" value="{{ $details['jumlah'] }}" 
                                           class="input-jumlah w-10 text-center text-xs font-black text-white bg-transparent outline-none pointer-events-none" readonly>
                                    
                                    <button type="button" class="btn-plus w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:text-white hover:bg-slate-900 font-bold transition">+</button>
                                </div>

                                <div class="text-center sm:text-right min-w-[120px]">
                                    <span class="block text-[9px] font-bold text-slate-600 uppercase tracking-widest sm:hidden">Subtotal</span>
                                    <p class="subtotal-item text-md font-black text-white italic tracking-tight">
                                        Rp {{ number_format($hargaReal * $details['jumlah'], 0, ',', '.') }}
                                    </p>
                                </div>

                                <button type="button" onclick="deleteItem('{{ $id }}')" class="p-2.5 rounded-xl bg-slate-950/50 border border-slate-900 text-slate-600 hover:text-rose-400 hover:border-rose-500/20 hover:bg-rose-500/5 transition duration-300">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="lg:sticky lg:top-6 space-y-4">
                    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-2xl space-y-6">
                        <h3 class="text-sm font-black text-white uppercase tracking-widest border-b border-slate-800 pb-4">Deployment Summary</h3>
                        
                        <div class="space-y-3">
                            <div class="flex justify-between text-xs text-slate-400">
                                <span>Selected Items</span>
                                <span id="selected-count" class="font-bold text-white">{{ count(session('cart')) }} Unit(s)</span>
                            </div>
                            <div class="flex justify-between text-xs text-slate-400">
                                <span>Security Clearance</span>
                                <span class="text-lime-400 font-bold uppercase tracking-wider">Granted</span>
                            </div>
                            <div class="border-t border-slate-800/60 pt-4 mt-2 flex items-end justify-between">
                                <div>
                                    <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest">Grand Total</span>
                                    <span id="grand-total" class="text-2xl font-black text-white italic tracking-tight">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" id="btn-checkout" class="group relative w-full flex items-center justify-center gap-3 bg-lime-400 text-black px-8 py-4 rounded-xl font-black uppercase italic text-sm hover:bg-white hover:shadow-[0_0_30px_rgba(163,230,53,0.25)] transition duration-300 transform active:scale-98">
                                Proceed to Checkout
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <form id="delete-form" action="{{ route('cart.remove') }}" method="POST" style="display: none;">
            @csrf
            @path('DELETE')
            <input type="hidden" name="id" id="delete-id">
        </form>
        @else
        <div class="text-center py-24 bg-slate-900/30 rounded-[2.5rem] border border-dashed border-slate-800/80 max-w-2xl mx-auto">
            <div class="w-16 h-16 bg-slate-900 border border-slate-800 rounded-2xl flex items-center justify-center mx-auto mb-6 text-slate-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.602 10.602z"/></svg>
            </div>
            <h2 class="text-xl font-black text-slate-400 italic uppercase tracking-wider">Vault is Empty</h2>
            <p class="text-slate-600 text-xs mt-2 max-w-sm mx-auto">You haven't locked down any tactical gear for your arsenal yet.</p>
            <a href="{{ route('home') }}" class="mt-8 inline-flex items-center gap-2 px-8 py-3.5 bg-lime-400 text-black rounded-xl font-black text-xs uppercase italic hover:bg-white transition duration-300 shadow-lg">
                Scout Arsenal
            </a>
        </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        function formatRupiah(angka) {
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function hitungGrandTotal() {
            let grandTotal = 0;
            let checkedCount = 0;
            
            document.querySelectorAll('.item-checkbox').forEach(cb => {
                if (cb.checked) {
                    const card = cb.closest('[data-id]');
                    const harga = parseInt(card.getAttribute('data-harga'));
                    const jumlah = parseInt(card.querySelector('.input-jumlah').value);
                    grandTotal += harga * jumlah;
                    checkedCount++;
                }
            });

            document.getElementById('grand-total').innerText = formatRupiah(grandTotal);
            document.getElementById('selected-count').innerText = checkedCount + ' Unit(s)';
            
            const btnCheckout = document.getElementById('btn-checkout');
            if (btnCheckout) {
                if (checkedCount === 0) {
                    btnCheckout.disabled = true;
                    btnCheckout.classList.add('opacity-40', 'pointer-events-none');
                } else {
                    btnCheckout.disabled = false;
                    btnCheckout.classList.remove('opacity-40', 'pointer-events-none');
                }
            }
        }

        document.querySelectorAll('.item-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                hitungGrandTotal();
                const allChecked = Array.from(document.querySelectorAll('.item-checkbox')).every(c => c.checked);
                const selectAll = document.getElementById('select-all');
                if (selectAll) selectAll.checked = allChecked;
            });
        });

        const selectAll = document.getElementById('select-all');
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                document.querySelectorAll('.item-checkbox').forEach(cb => {
                    cb.checked = this.checked;
                });
                hitungGrandTotal();
            });
        }

        function updateKuantitasBackend(id, jumlahBaru, cardElement) {
            fetch("{{ route('cart.update') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    _method: "PATCH",
                    id: id,
                    jumlah: jumlahBaru
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success && data.subtotal) {
                    // Update tampilan subtotal per baris item sesuai response controller backend
                    cardElement.querySelector('.subtotal-item').innerText = formatRupiah(data.subtotal);
                }
            })
            .catch(err => console.error("Error updating vault dynamic allocation:", err));
        }

        document.querySelectorAll('.btn-plus').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('[data-id]');
                const id = card.getAttribute('data-id');
                const harga = parseInt(card.getAttribute('data-harga'));
                const input = card.querySelector('.input-jumlah');
                const subtotalText = card.querySelector('.subtotal-item');
                const btnMinus = card.querySelector('.btn-minus');

                let currentJumlah = parseInt(input.value);
                currentJumlah += 1;
                input.value = currentJumlah;

                subtotalText.innerText = formatRupiah(harga * currentJumlah);
                if (currentJumlah > 1) btnMinus.disabled = false;

                hitungGrandTotal();
                updateKuantitasBackend(id, currentJumlah, card);
            });
        });

        document.querySelectorAll('.btn-minus').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('[data-id]');
                const id = card.getAttribute('data-id');
                const harga = parseInt(card.getAttribute('data-harga'));
                const input = card.querySelector('.input-jumlah');
                const subtotalText = card.querySelector('.subtotal-item');

                let currentJumlah = parseInt(input.value);
                if (currentJumlah > 1) {
                    currentJumlah -= 1;
                    input.value = currentJumlah;
                    
                    subtotalText.innerText = formatRupiah(harga * currentJumlah);
                    if (currentJumlah <= 1) this.disabled = true;

                    hitungGrandTotal();
                    updateKuantitasBackend(id, currentJumlah, card);
                }
            });
        });
        
        hitungGrandTotal();
    });

    function deleteItem(id) {
        if(confirm('Are you sure you want to remove this gear from vault?')) {
            document.getElementById('delete-id').value = id;
            document.getElementById('delete-form').submit();
        }
    }
</script>
@endsection