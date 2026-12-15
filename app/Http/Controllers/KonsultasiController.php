<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use App\Models\Pertanyaan;
use App\Models\CfPakar;
use App\Services\CertaintyFactorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KonsultasiController extends Controller
{
    protected CertaintyFactorService $cfService;

    public function __construct(CertaintyFactorService $cfService)
    {
        $this->cfService = $cfService;
    }

    /**
     * Menampilkan halaman konsultasi.
     */
    public function index()
    {
        $pertanyaan = Pertanyaan::with('gejala')
            ->orderBy('kode')
            ->get();

        return view('konsultasi.index', compact('pertanyaan'));
    }

    /**
     * Memproses jawaban dan menghitung Certainty Factor.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'answers' => ['required', 'array', 'min:1'],
            'answers.*' => ['required', 'numeric', 'between:0,1'],
        ]);

        $answers = $validated['answers'];

        // Mengambil seluruh gejala yang memiliki pertanyaan.
        $gejalaCodes = Pertanyaan::pluck('gejala_kode')
            ->sort()
            ->values();

        $submittedCodes = collect(array_keys($answers))
            ->sort()
            ->values();

        // Memastikan seluruh pertanyaan dijawab.
        if ($gejalaCodes->all() !== $submittedCodes->all()) {
            throw ValidationException::withMessages([
                'answers' => 'Pastikan seluruh pertanyaan telah dijawab dengan benar.',
            ]);
        }

        // Memastikan seluruh kode gejala tersedia.
        foreach ($answers as $kode => $nilai) {
            $exists = Pertanyaan::where('gejala_kode', $kode)->exists();

            if (!$exists) {
                throw ValidationException::withMessages([
                    'answers' => "Kode gejala {$kode} tidak valid.",
                ]);
            }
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

    /**
     * Menampilkan hasil konsultasi.
     */
    public function show($id)
    {
        $konsultasi = Konsultasi::with('detail.gejala')
            ->findOrFail($id);

        $results = collect(json_decode($konsultasi->hasil, true) ?? []);

        $hasilTeratas = $results->first();

        return view('konsultasi.hasil', compact(
            'konsultasi',
            'results',
            'hasilTeratas'
        ));
    }
}
