<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Urutan seed: gedung -> ruang -> user.
     * Ruang membutuhkan gedung_id dari tabel gedungs.
     */
    public function run(): void
    {
        $this->call([
            GedungSeeder::class,
            RuangSeeder::class,
            UserSeeder::class,
        ]);
    }
}
