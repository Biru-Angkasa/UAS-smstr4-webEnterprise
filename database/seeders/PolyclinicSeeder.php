<?php

namespace Database\Seeders;

use App\Models\Polyclinic;
use Illuminate\Database\Seeder;

class PolyclinicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name' => 'Poli Gigi', 'cost' => 100000, 'description' => 'Pelayanan pemeriksaan dan perawatan gigi'],
            ['name' => 'Poli Anak', 'cost' => 150000, 'description' => 'Pelayanan pemeriksaan kesehatan anak'],
            ['name' => 'Poli Jantung', 'cost' => 100000, 'description' => 'Pelayanan pemeriksaan dan konsultasi jantung'],
        ];

        Polyclinic::insert($data);
    }
}
