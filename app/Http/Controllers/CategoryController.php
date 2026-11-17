<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Category::withCount('products')->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_kategori', 'like', '%' . $search . '%')
                  ->orWhere('slug', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $categories = $query->paginate(10)->withQueryString();

        return view('categories.index', compact('categories'));
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $category = Category::create($request->validated());

        return redirect()->route('categories.index')
            ->with('success', 'Kategori ' . $category->nama_kategori . ' berhasil ditambahkan.');
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('categories.index')
            ->with('success', 'Kategori ' . $category->nama_kategori . ' berhasil diperbarui.');
    }

    public function toggleStatus(Category $category): RedirectResponse
    {
        $newStatus = $category->status === 'aktif' ? 'nonaktif' : 'aktif';
        $category->update(['status' => $newStatus]);

        return redirect()->route('categories.index')
            ->with('success', 'Status kategori ' . $category->nama_kategori . ' diubah menjadi ' . ucfirst($newStatus) . '.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $nama = $category->nama_kategori;
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori ' . $nama . ' berhasil dihapus.');
    }
}
