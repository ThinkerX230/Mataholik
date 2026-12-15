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
        Schema::create('cf_pakar', function (Blueprint $table) {
            $table->id();

            $table->string('penyakit_kode', 20);
            $table->string('gejala_kode', 20);

            $table->decimal('cf', 5, 4);

            $table->timestamps();

            $table->unique(
                ['penyakit_kode', 'gejala_kode'],
                'cf_pakar_unique'
            );

            $table->foreign('penyakit_kode')
                ->references('kode')
                ->on('penyakit')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('gejala_kode')
                ->references('kode')
                ->on('gejala')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cf_pakar');
    }
};
