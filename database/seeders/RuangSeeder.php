<?php

namespace Database\Seeders;

use App\Models\Gedung;
use App\Models\Ruang;
use Illuminate\Database\Seeder;

class RuangSeeder extends Seeder
{
    /**
     * Data awal entitas anak (Ruang) untuk Paket D.
     */
    public function run(): void
    {
        $teknik = Gedung::where('nama', 'Gedung Teknik')->firstOrFail();
        $rektorat = Gedung::where('nama', 'Gedung Rektorat')->firstOrFail();

        Ruang::updateOrCreate(
            ['kode' => 'RG001'],
            ['nama' => 'Lab Komputer', 'gedung_id' => $teknik->id]
        );

        Ruang::updateOrCreate(
            ['kode' => 'RG002'],
            ['nama' => 'Ruang Seminar', 'gedung_id' => $rektorat->id]
        );
    }
}
