<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('kelas');
        $role = strtolower((string) $user->role);

        return match ($role) {
            'guru_bk' => view('dashboard.guru_bk.profil', [
                'user' => $user,
                'roleLabel' => 'Guru BK',
            ]),
            'admin' => view('dashboard.staff.profil', [
                'user' => $user,
                'roleLabel' => 'Admin',
            ]),
            'kepala_sekolah', 'kepsek' => view('dashboard.staff.profil', [
                'user' => $user,
                'roleLabel' => 'Kepala Sekolah',
            ]),
            default => view('dashboard.siswa.profil', [
                'user' => $user,
                'roleLabel' => 'Siswa',
            ]),
        };
    }
}
