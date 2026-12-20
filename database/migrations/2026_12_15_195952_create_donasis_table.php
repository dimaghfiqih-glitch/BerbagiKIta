
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donasis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kampanye_id')
                ->constrained('kampanyes')
                ->restrictOnDelete();

            $table->foreignId('donatur_id')
                ->nullable()
                ->constrained('donatur')
                ->nullOnDelete();

            $table->unsignedBigInteger('jumlah_donasi');

            $table->string('nama_pengirim', 100)->nullable();
            $table->text('pesan')->nullable();

            $table->string('bukti_transfer')->nullable();

            $table->boolean('anonim')->default(false);

            $table->string('status')->default('menunggu');

            $table->foreignId('diverifikasi_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('diverifikasi_pada')->nullable();

            $table->timestamps();

            $table->index(['kampanye_id', 'status']);
            $table->index(['donatur_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasis');
    }
};
