<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Services\StockDeductionService;

class CartController extends Controller
{
    protected $stockService;

    public function __construct(StockDeductionService $stockService)
    {
        $this->stockService = $stockService;
    }

    // Menambahkan produk ke keranjang
    public function add(Product $product)
    {
        $cart = session()->get('cart', []);

        $id = $product->id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'nama_produk' => $product->nama_produk,
                'harga' => $product->harga,
                'quantity' => 1,
            ];
        }

        // Periksa stok seluruh produk di keranjang
        $this->stockService->checkCartAvailability($cart);

        session()->put('cart', $cart);

        return redirect()->back()
            ->with('success', $product->nama_produk . ' berhasil ditambahkan ke keranjang!');
    }

    // Menampilkan halaman keranjang
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['harga'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    // Mengubah jumlah produk
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cartBaru = $cart;
            $cartBaru[$id]['quantity'] = $request->quantity;

            // Periksa kembali stok seluruh keranjang
            $this->stockService->checkCartAvailability($cartBaru);

            session()->put('cart', $cartBaru);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Jumlah produk berhasil diperbarui!');
    }

    // Menghapus produk dari keranjang
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil dihapus dari keranjang!');
    }
}