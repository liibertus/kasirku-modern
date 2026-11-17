<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $showTrashed = $request->boolean('trashed') && auth()->user()->isAdmin();

        $query = Order::with(['user', 'details.product'])
            ->when($showTrashed, fn ($q) => $q->onlyTrashed())
            ->latest();

        if (auth()->user()->isKasir()) {
            $query->where('user_id', auth()->id());
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', '%' . $search . '%')
                  ->orWhere('nama_pelanggan', 'like', '%' . $search . '%')
                  ->orWhere('nomor_meja', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('tipe_pesanan')) {
            $query->where('tipe_pesanan', $request->input('tipe_pesanan'));
        }

        if ($request->filled('metode_bayar')) {
            $query->where('metode_bayar', $request->input('metode_bayar'));
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->input('tanggal'));
        }

        $orders = $query->paginate(12)->withQueryString();
        $trashedCount = auth()->user()->isAdmin() ? Order::onlyTrashed()->count() : 0;

        return view('orders.index', compact('orders', 'showTrashed', 'trashedCount'));
    }

    public function show(int $id): View
    {
        $order = Order::withTrashed()
            ->with(['user', 'details.product.category'])
            ->findOrFail($id);

        if (auth()->user()->isKasir() && $order->user_id !== auth()->id()) {
            abort(403, 'Anda hanya dapat melihat detail transaksi yang Anda tangani.');
        }

        return view('orders.show', compact('order'));
    }

    public function receipt(Order $order): View
    {
        $order->load(['user', 'details.product']);

        if (auth()->user()->isKasir() && $order->user_id !== auth()->id()) {
            abort(403, 'Anda hanya dapat mencetak struk transaksi yang Anda tangani.');
        }

        return view('orders.receipt', compact('order'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $validated = $request->validated();
        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        DB::transaction(function () use ($order, $oldStatus, $newStatus, $validated) {
            $order->load('details');

            if ($oldStatus !== 'Dibatalkan' && $newStatus === 'Dibatalkan') {
                foreach ($order->details as $detail) {
                    Product::where('id', $detail->product_id)
                        ->lockForUpdate()
                        ->increment('stok', $detail->kuantiti);
                }
            }

            if ($oldStatus === 'Dibatalkan' && $newStatus !== 'Dibatalkan') {
                foreach ($order->details as $detail) {
                    $product = Product::where('id', $detail->product_id)->lockForUpdate()->first();
                    if (! $product || $product->stok < $detail->kuantiti) {
                        throw ValidationException::withMessages([
                            'status' => 'Tidak dapat mengubah status dari Dibatalkan karena stok ' . ($product->nama_produk ?? 'Produk') . ' tidak mencukupi.',
                        ]);
                    }
                    $product->decrement('stok', $detail->kuantiti);
                }
            }

            $order->update([
                'status' => $newStatus,
                'nomor_meja' => $validated['nomor_meja'] ?? $order->nomor_meja,
                'metode_bayar' => $validated['metode_bayar'] ?? $order->metode_bayar,
            ]);
        });

        return back()->with('success', 'Status pesanan ' . $order->invoice_number . ' diperbarui menjadi ' . $newStatus . '.');
    }

    public function destroy(Request $request, Order $order): RedirectResponse
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang dapat mengarsipkan pesanan.');
        }

        $request->validate([
            'admin_password' => ['required', 'string'],
        ], [
            'admin_password.required' => 'Password Administrator wajib diisi untuk konfirmasi.',
        ]);

        if (! Hash::check($request->input('admin_password'), auth()->user()->password)) {
            return back()->with('error', 'Konfirmasi gagal: Password Administrator salah.');
        }

        DB::transaction(function () use ($order) {
            if ($order->status !== 'Dibatalkan') {
                $order->load('details');
                foreach ($order->details as $detail) {
                    Product::where('id', $detail->product_id)
                        ->lockForUpdate()
                        ->increment('stok', $detail->kuantiti);
                }
                $order->update(['status' => 'Dibatalkan']);
            }

            $order->delete();
        });

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan ' . $order->invoice_number . ' telah dipindahkan ke Arsip.');
    }

    public function restore(int $id): RedirectResponse
    {
        $order = Order::onlyTrashed()->findOrFail($id);
        $order->restore();

        return redirect()->route('orders.index', ['trashed' => 1])
            ->with('success', 'Pesanan ' . $order->invoice_number . ' berhasil dipulihkan dari Arsip.');
    }

    public function forceDelete(Request $request, int $id): RedirectResponse
    {
        $order = Order::onlyTrashed()->findOrFail($id);
        $invoice = $order->invoice_number;
        $order->forceDelete();

        return redirect()->route('orders.index', ['trashed' => 1])
            ->with('success', 'Pesanan ' . $invoice . ' berhasil dihapus permanen.');
    }
}
