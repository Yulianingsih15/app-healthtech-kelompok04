
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pasien', function (Blueprint $table) {
            $table->date('tanggal_masuk')->nullable();
            $table->string('asal_rujukan')->nullable();
            $table->enum('jenis_pembayaran', ['BPJS', 'Umum'])
                  ->nullable();
            $table->string('kelas_bpjs')->nullable();
            $table->string('ruang_perawatan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pasien', function (Blueprint $table) {
            $table->dropColumn([
                'tanggal_masuk',
                'asal_rujukan',
                'jenis_pembayaran',
                'kelas_bpjs',
                'ruang_perawatan',
            ]);
        });
    }
};
