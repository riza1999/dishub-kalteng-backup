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
        Schema::create('rate_limit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45)->index(); // IPv6 ready
            $table->string('type')->nullable(); // jenis limit: login/public/api
            $table->text('user_agent')->nullable(); // info browser/device
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('blocked_until')->nullable();
            $table->boolean('is_manual')->default(false);
            $table->string('note')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rate_limit_logs');
    }
};
