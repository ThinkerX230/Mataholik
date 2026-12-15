<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonsultasiDetail extends Model
{
    protected $table = 'konsultasi_detail';

    protected $fillable = [
        'konsultasi_id',
        'gejala_kode',
        'cf_user',
        'cf_hasil',
    ];

    protected function casts(): array
    {
        return [
            'cf_user' => 'decimal:4',
            'cf_hasil' => 'decimal:4',
        ];
    }

    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(
            Konsultasi::class,
            'konsultasi_id',
            'id'
        );
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(
            Gejala::class,
            'gejala_kode',
            'kode'
        );
    }
}
