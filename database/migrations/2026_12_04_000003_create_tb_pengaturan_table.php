<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pengaturan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_toko', 150)->default('Bunga Piknik');
            $table->string('email', 255)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('nama_bank', 100)->nullable();
            $table->string('nomor_rekening', 50)->nullable();
            $table->string('atas_nama_rekening', 150)->nullable();
            $table->decimal('biaya_pengiriman', 10, 2)->default(25000);
            $table->boolean('notifikasi_pesanan')->default(true);
            $table->boolean('peringatan_stok')->default(true);
            $table->string('zona_waktu', 50)->default('Asia/Jakarta');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pengaturan');
    }
};
