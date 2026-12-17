<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_rutins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('simpul_id')->constrained('simpuls')->cascadeOnDelete();
            $table->string('arah', 20);
            $table->foreignId('tempat_lawan_id')->constrained('tempats');
            $table->string('kendaraan')->nullable();
            $table->string('waktu', 5)->nullable(); // HH:MM
            // Hari berlaku sebagai nomor hari ISO (1 = Senin … 7 = Minggu), minimal satu. Tanpa tanggal berlaku.
            $table->json('hari');
            $table->timestamps();

            $table->index('simpul_id');
        });

        Schema::create('jadwal_rutin_persinggahans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_rutin_id')->constrained('jadwal_rutins')->cascadeOnDelete();
            $table->foreignId('tempat_id')->constrained('tempats');
            $table->unsignedSmallInteger('urutan');

            $table->unique(['jadwal_rutin_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_rutin_persinggahans');
        Schema::dropIfExists('jadwal_rutins');
    }
};
