<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    /**
     * Seed the bullying categories.
     */
    public function run(): void
    {
        $now = now();

        $categories = [
            'Fisik',
            'Verbal',
            'Sosial / Pengucilan',
            'Siber (Cyberbullying)',
            'Pemalakan / Pemerasan',
            'Pelecehan',
        ];

        foreach ($categories as $nama) {
            DB::table('kategori')->updateOrInsert(
                ['nama' => $nama],
                ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
