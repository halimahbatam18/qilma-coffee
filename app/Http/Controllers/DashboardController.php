<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\RawMaterial;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // DATA UTAMA
        $totalProducts = Product::count();
        $totalOrders = Order::count();

        $totalCustomers = Customer::whereNotNull('email')
            ->where('email', '!=', '')
            ->distinct()
            ->count('email');

        // PENDAPATAN DARI PESANAN YANG SUDAH DIBAYAR
        $totalIncome = Order::whereIn('status_pembayaran', [
            'dibayar', 'lunas'
        ])->sum('total_harga');

        // PENGELUARAN DAN LABA BERSIH
        $totalExpense = Expense::sum('jumlah');
        $netProfit = $totalIncome - $totalExpense;

        // PESANAN MENUNGGU
        $pendingOrders = Order::where('status', 'pending')->count();


        // PENJUALAN PER KATEGORI
        $categorySales = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereIn('orders.status_pembayaran', [
                'dibayar', 'lunas'
            ])
            ->select(
                'products.kategori',
                DB::raw('SUM(order_items.jumlah) as total_terjual'),
                DB::raw('SUM(order_items.subtotal) as total_omzet')
            )
            ->groupBy('products.kategori')
            ->orderByDesc('total_terjual')
            ->get();

        $categoryLabels = $categorySales->pluck('kategori')->values();
        $categoryValues = $categorySales->pluck('total_terjual')->values();
        $categoryTotal = $categoryValues->sum();

        $categoryPercentages = $categorySales->map(function ($item) use ($categoryTotal) {
            $item->persentase = $categoryTotal > 0
                ? round(($item->total_terjual / $categoryTotal) * 100, 1)
                : 0;

            return $item;
        });


        // TREN PENJUALAN 7 HARI
        $labels = [];
        $incomeData = [];
        $expenseData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);

            $labels[] = $date->format('d M');

            $incomeData[] = Order::whereIn('status_pembayaran', [
                'dibayar', 'lunas'
            ])
                ->whereDate('tanggal_pesanan', $date)
                ->sum('total_harga');

            $expenseData[] = Expense::whereDate('tanggal', $date)
                ->sum('jumlah');
        }


        // PESANAN TERBARU
        $latestOrders = Order::latest('tanggal_pesanan')
            ->limit(5)
            ->get();


        // JAM RAMAI
        $peakHour = Order::whereIn('status_pembayaran', [
            'dibayar', 'lunas'
        ])
            ->selectRaw('HOUR(tanggal_pesanan) as jam, COUNT(*) as total')
            ->groupBy('jam')
            ->orderByDesc('total')
            ->first();

        $peakHourText = $peakHour
            ? str_pad($peakHour->jam, 2, '0', STR_PAD_LEFT) . '.00 – ' .
                str_pad(($peakHour->jam + 1) % 24, 2, '0', STR_PAD_LEFT) . '.00'
            : 'Belum ada data';

        $peakHourTotal = $peakHour ? $peakHour->total : 0;


        // STOK BAHAN BAKU
        $rawMaterials = RawMaterial::orderBy('nama_bahan')
            ->get()
            ->map(function ($material) {

                if ($material->stok <= 0) {
                    $material->status = 'Habis';
                } elseif ($material->stok <= $material->stok_minimum) {
                    $material->status = 'Menipis';
                } else {
                    $material->status = 'Aman';
                }

                return $material;
            })
            ->sortBy(function ($material) {
                return match ($material->status) {
                    'Habis' => 1,
                    'Menipis' => 2,
                    default => 3,
                };
            })
            ->take(5)
            ->values();


        // RINGKASAN STOK
        $totalMaterials = RawMaterial::count();

        $totalSafe = RawMaterial::where('stok', '>', 0)
            ->whereColumn('stok', '>', 'stok_minimum')
            ->count();

        $totalLow = RawMaterial::where('stok', '>', 0)
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->count();

        $totalEmpty = RawMaterial::where('stok', '<=', 0)
            ->count();


        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalCustomers',
            'totalIncome',
            'totalExpense',
            'netProfit',
            'pendingOrders',
            'categorySales',
            'categoryLabels',
            'categoryValues',
            'categoryPercentages',
            'categoryTotal',
            'labels',
            'incomeData',
            'expenseData',
            'latestOrders',
            'peakHourText',
            'peakHourTotal',
            'rawMaterials',
            'totalMaterials',
            'totalSafe',
            'totalLow',
            'totalEmpty'
        ));
    }
}