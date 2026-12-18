<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Services\StockDeductionService;

class ProductController extends Controller
{
    // =====================================
    // MENAMPILKAN SEMUA PRODUK (ADMIN)
    // =====================================
    public function index()
    {
        $products = Product::orderByRaw("
            CASE
                WHEN kategori = 'Coffee' THEN 1
                WHEN kategori = 'Non-Coffee' THEN 2
                WHEN kategori = 'Food' THEN 3
                ELSE 4
            END
        ")
        ->orderBy('nama_produk', 'asc')
        ->get();

        return view('admin.products.index', compact('products'));
    }

    // =====================================
    // FORM TAMBAH PRODUK
    // =====================================
    public function create()
    {
        return view('admin.products.create');
    }

    // =====================================
    // SIMPAN PRODUK BARU
    // =====================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    // =====================================
    // FORM EDIT PRODUK
    // =====================================
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    // =====================================
    // UPDATE PRODUK
    // =====================================
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    // =====================================
    // HAPUS PRODUK
    // =====================================
    public function destroy(Product $product)
    {
        if ($product->orderItems()->exists()) {
            return redirect()->route('products.index')
                ->with('error', 'Produk tidak bisa dihapus karena sudah memiliki riwayat pesanan.');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    // =====================================
    // MENAMPILKAN PRODUK UNTUK CUSTOMER
    // DENGAN STOK OTOMATIS
    // =====================================
    public function shop(StockDeductionService $stockService)
    {
        $products = Product::latest()->get();

        foreach ($products as $product) {
            $product->available_quantity =
                $stockService->availableQuantity($product);
        }

        return view('shop.index', compact('products'));
    }
}