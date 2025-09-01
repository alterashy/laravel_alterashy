<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RumahSakit;
use App\Models\Pasien;

class RumahSakitPasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rs1 = RumahSakit::create([
            'nama_rumah_sakit' => 'RSUD Kota Baru',
            'alamat' => 'Jl. Merdeka No. 10',
            'email' => 'info@rsud.com',
            'telepon' => '021-12345678'
        ]);

        $rs2 = RumahSakit::create([
            'nama_rumah_sakit' => 'RS Islam Jakarta',
            'alamat' => 'Jl. Sudirman No. 5',
            'email' => 'info@rsislam.com',
            'telepon' => '021-87654321'
        ]);

        Pasien::create([
            'nama_pasien' => 'Budi Santoso',
            'alamat' => 'Jl. Mawar',
            'no_telpon' => '081234567890',
            'rumah_sakit_id' => $rs1->id
        ]);

        Pasien::create([
            'nama_pasien' => 'Ani Rahayu',
            'alamat' => 'Jl. Melati',
            'no_telpon' => '081234567891',
            'rumah_sakit_id' => $rs2->id
        ]);
    }
}