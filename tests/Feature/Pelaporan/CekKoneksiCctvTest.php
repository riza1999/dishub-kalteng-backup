<?php

namespace Tests\Feature\Pelaporan;

use App\Models\Cctv;
use App\Models\User;
use App\Services\CekKoneksiCctv;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CekKoneksiCctvTest extends TestCase
{
    use RefreshDatabase;

    /** @var resource|null */
    private $proses;

    private int $portRtsp = 0;

    private function portTertutup(): int
    {
        $server = stream_socket_server('tcp://127.0.0.1:0');
        $port = (int) substr(strrchr(stream_socket_get_name($server, false), ':'), 1);
        fclose($server);

        return $port;
    }

    /** Menyalakan server RTSP palsu di port bebas dan menunggu sampai menerima koneksi. */
    private function nyalakanDvr(): int
    {
        $this->portRtsp = $this->portTertutup();
        $this->proses = proc_open([PHP_BINARY, base_path('tests/Support/server_rtsp_palsu.php'), (string) $this->portRtsp], [], $pipes);
        for ($i = 0; $i < 50; $i++) {
            if ($soket = @stream_socket_client("tcp://127.0.0.1:{$this->portRtsp}")) {
                fclose($soket);

                return $this->portRtsp;
            }
            usleep(100_000);
        }
        $this->fail('Server RTSP palsu tidak menyala.');
    }

    protected function tearDown(): void
    {
        if ($this->proses) {
            proc_terminate($this->proses);
            proc_close($this->proses);
        }
        parent::tearDown();
    }

    public function test_hanya_stream_yang_bisa_dibuka_dianggap_terhubung(): void
    {
        $port = $this->nyalakanDvr();
        $hidup = Cctv::factory()->make(['id' => 1, 'url_sub' => "rtsp://user:benar@127.0.0.1:{$port}/ok"]);
        $channelHilang = Cctv::factory()->make(['id' => 2, 'url_sub' => "rtsp://user:benar@127.0.0.1:{$port}/tidak-ada"]);
        $sandiSalah = Cctv::factory()->make(['id' => 3, 'url_sub' => "rtsp://user:salah@127.0.0.1:{$port}/ok"]);
        $portTertutup = Cctv::factory()->make(['id' => 4, 'url_sub' => "rtsp://user:benar@127.0.0.1:{$this->portTertutup()}/ok"]);

        $hasil = (new CekKoneksiCctv)->periksa([$hidup, $channelHilang, $sandiSalah, $portTertutup]);

        $this->assertSame([1 => true, 2 => false, 3 => false, 4 => false], $hasil);
    }

    public function test_halaman_kelola_mengirim_status_terhubung_hanya_untuk_cctv_aktif(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create(['username' => 'a-uji', 'email' => 'a@uji.test', 'simpul_id' => null]);
        $admin->assignRole('admin-pelaporan');
        $port = $this->nyalakanDvr();
        $hidup = Cctv::factory()->create(['url_sub' => "rtsp://user:benar@127.0.0.1:{$port}/ok"]);
        $mati = Cctv::factory()->create(['url_sub' => "rtsp://user:benar@127.0.0.1:{$port}/tidak-ada"]);
        $nonaktif = Cctv::factory()->nonaktif()->create(['url_sub' => "rtsp://user:benar@127.0.0.1:{$port}/tidak-ada"]);

        $this->actingAs($admin)->get('/pelaporan/cctv')
            ->assertInertia(fn (Assert $p) => $p
                ->missing('terhubung')
                ->loadDeferredProps(fn (Assert $p) => $p
                    ->where("terhubung.{$hidup->id}", true)
                    ->where("terhubung.{$mati->id}", false)
                    ->missing("terhubung.{$nonaktif->id}")));
    }

    public function test_dashboard_publik_mengirim_status_terhubung_dan_memakai_hasil_tersimpan(): void
    {
        $port = $this->nyalakanDvr();
        $hidup = Cctv::factory()->create(['url_sub' => "rtsp://user:benar@127.0.0.1:{$port}/ok"]);
        $mati = Cctv::factory()->create(['url_sub' => "rtsp://user:benar@127.0.0.1:{$port}/tidak-ada"]);

        $this->get('/dashboard-transportasi')
            ->assertInertia(fn (Assert $p) => $p
                ->missing('cctvTerhubung')
                ->loadDeferredProps(fn (Assert $p) => $p
                    ->where("cctvTerhubung.{$hidup->id}", true)
                    ->where("cctvTerhubung.{$mati->id}", false)));

        // DVR dimatikan: hasil 30 detik terakhir dipakai ulang, bukan ditanyakan lagi.
        proc_terminate($this->proses);
        proc_close($this->proses);
        $this->proses = null;

        $this->assertSame([$hidup->id => true, $mati->id => false], (new CekKoneksiCctv)->statusAktif());
    }
}
