<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        $omsetHariIni = (float) Order::whereDate('created_at', $today)
            ->where('status', 'Selesai')
            ->sum('grand_total');

        $pesananLunasHariIni = Order::whereDate('created_at', $today)
            ->where('status', 'Selesai')
            ->count();

        $pesananDiprosesHariIni = Order::whereDate('created_at', $today)
            ->where('status', 'Diproses')
            ->count();

        $totalPesananLunas = Order::where('status', 'Selesai')->count();

        $topProducts = OrderDetail::select(
                'product_id',
                DB::raw('SUM(kuantiti) as total_terjual'),
                DB::raw('SUM(subtotal_baris) as total_pendapatan')
            )
            ->whereHas('order', fn ($q) => $q->where('status', 'Selesai'))
            ->with('product.category')
            ->groupBy('product_id')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        $menuTerlaris = $topProducts->first();

        $lowStockProducts = Product::with('category')
            ->where('stok', '<=', 10)
            ->orderBy('stok')
            ->get();

        // Data grafik penjualan 7 hari terakhir
        $chartLabels = [];
        $chartOmset = [];
        $chartJumlahOrder = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->translatedFormat('d M');

            $dailyStats = Order::whereDate('created_at', $date)
                ->where('status', 'Selesai')
                ->selectRaw('COALESCE(SUM(grand_total), 0) as omset, COUNT(*) as jumlah')
                ->first();

            $chartOmset[] = (float) ($dailyStats->omset ?? 0);
            $chartJumlahOrder[] = (int) ($dailyStats->jumlah ?? 0);
        }

        $recentOrdersQuery = Order::with(['user', 'details.product'])
            ->latest();

        if (auth()->user()->isKasir()) {
            $recentOrdersQuery->where('user_id', auth()->id());
        }

        $recentOrders = $recentOrdersQuery->limit(8)->get();

        $masterStats = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_users' => User::count(),
            'total_omset_all' => (float) Order::where('status', 'Selesai')->sum('grand_total'),
        ];

        return view('dashboard.index', compact(
            'omsetHariIni',
            'pesananLunasHariIni',
            'pesananDiprosesHariIni',
            'totalPesananLunas',
            'menuTerlaris',
            'topProducts',
            'lowStockProducts',
            'chartLabels',
            'chartOmset',
            'chartJumlahOrder',
            'recentOrders',
            'masterStats'
        ));
    }
}
