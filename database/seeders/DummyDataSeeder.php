<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    /**
     * Seed dummy data for development and testing.
     */
    public function run(): void
    {
        $now = now();
        $password = Hash::make('password');
        $sekolahId = DB::table('sekolah')->where('npsn', '20100001')->value('id');
        $sekolah2Id = DB::table('sekolah')->where('npsn', '20100002')->value('id');

        // 1. Akun Guru BK & Guru (Wali Kelas)
        $guruBk1 = User::updateOrCreate(
            ['email' => 'bk1@safevoice.sch.id'],
            [
                'name' => 'Ibu Ratna Dewi, S.Pd.',
                'no_telepon' => '081211110001',
                'password' => $password, 'sekolah_id' => $sekolahId,
                'role' => 'guru_bk',
                'nomor_induk' => 'NIP19850101',
                'email_verified_at' => $now,
            ]
        );

        $guruBk2 = User::updateOrCreate(
            ['email' => 'bk2@safevoice.sch.id'],
            [
                'name' => 'Bapak Hendra Wijaya, S.Psi.',
                'no_telepon' => '081211110002',
                'password' => $password, 'sekolah_id' => $sekolahId,
                'role' => 'guru_bk',
                'nomor_induk' => 'NIP19870315',
                'email_verified_at' => $now,
            ]
        );

        $wali1 = User::updateOrCreate(
            ['email' => 'wali1@safevoice.sch.id'],
            [
                'name' => 'Bapak Agus Santoso, S.Kom.',
                'no_telepon' => '081222220001',
                'password' => $password, 'sekolah_id' => $sekolahId,
                'role' => 'guru',
                'nomor_induk' => 'NIP19890520',
                'email_verified_at' => $now,
            ]
        );

        $wali2 = User::updateOrCreate(
            ['email' => 'wali2@safevoice.sch.id'],
            [
                'name' => 'Ibu Siti Aminah, M.Pd.',
                'no_telepon' => '081222220002',
                'password' => $password, 'sekolah_id' => $sekolahId,
                'role' => 'guru',
                'nomor_induk' => 'NIP19900712',
                'email_verified_at' => $now,
            ]
        );

        // 2. Data Kelas
        DB::table('kelas')->updateOrInsert(
            ['nama_kelas' => 'X RPL 1'],
            ['sekolah_id' => $sekolahId, 'wali_kelas_id' => $wali1->id, 'created_at' => $now, 'updated_at' => $now]
        );
        DB::table('kelas')->updateOrInsert(
            ['nama_kelas' => 'XI RPL 1'],
            ['sekolah_id' => $sekolahId, 'wali_kelas_id' => $wali2->id, 'created_at' => $now, 'updated_at' => $now]
        );

        $kelasXRpl1 = DB::table('kelas')->where('nama_kelas', 'X RPL 1')->value('id');
        $kelasXiRpl1 = DB::table('kelas')->where('nama_kelas', 'XI RPL 1')->value('id');

        // 3. Akun Siswa
        $siswaData = [
            ['email' => 'andi@siswa.sch.id', 'name' => 'Andi Pratama', 'no_telepon' => '081333330001', 'nomor_induk' => 'NIS2026001', 'kelas_id' => $kelasXRpl1],
            ['email' => 'budi@siswa.sch.id', 'name' => 'Budi Setiawan', 'no_telepon' => '081333330002', 'nomor_induk' => 'NIS2026002', 'kelas_id' => $kelasXRpl1],
            ['email' => 'citra@siswa.sch.id', 'name' => 'Citra Lestari', 'no_telepon' => '081333330003', 'nomor_induk' => 'NIS2026003', 'kelas_id' => $kelasXRpl1],
            ['email' => 'dimas@siswa.sch.id', 'name' => 'Dimas Saputra', 'no_telepon' => '081333330004', 'nomor_induk' => 'NIS2025001', 'kelas_id' => $kelasXiRpl1],
            ['email' => 'eka@siswa.sch.id', 'name' => 'Eka Putri', 'no_telepon' => '081333330005', 'nomor_induk' => 'NIS2025002', 'kelas_id' => $kelasXiRpl1],
        ];

        $siswa = [];
        foreach ($siswaData as $item) {
            $siswa[$item['email']] = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'no_telepon' => $item['no_telepon'],
                    'password' => $password, 'sekolah_id' => $sekolahId,
                    'role' => 'siswa',
                    'nomor_induk' => $item['nomor_induk'],
                    'kelas_id' => $item['kelas_id'],
                    'email_verified_at' => $now,
                ]
            );
        }

        // 4. Data sekolah kedua (untuk menguji pemisahan data antar sekolah)
        User::updateOrCreate(
            ['email' => 'bk@sman2contoh.sch.id'],
            [
                'name' => 'Ibu Lina Marlina, S.Psi.',
                'no_telepon' => '081244440001',
                'password' => $password,
                'sekolah_id' => $sekolah2Id,
                'role' => 'guru_bk',
                'nomor_induk' => 'NIP19910101',
                'email_verified_at' => $now,
            ]
        );

        DB::table('kelas')->updateOrInsert(
            ['nama_kelas' => 'X IPA 1'],
            ['sekolah_id' => $sekolah2Id, 'wali_kelas_id' => null, 'created_at' => $now, 'updated_at' => $now]
        );
        $kelasIpa = DB::table('kelas')->where('nama_kelas', 'X IPA 1')->value('id');

        User::updateOrCreate(
            ['email' => 'rina@sman2contoh.sch.id'],
            [
                'name' => 'Rina Kartika',
                'no_telepon' => '081355550001',
                'password' => $password,
                'sekolah_id' => $sekolah2Id,
                'role' => 'siswa',
                'nomor_induk' => 'NIS2026101',
                'kelas_id' => $kelasIpa,
                'email_verified_at' => $now,
            ]
        );

        // Hindari duplikasi laporan jika seeder dijalankan ulang
        if (DB::table('laporan')->exists()) {
            return;
        }

        $kategori = DB::table('kategori')->pluck('id', 'nama');

        // 4. Contoh Laporan (mencakup semua status: diterima, diverifikasi, diproses, selesai, ditolak)
        $laporan1Id = DB::table('laporan')->insertGetId([
            'sekolah_id' => $sekolahId,
            'pelapor_id' => $siswa['andi@siswa.sch.id']->id,
            'korban_id' => $siswa['andi@siswa.sch.id']->id,
            'peran_pelapor' => 'korban',
            'tanggal_kejadian' => now()->subDays(1)->toDateString(),
            'lokasi_kejadian' => 'Kantin Sekolah',
            'deskripsi' => 'Uang jajan saya diminta paksa saat jam istirahat oleh kakak kelas.',
            'status' => 'diterima',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('laporan_kategori')->insert([
            ['laporan_id' => $laporan1Id, 'kategori_id' => $kategori['Pemalakan / Pemerasan'], 'created_at' => $now, 'updated_at' => $now],
            ['laporan_id' => $laporan1Id, 'kategori_id' => $kategori['Verbal'], 'created_at' => $now, 'updated_at' => $now],
        ]);
        DB::table('laporan_terlapor')->insert([
            ['laporan_id' => $laporan1Id, 'terlapor_id' => $siswa['dimas@siswa.sch.id']->id, 'created_at' => $now, 'updated_at' => $now],
        ]);
        DB::table('bukti_laporan')->insert([
            'laporan_id' => $laporan1Id,
            'tipe' => 'foto',
            'file_path' => 'bukti/dummy-kantin-01.jpg',
            'diambil_pada' => now()->subDays(1),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $laporan2Id = DB::table('laporan')->insertGetId([
            'sekolah_id' => $sekolahId,
            'pelapor_id' => $siswa['citra@siswa.sch.id']->id,
            'korban_id' => $siswa['budi@siswa.sch.id']->id,
            'peran_pelapor' => 'saksi',
            'tanggal_kejadian' => now()->subDays(3)->toDateString(),
            'lokasi_kejadian' => 'Lapangan Basket',
            'deskripsi' => 'Saya melihat Budi didorong hingga terjatuh dan diejek di depan teman-temannya.',
            'status' => 'diverifikasi',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('laporan_kategori')->insert([
            ['laporan_id' => $laporan2Id, 'kategori_id' => $kategori['Fisik'], 'created_at' => $now, 'updated_at' => $now],
            ['laporan_id' => $laporan2Id, 'kategori_id' => $kategori['Verbal'], 'created_at' => $now, 'updated_at' => $now],
        ]);
        DB::table('laporan_terlapor')->insert([
            ['laporan_id' => $laporan2Id, 'terlapor_id' => $siswa['dimas@siswa.sch.id']->id, 'created_at' => $now, 'updated_at' => $now],
        ]);
        DB::table('bukti_laporan')->insert([
            'laporan_id' => $laporan2Id,
            'tipe' => 'video',
            'file_path' => 'bukti/dummy-lapangan-02.mp4',
            'diambil_pada' => now()->subDays(3),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('tanggapan')->insert([
            'laporan_id' => $laporan2Id,
            'user_id' => $wali1->id,
            'tahap' => 'diverifikasi',
            'catatan' => 'Laporan sesuai dengan kejadian di kelas X RPL 1, diteruskan ke Guru BK.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $laporan3Id = DB::table('laporan')->insertGetId([
            'sekolah_id' => $sekolahId,
            'pelapor_id' => $siswa['eka@siswa.sch.id']->id,
            'korban_id' => $siswa['eka@siswa.sch.id']->id,
            'peran_pelapor' => 'korban',
            'tanggal_kejadian' => now()->subDays(5)->toDateString(),
            'lokasi_kejadian' => 'Grup WhatsApp Kelas',
            'deskripsi' => 'Foto saya diedit menjadi bahan ejekan dan disebarkan di grup kelas.',
            'status' => 'diproses',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('laporan_kategori')->insert([
            ['laporan_id' => $laporan3Id, 'kategori_id' => $kategori['Siber (Cyberbullying)'], 'created_at' => $now, 'updated_at' => $now],
        ]);
        DB::table('laporan_terlapor')->insert([
            ['laporan_id' => $laporan3Id, 'terlapor_id' => $siswa['dimas@siswa.sch.id']->id, 'created_at' => $now, 'updated_at' => $now],
        ]);
        DB::table('bukti_laporan')->insert([
            'laporan_id' => $laporan3Id,
            'tipe' => 'foto',
            'file_path' => 'bukti/dummy-chat-03.png',
            'diambil_pada' => now()->subDays(5),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('tanggapan')->insert([
            'laporan_id' => $laporan3Id,
            'user_id' => $guruBk1->id,
            'tahap' => 'diproses',
            'catatan' => 'Korban dan terlapor sudah dipanggil untuk sesi konseling awal.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('tindak_lanjut')->insert([
            'laporan_id' => $laporan3Id,
            'guru_bk_id' => $guruBk1->id,
            'jenis' => 'konseling',
            'tanggal' => now()->subDays(2)->toDateString(),
            'catatan' => 'Sesi konseling individu dengan korban untuk pemulihan psikologis.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $laporan4Id = DB::table('laporan')->insertGetId([
            'sekolah_id' => $sekolahId,
            'pelapor_id' => $siswa['budi@siswa.sch.id']->id,
            'korban_id' => $siswa['budi@siswa.sch.id']->id,
            'peran_pelapor' => 'korban',
            'tanggal_kejadian' => now()->subDays(10)->toDateString(),
            'lokasi_kejadian' => 'Koridor Lantai 2',
            'deskripsi' => 'Saya dikucilkan dan dilarang ikut kerja kelompok oleh teman sekelas.',
            'status' => 'selesai',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('laporan_kategori')->insert([
            ['laporan_id' => $laporan4Id, 'kategori_id' => $kategori['Sosial / Pengucilan'], 'created_at' => $now, 'updated_at' => $now],
        ]);
        DB::table('laporan_terlapor')->insert([
            ['laporan_id' => $laporan4Id, 'terlapor_id' => $siswa['andi@siswa.sch.id']->id, 'created_at' => $now, 'updated_at' => $now],
        ]);
        DB::table('bukti_laporan')->insert([
            'laporan_id' => $laporan4Id,
            'tipe' => 'dokumen',
            'file_path' => 'bukti/dummy-catatan-04.pdf',
            'diambil_pada' => now()->subDays(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('tanggapan')->insert([
            'laporan_id' => $laporan4Id,
            'user_id' => $guruBk2->id,
            'tahap' => 'selesai',
            'catatan' => 'Mediasi berhasil dilakukan dan kedua belah pihak sepakat berdamai.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('tindak_lanjut')->insert([
            'laporan_id' => $laporan4Id,
            'guru_bk_id' => $guruBk2->id,
            'jenis' => 'mediasi',
            'tanggal' => now()->subDays(7)->toDateString(),
            'catatan' => 'Pertemuan mediasi disaksikan wali kelas, terlapor meminta maaf secara langsung.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $laporan5Id = DB::table('laporan')->insertGetId([
            'sekolah_id' => $sekolahId,
            'pelapor_id' => $siswa['andi@siswa.sch.id']->id,
            'korban_id' => $siswa['citra@siswa.sch.id']->id,
            'peran_pelapor' => 'saksi',
            'tanggal_kejadian' => now()->subDays(6)->toDateString(),
            'lokasi_kejadian' => 'Parkiran Sekolah',
            'deskripsi' => 'Laporan duplikat dengan bukti tidak relevan.',
            'status' => 'ditolak',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('laporan_kategori')->insert([
            ['laporan_id' => $laporan5Id, 'kategori_id' => $kategori['Verbal'], 'created_at' => $now, 'updated_at' => $now],
        ]);
        DB::table('laporan_terlapor')->insert([
            ['laporan_id' => $laporan5Id, 'terlapor_id' => $siswa['budi@siswa.sch.id']->id, 'created_at' => $now, 'updated_at' => $now],
        ]);
        DB::table('bukti_laporan')->insert([
            'laporan_id' => $laporan5Id,
            'tipe' => 'foto',
            'file_path' => 'bukti/dummy-blur-05.jpg',
            'diambil_pada' => now()->subDays(6),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('tanggapan')->insert([
            'laporan_id' => $laporan5Id,
            'user_id' => $wali2->id,
            'tahap' => 'diverifikasi',
            'catatan' => 'Laporan ditolak karena foto bukti buram dan tidak menunjukkan kejadian terkait.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
