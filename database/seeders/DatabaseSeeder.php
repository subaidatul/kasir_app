<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\UnitUsahaSeeder; // <-- TAMBAH BARIS INI

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil seeder bawaan untuk User jika ingin ada data user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Panggil seeder UnitUsahaSeeder
        $this->call(UnitUsahaSeeder::class); // <-- TAMBAH BARIS INI
    }
}