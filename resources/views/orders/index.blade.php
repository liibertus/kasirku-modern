@extends('layouts.app')

@section('title', 'Data Pesanan')
@section('page_title', 'Data Pesanan')
@section('page_subtitle', 'Daftar transaksi pesanan pelanggan')

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <form action="{{ route('orders.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
            @if($showTrashed)
                <input type="hidden" name="trashed" value="1">
            @endif
            <div class="lg:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Cari Pesanan</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No. nota, pelanggan, atau meja..."
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs outline-none focus:border-amber-700">
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                    <option value="">Semua Status</option>
                    @foreach(['Selesai', 'Diproses', 'Dibatalkan'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Tipe Pesanan</label>
                <select name="tipe_pesanan" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                    <option value="">Semua Tipe</option>
                    <option value="Dine-In" {{ request('tipe_pesanan') === 'Dine-In' ? 'selected' : '' }}>Dine-In</option>
                    <option value="Takeaway" {{ request('tipe_pesanan') === 'Takeaway' ? 'selected' : '' }}>Takeaway</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs bg-white">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-4 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold transition">
                    Cari
                </button>
                <a href="{{ route('orders.index') }}" class="py-2 px-3 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-medium">
                    Reset
                </a>
            </div>
        </form>

        @if(auth()->user()->isAdmin())
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2">
                <a href="{{ route('orders.index') }}"
                   class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ !$showTrashed ? 'bg-amber-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Pesanan Aktif
                </a>
                <a href="{{ route('orders.index', ['trashed' => 1]) }}"
                   class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $showTrashed ? 'bg-amber-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Arsip ({{ $trashedCount }})
                </a>
            </div>
        @endif
    </div>
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                        <th class="py-3.5 px-5">No. Nota</th>
                        <th class="py-3.5 px-4">Waktu</th>
                        <th class="py-3.5 px-4">Pelanggan</th>
                        <th class="py-3.5 px-4">Kasir</th>
                        <th class="py-3.5 px-4">Pembayaran</th>
                        <th class="py-3.5 px-4 text-right">Total</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3.5 px-5 font-semibold text-xs text-amber-800">
                                <a href="{{ route('orders.show', $order->id) }}" class="hover:underline">{{ $order->invoice_number }}</a>
                                <span class="block text-[11px] font-normal text-slate-400">{{ $order->details->sum('kuantiti') }} item</span>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                {{ $order->created_at?->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-3.5 px-4 text-xs">
                                <p class="font-semibold text-slate-900">{{ $order->nama_pelanggan ?: 'Pelanggan Umum' }}</p>
                                <span class="text-slate-500">
                                    {{ $order->tipe_pesanan }} {{ $order->nomor_meja ? '• Meja ' . $order->nomor_meja : '' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                {{ $order->user?->nama_lengkap ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-700">
                                {{ $order->metode_bayar }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-semibold text-xs text-slate-900">
                                Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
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
                            <td class="py-3.5 px-5 text-right space-x-1 whitespace-nowrap">
                                <a href="{{ route('orders.show', $order->id) }}" class="inline-block px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">
                                    Detail
                                </a>
                                @if(!$order->trashed())
                                    <a href="{{ route('orders.receipt', $order->id) }}" class="inline-block px-2.5 py-1 rounded bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-medium">
                                        Struk
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <button type="button"
                                                onclick="openDeleteOrderModal({{ $order->id }}, '{{ $order->invoice_number }}')"
                                                class="inline-block px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium">
                                            Arsipkan
                                        </button>
                                    @endif
                                @else
                                    @if(auth()->user()->isAdmin())
                                        <form action="{{ route('orders.restore', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium">
                                                Pulihkan
                                            </button>
                                        </form>
                                        <form action="{{ route('orders.force-delete', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus permanen pesanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded bg-red-600 hover:bg-red-700 text-white text-xs font-medium">
                                                Hapus Permanen
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-500 text-sm">
                                Tidak ada data pesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-200">
            {{ $orders->links() }}
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin())
<div id="deleteOrderModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-lg border border-slate-200">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-base font-bold text-slate-900">Arsipkan Pesanan</h3>
            <button type="button" onclick="closeDeleteOrderModal()" class="text-slate-400 hover:text-slate-700 font-bold">&times;</button>
        </div>
        <p class="text-xs text-slate-600 leading-relaxed mb-4">
            Pesanan <strong id="delInvoiceLabel" class="text-slate-900"></strong> akan dipindahkan ke Arsip dan stok produk akan dikembalikan. Masukkan password Anda untuk melanjutkan:
        </p>
        <form id="deleteOrderForm" method="POST" class="space-y-4">
            @csrf
            @method('DELETE')
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Password Admin</label>
                <input type="password" name="admin_password" required placeholder="Masukkan password"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs outline-none focus:border-amber-700">
            </div>
            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="closeDeleteOrderModal()" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold">Arsipkan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openDeleteOrderModal(orderId, invoiceNumber) {
        document.getElementById('delInvoiceLabel').textContent = invoiceNumber;
        document.getElementById('deleteOrderForm').action = '/orders/' + orderId;
        document.getElementById('deleteOrderModal').classList.remove('hidden');
    }
    function closeDeleteOrderModal() {
        document.getElementById('deleteOrderModal').classList.add('hidden');
    }
</script>
@endif
@endsection
