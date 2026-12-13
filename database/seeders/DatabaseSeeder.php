<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (!User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'nama' => 'Test User',
                'username' => 'testuser',
                'email' => 'test@example.com',
                'no_hp' => '080000000000'
            ]);
        }

        $this->call(KategoriSeeder::class);
        $this->call(ProdukSeeder::class);

        // panggil admin seeder jika belum ada
        if (!User::where('username', 'adminbunga')->exists()) {
            $this->call(AdminSeeder::class);
        }
    }
}
