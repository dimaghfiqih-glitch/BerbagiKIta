<?php

namespace Database\Seeders;

use App\Models\Kampanye;
use Illuminate\Database\Seeder;

class KampanyeSeeder extends Seeder
{
    public function run(): void
    {
        Kampanye::factory()->count(10)->create();
    }
}
