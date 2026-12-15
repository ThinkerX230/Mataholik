<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CfPakar extends Model
{
    protected $table = 'cf_pakar';

    protected $fillable = [
        'penyakit_kode',
        'gejala_kode',
        'cf',
    ];

    protected function casts(): array
    {
        return [
            'cf' => 'decimal:4',
        ];
    }

    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(
            Penyakit::class,
            'penyakit_kode',
            'kode'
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
