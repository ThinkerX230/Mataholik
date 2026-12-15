<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CfPakar;
use App\Models\Gejala;
use App\Models\Penyakit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CfPakarController extends Controller
{
    public function index()
    {
        $aturan = CfPakar::with(['penyakit', 'gejala'])
            ->orderBy('penyakit_kode')
            ->orderBy('gejala_kode')
            ->paginate(10);

        return view('private.cf-pakar.index', compact('aturan'));
    }

    public function create()
    {
        $penyakit = Penyakit::orderBy('kode')->get();
        $gejala = Gejala::orderBy('kode')->get();

        return view('private.cf-pakar.create', compact(
            'penyakit',
            'gejala'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'penyakit_kode' => [
                'required',
                'exists:penyakit,kode',
            ],
            'gejala_kode' => [
                'required',
                'exists:gejala,kode',
                Rule::unique('cf_pakar')->where(
                    fn ($query) => $query->where(
                        'penyakit_kode',
                        $request->penyakit_kode
                    )
                ),
            ],
            'cf' => [
                'required',
                'numeric',
                'between:-1,1',
            ],
        ], [
            'penyakit_kode.required' => 'Penyakit wajib dipilih.',
            'penyakit_kode.exists' => 'Penyakit tidak ditemukan.',
            'gejala_kode.required' => 'Gejala wajib dipilih.',
            'gejala_kode.exists' => 'Gejala tidak ditemukan.',
            'gejala_kode.unique' => 'Kombinasi penyakit dan gejala tersebut sudah memiliki aturan.',
            'cf.required' => 'Nilai CF Pakar wajib diisi.',
            'cf.numeric' => 'Nilai CF Pakar harus berupa angka.',
            'cf.between' => 'Nilai CF Pakar harus berada antara -1 dan 1.',
        ]);

        CfPakar::create($validated);

        return redirect()
            ->route('admin.cf-pakar.index')
            ->with('success', 'Aturan CF Pakar berhasil ditambahkan.');
    }

    public function edit(CfPakar $cf_pakar)
    {
        $penyakit = Penyakit::orderBy('kode')->get();
        $gejala = Gejala::orderBy('kode')->get();

        return view('private.cf-pakar.edit', compact(
            'cf_pakar',
            'penyakit',
            'gejala'
        ));
    }

    public function update(Request $request, CfPakar $cf_pakar)
    {
        $validated = $request->validate([
            'penyakit_kode' => [
                'required',
                'exists:penyakit,kode',
            ],
            'gejala_kode' => [
                'required',
                'exists:gejala,kode',
                Rule::unique('cf_pakar')
                    ->where(fn ($query) => $query->where(
                        'penyakit_kode',
                        $request->penyakit_kode
                    ))
                    ->ignore($cf_pakar->id),
            ],
            'cf' => [
                'required',
                'numeric',
                'between:-1,1',
            ],
        ], [
            'penyakit_kode.required' => 'Penyakit wajib dipilih.',
            'penyakit_kode.exists' => 'Penyakit tidak ditemukan.',
            'gejala_kode.required' => 'Gejala wajib dipilih.',
            'gejala_kode.exists' => 'Gejala tidak ditemukan.',
            'gejala_kode.unique' => 'Kombinasi penyakit dan gejala tersebut sudah memiliki aturan.',
            'cf.required' => 'Nilai CF Pakar wajib diisi.',
            'cf.numeric' => 'Nilai CF Pakar harus berupa angka.',
            'cf.between' => 'Nilai CF Pakar harus berada antara -1 dan 1.',
        ]);

        $cf_pakar->update($validated);

        return redirect()
            ->route('admin.cf-pakar.index')
            ->with('success', 'Aturan CF Pakar berhasil diperbarui.');
    }

    public function destroy(CfPakar $cf_pakar)
    {
        $cf_pakar->delete();

        return redirect()
            ->route('admin.cf-pakar.index')
            ->with('success', 'Aturan CF Pakar berhasil dihapus.');
    }
}
