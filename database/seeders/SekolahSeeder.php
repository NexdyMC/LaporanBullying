<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SekolahSeeder extends Seeder
{
    /**
     * Seed contoh data sekolah.
     */
    public function run(): void
    {
        $now = now();

        $sekolah = [
            [
                'npsn' => '20100001',
                'nama' => 'SMK Negeri 1 Contoh',
                'alamat' => 'Jl. Pendidikan No. 1',
                'no_telepon' => '0211234567',
                'email' => 'info@smkn1contoh.sch.id',
                'status' => 'aktif',
            ],
            [
                'npsn' => '20100002',
                'nama' => 'SMA Negeri 2 Contoh',
                'alamat' => 'Jl. Merdeka No. 2',
                'no_telepon' => '0217654321',
                'email' => 'info@sman2contoh.sch.id',
                'status' => 'aktif',
            ],
        ];

        foreach ($sekolah as $item) {
            DB::table('sekolah')->updateOrInsert(
                ['npsn' => $item['npsn']],
                array_merge($item, ['created_at' => $now, 'updated_at' => $now])
            );
        }
    }
}
