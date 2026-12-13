<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_detail_pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('tb_pesanan')->cascadeOnDelete();
            $table->foreignId('produk_id')->nullable()->constrained('tb_produk')->nullOnDelete();
            $table->string('nama_produk', 100);
            $table->decimal('harga', 10, 2);
            $table->unsignedInteger('jumlah');
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_detail_pesanan');
    }
};
