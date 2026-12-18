<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'deskripsi',
        'gambar'
    ];

    // RELASI KE DETAIL PESANAN
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // RELASI KE RESEP PRODUK
    public function recipes(): HasMany
    {
        return $this->hasMany(ProductRecipe::class);
    }
}