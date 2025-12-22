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
        Schema::create('profiles_dinas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jabatan')->nullable();
            $table->string('foto')->nullable();

             // sumber konten lhkpn
            $table->enum('lhkpn_type', ['embed', 'pdf']);
            $table->text('lhkpn_embed_url')->nullable();
            $table->string('lhkpn_pdf_path')->nullable();

            // Sumber konten Selengkapnya
            $table->enum('detail_type', ['embed', 'pdf']);
            $table->text('detail_embed_url')->nullable();
            $table->string('detail_pdf_path')->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles_dinas');
    }
};
