<?php

namespace Database\Seeders;

use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class ProgramStudiSeeder extends Seeder
{
    public function run(): void
    {
        $programStudis = [
            [
                'kode' => 'SI',
                'nama' => 'Sistem Informasi',
                'jenjang' => 'S1',
            ],
            [
                'kode' => 'IF',
                'nama' => 'Informatika',
                'jenjang' => 'S1',
            ],
            [
                'kode' => 'TK',
                'nama' => 'Teknik Komputer',
                'jenjang' => 'S1',
            ],
        ];

        foreach ($programStudis as $programStudi) {
            ProgramStudi::firstOrCreate(
                [
                    'kode' => $programStudi['kode'],
                ],
                [
                    'nama' => $programStudi['nama'],
                    'jenjang' => $programStudi['jenjang'],
                ]
            );
        }
    }
}