<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            [
                'email' => 'praktikum@example.com',
            ],
            [
                'name' => 'User Praktikum',
                'password' => Hash::make('password'),
            ]
        );

        Profile::firstOrCreate(
            [
                'user_id' => $user->id,
            ],
            [
                'nim' => 'F1E126001',
                'phone' => '081234567890',
                'address' => 'Kota Jambi',
            ]
        );
    }
}