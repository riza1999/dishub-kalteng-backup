<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_poskos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posko_id')->constrained('poskos')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('kondisi_lalu_lintas')->nullable();
            $table->string('kondisi_cuaca')->nullable();
            $table->unsignedInteger('pengunjung_posko')->default(0);
            $table->unsignedInteger('pelayanan_kesehatan')->default(0);
            $table->unsignedInteger('pelayanan_informasi')->default(0);
            $table->unsignedInteger('penggunaan_rest_area')->default(0);
            $table->text('catatan_petugas')->nullable();
            $table->foreignId('diubah_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diubah_pada')->nullable();
            $table->timestamps();

            $table->unique(['posko_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_poskos');
    }
};
