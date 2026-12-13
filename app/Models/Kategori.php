<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    // tabel
    protected $table = 'tb_kategori';

    // kolom yang bisa diisi
    protected $fillable = [
        'nama'
    ];

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'kategori', 'nama');
    }
}
