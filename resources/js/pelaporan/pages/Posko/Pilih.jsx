import { useMemo, useState } from 'react'
import { Head, Link, router } from '@inertiajs/react'
import { Check, ChevronLeft, ChevronRight, Minus, Search, X } from 'lucide-react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import DatePicker from '@/components/DatePicker'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import { cn } from '@/lib/utils'

const keDate = (t) => { const [y, m, d] = t.split('-').map(Number); return new Date(y, m - 1, d) }
const keIso = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`
const geser = (iso, hari) => { const d = keDate(iso); d.setDate(d.getDate() + hari); return keIso(d) }
const hariSingkat = (iso) => keDate(iso).toLocaleDateString('id-ID', { weekday: 'short' })
const tglSingkat = (iso) => keDate(iso).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' })
const tglPanjang = (iso) => keDate(iso).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })

/** Penanda satu hari: centang hijau bila melapor, silang merah bila belum, strip bila di luar Masa Operasional. */
function Sel({ posko, tanggal, melapor, className }) {
  if (melapor === null) {
    return (
      <span className={cn('inline-flex size-8 items-center justify-center text-muted-foreground/50', className)}>
        <Minus className="size-4" aria-hidden="true" />
        <span className="sr-only">{posko.nama}, {tglPanjang(tanggal)}: di luar Masa Operasional</span>
      </span>
    )
  }
  const Ikon = melapor ? Check : X
  return (
    <Link
      href={`/pelaporan/laporan-posko/${posko.id}/${tanggal}`}
      className={cn(
        'inline-flex size-8 items-center justify-center rounded-md outline-none transition-colors hover:bg-accent focus-visible:ring-[3px] focus-visible:ring-ring/50',
        melapor ? 'text-emerald-600 dark:text-emerald-400' : 'text-destructive',
        className,
      )}
    >
      <Ikon className="size-4" aria-hidden="true" />
      <span className="sr-only">{posko.nama}, {tglPanjang(tanggal)}: {melapor ? 'sudah melapor' : 'belum melapor'}</span>
    </Link>
  )
}

const SEMUA = 'semua'

export default function Pilih({ poskos: semuaPosko, hari, hariIni }) {
  const [cari, setCari] = useState('')
  const [wilayah, setWilayah] = useState(SEMUA)
  const wilayahList = useMemo(() => [...new Set(semuaPosko.map((p) => p.kabupaten_kota))], [semuaPosko])
  const poskos = useMemo(() => {
    const q = cari.trim().toLowerCase()
    return semuaPosko.filter((p) => (wilayah === SEMUA || p.kabupaten_kota === wilayah) && (!q || p.nama.toLowerCase().includes(q)))
  }, [semuaPosko, cari, wilayah])
  const jumlahHari = (p) => p.melapor.filter((m) => m !== null).length
  const jumlahLapor = (p) => p.melapor.filter(Boolean).length
  const kosong = semuaPosko.length === 0 ? 'Belum ada Posko aktif.' : 'Tidak ada Posko yang cocok.'
  const sampai = hari[hari.length - 1]
  const awal = hari[0]
  const adaBerikutnya = sampai < hariIni
  const buka = (tgl) => router.get('/pelaporan/laporan-posko', tgl === hariIni ? {} : { sampai: tgl }, { preserveScroll: true, preserveState: true })

  return (
    <PengelolaanLayout title="Laporan Posko">
      <Head title="Laporan Posko" />
      <div className="mb-3 flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
        <div className="grid grid-cols-[auto_1fr_auto] items-center gap-2 sm:flex">
          <Button type="button" variant="outline" size="icon" aria-label="7 hari sebelumnya" onClick={() => buka(geser(sampai, -7))}><ChevronLeft /></Button>
          <div className="sm:w-56">
            <DatePicker id="sampai" value={sampai} max={hariIni} onChange={buka} placeholder="Pilih tanggal akhir" />
          </div>
          <Button type="button" variant="outline" size="icon" aria-label="7 hari berikutnya" disabled={!adaBerikutnya} onClick={() => buka(geser(sampai, 7) > hariIni ? hariIni : geser(sampai, 7))}><ChevronRight /></Button>
        </div>
        {adaBerikutnya && <Button type="button" variant="ghost" onClick={() => buka(hariIni)}>Ke hari ini</Button>}
        <span className="text-xs text-muted-foreground sm:ml-auto">7 hari: {tglSingkat(awal)} – {tglSingkat(sampai)}</span>
      </div>
      <div className="mb-3 flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
        <div className="relative sm:w-64">
          <Search className="pointer-events-none absolute left-2.5 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
          <Input value={cari} onChange={(e) => setCari(e.target.value)} placeholder="Cari nama posko" aria-label="Cari posko" className="pl-8" />
        </div>
        <Select value={wilayah} onValueChange={setWilayah}>
          <SelectTrigger className="w-full sm:w-56" aria-label="Filter kabupaten/kota"><SelectValue /></SelectTrigger>
          <SelectContent>
            <SelectItem value={SEMUA}>Semua kabupaten/kota</SelectItem>
            {wilayahList.map((w) => <SelectItem key={w} value={w}>{w}</SelectItem>)}
          </SelectContent>
        </Select>
        <span className="text-xs text-muted-foreground tabular-nums">{poskos.length} dari {semuaPosko.length} posko</span>
      </div>

      <ul className="flex flex-col gap-2 md:hidden">
        {poskos.map((p) => (
          <li key={p.id} className="rounded-lg border bg-card p-3">
            <p className="font-medium">{p.nama}</p>
            <p className="text-xs text-muted-foreground">{p.kabupaten_kota}</p>
            <p className="mt-1 text-xs text-muted-foreground tabular-nums">{jumlahLapor(p)} dari {jumlahHari(p)} hari melapor</p>
            <div className="mt-2 grid grid-cols-7 gap-1">
              {hari.map((t, i) => (
                <div key={t} className="flex flex-col items-center text-center">
                  <span className="text-[0.7rem] leading-tight text-muted-foreground">{hariSingkat(t)}</span>
                  <span className="text-[0.7rem] leading-tight text-muted-foreground tabular-nums">{keDate(t).getDate()}</span>
                  <Sel posko={p} tanggal={t} melapor={p.melapor[i]} className="mt-0.5" />
                </div>
              ))}
            </div>
          </li>
        ))}
        {poskos.length === 0 && (
          <li className="rounded-lg border bg-card py-6 text-center text-sm text-muted-foreground">{kosong}</li>
        )}
      </ul>

      <div className="hidden max-h-[calc(100vh-14rem)] overflow-y-auto rounded-lg border bg-card md:block">
        <Table>
          <TableHeader className="sticky top-0 z-10 bg-muted">
            <TableRow className="hover:bg-transparent">
              <TableHead className="h-10">Posko</TableHead>
              {hari.map((t) => (
                <TableHead key={t} className="h-10 text-center">
                  <span className="block leading-tight">{hariSingkat(t)}</span>
                  <span className="block text-xs font-normal text-muted-foreground tabular-nums">{tglSingkat(t)}</span>
                </TableHead>
              ))}
              <TableHead className="h-10 text-right">Melapor</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {poskos.map((p) => (
              <TableRow key={p.id}>
                <TableCell className="py-1">
                  <span className="block font-medium">{p.nama}</span>
                  <span className="block text-xs text-muted-foreground">{p.kabupaten_kota}</span>
                </TableCell>
                {hari.map((t, i) => (
                  <TableCell key={t} className="py-1 text-center"><Sel posko={p} tanggal={t} melapor={p.melapor[i]} /></TableCell>
                ))}
                <TableCell className="py-1 text-right tabular-nums text-muted-foreground">{jumlahLapor(p)}/{jumlahHari(p)}</TableCell>
              </TableRow>
            ))}
            {poskos.length === 0 && (
              <TableRow className="hover:bg-transparent">
                <TableCell colSpan={9} className="py-6 text-center text-muted-foreground">{kosong}</TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </div>
    </PengelolaanLayout>
  )
}
