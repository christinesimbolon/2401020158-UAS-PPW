<?php

namespace Database\Seeders;

use App\Models\Gedung;
use Illuminate\Database\Seeder;

class GedungSeeder extends Seeder
{
    /**
     * Data awal entitas induk (Gedung).
     */
    public function run(): void
    {
        Gedung::firstOrCreate(['nama' => 'Gedung Teknik']);
        Gedung::firstOrCreate(['nama' => 'Gedung Rektorat']);
    }
}
