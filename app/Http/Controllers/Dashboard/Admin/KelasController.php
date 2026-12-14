<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\kelas;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(): View
    {
        $kelasList = kelas::withCount('users')
            ->orderBy('nama_kelas')
            ->get();

        return view('dashboard.admin.kelas', compact('kelasList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:255', 'unique:kelas,nama_kelas'],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.max' => 'Nama kelas maksimal 255 karakter.',
            'nama_kelas.unique' => 'Nama kelas sudah ada.',
        ]);

        kelas::create([
            'nama_kelas' => trim($validated['nama_kelas']),
        ]);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas baru berhasil ditambahkan.');
    }

    public function update(Request $request, kelas $kelas): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kelas', 'nama_kelas')->ignore($kelas->id),
            ],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.max' => 'Nama kelas maksimal 255 karakter.',
            'nama_kelas.unique' => 'Nama kelas sudah digunakan.',
        ]);

        $kelas->update([
            'nama_kelas' => trim($validated['nama_kelas']),
        ]);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', "Nama kelas berhasil diperbarui menjadi \"{$kelas->nama_kelas}\".");
    }

    public function destroy(kelas $kelas): RedirectResponse
    {
        try {
            $nama = $kelas->nama_kelas;
            $kelas->delete();

            return redirect()
                ->route('admin.kelas.index')
                ->with('success', "Kelas \"{$nama}\" berhasil dihapus.");
        } catch (QueryException) {
            return redirect()
                ->route('admin.kelas.index')
                ->with('error', "Kelas \"{$kelas->nama_kelas}\" tidak dapat dihapus karena masih digunakan oleh data lain.");
        }
    }
}
