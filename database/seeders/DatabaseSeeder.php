<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gestionpro.com'],
            [
                'name' => 'Administrateur Principal',
                'password' => 'admin123',
                'role' => 'admin',
                'is_verified' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
