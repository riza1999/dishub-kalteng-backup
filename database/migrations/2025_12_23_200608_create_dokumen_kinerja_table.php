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
        Schema::create('dokumen_kinerja', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();

            $table->year('tahun');
            $table->string('jenis')->nullable(); // contoh: LAKIP, LKjIP, SAKIP
            $table->string('file_pdf');

            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumen_kinerja');
    }
};
