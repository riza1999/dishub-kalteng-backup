<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tempats', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->string('nama');
            $table->string('moda'); // udara | laut_sungai | darat
            $table->foreignId('kabupaten_kota_id')->constrained('kabupaten_kotas');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Kode hanya unik dalam satu Moda: PKY Udara dan PKY Darat adalah dua Tempat.
            $table->unique(['moda', 'kode']);
        });

        Schema::table('simpuls', function (Blueprint $table) {
            // Nullable hanya agar Simpul lama tidak menggagalkan migrasi; formulir mewajibkannya
            // dan seeder mengikatkan 15 Simpul awal.
            $table->foreignId('tempat_id')->nullable()->after('kabupaten_kota_id')->constrained('tempats');
        });
    }

    public function down(): void
    {
        Schema::table('simpuls', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tempat_id');
        });

        Schema::dropIfExists('tempats');
    }
};
