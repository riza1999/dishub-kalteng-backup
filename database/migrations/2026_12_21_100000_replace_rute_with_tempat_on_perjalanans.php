<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Belum ada data produksi, jadi kolom rute teks bebas dibuang tanpa migrasi data.
        Schema::table('perjalanans', function (Blueprint $table) {
            $table->dropColumn('rute');
            // Nullable hanya agar baris lama tidak menggagalkan migrasi; request mewajibkannya.
            $table->foreignId('tempat_lawan_id')->nullable()->after('arah')->constrained('tempats');
        });

        Schema::create('persinggahans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perjalanan_id')->constrained('perjalanans')->cascadeOnDelete();
            $table->foreignId('tempat_id')->constrained('tempats');
            $table->unsignedSmallInteger('urutan');

            $table->unique(['perjalanan_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persinggahans');

        Schema::table('perjalanans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tempat_lawan_id');
            $table->string('rute')->default('')->after('arah');
        });
    }
};
