<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    protected $model = Profile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nim' => fake()->optional()->numerify('F1E########'),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->city(),
        ];
    }
}