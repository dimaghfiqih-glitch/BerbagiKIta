<?php

namespace Database\Factories;

use App\Models\Kampanye;
use App\Models\KategoriKampanye;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class KampanyeFactory extends Factory
{
    protected $model = Kampanye::class;

    public function definition(): array
    {
        $judul = fake()->sentence(4);

        return [
            'kategori_kampanye_id' => KategoriKampanye::inRandomOrder()->value('id')
                ?? KategoriKampanye::factory(),
            'user_id' => User::factory(),
            'judul' => $judul,
            'slug' => Str::slug($judul) . '-' . Str::lower(Str::random(5)),
            'deskripsi' => fake()->paragraph(4),
            'target_dana' => fake()->numberBetween(5000000, 50000000),
            'dana_terkumpul' => 0,
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_akhir' => now()->addDays(30)->toDateString(),
            'gambar' => null,
            'status' => 'aktif',
        ];
    }
}
