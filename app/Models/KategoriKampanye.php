<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriKampanye extends Model
{
    protected $table = 'kategori_kampanye';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function kampanyes(): HasMany
    {
        return $this->hasMany(Kampanye::class, 'kategori_kampanye_id');
    }
}
