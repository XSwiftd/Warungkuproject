<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stock_mutations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            // Jenis mutasi: in (barang masuk), out (penjualan), adjustment (penyesuaian), correction (koreksi)
            $table->string('type', 30);

            // Selisih perubahan stok: bernilai positif saat bertambah (+), negatif saat berkurang (-)
            $table->integer('quantity_change');
            $table->unsignedInteger('stock_before');
            $table->unsignedInteger('stock_after');

            // Referensi asal mutasi (misal: stock_in atau transaction) beserta ID-nya
            $table->string('reference_type', 50)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();

            // Alasan ringkas (misal: Barang Rusak, Kedaluwarsa, Barang Masuk) dan catatan tambahan
            $table->string('reason', 100);
            $table->text('notes')->nullable();
            $table->timestamps();

            // Indeks untuk mempercepat filter riwayat mutasi stok per toko, produk, jenis, dan referensi
            $table->index(['tenant_id', 'product_id', 'created_at']);
            $table->index(['tenant_id', 'type']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_mutations');
    }
};