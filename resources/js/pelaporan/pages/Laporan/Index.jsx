import { useMemo, useState } from 'react'
import { Head, Link, router } from '@inertiajs/react'
import { Check, ChevronLeft, ChevronRight, Search, X } from 'lucide-react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import DatePicker from '@/components/DatePicker'
import ModaBadge from '@/components/ModaBadge'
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

/** Penanda satu hari: centang hijau bila melapor, silang merah bila belum. Menautkan ke Laporan Harian hari itu. */
function Sel({ simpul, tanggal, melapor, className }) {
  const Ikon = melapor ? Check : X
  return (
    <Link
      href={`/pelaporan/laporan/${simpul.id}/${tanggal}`}
      className={cn(
        'inline-flex size-8 items-center justify-center rounded-md outline-none transition-colors hover:bg-accent focus-visible:ring-[3px] focus-visible:ring-ring/50',
        melapor ? 'text-emerald-600 dark:text-emerald-400' : 'text-destructive',
        className,
      )}
    >
      <Ikon className="size-4" aria-hidden="true" />
      <span className="sr-only">{simpul.nama}, {tglPanjang(tanggal)}: {melapor ? 'sudah melapor' : 'belum melapor'}</span>
    </Link>
  )
}

const SEMUA = 'semua'

export default function Index({ simpuls: semuaSimpul, hari, hariIni }) {
  const [cari, setCari] = useState('')
  const [moda, setModa] = useState(SEMUA)
  const modaList = useMemo(() => [...new Map(semuaSimpul.map((s) => [s.moda, s.moda_label])).entries()], [semuaSimpul])
  const simpuls = useMemo(() => {
    const q = cari.trim().toLowerCase()
    return semuaSimpul.filter((s) => (moda === SEMUA || s.moda === moda) && (!q || s.nama.toLowerCase().includes(q)))
  }, [semuaSimpul, cari, moda])
  const kosong = semuaSimpul.length === 0 ? 'Belum ada Simpul aktif.' : 'Tidak ada Simpul yang cocok.'
  const sampai = hari[hari.length - 1]
  const awal = hari[0]
  const adaBerikutnya = sampai < hariIni
  const buka = (tgl) => router.get('/pelaporan/laporan', tgl === hariIni ? {} : { sampai: tgl }, { preserveScroll: true, preserveState: true })

  return (
    <PengelolaanLayout title="Laporan Harian">
      <Head title="Laporan Harian" />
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
          <Input value={cari} onChange={(e) => setCari(e.target.value)} placeholder="Cari nama simpul" aria-label="Cari simpul" className="pl-8" />
        </div>
        <Select value={moda} onValueChange={setModa}>
          <SelectTrigger className="w-full sm:w-40" aria-label="Filter moda"><SelectValue /></SelectTrigger>
          <SelectContent>
            <SelectItem value={SEMUA}>Semua moda</SelectItem>
            {modaList.map(([v, label]) => <SelectItem key={v} value={v}>{label}</SelectItem>)}
          </SelectContent>
        </Select>
        <span className="text-xs text-muted-foreground tabular-nums">{simpuls.length} dari {semuaSimpul.length} simpul</span>
      </div>

      <ul className="flex flex-col gap-2 md:hidden">
        {simpuls.map((s) => (
          <li key={s.id} className="rounded-lg border bg-card p-3">
            <div className="flex flex-wrap items-center justify-between gap-x-2 gap-y-1">
              <p className="min-w-0 font-medium">{s.nama}</p>
              <ModaBadge moda={s.moda} label={s.moda_label} />
            </div>
            <p className="mt-1 text-xs text-muted-foreground tabular-nums">{s.melapor.filter(Boolean).length} dari 7 hari melapor</p>
            <div className="mt-2 grid grid-cols-7 gap-1">
              {hari.map((t, i) => (
                <div key={t} className="flex flex-col items-center text-center">
                  <span className="text-[0.7rem] leading-tight text-muted-foreground">{hariSingkat(t)}</span>
                  <span className="text-[0.7rem] leading-tight text-muted-foreground tabular-nums">{keDate(t).getDate()}</span>
                  <Sel simpul={s} tanggal={t} melapor={s.melapor[i]} className="mt-0.5" />
                </div>
              ))}
            </div>
          </li>
        ))}
        {simpuls.length === 0 && (
          <li className="rounded-lg border bg-card py-6 text-center text-sm text-muted-foreground">{kosong}</li>
        )}
      </ul>

      <div className="hidden max-h-[calc(100vh-14rem)] overflow-y-auto rounded-lg border bg-card md:block">
        <Table>
          <TableHeader className="sticky top-0 z-10 bg-muted">
            <TableRow className="hover:bg-transparent">
              <TableHead className="h-10">Simpul</TableHead>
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
            {simpuls.map((s) => (
              <TableRow key={s.id}>
                <TableCell className="py-1">
                  <div className="flex flex-wrap items-center gap-x-2 gap-y-1">
                    <span className="font-medium">{s.nama}</span>
                    <ModaBadge moda={s.moda} label={s.moda_label} />
                  </div>
                </TableCell>
                {hari.map((t, i) => (
                  <TableCell key={t} className="py-1 text-center"><Sel simpul={s} tanggal={t} melapor={s.melapor[i]} /></TableCell>
                ))}
                <TableCell className="py-1 text-right tabular-nums text-muted-foreground">{s.melapor.filter(Boolean).length}/7</TableCell>
              </TableRow>
            ))}
            {simpuls.length === 0 && (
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
