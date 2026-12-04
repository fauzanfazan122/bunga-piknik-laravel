<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    // tabel
    protected $table = 'tb_kategori';

    // kolom yang bisa diisi
    protected $fillable = [
        'nama'
    ];
}
