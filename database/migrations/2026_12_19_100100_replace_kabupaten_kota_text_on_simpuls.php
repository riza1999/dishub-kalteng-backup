<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('simpuls', function (Blueprint $table) {
            // Nullable hanya agar Simpul lama yang namanya tak bisa dicocokkan tidak menggagalkan migrasi;
            // formulir mewajibkannya.
            $table->foreignId('kabupaten_kota_id')->nullable()->after('moda')->constrained('kabupaten_kotas');
        });

        // Petakan teks bebas lama ("Palangka Raya") ke daftar baku, mengutamakan Kalimantan Tengah.
        $kalteng = DB::table('provinsis')->where('kode', '62')->value('id');
        foreach (DB::table('simpuls')->get(['id', 'kabupaten_kota']) as $simpul) {
            $nama = trim($simpul->kabupaten_kota);
            $cocok = DB::table('kabupaten_kotas')
                ->where(fn ($q) => $q->where('nama', $nama)->orWhere('nama', "Kabupaten {$nama}")->orWhere('nama', "Kota {$nama}"))
                ->orderByRaw('provinsi_id = ? desc', [$kalteng])
                ->orderBy('kode')
                ->value('id');

            DB::table('simpuls')->where('id', $simpul->id)->update(['kabupaten_kota_id' => $cocok]);
        }

        Schema::table('simpuls', function (Blueprint $table) {
            $table->dropColumn('kabupaten_kota');
        });
    }

    public function down(): void
    {
        Schema::table('simpuls', function (Blueprint $table) {
            $table->string('kabupaten_kota')->default('');
        });

        DB::table('simpuls')->update([
            'kabupaten_kota' => DB::raw('(select nama from kabupaten_kotas where kabupaten_kotas.id = simpuls.kabupaten_kota_id)'),
        ]);

        Schema::table('simpuls', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kabupaten_kota_id');
        });
    }
};
