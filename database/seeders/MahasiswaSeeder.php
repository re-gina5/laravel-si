<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $programStudiIds = ProgramStudi::pluck('id');

        if ($programStudiIds->isEmpty()) {
            $this->command->warn(
                'Data program studi belum tersedia. Jalankan ProgramStudiSeeder terlebih dahulu.'
            );

            return;
        }

        $jumlahTambahan = max(0, 100 - Mahasiswa::count());

        for ($i = 0; $i < $jumlahTambahan; $i++) {
            do {
                $nim = 'F1E' . fake()->numerify('########');
            } while (Mahasiswa::where('nim', $nim)->exists());

            do {
                $email = fake()->safeEmail();
            } while (Mahasiswa::where('email', $email)->exists());

            Mahasiswa::factory()->create([
                'program_studi_id' => $programStudiIds->random(),
                'nim' => $nim,
                'email' => $email,
            ]);
        }
    }
}