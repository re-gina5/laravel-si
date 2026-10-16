<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Database\Seeder;

class MahasiswaMataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $mataKuliahIds = MataKuliah::pluck('id');

        if ($mataKuliahIds->isEmpty()) {
            $this->command->warn(
                'Data mata kuliah belum tersedia. Jalankan MataKuliahSeeder terlebih dahulu.'
            );

            return;
        }

        Mahasiswa::chunkById(100, function ($mahasiswas) use ($mataKuliahIds) {
            foreach ($mahasiswas as $mahasiswa) {
                $jumlahSaatIni = $mahasiswa->mataKuliahs()->count();
                $jumlahTambahan = max(0, 3 - $jumlahSaatIni);

                if ($jumlahTambahan === 0) {
                    continue;
                }

                $sudahDiambil = $mahasiswa->mataKuliahs()
                    ->pluck('mata_kuliahs.id');

                $pilihanIds = $mataKuliahIds
                    ->diff($sudahDiambil)
                    ->shuffle()
                    ->take($jumlahTambahan);

                $pivotData = [];

                foreach ($pilihanIds as $mataKuliahId) {
                    $pivotData[$mataKuliahId] = [
                        'semester' => fake()->numberBetween(1, 8),
                        'tahun_akademik' => '2026/2027',
                    ];
                }

                $mahasiswa->mataKuliahs()
                    ->syncWithoutDetaching($pivotData);
            }
        });
    }
}