<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $order->invoice_number }} - Titik Temu Kopi</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f1f5f9;
        }
        @media print {
            body {
                background-color: #ffffff;
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .receipt-card {
                box-shadow: none !important;
                border: none !important;
                width: 80mm !important;
                max-width: 80mm !important;
                margin: 0 auto !important;
                padding: 4mm !important;
            }
        }
    </style>
</head>
<body class="py-8 px-4">

    <div class="no-print max-w-sm mx-auto mb-4 flex items-center justify-between gap-2 bg-white p-3 rounded-xl border border-slate-200 shadow-xs">
        <a href="{{ route('pos.index') }}" class="px-3 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold transition">
            + Transaksi Baru
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('orders.index') }}" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">
                Data Pesanan
            </a>
            <button type="button" onclick="window.print()" class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                Cetak Struk
            </button>
        </div>
    </div>

    <div class="receipt-card max-w-sm mx-auto bg-white p-6 rounded-xl shadow-xs border border-slate-200 text-slate-900 text-xs leading-relaxed">
        <div class="text-center border-b border-dashed border-slate-300 pb-3 mb-3">
            <h1 class="text-base font-bold uppercase">Titik Temu Kopi</h1>
            <p class="text-[11px] text-slate-500">Jl. Jend. Sudirman No. 45, Padang</p>
            <p class="text-[11px] text-slate-500">Telp: (0751) 890-123</p>
        </div>

        <div class="space-y-1 text-[11px] border-b border-dashed border-slate-300 pb-3 mb-3">
            <div class="flex justify-between">
                <span class="text-slate-500">No. Nota</span>
                <strong class="font-semibold">{{ $order->invoice_number }}</strong>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Tanggal</span>
                <span>{{ $order->created_at?->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Kasir</span>
                <span>{{ $order->user?->nama_lengkap ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Pelanggan</span>
                <span>{{ $order->nama_pelanggan ?: 'Umum' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Layanan</span>
                <strong class="font-semibold">{{ $order->tipe_pesanan }} {{ $order->nomor_meja ? '(Meja ' . $order->nomor_meja . ')' : '' }}</strong>
            </div>
        </div>

        <div class="space-y-2 border-b border-dashed border-slate-300 pb-3 mb-3">
            @foreach($order->details as $detail)
                <div>
                    <div class="font-semibold text-slate-900">{{ $detail->product?->nama_produk ?? 'Menu' }}</div>
                    <div class="flex justify-between text-[11px] text-slate-600">
                        <span>{{ $detail->kuantiti }} x Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</span>
                        <span class="font-medium text-slate-900">Rp {{ number_format($detail->subtotal_baris, 0, ',', '.') }}</span>
                    </div>
                    @if($detail->catatan_khusus)
                        <div class="text-[10px] text-slate-500 italic">Catatan: {{ $detail->catatan_khusus }}</div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="space-y-1 text-[11px] border-b border-dashed border-slate-300 pb-3 mb-3">
            <div class="flex justify-between">
                <span class="text-slate-500">Subtotal</span>
                <span>Rp {{ number_format($order->total_subtotal, 0, ',', '.') }}</span>
            </div>
            @if($order->diskon_nominal > 0)
                <div class="flex justify-between">
                    <span class="text-slate-500">Diskon</span>
                    <span>- Rp {{ number_format($order->diskon_nominal, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between">
                <span class="text-slate-500">Pajak (10%)</span>
                <span>Rp {{ number_format($order->pajak_nominal, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm font-bold pt-1 border-t border-slate-200">
                <span>Total</span>
                <span>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between pt-1">
                <span class="text-slate-500">Bayar ({{ $order->metode_bayar }})</span>
                <span>Rp {{ number_format($order->uang_dibayar, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between font-semibold">
                <span>Kembali</span>
                <span>Rp {{ number_format($order->uang_kembali, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="text-center text-[11px] text-slate-500 space-y-0.5">
            <p class="font-semibold text-slate-700">Terima kasih atas kunjungan Anda</p>
            <p>Titik Temu Kopi</p>
        </div>
    </div>

</body>
</html>
