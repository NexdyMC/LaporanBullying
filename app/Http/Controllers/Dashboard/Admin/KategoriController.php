<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(): View
    {
        $kategoriList = Kategori::withCount('laporan')
            ->orderBy('nama')
            ->get();

        return view('dashboard.admin.kategori', compact('kategoriList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:kategori,nama'],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max' => 'Nama kategori maksimal 100 karakter.',
            'nama.unique' => 'Nama kategori sudah ada.',
        ]);

        Kategori::create([
            'nama' => trim($validated['nama']),
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori', 'nama')->ignore($kategori->id),
            ],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max' => 'Nama kategori maksimal 100 karakter.',
            'nama.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $kategori->update([
            'nama' => trim($validated['nama']),
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', "Kategori berhasil diperbarui menjadi \"{$kategori->nama}\".");
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        if ($kategori->laporan()->exists()) {
            return redirect()
                ->route('admin.kategori.index')
                ->with('error', "Kategori \"{$kategori->nama}\" tidak dapat dihapus karena masih digunakan pada data laporan.");
        }

        try {
            $nama = $kategori->nama;
            $kategori->delete();

            return redirect()
                ->route('admin.kategori.index')
                ->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
        } catch (QueryException) {
            return redirect()
                ->route('admin.kategori.index')
                ->with('error', "Kategori \"{$kategori->nama}\" tidak dapat dihapus karena masih terhubung dengan data lain.");
        }
    }
}
