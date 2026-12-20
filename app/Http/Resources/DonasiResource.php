<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DonasiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kampanye_id' => $this->kampanye_id,
            'jumlah_donasi' => $this->jumlah_donasi,
            'nama_pengirim' => $this->anonim
                ? 'Hamba Allah'
                : $this->nama_pengirim,
            'pesan' => $this->pesan,
            'anonim' => (bool) $this->anonim,
            'status' => $this->status,
            'tanggal_donasi' => $this->created_at,
            'kampanye' => $this->whenLoaded('kampanye', function () {
                return [
                    'id' => $this->kampanye->id,
                    'judul' => $this->kampanye->judul,
                ];
            }),
        ];
    }
}
