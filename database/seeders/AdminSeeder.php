<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Seed the default administrator account.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Febri Pratama',
                'no_telepon' => '082125689760',
                'password' => '1234nxyz',
                'role' => 'admin',
                'nomor_induk' => 'ADM001',
                'email_verified_at' => now(),
            ]
        );
    }
}
