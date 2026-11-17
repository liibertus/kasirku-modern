@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan penjualan dan operasional harian')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl p-5 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-slate-900">Operasional Kasir</h2>
            <p class="text-sm text-slate-600 mt-0.5">
                Buat pesanan pelanggan baru untuk layanan Dine-In maupun Takeaway.
            </p>
        </div>
        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('pos.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-amber-700 hover:bg-amber-800 text-white font-semibold text-sm transition">
                <span>+ Buat Pesanan Baru</span>
            </a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm transition">
                    <span>Lihat Laporan</span>
                </a>
            @endif
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-5 border border-slate-200">
            <p class="text-xs font-medium text-slate-500">Omset Hari Ini</p>
            <h3 class="text-2xl font-bold text-slate-900 mt-1">
                Rp {{ number_format($omsetHariIni, 0, ',', '.') }}
            </h3>
            <p class="text-xs text-slate-500 mt-3 pt-3 border-t border-slate-100">
                Total keseluruhan: <strong class="text-slate-700">Rp {{ number_format($masterStats['total_omset_all'], 0, ',', '.') }}</strong>
            </p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200">
            <p class="text-xs font-medium text-slate-500">Pesanan Selesai Hari Ini</p>
            <h3 class="text-2xl font-bold text-slate-900 mt-1">
                {{ $pesananLunasHariIni }} <span class="text-sm font-normal text-slate-500">pesanan</span>
            </h3>
            <p class="text-xs text-slate-500 mt-3 pt-3 border-t border-slate-100">
                Sedang diproses: <strong class="text-amber-700">{{ $pesananDiprosesHariIni }}</strong> &bull; Total selesai: <strong class="text-slate-700">{{ $totalPesananLunas }}</strong>
            </p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200">
            <p class="text-xs font-medium text-slate-500">Menu Terlaris</p>
            <h3 class="text-base font-bold text-slate-900 mt-1.5 truncate" title="{{ $menuTerlaris?->product?->nama_produk ?? '-' }}">
                {{ $menuTerlaris?->product?->nama_produk ?? 'Belum ada data' }}
            </h3>
            <p class="text-xs text-slate-500 mt-3 pt-3 border-t border-slate-100">
                Terjual: <strong class="text-slate-700">{{ $menuTerlaris ? $menuTerlaris->total_terjual . ' ' . ($menuTerlaris->product?->unit ?? '') : '0' }}</strong>
            </p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200">
            <p class="text-xs font-medium text-slate-500">Stok Menipis</p>
            <h3 class="text-2xl font-bold {{ $lowStockProducts->count() > 0 ? 'text-red-600' : 'text-slate-900' }} mt-1">
                {{ $lowStockProducts->count() }} <span class="text-sm font-normal text-slate-500">produk</span>
            </h3>
            <div class="text-xs text-slate-500 mt-3 pt-3 border-t border-slate-100 flex items-center justify-between">
                <span>Batas stok &le; 10</span>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('products.index', ['stock_filter' => 'low']) }}" class="font-semibold text-amber-700 hover:underline">Lihat Produk &rarr;</a>
                @endif
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 p-5">
            <div class="mb-4">
                <h3 class="text-base font-bold text-slate-900">Grafik Penjualan 7 Hari Terakhir</h3>
                <p class="text-xs text-slate-500">Perbandingan omset harian dan jumlah transaksi selesai</p>
            </div>
            <div class="relative h-72 w-full">
                <canvas id="salesChart7Days"></canvas>
            </div>
        </div>
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-slate-900">Daftar Stok Menipis</h3>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('products.index', ['stock_filter' => 'low']) }}" class="text-xs font-semibold text-amber-700 hover:underline">Kelola</a>
                    @endif
                </div>

                @if($lowStockProducts->isEmpty())
                    <p class="text-xs text-slate-500 py-4 text-center">Semua stok produk mencukupi.</p>
                @else
                    <div class="divide-y divide-slate-100 max-h-44 overflow-y-auto custom-scrollbar">
                        @foreach($lowStockProducts as $prod)
                            <div class="py-2.5 flex items-center justify-between gap-2 text-xs">
                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-800 truncate">{{ $prod->nama_produk }}</p>
                                    <p class="text-slate-400">{{ $prod->kode_produk }}</p>
                                </div>
                                <span class="px-2 py-0.5 rounded font-semibold {{ $prod->stok <= 5 ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-800' }}">
                                    Sisa {{ $prod->stok }} {{ $prod->unit }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <h3 class="text-sm font-bold text-slate-900 mb-3">5 Menu Terlaris</h3>
                <div class="divide-y divide-slate-100">
                    @forelse($topProducts as $idx => $tp)
                        <div class="py-2.5 flex items-center justify-between gap-2 text-xs">
                            <span class="font-medium text-slate-800 truncate">{{ $idx + 1 }}. {{ $tp->product?->nama_produk ?? '-' }}</span>
                            <span class="font-semibold text-slate-700 shrink-0">{{ $tp->total_terjual }} {{ $tp->product?->unit ?? '' }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 py-3 text-center">Belum ada data penjualan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Transaksi Terbaru</h3>
                <p class="text-xs text-slate-500">Daftar pesanan terakhir yang masuk</p>
            </div>
            <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-amber-700 hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                        <th class="py-3 px-5">No. Nota</th>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Pelanggan</th>
                        <th class="py-3 px-4">Kasir</th>
                        <th class="py-3 px-4">Pembayaran</th>
                        <th class="py-3 px-4 text-right">Total</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-5 font-semibold text-xs text-amber-800">
                                <a href="{{ route('orders.show', $order->id) }}" class="hover:underline">{{ $order->invoice_number }}</a>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">
                                {{ $order->created_at?->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-3 px-4 text-xs">
                                <p class="font-semibold text-slate-800">{{ $order->nama_pelanggan ?: 'Pelanggan Umum' }}</p>
                                <span class="text-slate-500">{{ $order->tipe_pesanan }} {{ $order->nomor_meja ? '• Meja ' . $order->nomor_meja : '' }}</span>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">
                                {{ $order->user?->nama_lengkap ?? '-' }}
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-700">
                                {{ $order->metode_bayar }}
                            </td>
                            <td class="py-3 px-4 text-right font-semibold text-slate-900 text-xs">
                                Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @php
                                    $badgeClass = match($order->status) {
                                        'Selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Diproses' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'Dibatalkan' => 'bg-red-50 text-red-700 border-red-200',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $badgeClass }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="py-3 px-5 text-right space-x-1">
                                <a href="{{ route('orders.show', $order->id) }}" class="inline-block px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">
                                    Detail
                                </a>
                                <a href="{{ route('orders.receipt', $order->id) }}" class="inline-block px-2.5 py-1 rounded bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-medium">
                                    Struk
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-500 text-sm">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('salesChart7Days');
        if (!ctx || typeof Chart === 'undefined') return;

        const labels = @json($chartLabels);
        const dataOmset = @json($chartOmset);
        const dataOrders = @json($chartJumlahOrder);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Omset Harian (Rp)',
                        data: dataOmset,
                        backgroundColor: '#b45309',
                        borderRadius: 6,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Pesanan Selesai',
                        data: dataOrders,
                        type: 'line',
                        borderColor: '#059669',
                        backgroundColor: '#059669',
                        borderWidth: 2,
                        pointRadius: 3,
                        tension: 0.25,
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    });
</script>
@endpush
