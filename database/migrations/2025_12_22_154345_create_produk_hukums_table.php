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
        Schema::create('produk_hukums', function (Blueprint $table) {
           // Identitas utama
             $table->id();
            $table->text('judul');
            $table->string('slug')->unique();

            // Metadata hukum
            $table->string('nomor_peraturan')->nullable();
            $table->year('tahun_terbit')->nullable();
            $table->date('tanggal_penetapan')->nullable();
            $table->string('bentuk_peraturan')->nullable();
            // contoh: Perda, Pergub, Keputusan Gubernur

            // File
            $table->string('file_pdf');          // WAJIB
            $table->string('file_abstrak')->nullable(); // OPSIONAL

            // Status tampil
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk_hukums');
    }
};
