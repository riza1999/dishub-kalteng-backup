<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\CctvRequest;
use App\Models\Cctv;
use App\Services\CekKoneksiCctv;
use App\Services\RelayCctv;
use App\Support\TokenMainStream;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CctvController extends Controller
{
    private const PERINGATAN_RELAY = 'Data tersimpan, tetapi relay video tidak dapat dihubungi sehingga CCTV belum bisa tayang. Hubungi admin server.';

    private const PERINGATAN_CABUT = 'Data tersimpan, tetapi relay video tidak dapat dihubungi sehingga CCTV ini mungkin masih bisa ditonton sampai relay dijalankan ulang. Hubungi admin server.';

    public function __construct(private RelayCctv $relay, private CekKoneksiCctv $koneksi) {}

    /** URL tidak ikut dikirim: hanya ringkasan host dan path. Halaman ini hanya untuk akun Pelaporan, jadi token Main Stream untuk pratinjau boleh ikut. */
    public function index(): Response
    {
        return Inertia::render('Cctv/Index', [
            'cctvs' => Cctv::orderBy('urutan')->orderBy('nama')->get()->map(fn (Cctv $c) => [
                'id' => $c->id,
                'nama' => $c->nama,
                'latitude' => $c->latitude,
                'longitude' => $c->longitude,
                'urutan' => $c->urutan,
                'is_active' => $c->is_active,
                'transcode_h264' => $c->transcode_h264,
                'ringkasan' => $c->ringkasan,
                'ringkasan_main' => $c->ringkasan_main,
                'punya_main_stream' => $c->url_main !== null,
            ] + ($c->is_active && $c->url_main !== null ? ['token_main' => TokenMainStream::buat($c)] : [])),
            'relayUrl' => rtrim((string) config('services.relay_cctv.base_url'), '/'),
            'urutanBerikutnya' => (int) Cctv::max('urutan') + 1,
            // Ditunda: pengecekan port DVR bisa makan beberapa detik, daftar tidak perlu menunggu.
            'terhubung' => Inertia::defer(fn () => $this->koneksi->statusAktif()),
        ]);
    }

    public function store(CctvRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] ??= (int) Cctv::max('urutan') + 1;

        $cctv = Cctv::create($data);

        return $this->selesai($this->relay->daftarkan($cctv), 'CCTV ditambahkan.');
    }

    public function update(CctvRequest $request, Cctv $cctv): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] ??= $cctv->urutan;

        $mainDicabut = array_key_exists('url_main', $data) && $data['url_main'] === null && $cctv->url_main !== null;

        $cctv->update($data);

        // CCTV nonaktif tidak ada di relay, jadi tidak didaftarkan.
        $beres = ! $cctv->is_active || $this->relay->daftarkan($cctv);
        if ($mainDicabut && $cctv->is_active) {
            $beres = $this->relay->cabutMain($cctv) && $beres;
        }

        return $this->selesai($beres, 'CCTV diperbarui.');
    }

    public function nonaktifkan(Cctv $cctv): RedirectResponse
    {
        $cctv->update(['is_active' => false]);

        return $this->selesai($this->relay->cabut($cctv), 'CCTV dinonaktifkan.', self::PERINGATAN_CABUT);
    }

    public function aktifkan(Cctv $cctv): RedirectResponse
    {
        $cctv->update(['is_active' => true]);

        return $this->selesai($this->relay->daftarkan($cctv), 'CCTV diaktifkan kembali.');
    }

    private function selesai(bool $relayBeres, string $pesan, string $peringatan = self::PERINGATAN_RELAY): RedirectResponse
    {
        $balik = redirect()->route('pelaporan.cctv.index')->with('success', $pesan);

        return $relayBeres ? $balik : $balik->with('warning', $peringatan);
    }
}
