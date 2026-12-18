import { Head, Link } from '@inertiajs/react'
import { CalendarRange } from 'lucide-react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import BukaLaporanPosko from '@/components/BukaLaporanPosko'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { cn } from '@/lib/utils'

const tanggal = (iso) =>
  new Date(`${iso}T00:00:00`).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })

function Masa({ masa }) {
  if (!masa) return <p className="text-sm text-muted-foreground">Belum ada Masa Operasional mendatang.</p>
  return (
    <p className="text-sm">
      <span className="text-muted-foreground">{masa.berjalan ? 'Sedang berjalan: ' : 'Berikutnya: '}</span>
      {tanggal(masa.dari)} s.d. {tanggal(masa.sampai)}
    </p>
  )
}

const tanggalPendek = (iso) =>
  new Date(`${iso}T00:00:00`).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' })

function BelumLapor({ posko }) {
  if (!posko.is_active || posko.belum_lapor.length === 0) return null
  return (
    <div className="mt-3 border-t pt-2">
      <p className="mb-1.5 text-xs text-muted-foreground">Belum Lapor (14 hari terakhir)</p>
      <ul className="flex flex-wrap gap-1.5">
        {posko.belum_lapor.map((t) => (
          <li key={t}>
            <Link href={`/pelaporan/laporan-posko/${posko.id}/${t}`} className="inline-flex min-h-8 items-center rounded-md border border-destructive/40 px-2 text-xs text-destructive hover:bg-destructive/5">
              {tanggalPendek(t)}
            </Link>
          </li>
        ))}
      </ul>
    </div>
  )
}

export default function Beranda({ kabupatenKota, poskos, hariIni }) {
  return (
    <PengelolaanLayout title="Beranda Posko">
      <Head title="Beranda Posko" />
      <div className="rounded-lg border bg-card p-4">
        <p className="text-xs text-muted-foreground">Kabupaten/Kota</p>
        <h2 className="text-lg font-semibold">{kabupatenKota.nama}</h2>
      </div>

      <p className="text-xs text-muted-foreground">
        Baru pertama kali? <Link href="/pelaporan/panduan/posko" className="underline underline-offset-4">Baca panduan Operator Posko</Link>
      </p>

      <div className="flex items-center justify-between gap-2">
        <h2 className="text-sm font-medium">Posko di {kabupatenKota.nama}</h2>
        <Button asChild variant="outline" size="sm"><Link href="/pelaporan/kelola-posko">Kelola Posko</Link></Button>
      </div>

      {poskos.length === 0 ? (
        <p className="rounded-lg border bg-card p-4 text-sm text-muted-foreground">
          Belum ada Posko. Tambahkan lewat Kelola Posko.
        </p>
      ) : (
        <ul className="grid gap-2 md:grid-cols-2">
          {poskos.map((p) => (
            <li key={p.id} className={cn('rounded-lg border bg-card p-3', !p.is_active && 'text-muted-foreground')}>
              <div className="flex items-start justify-between gap-2">
                <p className="min-w-0 font-medium">{p.nama}</p>
                {!p.is_active && <Badge variant="secondary">Nonaktif</Badge>}
                {p.is_active && p.masa?.berjalan && <Badge>Buka</Badge>}
              </div>
              <p className="mt-1 text-sm">{p.keterangan_lokasi}</p>
              <div className="mt-2 flex items-center gap-1.5">
                <CalendarRange className="size-4 shrink-0 text-muted-foreground" />
                <Masa masa={p.masa} />
              </div>
              {p.is_active && <BukaLaporanPosko poskoId={p.id} hariIni={hariIni} className="mt-3 flex gap-2" />}
              <BelumLapor posko={p} />
            </li>
          ))}
        </ul>
      )}
    </PengelolaanLayout>
  )
}
