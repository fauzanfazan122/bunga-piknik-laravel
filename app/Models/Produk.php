<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    //tabel
    protected $table = 'tb_produk';

    //kolom yang bisa diisi
    protected $fillable = [
        'nama',
        'deskripsi',
        'kategori',
        'jenis',
        'harga',
        'stock',
        'gambar'
    ]; 

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'produk_id');
    }
    
}
