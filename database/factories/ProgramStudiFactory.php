<?php

namespace Database\Factories;

use App\Models\ProgramStudi;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProgramStudiFactory extends Factory
{
    protected $model = ProgramStudi::class;

    public function definition(): array
    {
        return [
            'kode' => fake()->unique()->bothify('PS-####??'),
            'nama' => 'Program Studi ' . fake()->unique()->word(),
            'jenjang' => 'S1',
        ];
    }
}