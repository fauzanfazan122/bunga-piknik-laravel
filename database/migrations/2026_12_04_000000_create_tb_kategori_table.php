<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tb_kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->timestamps();
        });

        // pertahankan kategori produk yang sudah tersimpan
        $kategoriLama = DB::table('tb_produk')
            ->whereNotNull('kategori')
            ->distinct()
            ->pluck('kategori');

        foreach ($kategoriLama as $nama) {
            DB::table('tb_kategori')->insertOrIgnore([
                'nama' => $nama,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_kategori');
    }
};
