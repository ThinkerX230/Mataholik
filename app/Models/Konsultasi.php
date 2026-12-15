<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Konsultasi extends Model
{
    protected $table = 'konsultasi';

    protected $fillable = [
        'waktu',
        'hasil',
    ];

    protected function casts(): array
    {
        return [
            'waktu' => 'datetime',
        ];
    }

    public function detail(): HasMany
    {
        return $this->hasMany(
            KonsultasiDetail::class,
            'konsultasi_id',
            'id'
        );
    }
}
