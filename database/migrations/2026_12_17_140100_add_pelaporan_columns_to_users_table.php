<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->foreignId('simpul_id')->nullable()->after('username')->constrained('simpuls');
            $table->boolean('is_active')->default(true)->after('password');
            $table->string('email')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('simpul_id');
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'is_active']);
            $table->string('email')->nullable(false)->change();
        });
    }
};
