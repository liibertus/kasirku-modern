<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - Titik Temu Kopi</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-slate-100 p-6 text-slate-900">
    <div class="no-print max-w-6xl mx-auto mb-4 flex items-center justify-between bg-white border border-slate-200 px-5 py-3 rounded-xl">
        <span class="text-xs font-semibold text-slate-700">Cetak Laporan Penjualan</span>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="px-4 py-1.5 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold">Cetak</button>
            <a href="{{ route('reports.index', request()->query()) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">Tutup</a>
        </div>
    </div>

    <div class="max-w-6xl mx-auto bg-white p-8 rounded-xl border border-slate-200">
        <div class="border-b border-slate-300 pb-4 mb-5 flex items-start justify-between">
            <div>
                <h1 class="text-lg font-bold">Titik Temu Kopi - Laporan Penjualan</h1>
                <p class="text-xs text-slate-600 mt-1">
                    Periode: <strong>{{ $filters['start_date'] ?: 'Awal' }}</strong> s/d <strong>{{ $filters['end_date'] ?: 'Sekarang' }}</strong> &bull;
                    Kategori: <strong>{{ $filters['category_name'] }}</strong> &bull;
                    Pembayaran: <strong>{{ $filters['metode_bayar'] ?: 'Semua' }}</strong>
                </p>
            </div>
            <div class="text-right text-xs text-slate-500">
                <p>Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-4 gap-3 mb-5 text-xs">
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
                <span class="text-slate-500 block">Omset Kotor</span>
                <strong class="text-sm">Rp {{ number_format($summary['omset_bruto'], 0, ',', '.') }}</strong>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
                <span class="text-slate-500 block">Total Diskon</span>
                <strong class="text-sm text-red-600">- Rp {{ number_format($summary['total_diskon'], 0, ',', '.') }}</strong>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
                <span class="text-slate-500 block">Total Pajak (10%)</span>
                <strong class="text-sm">Rp {{ number_format($summary['total_pajak'], 0, ',', '.') }}</strong>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
                <span class="text-slate-700 block font-semibold">Total Pendapatan Bersih</span>
                <strong class="text-sm text-amber-800">Rp {{ number_format($summary['omset_bersih'], 0, ',', '.') }}</strong>
            </div>
        </div>

        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-100 text-slate-800">
                    <th class="py-2 px-2 border border-slate-300">No</th>
                    <th class="py-2 px-2 border border-slate-300">No. Nota</th>
                    <th class="py-2 px-2 border border-slate-300">Waktu</th>
                    <th class="py-2 px-2 border border-slate-300">Kasir</th>
                    <th class="py-2 px-2 border border-slate-300">Layanan</th>
                    <th class="py-2 px-2 border border-slate-300">Pembayaran</th>
                    <th class="py-2 px-2 border border-slate-300 text-right">Subtotal</th>
                    <th class="py-2 px-2 border border-slate-300 text-right">Diskon</th>
                    <th class="py-2 px-2 border border-slate-300 text-right">Pajak</th>
                    <th class="py-2 px-2 border border-slate-300 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $idx => $order)
                    <tr>
                        <td class="py-1.5 px-2 border border-slate-300">{{ $idx + 1 }}</td>
                        <td class="py-1.5 px-2 border border-slate-300 font-semibold">{{ $order->invoice_number }}</td>
                        <td class="py-1.5 px-2 border border-slate-300">{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="py-1.5 px-2 border border-slate-300">{{ $order->user?->nama_lengkap ?? '-' }}</td>
                        <td class="py-1.5 px-2 border border-slate-300">{{ $order->tipe_pesanan }} {{ $order->nomor_meja ? '(' . $order->nomor_meja . ')' : '' }}</td>
                        <td class="py-1.5 px-2 border border-slate-300">{{ $order->metode_bayar }}</td>
                        <td class="py-1.5 px-2 border border-slate-300 text-right">Rp {{ number_format($order->total_subtotal, 0, ',', '.') }}</td>
                        <td class="py-1.5 px-2 border border-slate-300 text-right">Rp {{ number_format($order->diskon_nominal, 0, ',', '.') }}</td>
                        <td class="py-1.5 px-2 border border-slate-300 text-right">Rp {{ number_format($order->pajak_nominal, 0, ',', '.') }}</td>
                        <td class="py-1.5 px-2 border border-slate-300 text-right font-bold">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
