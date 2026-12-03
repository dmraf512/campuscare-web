<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            $table->dropForeign(['lokasi_id']);
            $table->dropForeign(['kategori_fasilitas_id']);

            $table->foreign('lokasi_id')->references('id')->on('lokasi')->restrictOnDelete();
            $table->foreign('kategori_fasilitas_id')->references('id')->on('kategori_fasilitas')->restrictOnDelete();

            $table->foreignId('petugas_id')->nullable()->after('user_id')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('tanggal_selesai')->nullable()->after('catatan_penanganan');
        });
    }

    public function down(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            $table->dropForeign(['petugas_id']);
            $table->dropColumn(['petugas_id', 'tanggal_selesai']);

            $table->dropForeign(['lokasi_id']);
            $table->dropForeign(['kategori_fasilitas_id']);
            $table->foreign('lokasi_id')->references('id')->on('lokasi')->cascadeOnDelete();
            $table->foreign('kategori_fasilitas_id')->references('id')->on('kategori_fasilitas')->cascadeOnDelete();
        });
    }
};
