<?php

namespace Database\Seeders;

use App\Models\MataKuliah;
use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $mataKuliahs = [
            [
                'kode' => 'SI001',
                'nama' => 'Pemrograman Berbasis Web Lanjut',
                'sks' => 3,
            ],
            [
                'kode' => 'SI002',
                'nama' => 'Basis Data',
                'sks' => 3,
            ],
            [
                'kode' => 'SI003',
                'nama' => 'Sistem Cerdas',
                'sks' => 3,
            ],
            [
                'kode' => 'SI004',
                'nama' => 'Analisis dan Perancangan Sistem',
                'sks' => 3,
            ],
            [
                'kode' => 'SI005',
                'nama' => 'Jaringan Komputer',
                'sks' => 3,
            ],
        ];

        foreach ($mataKuliahs as $mataKuliah) {
            MataKuliah::firstOrCreate(
                [
                    'kode' => $mataKuliah['kode'],
                ],
                [
                    'nama' => $mataKuliah['nama'],
                    'sks' => $mataKuliah['sks'],
                ]
            );
        }
    }
}