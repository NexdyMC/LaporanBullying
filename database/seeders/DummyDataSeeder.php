<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummyDataSeeder extends Seeder
{
    /**
     * Seed minimal development accounts and classes.
     */
    public function run(): void
    {
        $now = now();

        // 1. Data Kelas
        DB::table('kelas')->updateOrInsert(
            ['nama_kelas' => 'X RPL 1'],
            ['wali_kelas_id' => null, 'created_at' => $now, 'updated_at' => $now]
        );
        DB::table('kelas')->updateOrInsert(
            ['nama_kelas' => 'XI RPL 1'],
            ['wali_kelas_id' => null, 'created_at' => $now, 'updated_at' => $now]
        );
        DB::table('kelas')->updateOrInsert(
            ['nama_kelas' => 'XII RPL 1'],
            ['wali_kelas_id' => null, 'created_at' => $now, 'updated_at' => $now]
        );

        $kelasXRpl1 = DB::table('kelas')->where('nama_kelas', 'X RPL 1')->value('id');

        // 2. Akun Pengujian
        $users = [
            [
                'email' => 'aaji@gmail.com',
                'name' => 'Aaji',
                'no_telepon' => '081333330001',
                'password' => '1234',
                'role' => 'siswa',
                'nomor_induk' => 'NIS2026001',
                'kelas_id' => $kelasXRpl1,
            ],
            [
                'email' => 'nexdy@gmail.com',
                'name' => 'Nexdy Guru BK',
                'no_telepon' => '081211110001',
                'password' => 'nxyz',
                'role' => 'guru_bk',
                'nomor_induk' => 'NIP19850101',
                'kelas_id' => null,
            ],
            [
                'email' => 'febripratama@gmail.com',
                'name' => 'Febri Pratama',
                'no_telepon' => '081333330002',
                'password' => 'nxyz',
                'role' => 'siswa',
                'nomor_induk' => 'NIS2026002',
                'kelas_id' => $kelasXRpl1,
            ],
        ];

        foreach ($users as $item) {
            User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'no_telepon' => $item['no_telepon'],
                    'password' => $item['password'],
                    'role' => $item['role'],
                    'nomor_induk' => $item['nomor_induk'],
                    'kelas_id' => $item['kelas_id'],
                    'email_verified_at' => $now,
                ]
            );
        }
    }
}
