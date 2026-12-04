<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'demo@techfixpro.com'],
            [
                'name' => 'Usuario Demo',
                'password' => Hash::make('TechFix123'),
            ]
        );
    }
}
