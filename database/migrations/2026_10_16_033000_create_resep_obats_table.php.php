
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration.
     */
    public function up(): void
    {
        Schema::create('resep_obat', function (Blueprint $table) {
            $table->id();

            // Relasi dengan tabel konsultasi
            $table->foreignId('konsultasi_id')
                ->constrained('konsultasi')
                ->cascadeOnDelete();

            // Informasi resep obat
            $table->string('nama_obat', 255);
            $table->string('dosis', 255);
            $table->string('aturan_pakai', 255);
            $table->integer('jumlah');
            $table->text('catatan')->nullable();

            // Waktu pembuatan dan pembaruan data
            $table->timestamps();
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('resep_obat');
    }
};
