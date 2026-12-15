<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('konsultasi_detail', function (Blueprint $table) {
            $table->id();

            $table->foreignId('konsultasi_id');

            $table->string('gejala_kode', 20);

            $table->decimal('cf_user', 5, 4);

            $table->decimal('cf_hasil', 5, 4)->nullable();

            $table->timestamps();

            $table->unique(
                ['konsultasi_id', 'gejala_kode'],
                'konsultasi_detail_unique'
            );

            $table->foreign('konsultasi_id')
                ->references('id')
                ->on('konsultasi')
                ->cascadeOnDelete();

            $table->foreign('gejala_kode')
                ->references('kode')
                ->on('gejala')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konsultasi_detail');
    }
};
