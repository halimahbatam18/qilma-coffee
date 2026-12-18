<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Services\StockDeductionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    // Menampilkan daftar pesanan admin
    public function index(StockDeductionService $stockDeduction)
    {
        // Proses pesanan Cash yang belum selesai dan belum dibayar
        $cashOrders = Order::where('metode_pembayaran', 'Cash')
            ->whereIn('status', ['pending', 'diproses'])
            ->get();

        foreach ($cashOrders as $cashOrder) {
            try {
                DB::transaction(function () use (
                    $cashOrder,
                    $stockDeduction
                ) {
                    $order = Order::whereKey($cashOrder->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    // Periksa kembali status pesanan
                    if (
                        !in_array($order->status, ['pending', 'diproses']) ||
                        $order->metode_pembayaran !== 'Cash'
                    ) {
                        return;
                    }

                    // Tandai pesanan sudah dibayar
                    $order->update([
                        'status' => 'selesai',
                        'status_pembayaran' => 'dibayar',
                    ]);

                    // Kurangi stok satu kali
                    $stockDeduction->deduct($order);
                });
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $orders = Order::with('items')
            ->latest()
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

    // Menampilkan form tambah pesanan
    public function create()
    {
        $customers = Customer::latest()->get();

        $nomorPesanan = $this->generateNomorPesanan();

        return view('admin.orders.create', compact(
            'customers',
            'nomorPesanan'
        ));
    }

    // Menyimpan pesanan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'nomor_pesanan' => [
                'required',
                'string',
                'unique:orders,nomor_pesanan',
            ],
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'tanggal_pesanan' => ['required', 'date'],
            'total_harga' => ['required', 'numeric', 'min:0'],
            'metode_pembayaran' => [
                'required',
                Rule::in(['Cash', 'Transfer', 'QRIS']),
            ],
            'sumber_pesanan' => [
                'required',
                Rule::in(['online', 'offline']),
            ],
            'status' => ['required', 'string'],
            'status_pembayaran' => ['required', 'string'],
        ]);

        Order::create($validated);

        return redirect()
            ->route('orders.index')
            ->with('success', 'Pesanan berhasil ditambahkan.');
    }

    // Verifikasi pembayaran online
    public function verifyPayment(
        Order $order,
        StockDeductionService $stockDeduction
    ) {
        if ($order->sumber_pesanan !== 'online') {
            return back()->with('error', 'Pesanan ini bukan pesanan online.');
        }

        if ($order->status === 'dibatalkan') {
            return back()->with('error', 'Pesanan sudah dibatalkan.');
        }

        if ($order->status_pembayaran === 'dibayar') {
            return back()->with('error', 'Pesanan sudah dibayar.');
        }

        if ($order->metode_pembayaran === 'Cash') {
            return back()->with('error', 'Pembayaran Cash tidak perlu diverifikasi.');
        }

        try {
            DB::transaction(function () use ($order, $stockDeduction) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedOrder->status === 'dibatalkan') {
                    throw new \RuntimeException('Pesanan sudah dibatalkan.');
                }

                if ($lockedOrder->status_pembayaran === 'dibayar') {
                    throw new \RuntimeException('Pesanan sudah dibayar.');
                }

                $lockedOrder->update([
                    'status' => 'selesai',
                    'status_pembayaran' => 'dibayar',
                ]);

                $stockDeduction->deduct($lockedOrder);
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                $e instanceof \Illuminate\Validation\ValidationException
                    ? collect($e->errors())->flatten()->first()
                    : $e->getMessage()
            );
        }

        return back()->with(
            'success',
            'Pembayaran berhasil diverifikasi dan stok telah diperbarui.'
        );
    }

    // Verifikasi pembayaran offline oleh admin/kasir
    public function verifyOfflinePayment(
        Order $order,
        StockDeductionService $stockDeduction
    ) {
        if ($order->sumber_pesanan !== 'offline') {
            return back()->with('error', 'Pesanan ini bukan pesanan offline.');
        }

        if ($order->status === 'dibatalkan') {
            return back()->with('error', 'Pesanan sudah dibatalkan.');
        }

        if ($order->status_pembayaran === 'dibayar') {
            return back()->with('error', 'Pesanan sudah dibayar.');
        }

        if ($order->metode_pembayaran === 'Cash') {
            return back()->with('error', 'Pembayaran Cash tidak perlu diverifikasi.');
        }

        try {
            DB::transaction(function () use ($order, $stockDeduction) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedOrder->status === 'dibatalkan') {
                    throw new \RuntimeException('Pesanan sudah dibatalkan.');
                }

                if ($lockedOrder->status_pembayaran === 'dibayar') {
                    throw new \RuntimeException('Pesanan sudah dibayar.');
                }

                $lockedOrder->update([
                    'status' => 'selesai',
                    'status_pembayaran' => 'dibayar',
                ]);

                $stockDeduction->deduct($lockedOrder);
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                $e instanceof \Illuminate\Validation\ValidationException
                    ? collect($e->errors())->flatten()->first()
                    : $e->getMessage()
            );
        }

        return back()->with(
            'success',
            'Pembayaran offline berhasil diverifikasi dan stok telah diperbarui.'
        );
    }

    // Menampilkan form edit pesanan
    public function edit(Order $order)
    {
        $customers = Customer::latest()->get();

        return view('admin.orders.edit', compact(
            'order',
            'customers'
        ));
    }

    // Memperbarui data pesanan
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'nomor_pesanan' => [
                'required',
                'string',
                Rule::unique('orders', 'nomor_pesanan')->ignore($order->id),
            ],
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'tanggal_pesanan' => ['required', 'date'],
            'total_harga' => ['required', 'numeric', 'min:0'],
            'metode_pembayaran' => [
                'required',
                Rule::in(['Cash', 'Transfer', 'QRIS']),
            ],
            'sumber_pesanan' => [
                'required',
                Rule::in(['online', 'offline']),
            ],
            'status' => ['required', 'string'],
            'status_pembayaran' => ['required', 'string'],
        ]);

        // Jangan mengubah pesanan yang stoknya sudah dikurangi
        if ($order->stok_dikurangi_at !== null) {
            unset($validated['status_pembayaran']);
        }

        $order->update($validated);

        return redirect()
            ->route('orders.index')
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    // Menghapus pesanan
    public function destroy(Order $order)
    {
        if ($order->stok_dikurangi_at !== null) {
            return back()->with(
                'error',
                'Pesanan yang stoknya sudah dikurangi tidak dapat dihapus.'
            );
        }

        $order->delete();

        return redirect()
            ->route('orders.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }

    // Membuat nomor pesanan otomatis
    private function generateNomorPesanan()
    {
        do {
            $nomor = 'ORD-' . now()->format('YmdHis')
                . '-' . random_int(100, 999);
        } while (
            Order::where('nomor_pesanan', $nomor)->exists()
        );

        return $nomor;
    }
}