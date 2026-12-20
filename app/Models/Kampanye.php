<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kampanye extends Model
{
use HasFactory;    
protected $table = 'kampanyes';

    protected $fillable = [
        'kategori_kampanye_id',
        'user_id',
        'judul',
        'slug',
        'deskripsi',
        'target_dana',
        'dana_terkumpul',
        'tanggal_mulai',
        'tanggal_akhir',
        'gambar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_akhir' => 'date',
            'target_dana' => 'integer',
            'dana_terkumpul' => 'integer',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(
            KategoriKampanye::class,
            'kategori_kampanye_id'
        );
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function donasis(): HasMany
    {
        return $this->hasMany(Donasi::class, 'kampanye_id');
    }

    public function laporanPenyaluran(): HasMany
    {
        return $this->hasMany(LaporanPenyaluran::class, 'kampanye_id');
    }
}
