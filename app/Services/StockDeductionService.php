<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductRecipe;
use App\Models\RawMaterial;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockDeductionService
{
    /**
     * Mengecek ketersediaan seluruh produk di keranjang.
     */
    public function checkCartAvailability(array $cart): void
    {
        $kebutuhan = [];

        foreach ($cart as $item) {
            $productId = $item['id'] ?? null;
            $quantity = (int) ($item['quantity'] ?? 0);

            if (!$productId || $quantity < 1) {
                throw ValidationException::withMessages([
                    'stok' => 'Data keranjang tidak valid.'
                ]);
            }

            $recipes = ProductRecipe::where(
                'product_id',
                $productId
            )->get();

            if ($recipes->isEmpty()) {
                throw ValidationException::withMessages([
                    'stok' => 'Resep produk belum dibuat.'
                ]);
            }

            foreach ($recipes as $recipe) {
                $id = $recipe->raw_material_id;

                $kebutuhan[$id] = ($kebutuhan[$id] ?? 0)
                    + ((float) $recipe->jumlah * $quantity);
            }
        }

        $materials = RawMaterial::whereIn(
            'id',
            array_keys($kebutuhan)
        )->get()->keyBy('id');

        foreach ($kebutuhan as $id => $jumlah) {
            $material = $materials->get($id);

            if (!$material || (float) $material->stok < $jumlah) {
                $nama = $material->nama_bahan ?? 'Bahan baku';

                throw ValidationException::withMessages([
                    'stok' => "Stok {$nama} tidak mencukupi untuk jumlah pesanan di keranjang."
                ]);
            }
        }
    }

    /**
     * Menghitung maksimal produk yang dapat dibuat
     * berdasarkan stok seluruh bahan baku dalam resep.
     */
    public function availableQuantity(Product $product): int
    {
        $recipes = ProductRecipe::where(
            'product_id',
            $product->id
        )->get();

        if ($recipes->isEmpty()) {
            return 0;
        }

        $available = [];

        foreach ($recipes as $recipe) {
            $material = RawMaterial::find(
                $recipe->raw_material_id
            );

            if (
                !$material ||
                (float) $recipe->jumlah <= 0
            ) {
                return 0;
            }

            $available[] = (int) floor(
                (float) $material->stok /
                (float) $recipe->jumlah
            );
        }

        return min($available);
    }

    /**
     * Mengurangi stok bahan baku ketika pesanan dibayar.
     * Aman dari pengurangan stok berulang.
     */
    public function deduct(Order $order): void
    {
        DB::transaction(function () use ($order) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mencegah stok dikurangi dua kali.
            if ($lockedOrder->stok_dikurangi_at !== null) {
                return;
            }

            $items = $lockedOrder->items()->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'stok' => 'Pesanan tidak memiliki rincian produk.'
                ]);
            }

            $kebutuhan = [];

            // Menghitung kebutuhan seluruh bahan baku.
            foreach ($items as $item) {

                $recipes = ProductRecipe::where(
                    'product_id',
                    $item->product_id
                )->get();

                if ($recipes->isEmpty()) {
                    throw ValidationException::withMessages([
                        'stok' => "Resep produk {$item->nama_produk} belum dibuat."
                    ]);
                }

                foreach ($recipes as $recipe) {

                    if ((float) $recipe->jumlah <= 0) {
                        throw ValidationException::withMessages([
                            'stok' => 'Jumlah bahan dalam resep harus lebih dari nol.'
                        ]);
                    }

                    $id = $recipe->raw_material_id;

                    $kebutuhan[$id] = ($kebutuhan[$id] ?? 0)
                        + (
                            (float) $recipe->jumlah *
                            (int) $item->jumlah
                        );
                }
            }

            // Mengunci data bahan baku agar tidak bentrok
            // ketika ada transaksi bersamaan.
            $materials = RawMaterial::whereIn(
                'id',
                array_keys($kebutuhan)
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Memastikan semua bahan baku mencukupi
            // sebelum stok mana pun dikurangi.
            foreach ($kebutuhan as $id => $jumlah) {

                $material = $materials->get($id);

                if (!$material) {
                    throw ValidationException::withMessages([
                        'stok' => 'Data bahan baku pada resep tidak ditemukan.'
                    ]);
                }

                if ((float) $material->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'stok' => "Stok {$material->nama_bahan} tidak mencukupi. Dibutuhkan {$jumlah} {$material->satuan}, tersedia {$material->stok} {$material->satuan}."
                    ]);
                }
            }

            // Mengurangi stok semua bahan baku.
            foreach ($kebutuhan as $id => $jumlah) {

                $material = $materials->get($id);

                $material->stok = (float) $material->stok - $jumlah;

                $material->save();
            }

            // Menandai bahwa stok pesanan sudah dikurangi.
            $lockedOrder->stok_dikurangi_at = now();

            $lockedOrder->save();
        });
    }
}