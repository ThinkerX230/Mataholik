<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penyakit extends Model
{
    protected $table = 'penyakit';

    protected $primaryKey = 'kode';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode',
        'nama',
        'bagian',
        'deskripsi',
        'penyebab',
        'penanganan',
        'darurat',
    ];

    protected function casts(): array
    {
        return [
            'darurat' => 'boolean',
        ];
    }

    public function cfPakar(): HasMany
    {
        return $this->hasMany(CfPakar::class, 'penyakit_kode', 'kode');
    }
}
