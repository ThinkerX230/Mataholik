<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use App\Models\Pertanyaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PertanyaanController extends Controller
{
    public function index()
    {
        // Muat gejala dan pertanyaan induk sekaligus untuk daftar admin.
        $pertanyaan = Pertanyaan::with(['gejala', 'induk'])
            ->orderBy('kode')
            ->paginate(10);

        return view('private.pertanyaan.index', compact('pertanyaan'));
    }

    public function create()
    {
        // Satu gejala hanya boleh memiliki satu pertanyaan.
        $gejala = Gejala::whereDoesntHave('pertanyaan')
            ->orderBy('kode')
            ->get();

        // Siapkan pertanyaan yang dapat dijadikan induk.
        $calonInduk = $this->calonInduk();

        return view('private.pertanyaan.create', compact('gejala', 'calonInduk'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:20',
                'alpha_dash',
                'unique:pertanyaan,kode',
            ],
            'gejala_kode' => [
                'required',
                'string',
                'exists:gejala,kode',
                'unique:pertanyaan,gejala_kode',
            ],
            'teks' => [
                'required',
                'string',
            ],
            'is_utama' => ['nullable', 'boolean'],
            'induk' => ['nullable', 'array'],
            'induk.*' => ['string', 'exists:pertanyaan,gejala_kode', 'distinct'],
        ], [
            'kode.required' => 'Kode pertanyaan wajib diisi.',
            'kode.unique' => 'Kode pertanyaan sudah digunakan.',
            'kode.alpha_dash' => 'Kode hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'gejala_kode.required' => 'Gejala wajib dipilih.',
            'gejala_kode.exists' => 'Gejala yang dipilih tidak ditemukan.',
            'gejala_kode.unique' => 'Gejala tersebut sudah memiliki pertanyaan.',
            'teks.required' => 'Teks pertanyaan wajib diisi.',
            'induk.*.exists' => 'Pertanyaan induk yang dipilih tidak ditemukan.',
            'induk.*.different' => 'Pertanyaan tidak boleh menjadi induk dirinya sendiri.',
        ]);

        // Simpan pertanyaannya sebelum menghubungkan pertanyaan induk.
        $pertanyaan = Pertanyaan::create([
            'kode' => $validated['kode'],
            'gejala_kode' => $validated['gejala_kode'],
            'teks' => $validated['teks'],
            'is_utama' => (bool) ($validated['is_utama'] ?? false),
        ]);

        $this->simpanInduk($pertanyaan, $validated);

        return redirect()
            ->route('admin.pertanyaan.index')
            ->with('success', 'Data pertanyaan berhasil ditambahkan.');
    }

    public function edit(Pertanyaan $pertanyaan)
    {
        // Sertakan gejala saat ini agar tetap bisa dipilih ketika mengedit.
        $gejala = Gejala::whereDoesntHave('pertanyaan')
            ->orWhere('kode', $pertanyaan->gejala_kode)
            ->orderBy('kode')
            ->get();

        $calonInduk = $this->calonInduk($pertanyaan->gejala_kode);
        $indukTerpilih = $pertanyaan->induk->pluck('kode')->all();

        return view('private.pertanyaan.edit', compact(
            'pertanyaan',
            'gejala',
            'calonInduk',
            'indukTerpilih'
        ));
    }

    public function update(Request $request, Pertanyaan $pertanyaan)
    {
        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:20',
                'alpha_dash',
                Rule::unique('pertanyaan', 'kode')
                    ->ignore($pertanyaan->kode, 'kode'),
            ],
            'gejala_kode' => [
                'required',
                'string',
                'exists:gejala,kode',
                Rule::unique('pertanyaan', 'gejala_kode')
                    ->ignore($pertanyaan->kode, 'kode'),
            ],
            'teks' => [
                'required',
                'string',
            ],
            'is_utama' => ['nullable', 'boolean'],
            'induk' => ['nullable', 'array'],
            'induk.*' => ['string', 'exists:pertanyaan,gejala_kode', 'distinct', 'different:gejala_kode'],
        ], [
            'kode.required' => 'Kode pertanyaan wajib diisi.',
            'kode.unique' => 'Kode pertanyaan sudah digunakan.',
            'kode.alpha_dash' => 'Kode hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'gejala_kode.required' => 'Gejala wajib dipilih.',
            'gejala_kode.exists' => 'Gejala yang dipilih tidak ditemukan.',
            'gejala_kode.unique' => 'Gejala tersebut sudah memiliki pertanyaan.',
            'teks.required' => 'Teks pertanyaan wajib diisi.',
            'induk.*.exists' => 'Pertanyaan induk yang dipilih tidak ditemukan.',
            'induk.*.different' => 'Pertanyaan tidak boleh menjadi induk dirinya sendiri.',
        ]);

        // Relasi induk memakai kode gejala, jadi hapus relasi lama sebelum kodenya berubah.
        DB::table('pertanyaan_induk')
            ->where('gejala_kode', $pertanyaan->gejala_kode)
            ->delete();

        $pertanyaan->update([
            'kode' => $validated['kode'],
            'gejala_kode' => $validated['gejala_kode'],
            'teks' => $validated['teks'],
            'is_utama' => (bool) ($validated['is_utama'] ?? false),
        ]);

        $this->simpanInduk($pertanyaan, $validated);

        return redirect()
            ->route('admin.pertanyaan.index')
            ->with('success', 'Data pertanyaan berhasil diperbarui.');
    }

    public function destroy(Pertanyaan $pertanyaan)
    {
        // Hapus relasi sebagai anak maupun induk agar tidak menyisakan tautan.
        DB::table('pertanyaan_induk')
            ->where('gejala_kode', $pertanyaan->gejala_kode)
            ->orWhere('induk_gejala_kode', $pertanyaan->gejala_kode)
            ->delete();

        $pertanyaan->delete();

        return redirect()
            ->route('admin.pertanyaan.index')
            ->with('success', 'Data pertanyaan berhasil dihapus.');
    }

    /**
     * Pertanyaan yang dapat dipilih sebagai induk.
     */
    private function calonInduk(?string $kecualiGejala = null)
    {
        return Pertanyaan::with('gejala')
            ->when($kecualiGejala, fn ($q) => $q->where('gejala_kode', '!=', $kecualiGejala))
            ->orderBy('kode')
            ->get();
    }

    /**
     * Menyimpan relasi induk. Pertanyaan utama tidak memiliki induk.
     */
    private function simpanInduk(Pertanyaan $pertanyaan, array $validated): void
    {
        $induk = $pertanyaan->is_utama ? [] : ($validated['induk'] ?? []);

        $pertanyaan->induk()->sync($induk);
    }
}
