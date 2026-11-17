@extends('layouts.app')

@section('title', 'Data Produk')
@section('page_title', 'Data Produk')
@section('page_subtitle', 'Kelola daftar menu, harga modal, harga jual, dan stok')

@section('content')
<div class="space-y-5">

    <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <form action="{{ route('products.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 flex-1">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Cari Produk</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau kode produk..."
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs outline-none focus:border-amber-700">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Kategori</label>
                <select name="category_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Stok</label>
                <select name="stock_filter" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                    <option value="">Semua Stok</option>
                    <option value="low" {{ request('stock_filter') === 'low' ? 'selected' : '' }}>Stok Menipis (&le; 10)</option>
                    <option value="out" {{ request('stock_filter') === 'out' ? 'selected' : '' }}>Stok Habis (0)</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="px-4 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold">Cari</button>
                <a href="{{ route('products.index') }}" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">Reset</a>
            </div>
        </form>

        <button type="button" onclick="openCreateProductModal()"
                class="px-4 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold transition shrink-0">
            + Tambah Produk
        </button>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                        <th class="py-3.5 px-5">Kode</th>
                        <th class="py-3.5 px-4">Nama Produk</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4 text-right">Harga Modal</th>
                        <th class="py-3.5 px-4 text-right">Harga Jual</th>
                        <th class="py-3.5 px-4 text-center">Stok</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3.5 px-5 text-xs font-medium text-slate-600">
                                {{ $product->kode_produk }}
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900 text-xs">
                                {{ $product->nama_produk }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                {{ $product->category?->nama_kategori ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-right text-xs text-slate-600">
                                Rp {{ number_format($product->harga_pokok, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-semibold text-xs text-slate-900">
                                Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $product->stok <= 5 ? 'bg-red-50 text-red-700' : ($product->stok <= 10 ? 'bg-amber-50 text-amber-800' : 'bg-emerald-50 text-emerald-700') }}">
                                    {{ $product->stok }} {{ $product->unit }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right space-x-1 whitespace-nowrap">
                                <button type="button"
                                        onclick='openStockModal(@json($product))'
                                        class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">
                                    Atur Stok
                                </button>
                                <button type="button"
                                        onclick='openEditProductModal(@json($product))'
                                        class="px-2.5 py-1 rounded bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-medium">
                                    Edit
                                </button>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-500 text-sm">Tidak ada produk ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-200">
            {{ $products->links() }}
        </div>
    </div>
</div>
<div id="productModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-lg border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 id="productModalTitle" class="text-base font-bold text-slate-900">Tambah Produk</h3>
            <button type="button" onclick="closeProductModal()" class="text-slate-400 hover:text-slate-700 font-bold">&times;</button>
        </div>
        <form id="productForm" method="POST" action="{{ route('products.store') }}" class="space-y-3.5">
            @csrf
            <input type="hidden" id="productFormMethod" name="_method" value="POST">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Kategori</label>
                    <select id="prod_category_id" name="category_id" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Kode Produk</label>
                    <input type="text" id="prod_kode_produk" name="kode_produk" required placeholder="TTK-SIG-005"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold uppercase">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Nama Produk</label>
                <input type="text" id="prod_nama_produk" name="nama_produk" required placeholder="Contoh: Kopi Susu Aren"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Harga Modal (Rp)</label>
                    <input type="number" id="prod_harga_pokok" name="harga_pokok" required min="0" step="100"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Harga Jual (Rp)</label>
                    <input type="number" id="prod_harga_jual" name="harga_jual" required min="0" step="100"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Stok</label>
                    <input type="number" id="prod_stok" name="stok" required min="0"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Satuan</label>
                    <input type="text" id="prod_unit" name="unit" required value="Cup" placeholder="Cup / Porsi / Pcs"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeProductModal()" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>
<div id="stockModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-lg border border-slate-200">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-base font-bold text-slate-900">Atur Stok Produk</h3>
            <button type="button" onclick="closeStockModal()" class="text-slate-400 hover:text-slate-700 font-bold">&times;</button>
        </div>
        <p id="stockModalProductName" class="text-xs font-semibold text-slate-700 mb-4"></p>
        <form id="stockForm" method="POST" class="space-y-3.5">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Jenis Perubahan</label>
                <select name="adjustment_type" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                    <option value="add">Tambah Stok</option>
                    <option value="subtract">Kurangi Stok</option>
                    <option value="set">Atur Jumlah Stok Baru</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Jumlah</label>
                <input type="number" name="jumlah" required min="0" value="10"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeStockModal()" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold">Simpan Stok</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCreateProductModal() {
        document.getElementById('productModalTitle').textContent = 'Tambah Produk';
        document.getElementById('productForm').action = "{{ route('products.store') }}";
        document.getElementById('productFormMethod').value = 'POST';
        document.getElementById('prod_kode_produk').value = 'TTK-MNU-' + Math.floor(100 + Math.random() * 900);
        document.getElementById('prod_nama_produk').value = '';
        document.getElementById('prod_harga_pokok').value = '';
        document.getElementById('prod_harga_jual').value = '';
        document.getElementById('prod_stok').value = 25;
        document.getElementById('prod_unit').value = 'Cup';
        document.getElementById('productModal').classList.remove('hidden');
    }

    function openEditProductModal(product) {
        document.getElementById('productModalTitle').textContent = 'Edit Produk';
        document.getElementById('productForm').action = '/products/' + product.id;
        document.getElementById('productFormMethod').value = 'PUT';
        document.getElementById('prod_category_id').value = product.category_id;
        document.getElementById('prod_kode_produk').value = product.kode_produk;
        document.getElementById('prod_nama_produk').value = product.nama_produk;
        document.getElementById('prod_harga_pokok').value = parseFloat(product.harga_pokok);
        document.getElementById('prod_harga_jual').value = parseFloat(product.harga_jual);
        document.getElementById('prod_stok').value = product.stok;
        document.getElementById('prod_unit').value = product.unit;
        document.getElementById('productModal').classList.remove('hidden');
    }

    function closeProductModal() {
        document.getElementById('productModal').classList.add('hidden');
    }

    function openStockModal(product) {
        document.getElementById('stockModalProductName').textContent = product.nama_produk + ' (Stok saat ini: ' + product.stok + ' ' + product.unit + ')';
        document.getElementById('stockForm').action = '/products/' + product.id + '/adjust-stock';
        document.getElementById('stockModal').classList.remove('hidden');
    }

    function closeStockModal() {
        document.getElementById('stockModal').classList.add('hidden');
    }
</script>
@endsection
