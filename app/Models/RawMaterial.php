<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RawMaterial extends Model
{
    protected $table = 'raw_materials';

    protected $fillable = [
        'nama_bahan',
        'kategori',
        'stok',
        'satuan',
        'stok_minimum',
        'harga_beli',
    ];

    protected $casts = [
        'stok' => 'decimal:2',
        'stok_minimum' => 'decimal:2',
        'harga_beli' => 'decimal:2',
    ];

    // STATUS STOK OTOMATIS
    public function getStatusAttribute()
    {
        if ($this->stok <= 0) {
            return 'Habis';
        }

        if ($this->stok <= $this->stok_minimum) {
            return 'Menipis';
        }

        return 'Aman';
    }

    // RELASI KE RESEP MENU
    public function recipes(): HasMany
    {
        return $this->hasMany(ProductRecipe::class);
    }

    // RELASI KE RIWAYAT PEMBELIAN
    public function purchases(): HasMany
    {
        return $this->hasMany(MaterialPurchase::class);
    }
}