<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialPurchase extends Model
{
    protected $fillable = [
        'raw_material_id',
        'jumlah',
        'harga_total',
        'tanggal_pembelian',
        'keterangan',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'harga_total' => 'decimal:2',
        'tanggal_pembelian' => 'date',
    ];

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }
}