<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\StockDeductionService;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop')
                ->with('success', 'Keranjang kamu masih kosong.');
        }

        $items = [];
        $total = 0;

        foreach ($cart as $item) {
            $product = Product::find($item['id']);

            if (!$product) {
                continue;
            }

            $quantity = (int) $item['quantity'];

            if ($quantity < 1) {
                continue;
            }

            $subtotal = $product->harga * $quantity;

            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
        }

        if (empty($items)) {
            return redirect()->route('shop')
                ->with('success', 'Produk dalam keranjang tidak tersedia.');
        }

        return view('shop.checkout', compact('items', 'total'));
    }

    // Menyimpan pesanan pelanggan
    public function store(
        Request $request,
        StockDeductionService $stockDeduction
    ) {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nomor_hp' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'required|string',
            'metode_pembayaran' => 'required|in:Cash,Transfer,QRIS',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop')
                ->with('success', 'Keranjang kamu masih kosong.');
        }

        try {
            $order = DB::transaction(function () use (
                $validated,
                $cart,
                $stockDeduction
            ) {
                $customer = Customer::updateOrCreate(
                    ['nomor_hp' => $validated['nomor_hp']],
                    [
                        'nama_pelanggan' => $validated['nama_pelanggan'],
                        'email' => $validated['email'] ?? null,
                        'alamat' => $validated['alamat'],
                    ]
                );

                $total = 0;
                $orderItems = [];

                foreach ($cart as $item) {
                    $product = Product::find($item['id']);

                    if (!$product) {
                        throw new \Exception(
                            'Salah satu produk sudah tidak tersedia.'
                        );
                    }

                    $quantity = (int) $item['quantity'];

                    if ($quantity < 1) {
                        throw new \Exception('Jumlah produk tidak valid.');
                    }

                    $subtotal = $product->harga * $quantity;
                    $total += $subtotal;

                    $orderItems[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'subtotal' => $subtotal,
                    ];
                }

                $isCash = $validated['metode_pembayaran'] === 'Cash';

                $order = Order::create([
                    'customer_id' => $customer->id,
                    'nomor_pesanan' => 'QILMA-' .
                        now()->format('YmdHis') . '-' .
                        Str::upper(Str::random(4)),
                    'nama_pelanggan' => $customer->nama_pelanggan,
                    'tanggal_pesanan' => now(),
                    'total_harga' => $total,
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                    'sumber_pesanan' => 'online',
                    'status' => $isCash ? 'selesai' : 'pending',
                    'status_pembayaran' => $isCash
                        ? 'dibayar'
                        : 'belum_dibayar',
                ]);

                foreach ($orderItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product']->id,
                        'nama_produk' => $item['product']->nama_produk,
                        'harga' => $item['product']->harga,
                        'jumlah' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }

                // Cash langsung dibayar, jadi stok dipotong sekarang.
                // QRIS dan Transfer menunggu verifikasi admin.
                if ($isCash) {
                    $stockDeduction->deduct($order);
                }

                return $order;
            });

            session()->forget('cart');

            // Transfer membuka halaman instruksi transfer
            if ($order->metode_pembayaran === 'Transfer') {
                return redirect()->route(
                    'checkout.transfer',
                    $order->id
                );
            }

            // Cash dan QRIS tetap mengikuti alur sebelumnya
            return redirect()->route('shop')
                ->with(
                    'success',
                    'Pesanan berhasil dibuat! Nomor pesanan: ' .
                    $order->nomor_pesanan
                );

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;

        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withErrors([
                    'checkout' => $e->getMessage()
                ])
                ->withInput();
        }
    }

    // Menampilkan halaman instruksi transfer
    public function transfer(Order $order)
    {
        if ($order->metode_pembayaran !== 'Transfer') {
            abort(404);
        }

        return view('shop.transfer', compact('order'));
    }

    // Konfirmasi pelanggan sudah melakukan transfer
    public function confirmTransfer(Order $order)
    {
        if ($order->metode_pembayaran !== 'Transfer') {
            abort(404);
        }

        if ($order->status === 'dibatalkan') {
            return redirect()->route('checkout.transfer', $order->id)
                ->with('error', 'Pesanan sudah dibatalkan.');
        }

        if (in_array($order->status_pembayaran, ['dibayar', 'lunas'])) {
            return redirect()->route('checkout.transfer', $order->id)
                ->with('success', 'Pembayaran sudah diverifikasi admin.');
        }

        if (!$order->konfirmasi_transfer) {
            $order->konfirmasi_transfer = true;
            $order->save();
        }

        return redirect()->route('checkout.transfer', $order->id)
            ->with(
                'success',
                'Konfirmasi berhasil dikirim. Menunggu verifikasi admin.'
            );
    }

    // Mengecek status pembayaran secara otomatis
    public function paymentStatus(Order $order)
    {
        if ($order->metode_pembayaran !== 'Transfer') {
            abort(404);
        }

        return response()->json([
            'status_pembayaran' => $order->status_pembayaran,
            'status' => $order->status,
            'konfirmasi_transfer' => (bool) $order->konfirmasi_transfer,
        ]);
    }
}