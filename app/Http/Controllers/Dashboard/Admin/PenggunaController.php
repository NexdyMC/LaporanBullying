<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\kelas;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    private const ALLOWED_ROLES = ['siswa', 'guru_bk', 'admin'];

    private const ALLOWED_PER_PAGE = [15, 30, 50];

    private const ALLOWED_SORTS = ['name', 'nomor_induk', 'email', 'role'];

    public function index(Request $request): View
    {
        $role = $request->string('role')->toString();
        $search = trim($request->string('q')->toString());
        $kelasId = $request->integer('kelas_id') ?: null;

        $perPage = $request->integer('per_page', 15);
        if (! in_array($perPage, self::ALLOWED_PER_PAGE, true)) {
            $perPage = 15;
        }

        $sort = $request->string('sort', 'name')->toString();
        if (! in_array($sort, self::ALLOWED_SORTS, true)) {
            $sort = 'name';
        }

        $dir = strtolower($request->string('dir', 'asc')->toString()) === 'desc' ? 'desc' : 'asc';

        $query = User::query()->with('kelas');

        if ($role !== '' && $role !== 'semua' && in_array($role, self::ALLOWED_ROLES, true)) {
            $query->where('role', $role);
        } else {
            $role = 'semua';
        }

        if ($kelasId !== null) {
            $query->where('kelas_id', $kelasId);
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search): void {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nomor_induk', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy($sort, $dir)->paginate($perPage)->withQueryString();
        $kelasList = kelas::orderBy('nama_kelas')->get(['id', 'nama_kelas']);
        $totalPengguna = User::count();
        $totalKelas = $kelasList->count();

        return view('dashboard.admin.pengguna', [
            'users' => $users,
            'kelasList' => $kelasList,
            'selectedRole' => $role,
            'selectedKelas' => $kelasId,
            'search' => $search,
            'perPage' => $perPage,
            'sort' => $sort,
            'dir' => $dir,
            'totalPengguna' => $totalPengguna,
            'totalKelas' => $totalKelas,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'nomor_induk' => ['nullable', 'string', 'max:30', 'unique:users,nomor_induk'],
            'role' => ['required', Rule::in(self::ALLOWED_ROLES)],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'nomor_induk.unique' => 'NIS/NIP sudah terdaftar.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak valid.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        if ($validated['role'] !== 'siswa') {
            $validated['kelas_id'] = null;
        }

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'nomor_induk' => ['nullable', 'string', 'max:30', Rule::unique('users', 'nomor_induk')->ignore($user->id)],
            'role' => ['required', Rule::in(self::ALLOWED_ROLES)],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'nomor_induk.unique' => 'NIS/NIP sudah digunakan akun lain.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak valid.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid.',
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== 'admin') {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat menurunkan role akun Admin yang sedang digunakan.');
        }

        if ($validated['role'] !== 'siswa') {
            $validated['kelas_id'] = null;
        }

        $user->update($validated);

        return redirect()
            ->route('admin.pengguna.index', $request->only(['role', 'q']))
            ->with('success', "Data pengguna \"{$user->name}\" berhasil diperbarui.");
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', "Password untuk akun \"{$user->name}\" berhasil direset.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if (Laporan::where('korban_id', $user->id)->exists()) {
            return back()->with('error', "Akun \"{$user->name}\" tidak dapat dihapus karena masih tercatat sebagai korban pada data laporan.");
        }

        try {
            $name = $user->name;
            $user->delete();

            return back()->with('success', "Akun \"{$name}\" berhasil dihapus.");
        } catch (QueryException) {
            return back()->with('error', "Akun \"{$user->name}\" tidak dapat dihapus karena masih terhubung dengan data lain.");
        }
    }
}
