<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_posko_personils', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_posko_id')->constrained('laporan_poskos')->cascadeOnDelete();
            $table->foreignId('instansi_id')->constrained('instansis');
            $table->unsignedInteger('jumlah')->default(0);
            $table->timestamps();

            $table->unique(['laporan_posko_id', 'instansi_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_posko_personils');
    }
};
