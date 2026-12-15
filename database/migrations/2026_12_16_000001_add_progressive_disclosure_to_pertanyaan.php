<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Progressive disclosure pada pohon keputusan.
     *
     * - pertanyaan.is_utama     : pertanyaan awal (akar pohon), selalu tampil.
     * - pertanyaan_induk        : relasi anak -> induk (berdasarkan gejala).
     *   Pertanyaan anak baru tampil bila salah satu induknya dijawab
     *   dengan bobot >= 0.4.
     */
    public function up(): void
    {
        Schema::table('pertanyaan', function (Blueprint $table) {
            $table->boolean('is_utama')->default(false)->after('teks');
        });

        Schema::create('pertanyaan_induk', function (Blueprint $table) {
            $table->id();

            $table->string('gejala_kode', 20);        // pertanyaan anak
            $table->string('induk_gejala_kode', 20);  // pertanyaan induk

            $table->timestamps();

            $table->unique(['gejala_kode', 'induk_gejala_kode'], 'pertanyaan_induk_unique');

            $table->foreign('gejala_kode')
                ->references('kode')->on('gejala')
                ->cascadeOnUpdate()->cascadeOnDelete();

            $table->foreign('induk_gejala_kode')
                ->references('kode')->on('gejala')
                ->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pertanyaan_induk');

        Schema::table('pertanyaan', function (Blueprint $table) {
            $table->dropColumn('is_utama');
        });
    }
};
