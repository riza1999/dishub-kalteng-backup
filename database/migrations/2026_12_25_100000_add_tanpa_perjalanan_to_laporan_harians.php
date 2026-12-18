<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_harians', function (Blueprint $table) {
            // Operator menyatakan hari itu memang tanpa keberangkatan dan kedatangan.
            $table->boolean('tanpa_perjalanan')->default(false)->after('catatan');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_harians', function (Blueprint $table) {
            $table->dropColumn('tanpa_perjalanan');
        });
    }
};
