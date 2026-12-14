<?php

namespace App\Http\Controllers\Dashboard\Siswa;

use App\Http\Controllers\Controller;
use App\Models\BuktiLaporan;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Tanggapan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $laporanAktif = Laporan::with(['korban.kelas', 'terlapor.kelas', 'kategori'])
            ->where(function ($q) use ($user): void {
                $q->where('pelapor_id', $user->id)
                    ->orWhere('korban_id', $user->id);
            })
            ->whereIn('status', ['diterima', 'diverifikasi', 'diproses'])
            ->latest()
            ->get();

        return view('dashboard.siswa.laporan', [
            'laporanAktif' => $laporanAktif,
        ]);
    }

    public function create(): View
    {
        return view('dashboard.siswa.form-laporan', [
            'kategoriList' => Kategori::orderBy('nama')->get(),
            'kelasList' => DB::table('kelas')->orderBy('nama_kelas')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'peran' => ['required', 'in:Korban,Saksi'],
            'korban_nama' => ['nullable', 'string', 'max:80'],
            'korban_kelas' => ['nullable', 'string', 'max:20'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'lokasi' => ['required', 'string', 'max:255'],
            'lokasi_lain' => ['nullable', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'exists:kategori,nama'],
            'terlapor_nama' => ['nullable', 'string', 'max:80'],
            'terlapor_kelas' => ['nullable', 'string', 'max:20'],
            'kronologi' => ['required', 'string', 'min:20', 'max:2000'],
            'bukti' => ['required', 'array', 'min:1', 'max:5'],
            'bukti.*' => ['file', 'max:25600', 'mimes:jpg,jpeg,png,webp,mp4,mov,avi,pdf,doc,docx'],
        ]);

        $lokasiFinal = $validated['lokasi'] === 'Lainnya'
            ? ($validated['lokasi_lain'] ?: 'Lainnya')
            : $validated['lokasi'];

        $user = $request->user();
        $duplikat = Laporan::where('korban_id', $user->id)
            ->where('tanggal_kejadian', $validated['tanggal'])
            ->where('lokasi_kejadian', $lokasiFinal)
            ->where('deskripsi', $validated['kronologi'])
            ->where('created_at', '>=', now()->subMinutes(2))
            ->exists();

        if ($duplikat) {
            return redirect()
                ->route('siswa.riwayat')
                ->with('success', 'Laporan yang sama baru saja terkirim (duplikat dicegah).');
        }

        $laporan = DB::transaction(function () use ($request, $validated): Laporan {
            $user = $request->user();
            $lokasi = $validated['lokasi'] === 'Lainnya'
                ? ($validated['lokasi_lain'] ?: 'Lainnya')
                : $validated['lokasi'];

            $korbanId = $user->id;
            if ($validated['peran'] === 'Saksi' && ! empty($validated['korban_nama'])) {
                $korbanUser = User::where('name', 'like', '%'.$validated['korban_nama'].'%')->first();
                if ($korbanUser) {
                    $korbanId = $korbanUser->id;
                }
            }

            $laporan = Laporan::create([
                'pelapor_id' => $request->boolean('rahasia') ? null : $user->id,
                'korban_id' => $korbanId,
                'peran_pelapor' => strtolower($validated['peran']),
                'tanggal_kejadian' => $validated['tanggal'],
                'lokasi_kejadian' => $lokasi,
                'deskripsi' => $validated['kronologi'],
                'status' => 'diterima',
            ]);

            $kategori = Kategori::where('nama', $validated['kategori'])->first();
            if ($kategori) {
                $laporan->kategori()->attach($kategori->id);
            }

            if (! $request->boolean('terlapor_tidak_diketahui') && ! empty($validated['terlapor_nama'])) {
                $terlapor = User::where('name', 'like', '%'.$validated['terlapor_nama'].'%')->first();
                if ($terlapor) {
                    $laporan->terlapor()->attach($terlapor->id);
                }
            }

            foreach ($request->file('bukti', []) as $file) {
                $mime = (string) $file->getMimeType();
                $tipe = str_starts_with($mime, 'image/')
                    ? 'foto'
                    : (str_starts_with($mime, 'video/') ? 'video' : 'dokumen');

                $path = $file->store('bukti', 'public');

                BuktiLaporan::create([
                    'laporan_id' => $laporan->id,
                    'tipe' => $tipe,
                    'file_path' => $path,
                    'diambil_pada' => now(),
                ]);
            }

            Tanggapan::create([
                'laporan_id' => $laporan->id,
                'user_id' => $user->id,
                'tahap' => 'diterima',
                'catatan' => 'Laporan dikirim oleh siswa dan diterima sistem.',
            ]);

            return $laporan;
        });

        return redirect()
            ->route('siswa.riwayat')
            ->with('success', "Laporan #{$laporan->id} berhasil dikirim dan diterima sistem.");
    }
}
