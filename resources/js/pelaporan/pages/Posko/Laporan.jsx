import { useState } from 'react'
import { Head, Link, router } from '@inertiajs/react'
import { ArrowLeft, Pencil, Trash2 } from 'lucide-react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import DokumentasiFoto from '@/components/DokumentasiFoto'
import FormLaporanPosko from '@/components/FormLaporanPosko'
import KejadianMenonjolPanel from '@/components/KejadianMenonjolPanel'
import KonfirmasiHapus from '@/components/KonfirmasiHapus'
import ResponsiveModal from '@/components/ResponsiveModal'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'

const tanggalPanjang = (iso) =>
  new Date(`${iso}T00:00:00`).toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })

const PELAYANAN = [
  ['pengunjung_posko', 'Pengunjung Posko'],
  ['pelayanan_kesehatan', 'Pelayanan Kesehatan'],
  ['pelayanan_informasi', 'Pelayanan Informasi'],
  ['penggunaan_rest_area', 'Penggunaan Rest Area'],
]

export default function Laporan({ posko, tanggal, laporan, personil, total_personil, lalulintasOptions, cuacaOptions, kejadian, dokumentasi, maksFoto, bisaSembunyikan, bisaHapus }) {
  const [ubah, setUbah] = useState(false)
  const [hapusTarget, setHapusTarget] = useState(null)
  const dasar = `/pelaporan/laporan-posko/${posko.id}/${tanggal}`
  const label = (opsi, v) => opsi.find((o) => o.value === v)?.label
  const belumLapor = !laporan.kondisi_lalu_lintas || !laporan.kondisi_cuaca

  return (
    <PengelolaanLayout title="Laporan Posko">
      <Head title={`Laporan ${posko.nama}`} />
      <Button asChild variant="ghost" size="sm" className="w-fit">
        <Link href="/pelaporan/posko"><ArrowLeft /> Beranda Posko</Link>
      </Button>

      <div className="flex items-start justify-between gap-3 rounded-lg border bg-card p-4">
        <div className="min-w-0">
          <p className="text-xs text-muted-foreground">{posko.kabupaten_kota}</p>
          <h2 className="text-lg font-semibold">{posko.nama}</h2>
          <p className="text-sm">{tanggalPanjang(tanggal)}</p>
        </div>
        <div className="flex shrink-0 flex-col items-end gap-2">
          {belumLapor && <Badge variant="destructive">Belum Lapor</Badge>}
          <Button size="sm" onClick={() => setUbah(true)}><Pencil /> Ubah</Button>
          {bisaHapus && (
            <Button
              size="sm"
              variant="outline"
              className="text-destructive"
              onClick={() => setHapusTarget({
                judul: 'Hapus Laporan Posko?',
                deskripsi: `Laporan ${posko.nama} tanggal ${tanggalPanjang(tanggal)} beserta personil dan fotonya dihapus permanen, dan tanggal itu kembali Belum Lapor. Kejadian Menonjol tidak ikut terhapus.`,
                aksi: () => router.delete(dasar),
              })}
            >
              <Trash2 /> Hapus
            </Button>
          )}
        </div>
      </div>

      <dl className="grid gap-3 rounded-lg border bg-card p-4 sm:grid-cols-2">
        <div><dt className="text-xs text-muted-foreground">Kondisi Lalu Lintas</dt><dd className="font-medium">{label(lalulintasOptions, laporan.kondisi_lalu_lintas) ?? 'Belum diisi'}</dd></div>
        <div><dt className="text-xs text-muted-foreground">Kondisi Cuaca</dt><dd className="font-medium">{label(cuacaOptions, laporan.kondisi_cuaca) ?? 'Belum diisi'}</dd></div>
        {PELAYANAN.map(([k, nama]) => (
          <div key={k}><dt className="text-xs text-muted-foreground">{nama}</dt><dd className="font-medium">{laporan[k]}</dd></div>
        ))}
        <div className="sm:col-span-2">
          <dt className="text-xs text-muted-foreground">Catatan Petugas</dt>
          <dd className="whitespace-pre-line">{laporan.catatan_petugas || '-'}</dd>
        </div>
      </dl>

      <section className="rounded-lg border bg-card p-4">
        <h3 className="text-sm font-medium">Personil</h3>
        {personil.length === 0 ? (
          <p className="mt-2 text-sm text-muted-foreground">Belum ada Instansi aktif.</p>
        ) : (
          <dl className="mt-2 grid gap-1.5 text-sm">
            {personil.map((p) => (
              <div key={p.instansi_id} className="flex justify-between gap-3">
                <dt className="text-muted-foreground">{p.nama}{!p.aktif && ' (nonaktif)'}</dt>
                <dd className="font-medium tabular-nums">{p.jumlah}</dd>
              </div>
            ))}
            <div className="mt-1 flex justify-between gap-3 border-t pt-2">
              <dt className="font-medium">Total Personil</dt>
              <dd className="font-semibold tabular-nums">{total_personil}</dd>
            </div>
          </dl>
        )}
      </section>

      <section className="space-y-2 rounded-lg border bg-card p-4" aria-label="Kejadian Menonjol">
        <h3 className="text-sm font-medium">Kejadian Menonjol</h3>
        <KejadianMenonjolPanel dasar={dasar} daftar={kejadian} bisaSembunyikan={bisaSembunyikan} maksFoto={maksFoto} onHapus={setHapusTarget} />
      </section>

      <section className="rounded-lg border bg-card p-4" aria-label="Dokumentasi Laporan Posko">
        <DokumentasiFoto url={`${dasar}/dokumentasi`} daftar={dokumentasi} maks={maksFoto} label="Laporan Posko" onHapus={setHapusTarget} />
      </section>

      {laporan.diubah_pada && (
        <p className="text-sm text-muted-foreground">Terakhir diubah oleh {laporan.diubah_oleh ?? 'akun yang sudah dihapus'}, {laporan.diubah_pada} WIB.</p>
      )}

      <ResponsiveModal open={ubah} onOpenChange={setUbah} title="Ubah Laporan Posko" description={`${posko.nama}, ${tanggalPanjang(tanggal)}`}>
        <FormLaporanPosko
          key={`${tanggal}-${laporan.diubah_pada ?? 'baru'}`}
          posko={posko}
          tanggal={tanggal}
          laporan={laporan}
          personil={personil}
          lalulintasOptions={lalulintasOptions}
          cuacaOptions={cuacaOptions}
          onSelesai={() => setUbah(false)}
          batal={<Button type="button" variant="outline" onClick={() => setUbah(false)}>Batal</Button>}
        />
      </ResponsiveModal>
      <KonfirmasiHapus target={hapusTarget} onTutup={() => setHapusTarget(null)} />
    </PengelolaanLayout>
  )
}
