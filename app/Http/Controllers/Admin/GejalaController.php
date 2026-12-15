<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GejalaController extends Controller
{
    /**
     * Menampilkan seluruh data gejala.
     */
    public function index()
    {
        $gejalaList = Gejala::orderBy('kode')->get();

        return view('private.gejala.index', compact('gejalaList'));
    }

    /**
     * Menampilkan formulir tambah gejala.
     */
    public function create()
    {
        return view('private.gejala.create');
    }

    /**
     * Menyimpan data gejala baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:20',
                'alpha_dash',
                'unique:gejala,kode',
            ],
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        Gejala::create($validated);

        return redirect()
            ->route('admin.gejala.index')
            ->with('success', 'Data gejala berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit gejala.
     */
    public function edit(string $kode)
    {
        $gejala = Gejala::findOrFail($kode);

        return view('private.gejala.edit', compact('gejala'));
    }

    /**
     * Memperbarui data gejala.
     */
    public function update(Request $request, string $kode)
    {
        $gejala = Gejala::findOrFail($kode);

        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:20',
                'alpha_dash',
                Rule::unique('gejala', 'kode')
                    ->ignore($gejala->kode, 'kode'),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        // Cek apakah kode gejala akan diubah.
        if ($validated['kode'] !== $gejala->kode) {

            // Kode tidak boleh diubah jika masih memiliki relasi.
            $memilikiRelasi =
                $gejala->pertanyaan()->exists() ||
                $gejala->cfPakar()->exists() ||
                $gejala->konsultasiDetail()->exists();

            if ($memilikiRelasi) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Kode gejala tidak dapat diubah karena masih digunakan oleh data lain.'
                    );
            }
        }

        $gejala->update($validated);

        return redirect()
            ->route('admin.gejala.index')
            ->with('success', 'Data gejala berhasil diperbarui.');
    }

    /**
     * Menghapus data gejala.
     */
    public function destroy(string $kode)
    {
        $gejala = Gejala::findOrFail($kode);

        // Cek seluruh relasi sebelum menghapus gejala.
        $memilikiRelasi =
            $gejala->pertanyaan()->exists() ||
            $gejala->cfPakar()->exists() ||
            $gejala->konsultasiDetail()->exists();

        if ($memilikiRelasi) {
            return redirect()
                ->route('admin.gejala.index')
                ->with(
                    'error',
                    'Data gejala tidak dapat dihapus karena masih digunakan oleh pertanyaan, basis aturan, atau riwayat konsultasi.'
                );
        }

        $gejala->delete();

        return redirect()
            ->route('admin.gejala.index')
            ->with('success', 'Data gejala berhasil dihapus.');
    }
}
