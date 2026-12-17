<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('periode_pemantauans', function (Blueprint $table) {
            $table->foreignId('periode_pembanding_id')->nullable()->after('hari_h')
                ->constrained('periode_pemantauans')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('periode_pemantauans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('periode_pembanding_id');
        });
    }
};
