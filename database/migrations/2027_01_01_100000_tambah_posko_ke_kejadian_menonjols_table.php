<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Kejadian Menonjol dimiliki tepat satu dari Simpul atau Posko. */
    public function up(): void
    {
        Schema::table('kejadian_menonjols', function (Blueprint $table) {
            $table->foreignId('simpul_id')->nullable()->change();
            $table->foreignId('posko_id')->nullable()->after('simpul_id')->constrained('poskos');
            $table->index(['posko_id', 'tanggal']);
        });

        // SQLite tidak bisa menambah CHECK pada tabel yang sudah ada; di sana penjaganya model.
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb', 'pgsql'], true)) {
            DB::statement('ALTER TABLE kejadian_menonjols ADD CONSTRAINT kejadian_menonjols_satu_pemilik CHECK ((simpul_id IS NULL) <> (posko_id IS NULL))');
        }
    }

    public function down(): void
    {
        DB::table('kejadian_menonjols')->whereNotNull('posko_id')->delete();

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE kejadian_menonjols DROP CHECK kejadian_menonjols_satu_pemilik');
        } elseif (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE kejadian_menonjols DROP CONSTRAINT kejadian_menonjols_satu_pemilik');
        }

        Schema::table('kejadian_menonjols', function (Blueprint $table) {
            $table->dropIndex(['posko_id', 'tanggal']);
            $table->dropConstrainedForeignId('posko_id');
            $table->foreignId('simpul_id')->nullable(false)->change();
        });
    }
};
