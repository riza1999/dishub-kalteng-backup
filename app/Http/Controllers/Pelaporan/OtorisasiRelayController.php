<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use App\Models\Cctv;
use App\Support\TokenMainStream;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** Callback `authMethod: http` MediaMTX (ADR 0005). Hanya melayani pemanggil dari mesin yang sama. */
class OtorisasiRelayController extends Controller
{
    private const LOKAL = ['127.0.0.1', '::1'];

    public function __invoke(Request $request): Response
    {
        if (! in_array($request->ip(), self::LOKAL, true)) {
            abort(403);
        }

        $aksi = $request->input('action');
        $path = $request->input('path');

        if (in_array($aksi, ['publish', 'api'], true)) {
            return $this->putusan(in_array($request->input('ip'), self::LOKAL, true));
        }

        if ($aksi === 'read' && is_string($path) && preg_match('/^cctv-(\d+)$/', $path, $cocok)) {
            return $this->putusan(Cctv::whereKey((int) $cocok[1])->where('is_active', true)->exists());
        }

        if ($aksi === 'read' && is_string($path) && preg_match('/^cctv-(\d+)-main$/', $path, $cocok)) {
            $cctv = Cctv::whereKey((int) $cocok[1])->where('is_active', true)->whereNotNull('url_main')->first();
            parse_str((string) $request->input('query'), $query);

            return $this->putusan($cctv !== null && TokenMainStream::sah($query['token'] ?? null, $cctv));
        }

        return $this->putusan(false);
    }

    private function putusan(bool $izin): Response
    {
        return response()->noContent($izin ? 200 : 401);
    }
}
