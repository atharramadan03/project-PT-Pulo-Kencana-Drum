<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_barang_masuk', function (Blueprint $table) {
            $table->foreignId('id_barang_masuk')
                ->constrained('barang_masuk', 'id_barang_masuk')
                ->cascadeOnDelete();
            $table->foreignId('id_barang')
                ->constrained('barang', 'id_barang')
                ->restrictOnDelete();
            $table->unsignedInteger('jumlah_diterima')->default(0);
            $table->unsignedInteger('jumlah_retur')->default(0);

            $table->primary(['id_barang_masuk', 'id_barang']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_barang_masuk');
    }
};
