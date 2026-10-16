<?php

namespace Database\Factories;

use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Database\Eloquent\Factories\Factory;

class MahasiswaFactory extends Factory
{
    protected $model = Mahasiswa::class;

    public function definition(): array
    {
        return [
            'program_studi_id' => ProgramStudi::factory(),
            'nim' => fake()->unique()->numerify('F1E########'),
            'nama' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
        ];
    }
}