<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanPenyaluran extends Model
{
    protected $table = 'laporan_penyaluran';

    protected $fillable = [
        'kampanye_id',
        'user_id',
        'judul',
        'keterangan',
        'jumlah_penyaluran',
        'tanggal_penyaluran',
        'bukti_penyaluran',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_penyaluran' => 'integer',
            'tanggal_penyaluran' => 'date',
        ];
    }

    public function kampanye(): BelongsTo
    {
        return $this->belongsTo(Kampanye::class, 'kampanye_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
