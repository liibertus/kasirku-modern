<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 11pt; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333333; padding: 6px 8px; }
        th { background-color: #78350f; color: #ffffff; font-weight: bold; }
        .num { text-align: right; mso-number-format:"\#\,\#\#0"; }
        .title { font-size: 14pt; font-weight: bold; background-color: #1c1917; color: #ffffff; }
        .summary { background-color: #f5f5f4; font-weight: bold; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="12" class="title">LAPORAN TRANSAKSI PENJUALAN - KAFE TITIK TEMU KOPI</td>
        </tr>
        <tr>
            <td colspan="12">
                Periode: {{ $filters['start_date'] ?: 'Awal' }} s/d {{ $filters['end_date'] ?: 'Sekarang' }} |
                Kategori: {{ $filters['category_name'] }} |
                Metode Bayar: {{ $filters['metode_bayar'] ?: 'Semua' }} |
                Status: {{ $filters['status'] ?: 'Semua' }}
            </td>
        </tr>
        <tr><td colspan="12"></td></tr>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Faktur</th>
                <th>Tanggal &amp; Waktu</th>
                <th>Kasir</th>
                <th>Pelanggan</th>
                <th>Tipe Pesanan</th>
                <th>No. Meja</th>
                <th>Metode Bayar</th>
                <th>Daftar Item</th>
                <th>Subtotal (Rp)</th>
                <th>Diskon (Rp)</th>
                <th>Pajak 10% (Rp)</th>
                <th>Grand Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $idx => $order)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $order->invoice_number }}</td>
                    <td>{{ $order->created_at?->format('Y-m-d H:i') }}</td>
                    <td>{{ $order->user?->nama_lengkap ?? '-' }}</td>
                    <td>{{ $order->nama_pelanggan ?: 'Umum' }}</td>
                    <td>{{ $order->tipe_pesanan }}</td>
                    <td>{{ $order->nomor_meja ?: '-' }}</td>
                    <td>{{ $order->metode_bayar }}</td>
                    <td>
                        @foreach($order->details as $d)
                            {{ $d->product?->nama_produk ?? 'Menu' }} (x{{ $d->kuantiti }}){{ !$loop->last ? ', ' : '' }}
                        @endforeach
                    </td>
                    <td class="num">{{ (float) $order->total_subtotal }}</td>
                    <td class="num">{{ (float) $order->diskon_nominal }}</td>
                    <td class="num">{{ (float) $order->pajak_nominal }}</td>
                    <td class="num">{{ (float) $order->grand_total }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="summary">
                <td colspan="9" style="text-align:right;">TOTAL KESELURUHAN</td>
                <td class="num">{{ (float) $summary['omset_bruto'] }}</td>
                <td class="num">{{ (float) $summary['total_diskon'] }}</td>
                <td class="num">{{ (float) $summary['total_pajak'] }}</td>
                <td class="num">{{ (float) $summary['omset_bersih'] }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
