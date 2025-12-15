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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->json('images')->nullable();
            $table->json('tags')->nullable();
            $table->boolean('is_slider')->default(false); //untuk tampil slider        
            $table->boolean('is_pinned')->default(false); //untuk tampil bagian pin        
            $table->boolean('is_active')->default(true); //untuk tampil aktif dan tidak aktif    
            $table->integer('order')->default(0); //untuk urutan tampil
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
