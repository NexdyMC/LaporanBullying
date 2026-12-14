<?php

namespace App\Http\Controllers\Dashboard\Siswa;

use App\Http\Controllers\Controller;
use App\Models\SosAlert;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DaruratController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $activeSos = SosAlert::where('user_id', $user->id)
            ->where('status', 'aktif')
            ->latest()
            ->first();

        $guruBkPhone = DB::table('users')
            ->where('role', 'guru_bk')
            ->whereNotNull('no_telepon')
            ->value('no_telepon') ?? '';

        return view('dashboard.siswa.darurat', [
            'activeSos' => $activeSos,
            'guruBkPhone' => $guruBkPhone,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'lokasi' => ['nullable', 'string', 'max:150'],
        ]);

        // Hindari duplikasi SOS aktif milik siswa yang sama
        $sos = SosAlert::where('user_id', $user->id)
            ->where('status', 'aktif')
            ->latest()
            ->first();

        if (! $sos) {
            $sos = SosAlert::create([
                'user_id' => $user->id,
                'lokasi' => $validated['lokasi'] ?: null,
                'status' => 'aktif',
            ]);
        } elseif (! empty($validated['lokasi'])) {
            $sos->update(['lokasi' => $validated['lokasi']]);
        }

        return response()->json([
            'ok' => true,
            'sos_id' => $sos->id,
            'lokasi' => $sos->lokasi,
            'status' => $sos->status,
        ]);
    }

    public function updateLokasi(Request $request, SosAlert $sosAlert): JsonResponse
    {
        if ($sosAlert->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'lokasi' => ['nullable', 'string', 'max:150'],
        ]);

        $sosAlert->update([
            'lokasi' => $validated['lokasi'] ?: null,
        ]);

        return response()->json([
            'ok' => true,
            'lokasi' => $sosAlert->lokasi,
        ]);
    }

    public function selesai(Request $request, SosAlert $sosAlert): JsonResponse
    {
        $user = $request->user();

        if ($sosAlert->user_id !== $user->id) {
            abort(403);
        }

        $sosAlert->update([
            'status' => 'selesai',
            'diakhiri_oleh_id' => $user->id,
            'ended_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'status' => 'selesai',
        ]);
    }
}
