
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pasien_id')
                ->constrained('pasien')
                ->cascadeOnDelete();

            $table->foreignId('dokter_id')
                ->constrained('dokter')
                ->cascadeOnDelete();

            $table->dateTime('tanggal_konsultasi');
            $table->text('keluhan');
            $table->text('diagnosis')->nullable();
            $table->string('status')->default('menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi');
    }
};
