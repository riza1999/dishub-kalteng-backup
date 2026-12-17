<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simpuls', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('moda'); // udara | laut_sungai | darat
            $table->string('kabupaten_kota');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simpuls');
    }
};
