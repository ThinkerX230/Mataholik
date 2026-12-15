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
        Schema::create('penyakit', function (Blueprint $table) {
            $table->string('kode', 20)->primary();
            $table->string('nama', 100);
            $table->string('bagian', 100)->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('penyebab')->nullable();
            $table->text('penanganan')->nullable();
            $table->boolean('darurat')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyakit');
    }
};
