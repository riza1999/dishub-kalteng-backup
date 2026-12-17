<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Daftar baku wilayah (kode Kemendagri). Tidak ada UI untuk mengubahnya;
 * perubahan wilayah di kemudian hari ditambahkan lewat migration baru.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('provinsis', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 2)->unique();
            $table->string('nama');
        });

        Schema::create('kabupaten_kotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provinsi_id')->constrained('provinsis');
            $table->string('kode', 5)->unique(); // contoh: 62.71
            $table->string('nama'); // contoh: Kota Palangka Raya
        });

        foreach (require database_path('data/wilayah.php') as $kodeProvinsi => [$namaProvinsi, $daftar]) {
            $provinsiId = DB::table('provinsis')->insertGetId(['kode' => $kodeProvinsi, 'nama' => $namaProvinsi]);

            DB::table('kabupaten_kotas')->insert(collect($daftar)->map(fn (string $nama, string $nomor) => [
                'provinsi_id' => $provinsiId,
                'kode' => "{$kodeProvinsi}.{$nomor}",
                'nama' => ((int) $nomor >= 71 ? 'Kota ' : 'Kabupaten ').$nama,
            ])->values()->all());
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kabupaten_kotas');
        Schema::dropIfExists('provinsis');
    }
};
