<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Services\PdfExportService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    protected function buildReportData(Request $request): array
    {
        $startDate = $request->input('start_date', Carbon::now()->subDays(7)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $categoryId = $request->input('category_id');
        $metodeBayar = $request->input('metode_bayar');
        $status = $request->input('status', 'Selesai');

        $query = Order::with(['user', 'details.product.category'])
            ->when($startDate, fn ($q) => $q->whereDate('created_at', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('created_at', '<=', $endDate))
            ->when($metodeBayar, fn ($q) => $q->where('metode_bayar', $metodeBayar))
            ->when($status && $status !== 'Semua', fn ($q) => $q->where('status', $status))
            ->when($categoryId, function ($q) use ($categoryId) {
                $q->whereHas('details.product', fn ($pq) => $pq->where('category_id', $categoryId));
            })
            ->orderByDesc('created_at');

        $orders = $query->get();

        $omsetBruto = (float) $orders->sum('total_subtotal');
        $totalDiskon = (float) $orders->sum('diskon_nominal');
        $totalPajak = (float) $orders->sum('pajak_nominal');
        $omsetBersih = (float) $orders->sum('grand_total');

        $totalHpp = 0.0;
        $totalItemTerjual = 0;

        foreach ($orders as $order) {
            foreach ($order->details as $detail) {
                if ($categoryId && (int) ($detail->product?->category_id) !== (int) $categoryId) {
                    continue;
                }
                $hppUnit = (float) ($detail->product?->harga_pokok ?? 0);
                $totalHpp += ($hppUnit * $detail->kuantiti);
                $totalItemTerjual += $detail->kuantiti;
            }
        }

        $pendapatanTanpaPajak = max(0, $omsetBruto - $totalDiskon);
        $labaKotor = $pendapatanTanpaPajak - $totalHpp;

        $selectedCategory = $categoryId ? Category::find($categoryId) : null;

        $summary = [
            'total_orders' => $orders->count(),
            'total_items' => $totalItemTerjual,
            'omset_bruto' => $omsetBruto,
            'total_diskon' => $totalDiskon,
            'total_pajak' => $totalPajak,
            'omset_bersih' => $omsetBersih,
            'total_hpp' => $totalHpp,
            'laba_kotor' => $labaKotor,
        ];

        $filters = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'category_id' => $categoryId,
            'category_name' => $selectedCategory ? $selectedCategory->nama_kategori : 'Semua Kategori',
            'metode_bayar' => $metodeBayar,
            'status' => $status,
        ];

        return [$orders, $summary, $filters];
    }

    public function index(Request $request): View
    {
        [$orders, $summary, $filters] = $this->buildReportData($request);
        $categories = Category::orderBy('nama_kategori')->get();

        return view('reports.index', compact('orders', 'summary', 'filters', 'categories'));
    }

    public function exportPdf(Request $request, PdfExportService $pdfService): Response
    {
        [$orders, $summary, $filters] = $this->buildReportData($request);

        $pdfBinary = $pdfService->generateSalesReportPdf($orders, $summary, $filters);
        $filename = 'Laporan_Penjualan_' . ($filters['start_date'] ?: 'all') . '_sd_' . ($filters['end_date'] ?: 'all') . '.pdf';

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    public function print(Request $request): View
    {
        [$orders, $summary, $filters] = $this->buildReportData($request);

        return view('reports.print', compact('orders', 'summary', 'filters'));
    }

    public function exportExcel(Request $request): Response
    {
        [$orders, $summary, $filters] = $this->buildReportData($request);
        $filename = 'Laporan_Penjualan_' . ($filters['start_date'] ?: 'all') . '_sd_' . ($filters['end_date'] ?: 'all') . '.xls';

        $content = view('reports.excel', compact('orders', 'summary', 'filters'))->render();

        return response($content, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        [$orders, $summary, $filters] = $this->buildReportData($request);
        $filename = 'Laporan_Penjualan_' . ($filters['start_date'] ?: 'all') . '_sd_' . ($filters['end_date'] ?: 'all') . '.csv';

        return response()->streamDownload(function () use ($orders, $summary, $filters) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['LAPORAN TRANSAKSI PENJUALAN - TITIK TEMU KOPI']);
            fputcsv($handle, [
                'Periode',
                ($filters['start_date'] ?: 'Awal') . ' s/d ' . ($filters['end_date'] ?: 'Sekarang'),
                'Kategori',
                $filters['category_name'],
                'Metode Bayar',
                $filters['metode_bayar'] ?: 'Semua',
            ]);
            fputcsv($handle, []);

            fputcsv($handle, [
                'No',
                'No. Nota',
                'Tanggal & Waktu',
                'Kasir',
                'Pelanggan',
                'Tipe Pesanan',
                'Nomor Meja',
                'Metode Bayar',
                'Status',
                'Item Pesanan',
                'Subtotal (Rp)',
                'Diskon (Rp)',
                'Pajak 10% (Rp)',
                'Total (Rp)',
                'Uang Dibayar (Rp)',
                'Uang Kembali (Rp)',
            ]);

            foreach ($orders as $index => $order) {
                $itemsText = $order->details->map(function ($d) {
                    $note = $d->catatan_khusus ? ' (' . $d->catatan_khusus . ')' : '';
                    return ($d->product?->nama_produk ?? 'Menu') . ' x' . $d->kuantiti . $note;
                })->implode('; ');

                fputcsv($handle, [
                    $index + 1,
                    $order->invoice_number,
                    $order->created_at?->format('Y-m-d H:i:s'),
                    $order->user?->nama_lengkap ?? '-',
                    $order->nama_pelanggan ?? '-',
                    $order->tipe_pesanan,
                    $order->nomor_meja ?? '-',
                    $order->metode_bayar,
                    $order->status,
                    $itemsText,
                    (float) $order->total_subtotal,
                    (float) $order->diskon_nominal,
                    (float) $order->pajak_nominal,
                    (float) $order->grand_total,
                    (float) $order->uang_dibayar,
                    (float) $order->uang_kembali,
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['RINGKASAN LAPORAN']);
            fputcsv($handle, ['Total Transaksi', $summary['total_orders']]);
            fputcsv($handle, ['Total Item Terjual', $summary['total_items']]);
            fputcsv($handle, ['Omset Kotor (Rp)', $summary['omset_bruto']]);
            fputcsv($handle, ['Total Diskon (Rp)', $summary['total_diskon']]);
            fputcsv($handle, ['Total Pajak 10% (Rp)', $summary['total_pajak']]);
            fputcsv($handle, ['Total Pendapatan Bersih (Rp)', $summary['omset_bersih']]);

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
