<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Models\Penyakit;
use App\Models\Pertanyaan;
use App\Services\CertaintyFactorService;
use App\Services\PertanyaanBertahapService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PublicController extends Controller
{
    protected CertaintyFactorService $cfService;

    protected PertanyaanBertahapService $pertanyaanService;

    public function __construct(
        CertaintyFactorService $cfService,
        PertanyaanBertahapService $pertanyaanService
    ) {
        $this->cfService = $cfService;
        $this->pertanyaanService = $pertanyaanService;
    }

    public function index()
    {
        $totalGejala = Gejala::count();
        $totalPenyakit = Penyakit::count();

        $pertanyaan = $this->pertanyaanService->daftar();

        return view('public.index', [
            'section' => request()->is('konsultasi') ? 'konsultasi' : 'body',
            'totalGejala' => $totalGejala,
            'totalPenyakit' => $totalPenyakit,
            'pertanyaanList' => $pertanyaan,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'answers' => ['required', 'array', 'min:1'],
            'answers.*' => ['required', 'numeric', 'between:0,1'],
        ]);

        // Pengguna tidak wajib mengisi semua pertanyaan.
        // Hanya jawaban untuk pertanyaan yang tampil (pertanyaan utama,
        // atau pertanyaan lanjutan yang induknya dijawab >= 0.4) yang diproses.
        $answers = $this->pertanyaanService->saring($validated['answers']);

        if (empty($answers)) {
            throw ValidationException::withMessages([
                'answers' => 'Jawab minimal satu pertanyaan sebelum memproses hasil.',
            ]);
        }

        // Menghitung CF seluruh penyakit.
        $results = $this->cfService->calculate($answers);

        // Menyimpan konsultasi dan detail jawaban dalam satu transaksi.
        $konsultasi = DB::transaction(function () use ($answers, $results) {

            $konsultasi = Konsultasi::create([
                'waktu' => now(),
                'hasil' => $results->toJson(),
            ]);

            foreach ($answers as $gejalaKode => $cfUser) {
                $konsultasi->detail()->create([
                    'gejala_kode' => $gejalaKode,
                    'cf_user' => $cfUser,
                    'cf_hasil' => null,
                ]);
            }

            return $konsultasi;
        });

        return redirect()
            ->route('konsultasi.show', $konsultasi->id)
            ->with('success', 'Konsultasi berhasil diproses.');
    }

    public function show($id)
    {
        $konsultasi = Konsultasi::with('detail.gejala')
            ->findOrFail($id);

        $results = collect(json_decode($konsultasi->hasil, true) ?? []);
        $hasilTeratas = $results->first();
        $hasilPenyakit = ! empty($hasilTeratas['penyakit_kode'])
            ? Penyakit::where('kode', $hasilTeratas['penyakit_kode'])->first()
            : null;
        $hasilKedua = $results
            ->filter(fn (array $item): bool => (float) ($item['cf'] ?? 0) > 0)
            ->slice(1, 1)
            ->first();
        $hasilPenyakitKedua = ! empty($hasilKedua['penyakit_kode'])
            ? Penyakit::where('kode', $hasilKedua['penyakit_kode'])->first()
            : null;

        $totalGejala = Gejala::count();
        $totalPenyakit = Penyakit::count();

        $pertanyaan = $this->pertanyaanService->daftar();

        return view('public.index', [
            'section' => 'hasil',
            'totalGejala' => $totalGejala,
            'totalPenyakit' => $totalPenyakit,
            'pertanyaanList' => $pertanyaan,
            'konsultasi' => $konsultasi,
            'results' => $results,
            'hasilTeratas' => $hasilTeratas,
            'hasilPenyakit' => $hasilPenyakit,
            'hasilKedua' => $hasilKedua,
            'hasilPenyakitKedua' => $hasilPenyakitKedua,
        ]);
    }
}
