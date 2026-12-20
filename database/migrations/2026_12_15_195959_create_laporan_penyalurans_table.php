
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_penyaluran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kampanye_id')
                ->constrained('kampanyes')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('judul', 150);
            $table->text('keterangan');
            $table->unsignedBigInteger('jumlah_penyaluran');
            $table->date('tanggal_penyaluran');

            $table->string('bukti_penyaluran')->nullable();

            $table->timestamps();

            $table->index(['kampanye_id', 'tanggal_penyaluran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_penyaluran');
    }
};
