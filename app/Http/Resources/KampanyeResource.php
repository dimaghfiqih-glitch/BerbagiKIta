<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KampanyeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'slug' => $this->slug,
            'deskripsi' => $this->deskripsi,
            'target_dana' => $this->target_dana,
            'dana_terkumpul' => $this->dana_terkumpul,
            'status' => $this->status,
            'gambar' => $this->gambar
                ? asset('storage/' . $this->gambar)
                : null,
            'tanggal_mulai' => $this->tanggal_mulai,
            'tanggal_akhir' => $this->tanggal_akhir,
            'kategori' => $this->whenLoaded('kategori', function () {
                return [
                    'id' => $this->kategori->id,
                    'nama_kategori' => $this->kategori->nama_kategori,
                ];
            }),
        ];
    }
}
