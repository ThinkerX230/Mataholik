<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penyakit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenyakitController extends Controller
{
    /**
     * Menampilkan seluruh data penyakit.
     */
    public function index()
    {
        $penyakitList = Penyakit::orderBy('kode')->get();

        return view('private.penyakit.index', compact('penyakitList'));
    }

    /**
     * Menampilkan formulir tambah penyakit.
     */
    public function create()
    {
        return view('private.penyakit.create');
    }

    /**
     * Menyimpan data penyakit baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:20',
                'alpha_dash',
                'unique:penyakit,kode',
            ],
            'nama' => ['required', 'string', 'max:100'],
            'bagian' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'penyebab' => ['nullable', 'string'],
            'penanganan' => ['nullable', 'string'],
        ]);

        $validated['darurat'] = $request->boolean('darurat');

        Penyakit::create($validated);

        return redirect()
            ->route('admin.penyakit.index')
            ->with('success', 'Data penyakit berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit penyakit.
     */
    public function edit(string $kode)
    {
        $penyakit = Penyakit::findOrFail($kode);

        return view('private.penyakit.edit', compact('penyakit'));
    }

    /**
     * Memperbarui data penyakit.
     */
    public function update(Request $request, string $kode)
    {
        $penyakit = Penyakit::findOrFail($kode);

        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:20',
                'alpha_dash',
                Rule::unique('penyakit', 'kode')
                    ->ignore($penyakit->kode, 'kode'),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'bagian' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'penyebab' => ['nullable', 'string'],
            'penanganan' => ['nullable', 'string'],
        ]);

        $validated['darurat'] = $request->boolean('darurat');

        $penyakit->update($validated);

        return redirect()
            ->route('admin.penyakit.index')
            ->with('success', 'Data penyakit berhasil diperbarui.');
    }

    /**
     * Menghapus data penyakit.
     */
    public function destroy(string $kode)
    {
        $penyakit = Penyakit::findOrFail($kode);

        // Cegah penghapusan jika penyakit masih digunakan
        // dalam basis aturan CF Pakar.
        if ($penyakit->cfPakar()->exists()) {
            return redirect()
                ->route('admin.penyakit.index')
                ->with(
                    'error',
                    'Data penyakit tidak dapat dihapus karena masih memiliki aturan CF Pakar.'
                );
        }

        $penyakit->delete();

        return redirect()
            ->route('admin.penyakit.index')
            ->with('success', 'Data penyakit berhasil dihapus.');
    }
}
