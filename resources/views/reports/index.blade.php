@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan')
@section('page_subtitle', 'Rekap transaksi berdasarkan tanggal, kategori, dan metode pembayaran')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
        <form action="{{ route('reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $filters['start_date'] }}"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs bg-white">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $filters['end_date'] }}"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs bg-white">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Kategori Menu</label>
                <select name="category_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) $filters['category_id'] === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Pembayaran</label>
                <select name="metode_bayar" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                    <option value="">Semua Metode</option>
                    @foreach(['Tunai', 'QRIS', 'Debit/Kredit', 'Transfer'] as $mb)
                        <option value="{{ $mb }}" {{ $filters['metode_bayar'] === $mb ? 'selected' : '' }}>{{ $mb }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                    <option value="Selesai" {{ $filters['status'] === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Diproses" {{ $filters['status'] === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="Dibatalkan" {{ $filters['status'] === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    <option value="Semua" {{ $filters['status'] === 'Semua' ? 'selected' : '' }}>Semua Status</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-4 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold">
                    Tampilkan
                </button>
                <a href="{{ route('reports.index') }}" class="py-2 px-3 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">
                    Reset
                </a>
            </div>
        </form>

        <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="text-xs text-slate-500">
                Menampilkan <strong>{{ $summary['total_orders'] }} transaksi</strong> ({{ $summary['total_items'] }} item terjual)
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('reports.export.pdf', request()->query()) }}"
                   class="px-3.5 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">
                    Unduh PDF
                </a>
                <a href="{{ route('reports.export.excel', request()->query()) }}"
                   class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                    Unduh Excel
                </a>
                <a href="{{ route('reports.export.csv', request()->query()) }}"
                   class="px-3.5 py-2 rounded-lg bg-slate-700 hover:bg-slate-800 text-white text-xs font-semibold transition">
                    Unduh CSV
                </a>
                <a href="{{ route('reports.print', request()->query()) }}" target="_blank"
                   class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                    Cetak
                </a>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-4 border border-slate-200">
            <span class="text-xs text-slate-500 block">Omset Kotor (Subtotal)</span>
            <span class="text-lg font-bold text-slate-900 mt-1 block">
                Rp {{ number_format($summary['omset_bruto'], 0, ',', '.') }}
            </span>
        </div>

        <div class="bg-white rounded-xl p-4 border border-slate-200">
            <span class="text-xs text-slate-500 block">Total Diskon</span>
            <span class="text-lg font-bold text-red-600 mt-1 block">
                - Rp {{ number_format($summary['total_diskon'], 0, ',', '.') }}
            </span>
        </div>

        <div class="bg-white rounded-xl p-4 border border-slate-200">
            <span class="text-xs text-slate-500 block">Total Pajak (10%)</span>
            <span class="text-lg font-bold text-slate-900 mt-1 block">
                Rp {{ number_format($summary['total_pajak'], 0, ',', '.') }}
            </span>
        </div>

        <div class="bg-white rounded-xl p-4 border border-slate-200">
            <span class="text-xs font-semibold text-amber-800 block">Total Pendapatan Bersih</span>
            <span class="text-lg font-bold text-amber-800 mt-1 block">
                Rp {{ number_format($summary['omset_bersih'], 0, ',', '.') }}
            </span>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                        <th class="py-3.5 px-4">No</th>
                        <th class="py-3.5 px-4">No. Nota</th>
                        <th class="py-3.5 px-4">Waktu</th>
                        <th class="py-3.5 px-4">Kasir</th>
                        <th class="py-3.5 px-4">Layanan</th>
                        <th class="py-3.5 px-4">Pembayaran</th>
                        <th class="py-3.5 px-4">Item Pesanan</th>
                        <th class="py-3.5 px-4 text-right">Subtotal</th>
                        <th class="py-3.5 px-4 text-right">Diskon</th>
                        <th class="py-3.5 px-4 text-right">Pajak</th>
                        <th class="py-3.5 px-5 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($orders as $idx => $order)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 text-slate-500">{{ $idx + 1 }}</td>
                            <td class="py-3 px-4 font-semibold text-amber-800">
                                <a href="{{ route('orders.show', $order->id) }}" class="hover:underline">{{ $order->invoice_number }}</a>
                            </td>
                            <td class="py-3 px-4 text-slate-600">{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-4 text-slate-700">{{ $order->user?->nama_lengkap ?? '-' }}</td>
                            <td class="py-3 px-4 text-slate-700">
                                {{ $order->tipe_pesanan }} {{ $order->nomor_meja ? '(' . $order->nomor_meja . ')' : '' }}
                            </td>
                            <td class="py-3 px-4 text-slate-800">{{ $order->metode_bayar }}</td>
                            <td class="py-3 px-4 text-slate-600 max-w-xs">
                                @foreach($order->details as $d)
                                    <span class="inline-block bg-slate-100 rounded px-1.5 py-0.5 mr-1 mb-1">
                                        {{ $d->product?->nama_produk ?? 'Menu' }} x{{ $d->kuantiti }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="py-3 px-4 text-right">Rp {{ number_format($order->total_subtotal, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right text-red-600">Rp {{ number_format($order->diskon_nominal, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right">Rp {{ number_format($order->pajak_nominal, 0, ',', '.') }}</td>
                            <td class="py-3 px-5 text-right font-bold text-slate-900">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="py-10 text-center text-slate-500 text-sm">
                                Tidak ada data transaksi pada periode yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($orders->isNotEmpty())
                <tfoot>
                    <tr class="bg-slate-50 border-t border-slate-200 font-bold text-xs text-slate-900">
                        <td colspan="7" class="py-3.5 px-4 text-right">Total Keseluruhan</td>
                        <td class="py-3.5 px-4 text-right">Rp {{ number_format($summary['omset_bruto'], 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-right text-red-600">Rp {{ number_format($summary['total_diskon'], 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-right">Rp {{ number_format($summary['total_pajak'], 0, ',', '.') }}</td>
                        <td class="py-3.5 px-5 text-right text-amber-800">Rp {{ number_format($summary['omset_bersih'], 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
