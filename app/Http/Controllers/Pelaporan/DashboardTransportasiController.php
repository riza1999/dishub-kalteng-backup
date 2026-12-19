<?php

namespace App\Http\Controllers\Pelaporan;

use App\Enums\Moda;
use App\Http\Controllers\Controller;
use App\Models\Cctv;
use App\Models\PeriodePemantauan;
use App\Models\Simpul;
use App\Pelaporan\RekapPelaporan;
use App\Pelaporan\RekapPosko;
use App\Services\CekKoneksiCctv;
use App\Support\TokenMainStream;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardTransportasiController extends Controller
{
    public function index(Request $request, RekapPelaporan $rekap, RekapPosko $rekapPosko, CekKoneksiCctv $koneksi): Response
    {
        $filter = RekapPelaporan::filterDariQuery($request->query());

        $periodes = PeriodePemantauan::orderByDesc('tanggal_mulai')->orderByDesc('id')->get();
        $aktif = $periodes->firstWhere('id', $filter->periodeId);

        $labelH = [];
        if ($aktif) {
            for ($t = $filter->dari; $t->lessThanOrEqualTo($filter->sampai); $t = $t->addDay()) {
                $labelH[$t->format('Y-m-d')] = $aktif->labelH($t);
            }
        }

        // Rincian internal hanya untuk akun Pelaporan: Operator Simpul (Simpul sendiri) dan
        // Admin Pelaporan/superadmin (semua). Peran `admin` (blog) dan pengunjung tidak dapat.
        // Rute ini publik (tanpa middleware account.active), jadi akun nonaktif, atau Operator
        // Simpul yang Simpul-nya nonaktif, diperlakukan seperti pengunjung.
        $user = $request->user();
        if ($user && (! $user->is_active || ($user->hasRole('operator-simpul') && ! $user->simpul?->is_active))) {
            $user = null;
        }
        $lihatSemua = $user?->hasAnyRole(['admin-pelaporan', 'superadmin']) ?? false;
        $operatorSimpulId = ! $lihatSemua && $user?->hasRole('operator-simpul') ? $user->simpul_id : null;
        $rincian = null;
        if ($lihatSemua) {
            $rincian = $rekap->rincianInternal($filter);
        } elseif ($operatorSimpulId) {
            $rincian = $rekap->rincianInternal($filter, $operatorSimpulId);
        }

        $hasil = $rekap->hitung($filter);
        $hasilPosko = $rekapPosko->hitung($filter);

        // Hanya yang aktif dan tanpa URL; tidak ikut filter dashboard.
        // Token Main Stream hanya untuk akun Pelaporan yang login; tamu tidak pernah menerimanya.
        $akunPelaporan = $user?->hasAnyRole(['admin-pelaporan', 'superadmin', 'operator-simpul', 'operator-posko']) ?? false;
        $cctv = Cctv::where('is_active', true)->orderBy('urutan')->orderBy('nama')->get()
            ->map(function (Cctv $c) use ($akunPelaporan) {
                $item = $c->only(['id', 'nama', 'latitude', 'longitude', 'transcode_h264']) + ['punya_main_stream' => $c->url_main !== null];
                if ($akunPelaporan && $item['punya_main_stream']) {
                    $item['token_main'] = TokenMainStream::buat($c);
                }

                return $item;
            })->all();

        return Inertia::render('Dashboard/Index', [
            'cctv' => $cctv,
            // Ditunda: pengecekan DVR tidak boleh menahan dashboard.
            'cctvTerhubung' => Inertia::defer(fn () => $koneksi->statusAktif()),
            'relayUrl' => rtrim((string) config('services.relay_cctv.base_url'), '/'),
            'filter' => $filter->toArray(),
            'diambilPada' => now('Asia/Jakarta')->format('Y-m-d H:i'),
            'periodes' => $periodes->map(fn (PeriodePemantauan $p) => $p->toOpsi())->all(),
            'labelH' => (object) $labelH,
            'opsi' => [
                'moda' => Moda::options(),
                'simpul' => Simpul::orderBy('nama')->get(['id', 'nama', 'moda'])
                    ->map(fn (Simpul $s) => ['id' => $s->id, 'nama' => $s->nama, 'moda' => $s->moda->value])->all(),
                'kabupaten_kota' => $rekapPosko->opsiKabupatenKota(),
            ],
            'rekap' => $hasil,
            // Pengingat untuk Admin Pelaporan; pengunjung tidak perlu tahu ada Titik Lokasi yang belum diisi.
            'simpulTanpaTitikLokasi' => $lihatSemua
                ? collect($hasil['simpul'])->whereNull('latitude')->count()
                : null,
            'perbandingan' => $rekap->perbandingan($filter),
            'kejadian' => $rekap->kejadianMenonjol($filter, termasukTersembunyi: $lihatSemua),
            'rincian' => $rincian,
            'dokumentasi' => $rekap->dokumentasi($filter),
            'posko' => $hasilPosko,
            // Sama seperti Simpul: pengingat ini hanya untuk Admin Pelaporan.
            'poskoTanpaTitikLokasi' => $lihatSemua
                ? collect($hasilPosko['kabupaten_kota'])->pluck('posko')->flatten(1)->whereNull('latitude')->count()
                : null,
        ]);
    }
}
