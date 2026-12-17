<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_harians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('simpul_id')->constrained('simpuls');
            $table->date('tanggal');
            $table->text('catatan')->nullable();
            $table->foreignId('diubah_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diubah_pada')->nullable();
            $table->timestamps();

            $table->unique(['simpul_id', 'tanggal']);
        });

        Schema::create('perjalanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_harian_id')->constrained('laporan_harians')->cascadeOnDelete();
            $table->string('arah'); // berangkat | datang
            $table->string('rute');
            $table->string('kendaraan')->nullable();
            $table->string('waktu', 5)->nullable(); // HH:MM
            $table->unsignedInteger('penumpang')->default(0);
            $table->unsignedBigInteger('kargo_kg')->nullable();
            $table->string('status'); // normal | divert | delay | cancel
            $table->unsignedInteger('menit_delay')->nullable();
            $table->string('tujuan_divert')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perjalanans');
        Schema::dropIfExists('laporan_harians');
    }
};
