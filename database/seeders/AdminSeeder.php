<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Seed the default administrator account.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@safevoice.sch.id'],
            [
                'name' => 'Administrator',
                'no_telepon' => '081234567890',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'sekolah_id' => DB::table('sekolah')->where('npsn', '20100001')->value('id'),
                'nomor_induk' => 'ADM001',
                'email_verified_at' => now(),
            ]
        );
    }
}
