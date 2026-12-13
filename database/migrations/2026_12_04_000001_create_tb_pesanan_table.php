<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 40)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('jenis', 20);
            $table->string('status', 30)->default('menunggu_pembayaran');
            $table->string('status_pembayaran', 30)->default('belum_dibayar');
            $table->string('nama_penerima', 255);
            $table->string('no_hp', 20);
            $table->text('alamat');
            $table->text('catatan')->nullable();
            $table->string('metode_pengiriman', 20)->default('diantar');
            $table->decimal('biaya_pengiriman', 10, 2)->default(0);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('total', 10, 2);
            $table->unsignedSmallInteger('lama_sewa')->nullable();
            $table->date('tanggal_sewa')->nullable();
            $table->date('tanggal_pengembalian')->nullable();
            $table->string('ktp_path')->nullable();
            $table->string('bukti_pembayaran_path')->nullable();
            $table->timestamp('bukti_dikirim_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pesanan');
    }
};
