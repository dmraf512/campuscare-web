<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
{
    Schema::create('lokasi', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->enum('jenis', ['gedung', 'lapangan', 'masjid', 'lainnya'])->default('gedung');
        $table->text('keterangan')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lokasi');
    }
};
