<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $categories = Category::aktif()
            ->with(['products' => fn ($q) => $q->orderBy('nama_produk')])
            ->orderBy('nama_kategori')
            ->get();

        $products = Product::with('category')
            ->whereHas('category', fn ($q) => $q->where('status', 'aktif'))
            ->orderBy('nama_produk')
            ->get();

        $nextInvoicePreview = Order::generateInvoiceNumber();

        return view('pos.index', compact('categories', 'products', 'nextInvoicePreview'));
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $order = DB::transaction(function () use ($validated) {
                $invoiceNumber = Order::generateInvoiceNumber();

                $rawItems = $validated['items'];
                $totalSubtotal = 0.0;
                $preparedDetails = [];

                $productIds = collect($rawItems)->pluck('product_id')->unique()->values()->all();
                $lockedProducts = Product::whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $requestedQtyByProduct = [];
                foreach ($rawItems as $item) {
                    $pid = (int) $item['product_id'];
                    $qty = (int) $item['kuantiti'];
                    $requestedQtyByProduct[$pid] = ($requestedQtyByProduct[$pid] ?? 0) + $qty;
                }

                foreach ($requestedQtyByProduct as $pid => $totalRequestedQty) {
                    $product = $lockedProducts->get($pid);
                    if (! $product) {
                        throw ValidationException::withMessages([
                            'items' => 'Produk dengan ID #' . $pid . ' tidak ditemukan.',
                        ]);
                    }

                    if ($product->stok < $totalRequestedQty) {
                        throw ValidationException::withMessages([
                            'items' => 'Stok produk ' . $product->nama_produk . ' tidak mencukupi (Tersedia: ' . $product->stok . ' ' . $product->unit . ', Diminta: ' . $totalRequestedQty . ' ' . $product->unit . ').',
                        ]);
                    }
                }

                foreach ($rawItems as $item) {
                    $product = $lockedProducts->get((int) $item['product_id']);
                    $qty = (int) $item['kuantiti'];
                    $hargaSatuan = (float) $product->harga_jual;
                    $subtotalBaris = round($hargaSatuan * $qty, 2);
                    $totalSubtotal += $subtotalBaris;

                    $preparedDetails[] = [
                        'product_id' => $product->id,
                        'harga_satuan' => $hargaSatuan,
                        'kuantiti' => $qty,
                        'subtotal_baris' => $subtotalBaris,
                        'catatan_khusus' => ! empty($item['catatan_khusus']) ? trim($item['catatan_khusus']) : null,
                    ];
                }

                foreach ($requestedQtyByProduct as $pid => $totalRequestedQty) {
                    $product = $lockedProducts->get($pid);
                    $product->decrement('stok', $totalRequestedQty);
                }

                $diskonNominal = min((float) ($validated['diskon_nominal'] ?? 0), $totalSubtotal);
                $dpp = max(0.0, $totalSubtotal - $diskonNominal);
                $pajakNominal = round($dpp * 0.10, 2);
                $grandTotal = round($dpp + $pajakNominal, 2);

                $uangDibayar = (float) $validated['uang_dibayar'];
                if ($uangDibayar < $grandTotal) {
                    throw ValidationException::withMessages([
                        'uang_dibayar' => 'Nominal uang dibayar (Rp ' . number_format($uangDibayar, 0, ',', '.') . ') kurang dari total tagihan (Rp ' . number_format($grandTotal, 0, ',', '.') . ').',
                    ]);
                }

                $uangKembali = round($uangDibayar - $grandTotal, 2);

                $newOrder = Order::create([
                    'invoice_number' => $invoiceNumber,
                    'user_id' => auth()->id(),
                    'nama_pelanggan' => $validated['nama_pelanggan'] ?: 'Pelanggan Umum',
                    'tipe_pesanan' => $validated['tipe_pesanan'],
                    'nomor_meja' => $validated['tipe_pesanan'] === 'Dine-In' ? $validated['nomor_meja'] : null,
                    'total_subtotal' => $totalSubtotal,
                    'pajak_nominal' => $pajakNominal,
                    'diskon_nominal' => $diskonNominal,
                    'grand_total' => $grandTotal,
                    'metode_bayar' => $validated['metode_bayar'],
                    'uang_dibayar' => $uangDibayar,
                    'uang_kembali' => $uangKembali,
                    'status' => $validated['status'] ?? 'Selesai',
                ]);

                foreach ($preparedDetails as $detail) {
                    $detail['order_id'] = $newOrder->id;
                    OrderDetail::create($detail);
                }

                return $newOrder;
            });

            return redirect()->route('orders.receipt', $order)
                ->with('success', 'Transaksi ' . $order->invoice_number . ' berhasil disimpan.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Transaksi gagal diproses: ' . $e->getMessage());
        }
    }
}
