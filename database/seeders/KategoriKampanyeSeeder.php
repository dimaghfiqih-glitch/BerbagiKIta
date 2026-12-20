<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriKampanye;

class KategoriKampanyeSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            [
                'nama_kategori' => 'Pendidikan',
                'deskripsi' => 'Bantuan pendidikan untuk anak dan pelajar yang membutuhkan.',
            ],
            [
                'nama_kategori' => 'Kesehatan',
                'deskripsi' => 'Bantuan biaya pengobatan dan layanan kesehatan.',
            ],
            [
                'nama_kategori' => 'Bencana Alam',
                'deskripsi' => 'Bantuan untuk korban bencana alam.',
            ],
            [
                'nama_kategori' => 'Sosial',
                'deskripsi' => 'Bantuan untuk masyarakat yang membutuhkan.',
            ],
            [
                'nama_kategori' => 'Lingkungan',
                'deskripsi' => 'Kegiatan pelestarian dan perbaikan lingkungan.',
            ],
        ];

        foreach ($kategori as $item) {
            KategoriKampanye::updateOrCreate(
                ['nama_kategori' => $item['nama_kategori']],
                $item
            );
        }
    }
}
