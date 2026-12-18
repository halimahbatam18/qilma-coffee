<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('raw_materials', 'nama_bahan')) {
            Schema::table('raw_materials', function (Blueprint $table) {
                $table->string('nama_bahan');
            });
        }

        if (!Schema::hasColumn('raw_materials', 'stok')) {
            Schema::table('raw_materials', function (Blueprint $table) {
                $table->decimal('stok', 12, 2)->default(0);
            });
        }

        if (!Schema::hasColumn('raw_materials', 'satuan')) {
            Schema::table('raw_materials', function (Blueprint $table) {
                $table->string('satuan');
            });
        }

        if (!Schema::hasColumn('raw_materials', 'stok_minimum')) {
            Schema::table('raw_materials', function (Blueprint $table) {
                $table->decimal('stok_minimum', 12, 2)->default(1);
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom agar data stok yang sudah ada aman.
    }
};