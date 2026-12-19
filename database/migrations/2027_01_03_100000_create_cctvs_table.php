<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cctvs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->decimal('latitude', 9, 6);
            $table->decimal('longitude', 9, 6);
            // Terenkripsi (cast encrypted): isinya URL berkredensial DVR, jadi text.
            $table->text('url_sub');
            $table->unsignedInteger('urutan');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cctvs');
    }
};
