<?php

namespace Database\Seeders;

use App\Models\Prodi;
use Illuminate\Database\Seeder;

class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        $items = ['Informatika', 'Sistem Informasi', 'Teknik Industri', 'Manajemen', 'Akuntansi'];
        foreach ($items as $i) {
            Prodi::firstOrCreate(['nama_prodi' => $i]);
        }
    }
}
