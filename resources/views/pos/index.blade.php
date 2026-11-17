@extends('layouts.app')

@section('title', 'Kasir POS')
@section('page_title', 'Kasir POS')
@section('page_subtitle', 'Pilih menu dan proses pembayaran pesanan pelanggan')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    <div class="xl:col-span-7 bg-white rounded-xl border border-slate-200 p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Menu</h2>
                <p class="text-xs text-slate-500">Klik menu untuk menambahkan ke pesanan</p>
            </div>
            <div class="relative w-full sm:w-64">
                <input type="text" id="catalogSearch" oninput="filterCatalog()" placeholder="Cari menu atau kode..."
                       class="w-full pl-9 pr-3 py-2 rounded-lg border border-slate-300 text-xs focus:border-amber-700 outline-none">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>
        <div class="flex items-center gap-2 overflow-x-auto pb-1 custom-scrollbar">
            <button type="button" onclick="setCategoryFilter('all', this)"
                    class="cat-pill px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-700 text-white shrink-0 transition">
                Semua ({{ $products->count() }})
            </button>
            @foreach($categories as $cat)
                <button type="button" onclick="setCategoryFilter('{{ $cat->id }}', this)"
                        class="cat-pill px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 shrink-0 transition">
                    {{ $cat->nama_kategori }} ({{ $cat->products->count() }})
                </button>
            @endforeach
        </div>
        <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
            <select id="manualProductSelect" class="flex-1 px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-800 outline-none">
                <option value="">-- Pilih Menu dari Daftar --</option>
                @foreach($products as $prod)
                    <option value="{{ $prod->id }}" {{ $prod->stok <= 0 ? 'disabled' : '' }}>
                        {{ $prod->nama_produk }} - Rp {{ number_format($prod->harga_jual, 0, ',', '.') }} (Stok: {{ $prod->stok }} {{ $prod->unit }})
                    </option>
                @endforeach
            </select>
            <button type="button" onclick="addFromDropdown()"
                    class="px-4 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold shrink-0 transition">
                + Tambah Menu
            </button>
        </div>
        <div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 max-h-[560px] overflow-y-auto pr-1 custom-scrollbar">
            @foreach($products as $product)
                @php
                    $isOut = $product->stok <= 0;
                    $isLow = $product->stok > 0 && $product->stok <= 10;
                @endphp
                <div class="product-card group rounded-xl border {{ $isOut ? 'border-slate-200 bg-slate-100 opacity-60 cursor-not-allowed' : 'border-slate-200 bg-white hover:border-amber-700 cursor-pointer' }} p-3.5 flex flex-col justify-between transition"
                     data-category="{{ $product->category_id }}"
                     data-search="{{ strtolower($product->nama_produk . ' ' . $product->kode_produk . ' ' . ($product->category?->nama_kategori ?? '')) }}"
                     @if(!$isOut)
                         onclick="addItemToCart({{ $product->id }})"
                     @endif>
                    <div>
                        <div class="flex items-center justify-between gap-1 mb-1.5">
                            <span class="text-[11px] font-medium text-slate-400">
                                {{ $product->kode_produk }}
                            </span>
                            <span class="text-[11px] font-medium px-2 py-0.5 rounded {{ $isOut ? 'bg-red-50 text-red-700' : ($isLow ? 'bg-amber-50 text-amber-800' : 'bg-emerald-50 text-emerald-700') }}">
                                {{ $isOut ? 'Habis' : 'Stok: ' . $product->stok }}
                            </span>
                        </div>
                        <h3 class="text-sm font-semibold text-slate-900 group-hover:text-amber-800">
                            {{ $product->nama_produk }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $product->category?->nama_kategori }}</p>
                    </div>

                    <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-sm font-bold text-slate-900">
                            Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
                        </span>
                        <span class="w-6 h-6 rounded bg-slate-100 group-hover:bg-amber-700 text-slate-700 group-hover:text-white flex items-center justify-center font-bold text-xs transition">
                            +
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="xl:col-span-5 bg-white rounded-xl border border-slate-200 overflow-hidden sticky top-24">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
            <div>
                <span class="text-xs text-slate-500 block">No. Nota</span>
                <h2 class="text-sm font-bold text-slate-900">{{ $nextInvoicePreview }}</h2>
            </div>
            <button type="button" onclick="resetCart()" class="px-3 py-1.5 rounded-lg bg-white border border-slate-300 hover:bg-red-50 hover:text-red-600 hover:border-red-200 text-slate-600 text-xs font-medium transition">
                Reset Pesanan
            </button>
        </div>

        <form id="posForm" action="{{ route('pos.store') }}" method="POST" onsubmit="return validatePosForm(event)" class="p-5 space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Tipe Pesanan</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="tipe_pesanan" value="Dine-In" class="peer sr-only" checked onchange="toggleNomorMeja()">
                            <div class="py-2 px-3 rounded-lg border border-slate-300 text-center text-xs font-semibold text-slate-700 peer-checked:bg-amber-700 peer-checked:text-white peer-checked:border-amber-700 transition">
                                Dine-In
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="tipe_pesanan" value="Takeaway" class="peer sr-only" onchange="toggleNomorMeja()">
                            <div class="py-2 px-3 rounded-lg border border-slate-300 text-center text-xs font-semibold text-slate-700 peer-checked:bg-amber-700 peer-checked:text-white peer-checked:border-amber-700 transition">
                                Takeaway
                            </div>
                        </label>
                    </div>
                </div>

                <div id="nomorMejaContainer">
                    <label for="nomor_meja" class="block text-xs font-medium text-slate-700 mb-1">Nomor Meja</label>
                    <input type="text" id="nomor_meja" name="nomor_meja" value="{{ old('nomor_meja', 'M-01') }}"
                           placeholder="Contoh: M-01"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-900 focus:border-amber-700 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="nama_pelanggan" class="block text-xs font-medium text-slate-700 mb-1">Nama Pelanggan</label>
                    <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}"
                           placeholder="Pelanggan Umum"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-900 focus:border-amber-700 outline-none">
                </div>

                <div>
                    <label for="status_pesanan" class="block text-xs font-medium text-slate-700 mb-1">Status Pesanan</label>
                    <select id="status_pesanan" name="status" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium text-slate-800 bg-white outline-none">
                        <option value="Selesai" selected>Selesai (Lunas)</option>
                        <option value="Diproses">Diproses</option>
                    </select>
                </div>
            </div>
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-xs font-semibold text-slate-700">Item Pesanan</span>
                    <span id="cartCountBadge" class="text-xs font-medium text-slate-500">0 item</span>
                </div>

                <div id="cartItemsContainer" class="space-y-2 max-h-64 overflow-y-auto pr-1 custom-scrollbar border border-slate-200 rounded-lg p-2.5 bg-slate-50">
                </div>
            </div>
            <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 space-y-2 text-xs">
                <div class="flex items-center justify-between text-slate-600">
                    <span>Subtotal</span>
                    <span id="displaySubtotal" class="font-semibold text-slate-900">Rp 0</span>
                </div>

                <div class="flex items-center justify-between gap-2 text-slate-600">
                    <div class="flex items-center gap-1">
                        <span>Diskon (Rp)</span>
                        <button type="button" onclick="setDiscountPercent(0)" class="px-1.5 py-0.5 rounded bg-slate-200 hover:bg-slate-300 text-[10px] font-medium">0%</button>
                        <button type="button" onclick="setDiscountPercent(5)" class="px-1.5 py-0.5 rounded bg-slate-200 hover:bg-slate-300 text-[10px] font-medium">5%</button>
                        <button type="button" onclick="setDiscountPercent(10)" class="px-1.5 py-0.5 rounded bg-slate-200 hover:bg-slate-300 text-[10px] font-medium">10%</button>
                    </div>
                    <input type="number" id="diskon_nominal" name="diskon_nominal" value="{{ old('diskon_nominal', 0) }}" min="0" step="500"
                           oninput="recalculateTotals()"
                           class="w-28 px-2.5 py-1 rounded border border-slate-300 text-right font-semibold text-slate-900 bg-white">
                </div>

                <div class="flex items-center justify-between text-slate-600">
                    <span>Pajak (10%)</span>
                    <span id="displayPajak" class="font-semibold text-slate-800">Rp 0</span>
                </div>

                <div class="pt-2 border-t border-slate-200 flex items-center justify-between text-sm">
                    <span class="font-bold text-slate-900">Total Tagihan</span>
                    <span id="displayGrandTotal" class="font-bold text-base text-amber-800">Rp 0</span>
                </div>
            </div>
            <div class="space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="metode_bayar" class="block text-xs font-medium text-slate-700 mb-1">Metode Pembayaran</label>
                        <select id="metode_bayar" name="metode_bayar" onchange="handlePaymentMethodChange()"
                                class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium text-slate-900 bg-white outline-none">
                            <option value="Tunai">Tunai</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Debit/Kredit">Debit / Kredit</option>
                            <option value="Transfer">Transfer Bank</option>
                        </select>
                    </div>

                    <div>
                        <label for="uang_dibayar" class="block text-xs font-medium text-slate-700 mb-1">Uang Dibayar (Rp)</label>
                        <input type="number" id="uang_dibayar" name="uang_dibayar" value="{{ old('uang_dibayar', 0) }}" min="0" step="500" required
                               oninput="recalculateTotals()"
                               class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-bold text-slate-900 focus:border-amber-700 outline-none">
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button" onclick="setExactCash()" class="px-2.5 py-1 rounded bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-medium transition">Uang Pas</button>
                    <button type="button" onclick="setCashAmount(50000)" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition">50.000</button>
                    <button type="button" onclick="setCashAmount(100000)" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition">100.000</button>
                    <button type="button" onclick="setCashAmount(200000)" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition">200.000</button>
                </div>

                <div id="kembalianBox" class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                    <span id="kembalianLabel" class="text-xs font-semibold text-emerald-900">Uang Kembali</span>
                    <span id="displayKembalian" class="text-sm font-bold text-emerald-700">Rp 0</span>
                </div>
            </div>

            <button type="submit" id="btnSubmitOrder"
                    class="w-full py-3 px-5 rounded-lg bg-amber-700 hover:bg-amber-800 text-white font-semibold text-sm transition">
                Simpan &amp; Cetak Struk
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const PRODUCTS_MAP = @json($products->keyBy('id'));
    let cart = [];
    let currentCategory = 'all';
    let currentGrandTotal = 0;
    let currentSubtotal = 0;

    function formatRupiah(num) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(num));
    }

    function setCategoryFilter(catId, btn) {
        currentCategory = String(catId);
        document.querySelectorAll('.cat-pill').forEach(el => {
            el.className = 'cat-pill px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 shrink-0 transition';
        });
        btn.className = 'cat-pill px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-700 text-white shrink-0 transition';
        filterCatalog();
    }

    function filterCatalog() {
        const query = (document.getElementById('catalogSearch').value || '').toLowerCase().trim();
        document.querySelectorAll('.product-card').forEach(card => {
            const cat = card.getAttribute('data-category');
            const searchStr = card.getAttribute('data-search') || '';
            const matchCat = (currentCategory === 'all' || cat === currentCategory);
            const matchSearch = (!query || searchStr.includes(query));
            card.style.display = (matchCat && matchSearch) ? '' : 'none';
        });
    }

    function addFromDropdown() {
        const sel = document.getElementById('manualProductSelect');
        const pid = parseInt(sel.value, 10);
        if (!pid) return;
        addItemToCart(pid);
        sel.value = '';
    }

    function addItemToCart(productId) {
        const product = PRODUCTS_MAP[productId];
        if (!product) return;

        const existingIndex = cart.findIndex(item => item.product_id === productId);
        if (existingIndex > -1) {
            if (cart[existingIndex].kuantiti + 1 > product.stok) {
                alert('Stok ' + product.nama_produk + ' hanya tersisa ' + product.stok + ' ' + product.unit + '.');
                return;
            }
            cart[existingIndex].kuantiti += 1;
        } else {
            if (product.stok < 1) {
                alert('Stok ' + product.nama_produk + ' sedang habis.');
                return;
            }
            cart.push({
                product_id: product.id,
                kode_produk: product.kode_produk,
                nama_produk: product.nama_produk,
                harga_satuan: parseFloat(product.harga_jual),
                stok_tersedia: parseInt(product.stok, 10),
                unit: product.unit,
                kuantiti: 1,
                catatan_khusus: ''
            });
        }
        renderCart();
    }

    function updateQty(index, delta) {
        const item = cart[index];
        if (!item) return;
        const newQty = item.kuantiti + delta;
        if (newQty <= 0) {
            cart.splice(index, 1);
        } else if (newQty > item.stok_tersedia) {
            alert('Maksimal stok tersedia untuk ' + item.nama_produk + ' adalah ' + item.stok_tersedia + ' ' + item.unit + '.');
            return;
        } else {
            item.kuantiti = newQty;
        }
        renderCart();
    }

    function setExactQty(index, value) {
        const item = cart[index];
        if (!item) return;
        let qty = parseInt(value, 10);
        if (isNaN(qty) || qty < 1) qty = 1;
        if (qty > item.stok_tersedia) {
            alert('Stok ' + item.nama_produk + ' hanya tersedia ' + item.stok_tersedia + ' ' + item.unit + '.');
            qty = item.stok_tersedia;
        }
        item.kuantiti = qty;
        renderCart();
    }

    function updateNote(index, value) {
        if (cart[index]) {
            cart[index].catatan_khusus = value;
        }
    }

    function removeItem(index) {
        cart.splice(index, 1);
        renderCart();
    }

    function resetCart() {
        cart = [];
        document.getElementById('diskon_nominal').value = 0;
        document.getElementById('uang_dibayar').value = 0;
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('cartItemsContainer');
        const badge = document.getElementById('cartCountBadge');

        if (cart.length === 0) {
            container.innerHTML = '<div class="py-6 text-center text-slate-400 text-xs">Belum ada menu yang dipilih.</div>';
            badge.textContent = '0 item';
            recalculateTotals();
            return;
        }

        let totalUnits = 0;
        let html = '';

        cart.forEach((item, idx) => {
            totalUnits += item.kuantiti;
            const lineSubtotal = item.harga_satuan * item.kuantiti;
            const safeNote = (item.catatan_khusus || '').replace(/"/g, '&quot;');

            html += `
                <div class="p-3 rounded-lg bg-white border border-slate-200 space-y-2">
                    <input type="hidden" name="items[${idx}][product_id]" value="${item.product_id}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-slate-900 truncate">${item.nama_produk}</p>
                            <p class="text-[11px] text-slate-500">${formatRupiah(item.harga_satuan)} / ${item.unit}</p>
                        </div>
                        <button type="button" onclick="removeItem(${idx})" class="text-slate-400 hover:text-red-600 text-xs font-bold">&times;</button>
                    </div>

                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center border border-slate-300 rounded overflow-hidden bg-slate-50">
                            <button type="button" onclick="updateQty(${idx}, -1)" class="px-2.5 py-0.5 text-xs font-bold hover:bg-slate-200">-</button>
                            <input type="number" name="items[${idx}][kuantiti]" value="${item.kuantiti}" min="1" max="${item.stok_tersedia}"
                                   onchange="setExactQty(${idx}, this.value)"
                                   class="w-11 text-center text-xs font-semibold bg-white py-0.5 outline-none">
                            <button type="button" onclick="updateQty(${idx}, 1)" class="px-2.5 py-0.5 text-xs font-bold hover:bg-slate-200">+</button>
                        </div>
                        <span class="text-xs font-bold text-slate-900">${formatRupiah(lineSubtotal)}</span>
                    </div>

                    <div>
                        <input type="text" name="items[${idx}][catatan_khusus]" value="${safeNote}"
                               oninput="updateNote(${idx}, this.value)"
                               placeholder="Catatan (opsional)..."
                               class="w-full px-2.5 py-1 rounded border border-slate-200 text-xs text-slate-700 focus:border-amber-700 outline-none">
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
        badge.textContent = totalUnits + ' item';
        recalculateTotals();
    }

    function setDiscountPercent(pct) {
        const disc = Math.round(currentSubtotal * (pct / 100));
        document.getElementById('diskon_nominal').value = disc;
        recalculateTotals();
    }

    function setExactCash() {
        document.getElementById('uang_dibayar').value = Math.round(currentGrandTotal);
        recalculateTotals();
    }

    function setCashAmount(amount) {
        document.getElementById('uang_dibayar').value = amount;
        recalculateTotals();
    }

    function handlePaymentMethodChange() {
        const metode = document.getElementById('metode_bayar').value;
        if (metode !== 'Tunai' && currentGrandTotal > 0) {
            document.getElementById('uang_dibayar').value = Math.round(currentGrandTotal);
        }
        recalculateTotals();
    }

    function recalculateTotals() {
        currentSubtotal = cart.reduce((acc, item) => acc + (item.harga_satuan * item.kuantiti), 0);
        let diskon = parseFloat(document.getElementById('diskon_nominal').value) || 0;
        if (diskon < 0) diskon = 0;
        if (diskon > currentSubtotal) diskon = currentSubtotal;

        const dpp = Math.max(0, currentSubtotal - diskon);
        const pajak = Math.round(dpp * 0.10);
        currentGrandTotal = dpp + pajak;

        const uangDibayar = parseFloat(document.getElementById('uang_dibayar').value) || 0;
        const selisih = uangDibayar - currentGrandTotal;

        document.getElementById('displaySubtotal').textContent = formatRupiah(currentSubtotal);
        document.getElementById('displayPajak').textContent = formatRupiah(pajak);
        document.getElementById('displayGrandTotal').textContent = formatRupiah(currentGrandTotal);

        const kembalianBox = document.getElementById('kembalianBox');
        const kembalianLabel = document.getElementById('kembalianLabel');
        const displayKembalian = document.getElementById('displayKembalian');

        if (selisih >= 0) {
            kembalianBox.className = 'p-3 rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-between';
            kembalianLabel.className = 'text-xs font-semibold text-emerald-900';
            kembalianLabel.textContent = 'Uang Kembali';
            displayKembalian.className = 'text-sm font-bold text-emerald-700';
            displayKembalian.textContent = formatRupiah(selisih);
        } else {
            kembalianBox.className = 'p-3 rounded-lg bg-red-50 border border-red-200 flex items-center justify-between';
            kembalianLabel.className = 'text-xs font-semibold text-red-900';
            kembalianLabel.textContent = 'Kurang Bayar';
            displayKembalian.className = 'text-sm font-bold text-red-600';
            displayKembalian.textContent = formatRupiah(Math.abs(selisih));
        }
    }

    function toggleNomorMeja() {
        const tipe = document.querySelector('input[name="tipe_pesanan"]:checked')?.value || 'Dine-In';
        const container = document.getElementById('nomorMejaContainer');
        const input = document.getElementById('nomor_meja');
        if (tipe === 'Dine-In') {
            container.style.display = '';
            input.required = true;
            if (!input.value) input.value = 'M-01';
        } else {
            container.style.display = 'none';
            input.required = false;
            input.value = '';
        }
    }

    function validatePosForm(e) {
        if (cart.length === 0) {
            e.preventDefault();
            alert('Silakan pilih minimal 1 menu pesanan.');
            return false;
        }

        const tipe = document.querySelector('input[name="tipe_pesanan"]:checked')?.value;
        const meja = document.getElementById('nomor_meja').value.trim();
        if (tipe === 'Dine-In' && !meja) {
            e.preventDefault();
            alert('Nomor meja wajib diisi untuk pesanan Dine-In.');
            return false;
        }

        const uangDibayar = parseFloat(document.getElementById('uang_dibayar').value) || 0;
        if (uangDibayar < currentGrandTotal) {
            e.preventDefault();
            alert('Nominal uang dibayar kurang dari total tagihan.');
            return false;
        }

        return true;
    }

    document.addEventListener('DOMContentLoaded', function () {
        toggleNomorMeja();
        renderCart();
    });
</script>
@endpush
