<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom kategori dan harga_beli
        // sudah tersedia di migration awal.
    }

    public function down(): void
    {
        // Tidak menghapus kolom yang sudah digunakan.
    }
};