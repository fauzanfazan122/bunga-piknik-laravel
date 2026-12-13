<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'tb_pengaturan';

    protected $fillable = [
        'nama_toko', 'email', 'no_hp', 'alamat', 'nama_bank', 'nomor_rekening',
        'atas_nama_rekening', 'biaya_pengiriman', 'notifikasi_pesanan',
        'peringatan_stok', 'zona_waktu'
    ];

    protected function casts(): array
    {
        return [
            'biaya_pengiriman' => 'decimal:2',
            'notifikasi_pesanan' => 'boolean',
            'peringatan_stok' => 'boolean'
        ];
    }
}
