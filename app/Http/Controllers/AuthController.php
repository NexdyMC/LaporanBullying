<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['login'])
            ->orWhere('no_telepon', $credentials['login'])
            ->first();

        // Mendukung password plain-text sementara saat dev maupun Bcrypt hash
        $passwordValid = $user && (
            $user->password === $credentials['password']
            || (str_starts_with($user->password, '$2') && Hash::check($credentials['password'], $user->password))
        );

        if (! $passwordValid) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->with('error', 'Email / nomor telepon atau password salah.');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return match ($user->role) {
            'admin' => redirect()->route('admin.home'),
            'guru_bk' => redirect()->route('guru.bk.home'),
            'guru' => redirect()->route('guru.wali.home'),
            'kepala_sekolah', 'kepsek' => redirect()->route('sekolah.home'),
            default => redirect()->route('siswa.home'),
        };
    }
}
