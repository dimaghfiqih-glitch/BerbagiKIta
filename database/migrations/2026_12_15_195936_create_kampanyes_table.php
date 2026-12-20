
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kampanyes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kategori_kampanye_id')
                ->constrained('kategori_kampanye')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('judul', 150);
            $table->string('slug')->unique();
            $table->text('deskripsi');
            $table->unsignedBigInteger('target_dana');
            $table->unsignedBigInteger('dana_terkumpul')->default(0);

            $table->date('tanggal_mulai');
            $table->date('tanggal_akhir');

            $table->string('gambar')->nullable();
            $table->string('status')->default('aktif');

            $table->timestamps();

            $table->index(['status', 'tanggal_akhir']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kampanyes');
    }
};
