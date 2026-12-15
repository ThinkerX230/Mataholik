<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Gejala extends Model
{
    protected $table = 'gejala';

    protected $primaryKey = 'kode';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
    ];

    public function pertanyaan(): HasOne
    {
        return $this->hasOne(Pertanyaan::class, 'gejala_kode', 'kode');
    }

    public function cfPakar(): HasMany
    {
        return $this->hasMany(CfPakar::class, 'gejala_kode', 'kode');
    }

    public function konsultasiDetail(): HasMany
    {
        return $this->hasMany(
            KonsultasiDetail::class,
            'gejala_kode',
            'kode'
        );
    }
}
