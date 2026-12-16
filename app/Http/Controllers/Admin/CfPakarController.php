<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CfPakar;
use App\Models\Gejala;
use App\Models\Penyakit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CfPakarController extends Controller
{
    public function index()
    {
        // Kelompokkan aturan supaya gejala dan nilai CF tampil per penyakit.
        $aturanPerPenyakit = CfPakar::with(['penyakit', 'gejala'])
            ->orderBy('penyakit_kode')
            ->orderBy('gejala_kode')
            ->get()
            ->groupBy('penyakit_kode');

        return view('private.cf-pakar.index', [
            'aturanPerPenyakit' => $aturanPerPenyakit,
            'totalPenyakit' => $aturanPerPenyakit->count(),
            'totalAturan' => CfPakar::count(),
        ]);
    }

    public function create()
    {
        $penyakit = Penyakit::orderBy('kode')->get();
        $gejala = Gejala::orderBy('kode')->get();

        // Ambil CF yang sudah ada per gejala sebagai saran untuk form.
        $nilaiCfSebelumnya = CfPakar::with('penyakit')
            ->orderByDesc('id')
            ->get(['penyakit_kode', 'gejala_kode', 'cf'])
            ->groupBy('gejala_kode')
            ->map(fn ($aturan) => $aturan->map(fn (CfPakar $item) => [
                'penyakit_kode' => $item->penyakit_kode,
                'penyakit_nama' => $item->penyakit?->nama ?? 'Penyakit tidak ditemukan',
                'cf' => (float) $item->cf,
            ])->values());

        return view('private.cf-pakar.create', compact(
            'penyakit',
            'gejala',
            'nilaiCfSebelumnya'
        ));
    }

    public function store(Request $request)
    {
        // Validasi pilihan penyakit dan pastikan input aturan berbentuk daftar.
        $validated = $request->validate([
            'penyakit_kode' => [
                'required',
                'array',
                'min:1',
            ],
            'penyakit_kode.*' => [
                'required',
                'string',
                'distinct',
                'exists:penyakit,kode',
            ],
            'aturan' => [
                'required',
                'array',
                'min:1',
            ],
        ], [
            'penyakit_kode.required' => 'Penyakit wajib dipilih.',
            'penyakit_kode.array' => 'Pilih satu atau beberapa penyakit.',
            'penyakit_kode.min' => 'Pilih minimal satu penyakit.',
            'penyakit_kode.*.exists' => 'Salah satu penyakit tidak ditemukan.',
            'penyakit_kode.*.distinct' => 'Penyakit yang sama tidak dapat dipilih lebih dari satu kali.',
            'aturan.required' => 'Tambahkan minimal satu gejala untuk setiap penyakit.',
        ]);

        $penyakitTerpilih = $validated['penyakit_kode'];
        $aturanInput = $validated['aturan'];
        $kodePenyakitDenganAturan = array_keys($aturanInput);

        // Pastikan setiap penyakit pilihan memiliki kelompok gejala yang sesuai.
        if (
            array_diff($penyakitTerpilih, $kodePenyakitDenganAturan)
            || array_diff($kodePenyakitDenganAturan, $penyakitTerpilih)
        ) {
            throw ValidationException::withMessages([
                'aturan' => 'Setiap penyakit terpilih harus memiliki minimal satu gejala.',
            ]);
        }

        $aturanRules = [];

        // Susun validasi gejala dan CF untuk tiap penyakit yang dipilih.
        foreach ($penyakitTerpilih as $penyakitKode) {
            $aturanRules["aturan.{$penyakitKode}"] = ['required', 'array', 'min:1'];
            $aturanRules["aturan.{$penyakitKode}.*.gejala_kode"] = [
                'required',
                'string',
                'distinct',
                'exists:gejala,kode',
            ];
            $aturanRules["aturan.{$penyakitKode}.*.cf"] = [
                'required',
                'numeric',
                'between:-1,1',
            ];

            foreach ($aturanInput[$penyakitKode] as $index => $aturan) {
                $aturanRules["aturan.{$penyakitKode}.{$index}.gejala_kode"][] = Rule::unique('cf_pakar', 'gejala_kode')
                    ->where(fn ($query) => $query->where('penyakit_kode', $penyakitKode));
            }
        }

        $validatedAturan = $request->validate($aturanRules, [
            'aturan.*.required' => 'Tambahkan minimal satu gejala untuk setiap penyakit.',
            'aturan.*.*.gejala_kode.required' => 'Gejala wajib dipilih.',
            'aturan.*.*.gejala_kode.exists' => 'Gejala tidak ditemukan.',
            'aturan.*.*.gejala_kode.distinct' => 'Gejala yang sama tidak dapat ditambahkan dua kali untuk penyakit yang sama.',
            'aturan.*.*.gejala_kode.unique' => 'Kombinasi penyakit dan gejala tersebut sudah memiliki aturan.',
            'aturan.*.*.cf.required' => 'Nilai CF Pakar wajib diisi.',
            'aturan.*.*.cf.numeric' => 'Nilai CF Pakar harus berupa angka.',
            'aturan.*.*.cf.between' => 'Nilai CF Pakar harus berada antara -1 dan 1.',
        ]);

        foreach ($validatedAturan['aturan'] as $penyakitKode => $aturanPenyakit) {
            $gejalaTerpilih = [];

            // Tolak gejala yang berulang dalam batch penyakit yang sama.
            foreach ($aturanPenyakit as $index => $aturan) {
                if (isset($gejalaTerpilih[$aturan['gejala_kode']])) {
                    throw ValidationException::withMessages([
                        "aturan.{$penyakitKode}.{$index}.gejala_kode" => 'Gejala yang sama tidak dapat ditambahkan dua kali untuk penyakit yang sama.',
                    ]);
                }

                $gejalaTerpilih[$aturan['gejala_kode']] = true;
            }
        }

        // Simpan batch sekaligus agar kegagalan satu aturan membatalkan semuanya.
        DB::transaction(function () use ($penyakitTerpilih, $validatedAturan) {
            foreach ($penyakitTerpilih as $penyakitKode) {
                foreach ($validatedAturan['aturan'][$penyakitKode] as $aturan) {
                    CfPakar::create([
                        'penyakit_kode' => $penyakitKode,
                        'gejala_kode' => $aturan['gejala_kode'],
                        'cf' => $aturan['cf'],
                    ]);
                }
            }
        });

        $totalAturan = collect($validatedAturan['aturan'])->flatten(1)->count();

        return redirect()
            ->route('admin.cf-pakar.index')
            ->with('success', "{$totalAturan} aturan CF Pakar berhasil ditambahkan.");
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
                // Aturan pasangan yang sama dilarang, kecuali baris yang sedang diedit.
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
