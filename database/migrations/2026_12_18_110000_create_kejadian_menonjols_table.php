<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kejadian_menonjols', function (Blueprint $table) {
            $table->id();
            $table->foreignId('simpul_id')->constrained('simpuls');
            $table->date('tanggal');
            $table->string('waktu', 5)->nullable(); // HH:MM
            $table->string('judul');
            $table->text('uraian');
            $table->boolean('is_hidden')->default(false);
            $table->foreignId('diubah_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['simpul_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kejadian_menonjols');
    }
};
