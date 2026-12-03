<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proses_drum', function (Blueprint $table) {
            $table->id('id_proses');
            $table->foreignId('id_barang_masuk')
                ->constrained('barang_masuk', 'id_barang_masuk')
                ->cascadeOnDelete();
            $table->date('tgl_proses');
            $table->enum('tahap_proses', [
                'penyortiran',
                'peniupan',
                'pencucian',
                'pengecatan',
            ]);
            $table->unsignedInteger('jumlah_diproses');
            $table->unsignedInteger('jumlah_rusak')->default(0);
            $table->enum('status_proses', ['dalam_proses', 'selesai'])->default('dalam_proses');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proses_drum');
    }
};
