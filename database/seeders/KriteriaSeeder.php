<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Kriteria::create([
            'kode' => 'C1',
            'nama' => 'Tonase',
            'bobot' => 0.52,
            'jenis' => 'Benefit'
        ]);
        \App\Models\Kriteria::create([
            'kode' => 'C2',
            'nama' => 'Frekuensi',
            'bobot' => 0.27,
            'jenis' => 'Benefit'
        ]);
        \App\Models\Kriteria::create([
            'kode' => 'C3',
            'nama' => 'Mutu',
            'bobot' => 0.15,
            'jenis' => 'Benefit'
        ]);
        \App\Models\Kriteria::create([
            'kode' => 'C4',
            'nama' => 'Potongan',
            'bobot' => 0.06,
            'jenis' => 'Cost'
        ]);
    }
}
