<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('laporan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('lokasi_id')->constrained('lokasi')->cascadeOnDelete();
        $table->foreignId('kategori_fasilitas_id')->constrained('kategori_fasilitas')->cascadeOnDelete();
        $table->string('judul');
        $table->text('deskripsi');
        $table->string('foto')->nullable();
        $table->enum('status', ['terima', 'proses', 'selesai'])->default('terima');
        $table->text('catatan_penanganan')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
    Schema::dropIfExists('laporan');
    }
};
