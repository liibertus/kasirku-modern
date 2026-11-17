@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->invoice_number)
@section('page_title', 'Detail Pesanan')
@section('page_subtitle', 'Nomor Nota: ' . $order->invoice_number)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">{{ $order->invoice_number }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ $order->created_at?->translatedFormat('l, d F Y H:i') }}</p>
            </div>
            <div class="flex items-center gap-2">
                @if(!$order->trashed())
                    <a href="{{ route('orders.receipt', $order->id) }}" class="px-4 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold transition">
                        Cetak Struk
                    </a>
                @endif
                <a href="{{ route('orders.index') }}" class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">
                    Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-5 bg-slate-50 border-b border-slate-200 text-xs">
            <div>
                <span class="text-slate-500 block">Pelanggan</span>
                <strong class="text-slate-900 text-sm">{{ $order->nama_pelanggan ?: 'Pelanggan Umum' }}</strong>
            </div>
            <div>
                <span class="text-slate-500 block">Tipe Pesanan</span>
                <strong class="text-slate-900 text-sm">{{ $order->tipe_pesanan }} {{ $order->nomor_meja ? '(' . $order->nomor_meja . ')' : '' }}</strong>
            </div>
            <div>
                <span class="text-slate-500 block">Kasir</span>
                <strong class="text-slate-900 text-sm">{{ $order->user?->nama_lengkap ?? '-' }}</strong>
            </div>
            <div>
                <span class="text-slate-500 block">Status &amp; Pembayaran</span>
                <strong class="text-slate-900 text-sm">{{ $order->status }} &bull; {{ $order->metode_bayar }}</strong>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                        <th class="py-3 px-5">No</th>
                        <th class="py-3 px-4">Nama Menu</th>
                        <th class="py-3 px-4">Catatan</th>
                        <th class="py-3 px-4 text-right">Harga Satuan</th>
                        <th class="py-3 px-4 text-center">Jumlah</th>
                        <th class="py-3 px-5 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($order->details as $idx => $detail)
                        <tr>
                            <td class="py-3 px-5 text-xs text-slate-500">{{ $idx + 1 }}</td>
                            <td class="py-3 px-4">
                                <p class="font-semibold text-slate-900 text-xs">{{ $detail->product?->nama_produk ?? 'Produk Terhapus' }}</p>
                                <span class="text-[11px] text-slate-400">{{ $detail->product?->kode_produk ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">
                                {{ $detail->catatan_khusus ?: '-' }}
                            </td>
                            <td class="py-3 px-4 text-right text-xs text-slate-700">
                                Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-center font-semibold text-xs text-slate-900">
                                {{ $detail->kuantiti }} {{ $detail->product?->unit ?? '' }}
                            </td>
                            <td class="py-3 px-5 text-right font-semibold text-xs text-slate-900">
                                Rp {{ number_format($detail->subtotal_baris, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-5 bg-slate-50 border-t border-slate-200 flex flex-col items-end space-y-1.5 text-xs">
            <div class="w-full sm:w-72 space-y-1.5">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal:</span>
                    <span class="font-semibold text-slate-900">Rp {{ number_format($order->total_subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Diskon:</span>
                    <span class="font-semibold text-red-600">- Rp {{ number_format($order->diskon_nominal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Pajak (10%):</span>
                    <span class="font-semibold text-slate-900">Rp {{ number_format($order->pajak_nominal, 0, ',', '.') }}</span>
                </div>
                <div class="pt-2 border-t border-slate-200 flex justify-between text-sm font-bold text-slate-900">
                    <span>Total Tagihan:</span>
                    <span class="text-amber-800">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-slate-600 pt-1">
                    <span>Dibayar ({{ $order->metode_bayar }}):</span>
                    <span class="font-semibold text-slate-900">Rp {{ number_format($order->uang_dibayar, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-emerald-700 font-semibold">
                    <span>Uang Kembali:</span>
                    <span>Rp {{ number_format($order->uang_kembali, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-4 space-y-5">
        @if(auth()->user()->isAdmin() && !$order->trashed())
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <h3 class="text-sm font-bold text-slate-900 mb-1">Ubah Status Pesanan</h3>
                <p class="text-xs text-slate-500 mb-4">Jika diubah ke Dibatalkan, stok produk otomatis dikembalikan.</p>

                <form action="{{ route('orders.update-status', $order->id) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                            @foreach(['Diproses', 'Selesai', 'Dibatalkan'] as $st)
                                <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Nomor Meja</label>
                        <input type="text" name="nomor_meja" value="{{ $order->nomor_meja }}"
                               class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Metode Pembayaran</label>
                        <select name="metode_bayar" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                            @foreach(['Tunai', 'QRIS', 'Debit/Kredit', 'Transfer'] as $mb)
                                <option value="{{ $mb }}" {{ $order->metode_bayar === $mb ? 'selected' : '' }}>{{ $mb }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full py-2 px-4 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold transition">
                        Simpan Perubahan
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <h3 class="text-sm font-bold text-slate-900 mb-1">Arsipkan Pesanan</h3>
                <p class="text-xs text-slate-500 mb-4">Masukkan password Admin untuk memindahkan pesanan ini ke Arsip.</p>

                <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('DELETE')
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Password Admin</label>
                        <input type="password" name="admin_password" required placeholder="Masukkan password"
                               class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs">
                    </div>
                    <button type="submit" class="w-full py-2 px-4 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">
                        Arsipkan Pesanan
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
