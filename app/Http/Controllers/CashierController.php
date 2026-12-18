<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Services\StockDeductionService;

class CashierController extends Controller
{
    // =====================================
    // DASHBOARD KASIR
    // =====================================

    public function dashboard()
    {
        $today = now()->toDateString();

        // Semua pesanan hari ini, online dan offline
        $ordersToday = Order::whereDate('tanggal_pesanan', $today)
            ->where('status', '!=', 'dibatalkan')
            ->count();

        // Transaksi yang sudah dibayar
        $paidOrders = Order::whereDate('tanggal_pesanan', $today)
            ->whereIn('status_pembayaran', ['dibayar', 'lunas'])
            ->where('status', '!=', 'dibatalkan');

        // Total transaksi yang sudah dibayar
        $completedTransactions = (clone $paidOrders)->count();

        // Total pendapatan online + offline
        $totalIncome = (clone $paidOrders)->sum('total_harga');

        // Pendapatan pesanan online
        $onlineIncome = (clone $paidOrders)
            ->where('sumber_pesanan', 'online')
            ->sum('total_harga');

        // Pendapatan pesanan langsung di tempat
        $offlineIncome = (clone $paidOrders)
            ->where('sumber_pesanan', 'offline')
            ->sum('total_harga');

        // Pesanan yang belum dibayar
        $pendingOrders = Order::whereDate('tanggal_pesanan', $today)
            ->whereIn('status_pembayaran', ['belum_dibayar', 'pending'])
            ->where('status', '!=', 'dibatalkan')
            ->count();

        // Lima pesanan terbaru dari semua sumber
        $latestOrders = Order::with('items')
            ->where('status', '!=', 'dibatalkan')
            ->latest('tanggal_pesanan')
            ->take(5)
            ->get();

        return view('cashier.dashboard', compact(
            'ordersToday',
            'completedTransactions',
            'totalIncome',
            'onlineIncome',
            'offlineIncome',
            'pendingOrders',
            'latestOrders'
        ));
    }

    // =====================================
    // TRANSAKSI BARU
    // =====================================

    public function create(StockDeductionService $stockService)
    {
        $products = Product::orderBy('kategori')
            ->orderBy('nama_produk')
            ->get();

        // Hitung ketersediaan berdasarkan resep bahan baku
        foreach ($products as $product) {
            $product->available_quantity =
                $stockService->availableQuantity($product);
        }

        return view('cashier.transactions.create', compact('products'));
    }

    // =====================================
    // SIMPAN TRANSAKSI WALK-IN
    // =====================================

    public function store(
        Request $request,
        StockDeductionService $stockDeduction
    ) {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nomor_hp' => 'nullable|string|max:20',
            'metode_pembayaran' => 'required|in:Cash,Transfer,QRIS',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        try {
            $order = DB::transaction(function () use (
                $validated,
                $stockDeduction
            ) {
                // =====================================
                // CEK STOK SELURUH PRODUK
                // =====================================

                $cartForCheck = [];

                foreach ($validated['items'] as $item) {
                    $cartForCheck[] = [
                        'id' => $item['product_id'],
                        'quantity' => (int) $item['jumlah'],
                    ];
                }

                // Berlaku untuk Cash, Transfer, dan QRIS.
                // Tidak mengurangi stok pada tahap pengecekan.
                $stockDeduction->checkCartAvailability($cartForCheck);

                // =====================================
                // DATA PELANGGAN
                // =====================================

                $customer = null;

                if (!empty($validated['nomor_hp'])) {
                    $customer = Customer::updateOrCreate(
                        ['nomor_hp' => $validated['nomor_hp']],
                        [
                            'nama_pelanggan' =>
                                $validated['nama_pelanggan'],
                        ]
                    );
                }

                // =====================================
                // HITUNG TOTAL TRANSAKSI
                // =====================================

                $total = 0;
                $details = [];

                foreach ($validated['items'] as $item) {
                    $product = Product::findOrFail(
                        $item['product_id']
                    );

                    $jumlah = (int) $item['jumlah'];
                    $subtotal = $product->harga * $jumlah;

                    $total += $subtotal;

                    $details[] = [
                        'product' => $product,
                        'jumlah' => $jumlah,
                        'subtotal' => $subtotal,
                    ];
                }

                // =====================================
                // STATUS PEMBAYARAN
                // =====================================

                $isCash =
                    $validated['metode_pembayaran'] === 'Cash';

                // =====================================
                // BUAT PESANAN
                // =====================================

                $order = Order::create([
                    'customer_id' => $customer?->id,

                    'nomor_pesanan' => 'QILMA-' .
                        now()->format('YmdHis') . '-' .
                        Str::upper(Str::random(4)),

                    'nama_pelanggan' =>
                        $validated['nama_pelanggan'],

                    'tanggal_pesanan' => now(),

                    'total_harga' => $total,

                    'metode_pembayaran' =>
                        $validated['metode_pembayaran'],

                    'sumber_pesanan' => 'offline',

                    'status' => $isCash ? 'selesai' : 'pending',

                    'status_pembayaran' => $isCash
                        ? 'dibayar'
                        : 'belum_dibayar',
                ]);

                // =====================================
                // SIMPAN DETAIL PESANAN
                // =====================================

                foreach ($details as $detail) {
                    OrderItem::create([
                        'order_id' => $order->id,

                        'product_id' => $detail['product']->id,

                        'nama_produk' =>
                            $detail['product']->nama_produk,

                        'harga' => $detail['product']->harga,

                        'jumlah' => $detail['jumlah'],

                        'subtotal' => $detail['subtotal'],
                    ]);
                }

                // =====================================
                // PENGURANGAN STOK OTOMATIS
                // =====================================

                // Cash langsung dibayar dan stok dikurangi.
                // Transfer dan QRIS menunggu verifikasi pembayaran.
                if ($isCash) {
                    $stockDeduction->deduct($order);
                }

                return $order;
            });

            return redirect()->route('cashier.history')
                ->with(
                    'success',
                    'Transaksi berhasil disimpan! Nomor: ' .
                    $order->nomor_pesanan
                );

        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()
                ->withErrors([
                    'transaction' => $e->getMessage()
                ]);
        }
    }

    // =====================================
    // PESANAN MASUK
    // =====================================

    public function orders()
    {
        $orders = Order::with('items')
            ->where('status', '!=', 'dibatalkan')
            ->where(function ($query) {
                $query->where('sumber_pesanan', 'online')
                    ->orWhere(function ($q) {
                        $q->where('sumber_pesanan', 'offline')
                            ->whereIn(
                                'metode_pembayaran',
                                ['QRIS', 'Transfer']
                            );
                    });
            })
            ->latest('tanggal_pesanan')
            ->get();

        return view('cashier.orders.index', compact('orders'));
    }

    // =====================================
    // RIWAYAT TRANSAKSI KASIR
    // =====================================

    public function history()
    {
        $orders = Order::with('items')
            ->where('sumber_pesanan', 'offline')
            ->whereIn('status_pembayaran', ['dibayar', 'lunas'])
            ->latest('tanggal_pesanan')
            ->get();

        return view('cashier.history.index', compact('orders'));
    }
}