<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_pesanan', function (Blueprint $table) {
            $table->string('status_pengantaran', 30)->default('tidak_berlaku')->after('metode_pengiriman');
        });

        // Pesanan lama sudah memakai ongkir tetap saat checkout, jadi diperlakukan sebagai ongkir yang disetujui.
        DB::table('tb_pesanan')
            ->where('metode_pengiriman', 'diantar')
            ->update(['status_pengantaran' => 'disetujui']);
    }

    public function down(): void
    {
        Schema::table('tb_pesanan', function (Blueprint $table) {
            $table->dropColumn('status_pengantaran');
        });
    }
};
