<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $daftarKategori = [
            'bunga segar',
            'bucket bunga',
            'wedding bucket'
        ];

        foreach ($daftarKategori as $nama) {
            $sudahAda = Kategori::whereRaw('LOWER(nama) = ?', [$nama])->exists();

            if (!$sudahAda) {
                Kategori::create(['nama' => $nama]);
            }
        }
    }
}
