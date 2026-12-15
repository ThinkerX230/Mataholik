<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pertanyaan extends Model
{
    protected $table = 'pertanyaan';

    protected $primaryKey = 'kode';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode',
        'gejala_kode',
        'teks',
        'is_utama',
    ];

    protected function casts(): array
    {
        return [
            'is_utama' => 'boolean',
        ];
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(Gejala::class, 'gejala_kode', 'kode');
    }

    /**
     * Pertanyaan induk (berdasarkan kode gejala).
     * Pertanyaan ini baru ditampilkan bila salah satu induknya
     * dijawab dengan bobot >= 0.4.
     */
    public function induk(): BelongsToMany
    {
        return $this->belongsToMany(
            Gejala::class,
            'pertanyaan_induk',
            'gejala_kode',
            'induk_gejala_kode',
            'gejala_kode',
            'kode'
        );
    }
}
