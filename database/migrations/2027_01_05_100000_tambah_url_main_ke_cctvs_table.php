<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cctvs', function (Blueprint $table) {
            // Terenkripsi seperti url_sub. Kosong berarti CCTV tidak punya Main Stream.
            $table->text('url_main')->nullable()->after('url_sub');
        });
    }

    public function down(): void
    {
        Schema::table('cctvs', function (Blueprint $table) {
            $table->dropColumn('url_main');
        });
    }
};
