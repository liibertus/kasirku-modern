<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with('category')->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', '%' . $search . '%')
                  ->orWhere('kode_produk', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->input('stock_filter') === 'low') {
            $query->where('stok', '<=', 10);
        } elseif ($request->input('stock_filter') === 'out') {
            $query->where('stok', '<=', 0);
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('nama_kategori')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $product = Product::create($request->validated());

        return redirect()->route('products.index')
            ->with('success', 'Produk ' . $product->nama_produk . ' (' . $product->kode_produk . ') berhasil ditambahkan.');
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()->route('products.index')
            ->with('success', 'Data produk ' . $product->nama_produk . ' berhasil diperbarui.');
    }

    public function adjustStock(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'adjustment_type' => ['required', 'in:add,subtract,set'],
            'jumlah' => ['required', 'integer', 'min:0'],
        ], [
            'jumlah.required' => 'Jumlah stok wajib diisi.',
            'jumlah.min' => 'Jumlah tidak boleh negatif.',
        ]);

        $current = $product->stok;
        $amount = (int) $validated['jumlah'];

        $newStock = match ($validated['adjustment_type']) {
            'add' => $current + $amount,
            'subtract' => max(0, $current - $amount),
            'set' => $amount,
        };

        $product->update(['stok' => $newStock]);

        return redirect()->route('products.index')
            ->with('success', 'Stok ' . $product->nama_produk . ' berhasil diperbarui dari ' . $current . ' menjadi ' . $newStock . ' ' . $product->unit . '.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $nama = $product->nama_produk;
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk ' . $nama . ' berhasil dihapus.');
    }
}
