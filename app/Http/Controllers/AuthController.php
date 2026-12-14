<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;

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

        return $this->redirectByRole($user);
    }

    public function redirectToGoogle(): SymfonyRedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')
                ->setHttpClient(new \GuzzleHttp\Client([
                    'curl' => [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4],
                ]))
                ->user();
        } catch (\Throwable $e) {
            $errorType = $e::class;
            $errorMessage = $e->getMessage();

            Log::error('Google OAuth callback error', [
                'type' => $errorType,
                'message' => $errorMessage,
            ]);

            $detail = config('app.debug')
                ? " ({$errorType}: {$errorMessage})"
                : '';

            return redirect()->route('login')
                ->with('error', 'Gagal masuk dengan Google. Silakan coba lagi.'.$detail);
        }

        $user = User::where('email', $googleUser->getEmail())->first();

        if ($user) {
            Auth::login($user, true);
            $request->session()->regenerate();

            return $this->redirectByRole($user);
        }

        session([
            'google_register' => [
                'name' => $googleUser->getName() ?? '',
                'email' => $googleUser->getEmail() ?? '',
            ],
        ]);

        return redirect()->route('register')
            ->with('info', 'Lengkapi data diri berikut untuk menyelesaikan pendaftaran.');
    }

    public function showRegister(): View
    {
        return view('auth.register', [
            'kelasList' => DB::table('kelas')->orderBy('nama_kelas')->get(),
            'googleData' => session('google_register'),
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'nomor_induk' => ['nullable', 'string', 'max:30', 'unique:users,nomor_induk'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $fromGoogle = session()->has('google_register');

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'kelas_id' => $validated['kelas_id'],
            'nomor_induk' => $validated['nomor_induk'] ?: null,
            'no_telepon' => $validated['no_telepon'] ?: null,
            'password' => Hash::make($validated['password']),
            'role' => 'siswa',
            'email_verified_at' => $fromGoogle ? now() : null,
        ]);

        session()->forget('google_register');
        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('siswa.home');
    }

    public function showLengkapiData(): View
    {
        return view('auth.lengkapi-data', [
            'kelasList' => DB::table('kelas')->orderBy('nama_kelas')->get(),
            'googleData' => session('google_register'),
        ]);
    }

    public function storeLengkapiData(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'nomor_induk' => ['nullable', 'string', 'max:30'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
        ]);

        return redirect()->route('menunggu-persetujuan')
            ->with('info', 'Data diri berhasil dikirim. Menunggu persetujuan Admin sekolah.');
    }

    public function menungguPersetujuan(): View
    {
        return view('auth.menunggu-persetujuan');
    }

    private function redirectByRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.home'),
            'guru_bk' => redirect()->route('guru.bk.home'),
            'kepala_sekolah', 'kepsek' => redirect()->route('sekolah.home'),
            default => redirect()->route('siswa.home'),
        };
    }
}
