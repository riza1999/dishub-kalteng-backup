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
        Schema::create('produk_hukum_relations', function (Blueprint $table) {
            $table->id();
            // Dokumen asal
            $table->foreignId('produk_hukum_id')
                ->constrained('produk_hukums')
                ->cascadeOnDelete();

            // Dokumen rujukan
            $table->foreignId('produk_hukum_ref_id')
                ->constrained('produk_hukums')
                ->cascadeOnDelete();

            // Jenis relasi / status
            $table->string('jenis_relasi');

            $table->text('catatan')->nullable();
            $table->timestamps();

            // Cegah duplikat relasi
            $table->unique(
                ['produk_hukum_id', 'produk_hukum_ref_id', 'jenis_relasi'],
                'produk_hukum_relasi_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk_hukum_relations');
    }
};
