@extends('layouts.app')

@section('title', 'Kategori Menu')
@section('page_title', 'Kategori Menu')
@section('page_subtitle', 'Kelola kategori produk kafe')

@section('content')
<div class="space-y-5">

    <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <form action="{{ route('categories.index') }}" method="GET" class="flex flex-wrap items-end gap-3 flex-1">
            <div class="w-full sm:w-64">
                <label class="block text-xs font-medium text-slate-600 mb-1">Cari Kategori</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama kategori..."
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs outline-none focus:border-amber-700">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                <select name="status" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold">Cari</button>
            <a href="{{ route('categories.index') }}" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">Reset</a>
        </form>

        <button type="button" onclick="openCreateCategoryModal()"
                class="px-4 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold transition">
            + Tambah Kategori
        </button>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                        <th class="py-3.5 px-5">No</th>
                        <th class="py-3.5 px-4">Nama Kategori</th>
                        <th class="py-3.5 px-4">Slug</th>
                        <th class="py-3.5 px-4 text-center">Jumlah Produk</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($categories as $idx => $category)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3.5 px-5 text-xs text-slate-500">{{ $categories->firstItem() + $idx }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900 text-xs">{{ $category->nama_kategori }}</td>
                            <td class="py-3.5 px-4 text-xs text-slate-500">{{ $category->slug }}</td>
                            <td class="py-3.5 px-4 text-center text-xs font-medium text-slate-700">
                                {{ $category->products_count }} produk
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $category->status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ ucfirst($category->status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right space-x-1">
                                <form action="{{ route('categories.toggle-status', $category->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">
                                        {{ $category->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <button type="button" onclick='openEditCategoryModal(@json($category))'
                                        class="px-2.5 py-1 rounded bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-medium">
                                    Edit
                                </button>
                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus kategori ini?')">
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
                            <td colspan="6" class="py-8 text-center text-slate-500 text-sm">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-200">
            {{ $categories->links() }}
        </div>
    </div>
</div>
<div id="categoryModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-lg border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 id="categoryModalTitle" class="text-base font-bold text-slate-900">Tambah Kategori</h3>
            <button type="button" onclick="closeCategoryModal()" class="text-slate-400 hover:text-slate-700 font-bold">&times;</button>
        </div>
        <form id="categoryForm" method="POST" action="{{ route('categories.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" id="categoryFormMethod" name="_method" value="POST">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Nama Kategori</label>
                <input type="text" id="cat_nama_kategori" name="nama_kategori" required oninput="autoSlug(this.value)"
                       placeholder="Contoh: Minuman Dingin"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Slug</label>
                <input type="text" id="cat_slug" name="slug" required placeholder="minuman-dingin"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Status</label>
                <select id="cat_status" name="status" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeCategoryModal()" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function autoSlug(val) {
        document.getElementById('cat_slug').value = val.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-');
    }
    function openCreateCategoryModal() {
        document.getElementById('categoryModalTitle').textContent = 'Tambah Kategori';
        document.getElementById('categoryForm').action = "{{ route('categories.store') }}";
        document.getElementById('categoryFormMethod').value = 'POST';
        document.getElementById('cat_nama_kategori').value = '';
        document.getElementById('cat_slug').value = '';
        document.getElementById('cat_status').value = 'aktif';
        document.getElementById('categoryModal').classList.remove('hidden');
    }
    function openEditCategoryModal(cat) {
        document.getElementById('categoryModalTitle').textContent = 'Edit Kategori';
        document.getElementById('categoryForm').action = '/categories/' + cat.id;
        document.getElementById('categoryFormMethod').value = 'PUT';
        document.getElementById('cat_nama_kategori').value = cat.nama_kategori;
        document.getElementById('cat_slug').value = cat.slug;
        document.getElementById('cat_status').value = cat.status;
        document.getElementById('categoryModal').classList.remove('hidden');
    }
    function closeCategoryModal() {
        document.getElementById('categoryModal').classList.add('hidden');
    }
</script>
@endsection
