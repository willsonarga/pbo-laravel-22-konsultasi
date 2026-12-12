<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            [
                'email' => 'admin@konsultasidokter.test',
            ],
            [
                'name' => 'Admin Konsultasi',
                'password' => 'Admin12345',
            ]
        );

        // Menentukan role Admin secara aman
        $admin->forceFill([
            'role' => 'admin',
        ])->save();
    }
}
