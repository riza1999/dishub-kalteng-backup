import { lazy, Suspense, useLayoutEffect, useState } from 'react'
import { Head, Link, router, usePage } from '@inertiajs/react'
import { Bar, BarChart, CartesianGrid, Line, LineChart, XAxis, YAxis } from 'recharts'
import {
  ChartContainer,
  ChartLegend,
  ChartLegendContent,
  ChartTooltip,
  ChartTooltipContent,
} from '@/components/ui/chart'
import { CalendarDays, LogIn } from 'lucide-react'
import { id as localeId } from 'react-day-picker/locale'
import { Accordion, AccordionContent, AccordionItem, AccordionTrigger } from '@/components/ui/accordion'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { Calendar } from '@/components/ui/calendar'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Label } from '@/components/ui/label'
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs'
import TabCctv from '../../components/TabCctv'

// Sama dengan LoginController::PERAN_LOGIN.
const PERAN_LOGIN_PELAPORAN = ['admin-pelaporan', 'superadmin', 'operator-simpul', 'operator-posko']

// MapLibre besar; baru diunduh saat tab Status Simpul dibuka.
const PetaSebaranSimpul = lazy(() => import('@/components/PetaSebaranSimpul'))
const PetaPosko = lazy(() => import('@/components/PetaPosko'))

const angka = (n) => Number(n ?? 0).toLocaleString('id-ID')

const tanggalPendek = (iso) => {
  const [, m, d] = iso.split('-')
  return `${d}/${m}`
}

const tanggalPanjang = (iso) =>
  new Date(`${iso}T00:00:00`).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })

const KARTU = [
  { kunci: 'penumpang', judul: 'Penumpang', satuan: 'orang' },
  { kunci: 'armada', judul: 'Armada', satuan: 'perjalanan' },
  { kunci: 'kargo', judul: 'Kargo', satuan: 'kg' },
]

const STATUS = [
  { kunci: 'normal', label: 'Normal' },
  { kunci: 'divert', label: 'Divert' },
  { kunci: 'delay', label: 'Delay' },
  { kunci: 'cancel', label: 'Cancel' },
]

const WARNA_MODA = {
  udara: 'var(--moda-udara)',
  laut_sungai: 'var(--moda-laut)',
  darat: 'var(--moda-darat)',
}

const LABEL_STATUS = { normal: 'Normal', divert: 'Divert', delay: 'Delay', cancel: 'Cancel' }
const WARNA_STATUS = {
  normal: 'bg-success-soft text-success-soft-foreground',
  divert: 'bg-sky-100 text-sky-900',
  delay: 'bg-amber-100 text-amber-900',
  cancel: 'bg-danger-soft text-danger-soft-foreground',
}

function Perjalanan({ p }) {
  const keterangan = [
    p.status === 'delay' && p.menit_delay != null && `Delay ${p.menit_delay} menit`,
    p.status === 'divert' && p.tujuan_divert && `Divert ke ${p.tujuan_divert}`,
  ].filter(Boolean).join(' · ')

  return (
    <li className="flex flex-wrap items-start justify-between gap-x-3 gap-y-1 py-2 text-sm">
      <div className="min-w-0">
        <p className="font-medium break-words">
          {p.rute || '–'}
          <span className="ml-2 text-xs font-normal text-muted-foreground">{p.arah === 'berangkat' ? 'Berangkat' : 'Datang'}</span>
        </p>
        <p className="text-xs text-muted-foreground break-words">
          {[p.kendaraan, p.waktu && `${p.waktu} WIB`].filter(Boolean).join(' · ') || '–'}
        </p>
        {keterangan && <p className="text-xs break-words">{keterangan}</p>}
      </div>
      <Badge variant="outline" className={`shrink-0 border-transparent ${WARNA_STATUS[p.status]}`}>{LABEL_STATUS[p.status]}</Badge>
    </li>
  )
}

function RincianInternal({ rincian, labelH }) {
  return (
    <section aria-label="Rincian internal" className="space-y-2">
      <p className="text-xs text-muted-foreground">Hanya terlihat oleh akun Pelaporan yang masuk.</p>
      {rincian.length === 0 ? (
        <p className="py-4 text-center text-sm text-muted-foreground">Tidak ada Laporan Harian untuk filter ini.</p>
      ) : (
        <Accordion type="multiple" defaultValue={rincian.length === 1 ? [String(rincian[0].id)] : []} className="rounded-lg border px-3">
          {rincian.map((s) => (
            <AccordionItem key={s.id} value={String(s.id)}>
              <AccordionTrigger>
                <span>{s.nama} <span className="text-xs font-normal text-muted-foreground">· {s.moda_label} · {s.laporan.length} laporan</span></span>
              </AccordionTrigger>
              <AccordionContent className="space-y-4">
                {s.laporan.map((l) => (
                  <article key={l.tanggal} aria-label={`Laporan ${s.nama} ${l.tanggal}`}>
                    <h3 className="text-sm font-medium">
                      {tanggalPanjang(l.tanggal)}{labelH[l.tanggal] && ` · ${labelH[l.tanggal]}`}
                    </h3>
                    <p className="mt-1 whitespace-pre-line break-words text-sm text-muted-foreground">
                      {l.catatan ? <><span className="font-medium text-foreground">Catatan:</span> {l.catatan}</> : 'Tidak ada Catatan.'}
                    </p>
                    {l.perjalanan.length === 0 ? (
                      <p className="mt-2 text-sm text-muted-foreground">Tidak ada Perjalanan.</p>
                    ) : (
                      <ul className="mt-1 divide-y">{l.perjalanan.map((p) => <Perjalanan key={p.id} p={p} />)}</ul>
                    )}
                  </article>
                ))}
              </AccordionContent>
            </AccordionItem>
          ))}
        </Accordion>
      )}
    </section>
  )
}

const KELOMPOK_RUTE = [
  { value: 'tempat', label: 'Tempat' },
  { value: 'kabupaten_kota', label: 'Kabupaten/Kota' },
  { value: 'provinsi', label: 'Provinsi' },
]

const URUTAN_RUTE = [
  { value: 'penumpang', label: 'Penumpang' },
  { value: 'armada', label: 'Armada' },
]

function DaftarRute({ judul, baris, urut }) {
  const terurut = [...baris].sort((a, b) => b[urut] - a[urut] || b.armada - a.armada || a.nama.localeCompare(b.nama, 'id'))
  return (
    <div className="min-w-0">
      <h3 className="text-sm font-medium">{judul}</h3>
      {terurut.length === 0 ? (
        <p className="mt-2 text-sm text-muted-foreground">Tidak ada Perjalanan untuk filter ini.</p>
      ) : (
        <ol className="mt-2 divide-y">
          {terurut.map((b, i) => (
            <li key={`${b.kode}-${b.nama}`} className="flex items-start justify-between gap-3 py-2 text-sm">
              <p className="min-w-0 break-words">
                <span className="mr-2 tabular-nums text-muted-foreground">{i + 1}.</span>
                <span className="font-medium">{b.nama}</span>
                {b.kode && <span className="ml-1 text-xs text-muted-foreground">({b.kode})</span>}
              </p>
              <dl className="flex shrink-0 gap-4 text-right tabular-nums">
                <div>
                  <dt className="text-xs text-muted-foreground">Penumpang</dt>
                  <dd className={urut === 'penumpang' ? 'font-semibold' : ''}>{angka(b.penumpang)}</dd>
                </div>
                <div>
                  <dt className="text-xs text-muted-foreground">Armada</dt>
                  <dd className={urut === 'armada' ? 'font-semibold' : ''}>{angka(b.armada)}</dd>
                </div>
              </dl>
            </li>
          ))}
        </ol>
      )}
    </div>
  )
}

function Rute({ rute, onKelompok }) {
  const [urut, setUrut] = useState('penumpang')
  return (
    <section aria-label="Rute" className="space-y-3">
      <div className="flex flex-wrap items-end justify-between gap-3">
        <p className="text-xs text-muted-foreground">Tempat Lawan teratas menurut filter di atas.</p>
        <div className="grid w-full grid-cols-2 gap-3 sm:w-auto">
          <div className="space-y-1">
            <Label id="rute-kelompok-label" className="text-xs">Kelompokkan per</Label>
            <Select value={rute.kelompok} onValueChange={onKelompok}>
              <SelectTrigger size="sm" aria-labelledby="rute-kelompok-label" className="w-full sm:w-44"><SelectValue /></SelectTrigger>
              <SelectContent>
                {KELOMPOK_RUTE.map((k) => <SelectItem key={k.value} value={k.value}>{k.label}</SelectItem>)}
              </SelectContent>
            </Select>
          </div>
          <div className="space-y-1">
            <Label id="rute-urut-label" className="text-xs">Urutkan menurut</Label>
            <Select value={urut} onValueChange={setUrut}>
              <SelectTrigger size="sm" aria-labelledby="rute-urut-label" className="w-full sm:w-36"><SelectValue /></SelectTrigger>
              <SelectContent>
                {URUTAN_RUTE.map((k) => <SelectItem key={k.value} value={k.value}>{k.label}</SelectItem>)}
              </SelectContent>
            </Select>
          </div>
        </div>
      </div>
      <div className="grid gap-6 md:grid-cols-2">
        <DaftarRute judul="Berangkat" baris={rute.berangkat} urut={urut} />
        <DaftarRute judul="Datang" baris={rute.datang} urut={urut} />
      </div>
    </section>
  )
}

const persenTeks = (n) => (n == null ? '–' : `${n > 0 ? '+' : ''}${n.toLocaleString('id-ID', { maximumFractionDigits: 1 })}%`)
const warnaPersen = (n) => (n == null || n === 0 ? 'text-muted-foreground' : n > 0 ? 'text-success-soft-foreground' : 'text-danger-soft-foreground')

function Perbandingan({ data }) {
  const [ukuran, setUkuran] = useState('penumpang')
  const kartu = KARTU.find((k) => k.kunci === ukuran)
  const nilai = (b, sisi) => b[sisi]?.[ukuran] ?? null
  const config = {
    sekarang: { label: data.periode.nama, color: 'var(--chart-1)' },
    pembanding: { label: data.pembanding.nama, color: 'var(--chart-2)' },
  }
  const seri = data.baris.map((b) => ({ label: b.label, sekarang: nilai(b, 'sekarang'), pembanding: nilai(b, 'pembanding') }))
  const satuHari = seri.length === 1
  const Grafik = satuHari ? BarChart : LineChart

  return (
    <Card className="gap-3 py-4" aria-label="Perbandingan antartahun">
      <CardHeader className="px-4">
        <CardTitle className="text-lg">Perbandingan dengan {data.pembanding.nama}</CardTitle>
        <CardDescription className="text-xs">
          {data.periode.nama} dibandingkan hari demi hari menurut label H±n. Total hanya menghitung label yang ada di kedua periode.
        </CardDescription>
      </CardHeader>
      <CardContent className="space-y-3 px-4">
        <div className="grid grid-cols-3 divide-x rounded-md border">
          {KARTU.map((k) => {
            const t = data.total[k.kunci]
            return (
              <section key={k.kunci} className="px-3 py-2" aria-label={`Total ${k.judul}`}>
                <h3 className="truncate text-xs text-muted-foreground">{k.judul} ({k.satuan})</h3>
                <p className="flex flex-wrap items-baseline gap-x-2">
                  <span className="text-lg font-semibold tabular-nums">{angka(t.sekarang)}</span>
                  <span className={`text-xs font-medium tabular-nums ${warnaPersen(t.persen)}`}>{persenTeks(t.persen)}</span>
                </p>
                <p className="truncate text-xs text-muted-foreground">{data.pembanding.nama}: <span className="tabular-nums">{angka(t.pembanding)}</span></p>
              </section>
            )
          })}
        </div>

        <div className="flex items-center gap-2">
          <Label id="banding-ukuran-label" className="text-xs">Tampilkan</Label>
          <Select value={ukuran} onValueChange={setUkuran}>
            <SelectTrigger size="sm" aria-labelledby="banding-ukuran-label" className="w-40"><SelectValue /></SelectTrigger>
            <SelectContent>
              {KARTU.map((k) => <SelectItem key={k.kunci} value={k.kunci}>{k.judul}</SelectItem>)}
            </SelectContent>
          </Select>
        </div>

        <ChartContainer config={config} className="aspect-auto h-56 w-full">
          <Grafik data={seri} margin={{ left: 0, right: 12, top: 8 }}>
            <CartesianGrid vertical={false} />
            <XAxis dataKey="label" tickLine={false} axisLine={false} minTickGap={16} />
            <YAxis width={44} tickLine={false} axisLine={false} tickFormatter={angka} />
            <ChartTooltip content={<ChartTooltipContent />} />
            <ChartLegend content={<ChartLegendContent />} />
            {['sekarang', 'pembanding'].map((k) => (satuHari
              ? <Bar key={k} dataKey={k} fill={`var(--color-${k})`} radius={4} />
              : <Line key={k} dataKey={k} type="monotone" stroke={`var(--color-${k})`} strokeWidth={2} dot={seri.length <= 31} />
            ))}
          </Grafik>
        </ChartContainer>

        <div className="max-h-72 overflow-y-auto overscroll-contain rounded-md border">
          <Table>
            <caption className="sr-only">{kartu.judul} per label H±n, {data.periode.nama} dan {data.pembanding.nama}</caption>
            <TableHeader className="sticky top-0 bg-card">
              <TableRow>
                <TableHead>Label</TableHead>
                <TableHead className="text-right">{data.periode.nama}</TableHead>
                <TableHead className="text-right">{data.pembanding.nama}</TableHead>
                <TableHead className="text-right">Perubahan</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              {data.baris.map((b) => (
                <TableRow key={b.label}>
                  <TableCell className="font-medium">{b.label} <span className="text-xs font-normal text-muted-foreground">{tanggalPendek(b.tanggal)}</span></TableCell>
                  <TableCell className="text-right tabular-nums">{angka(nilai(b, 'sekarang'))}</TableCell>
                  <TableCell className="text-right tabular-nums">{b.pembanding ? angka(nilai(b, 'pembanding')) : '–'}</TableCell>
                  <TableCell className={`text-right tabular-nums ${warnaPersen(b.persen?.[ukuran])}`}>{persenTeks(b.persen?.[ukuran])}</TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </div>
      </CardContent>
    </Card>
  )
}

function Kartu({ judul, satuan, nilai }) {
  return (
    <section className="px-4 py-3" aria-label={judul}>
      <h2 className="text-xs font-medium text-muted-foreground">{judul} <span className="font-normal">({satuan})</span></h2>
      <p className="text-2xl font-semibold tabular-nums">{angka(nilai.gabungan)}</p>
      <dl className="mt-1 flex gap-4 text-xs">
        <div className="flex gap-1"><dt className="text-muted-foreground">Berangkat</dt><dd className="font-medium tabular-nums">{angka(nilai.berangkat)}</dd></div>
        <div className="flex gap-1"><dt className="text-muted-foreground">Datang</dt><dd className="font-medium tabular-nums">{angka(nilai.datang)}</dd></div>
      </dl>
    </section>
  )
}

const keDate = (t) => { const [y, m, d] = t.split('-').map(Number); return new Date(y, m - 1, d) }
const keTanggal = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`
const SEMUA = '__semua'

const TEMPLATE_RENTANG = [
  { label: 'Hari ini', hari: 1 },
  { label: '3 hari terakhir', hari: 3 },
  { label: '7 hari terakhir', hari: 7 },
]

/** Pilih rentang tanggal lewat kalender atau template; perubahan baru berlaku setelah Terapkan. */
function PilihRentang({ dari, sampai, onPilih }) {
  const [buka, setBuka] = useState(false)
  const [rentang, setRentang] = useState({ from: keDate(dari), to: keDate(sampai) })
  const [bulan, setBulan] = useState(keDate(dari))
  const lengkap = !!(rentang?.from && rentang?.to)
  const pakaiTemplate = (hari) => {
    const to = new Date()
    to.setHours(0, 0, 0, 0)
    const from = new Date(to)
    from.setDate(from.getDate() - (hari - 1))
    setRentang({ from, to })
    setBulan(to)
  }
  const terapkan = () => {
    if (!lengkap) return
    setBuka(false)
    onPilih(keTanggal(rentang.from), keTanggal(rentang.to))
  }
  return (
    <Popover open={buka} onOpenChange={(o) => { setBuka(o); if (o) { setRentang({ from: keDate(dari), to: keDate(sampai) }); setBulan(keDate(dari)) } }}>
      <PopoverTrigger asChild>
        <Button type="button" variant="outline" size="sm" id="rentang" className="mb-1 flex w-full justify-start bg-transparent font-normal dark:bg-input/30"><CalendarDays className="text-muted-foreground" /><span className="truncate">{tanggalPanjang(dari)} – {tanggalPanjang(sampai)}</span></Button>
      </PopoverTrigger>
      <PopoverContent className="w-auto p-3" align="start">
        <div className="mb-2 flex flex-wrap gap-1.5">
          {TEMPLATE_RENTANG.map((t) => (
            <Button key={t.hari} type="button" variant="outline" size="xs" onClick={() => pakaiTemplate(t.hari)}>{t.label}</Button>
          ))}
        </div>
        <Calendar mode="range" locale={localeId} selected={rentang} month={bulan} onMonthChange={setBulan} onSelect={setRentang} />
        <div className="mt-2 flex flex-col gap-2 border-t pt-3">
          <p className="text-xs text-muted-foreground">
            {lengkap ? `${tanggalPanjang(keTanggal(rentang.from))} – ${tanggalPanjang(keTanggal(rentang.to))}` : rentang?.from ? 'Pilih tanggal akhir.' : 'Pilih tanggal awal dan tanggal akhir.'}
          </p>
          <div className="grid grid-cols-2 gap-2">
            <Button type="button" variant="outline" size="sm" onClick={() => setBuka(false)}>Batal</Button>
            <Button type="button" size="sm" className="bg-accent text-accent-foreground hover:bg-accent/90" disabled={!lengkap} onClick={terapkan}>Terapkan</Button>
          </div>
        </div>
      </PopoverContent>
    </Popover>
  )
}

/** Tren harian per moda: garis untuk beberapa hari, batang bila hanya satu hari (garis satu titik tidak terbaca). */
function TrenChart({ judul, data, moda, config, labelH }) {
  const satuHari = data.length === 1
  const Grafik = satuHari ? BarChart : LineChart
  return (
    <Card className="gap-2 py-4">
      <CardHeader className="px-4"><CardTitle className="text-lg">{judul}</CardTitle></CardHeader>
      <CardContent className="px-4">
        <ChartContainer config={config} className="aspect-auto h-56 w-full md:h-64">
          <Grafik data={data} margin={{ left: 0, right: 12, top: 8 }}>
            <CartesianGrid vertical={false} />
            <XAxis dataKey="tanggal" tickFormatter={(iso) => (labelH[iso] ? `${tanggalPendek(iso)} · ${labelH[iso]}` : tanggalPendek(iso))} tickLine={false} axisLine={false} minTickGap={24} />
            <YAxis width={44} tickLine={false} axisLine={false} tickFormatter={angka} />
            <ChartTooltip content={<ChartTooltipContent labelFormatter={(iso) => (labelH[iso] ? `${tanggalPanjang(iso)} (${labelH[iso]})` : tanggalPanjang(iso))} />} />
            <ChartLegend content={<ChartLegendContent />} />
            {moda.map((m) => (satuHari
              ? <Bar key={m.value} dataKey={m.value} fill={`var(--color-${m.value})`} radius={4} />
              : <Line key={m.value} dataKey={m.value} type="monotone" stroke={`var(--color-${m.value})`} strokeWidth={2} dot={data.length <= 31} />
            ))}
          </Grafik>
        </ChartContainer>
      </CardContent>
    </Card>
  )
}

function Kosong({ children }) {
  return <p className="py-6 text-center text-sm text-muted-foreground">{children}</p>
}

const PELAYANAN = [
  { kunci: 'pengunjung_posko', label: 'Pengunjung Posko' },
  { kunci: 'pelayanan_kesehatan', label: 'Pelayanan Kesehatan' },
  { kunci: 'pelayanan_informasi', label: 'Pelayanan Informasi' },
  { kunci: 'penggunaan_rest_area', label: 'Penggunaan Rest Area' },
]

function PoskoTab({ posko, tanggalTerakhir, tanpaTitikLokasi, opsiKabupatenKota, kabupatenKota, onKabupatenKota }) {
  const { ringkasan, personil_per_instansi: instansi, kabupaten_kota: grup } = posko
  const semuaPosko = grup.flatMap((g) => g.posko)

  return (
    <section aria-label="Posko" className="space-y-3">
      <div className="max-w-sm space-y-1">
        <Label htmlFor="kabupaten-kota" className="text-xs">Kabupaten/Kota</Label>
        <Select value={kabupatenKota ? String(kabupatenKota) : SEMUA} onValueChange={(v) => onKabupatenKota(v === SEMUA ? null : v)}>
          <SelectTrigger id="kabupaten-kota" size="sm" className="w-full"><SelectValue /></SelectTrigger>
          <SelectContent>
            <SelectItem value={SEMUA}>Semua kabupaten/kota</SelectItem>
            {opsiKabupatenKota.map((k) => <SelectItem key={k.id} value={String(k.id)}>{k.nama}</SelectItem>)}
          </SelectContent>
        </Select>
      </div>

      <Card className="gap-0 py-0">
        <CardContent className="grid grid-cols-1 divide-y px-0 sm:grid-cols-2 sm:divide-x sm:divide-y-0 lg:grid-cols-3">
          <section className="px-4 py-3" aria-label="Posko aktif">
            <h2 className="text-xs font-medium text-muted-foreground">Posko aktif <span className="font-normal">(posko)</span></h2>
            <p className="text-2xl font-semibold tabular-nums">{angka(ringkasan.posko_aktif)}</p>
            <p className="text-xs text-muted-foreground">Punya Masa Operasional di rentang ini</p>
          </section>
          <section className="px-4 py-3" aria-label="Personil terbanyak dalam sehari">
            <h2 className="text-xs font-medium text-muted-foreground">Personil terbanyak dalam sehari <span className="font-normal">(orang)</span></h2>
            <p className="text-2xl font-semibold tabular-nums">{angka(ringkasan.personil_terbanyak)}</p>
            <p className="text-xs text-muted-foreground">Semua Instansi dan Posko pada hari tersibuk</p>
          </section>
          <section className="px-4 py-3 sm:col-span-2 lg:col-span-1" aria-label="Pelayanan Masyarakat">
            <h2 className="text-xs font-medium text-muted-foreground">Pelayanan Masyarakat <span className="font-normal">(orang)</span></h2>
            <dl className="mt-1 grid grid-cols-2 gap-x-4 gap-y-1 text-sm">
              {PELAYANAN.map((p) => (
                <div key={p.kunci}>
                  <dt className="text-xs text-muted-foreground">{p.label}</dt>
                  <dd className="font-semibold tabular-nums">{angka(ringkasan.pelayanan[p.kunci])}</dd>
                </div>
              ))}
            </dl>
          </section>
        </CardContent>
      </Card>

      {semuaPosko.length === 0 ? (
        <Kosong>Tidak ada Posko untuk filter ini.</Kosong>
      ) : (
        <>
          <Suspense fallback={<div role="status" aria-label="Memuat peta" className="h-80 animate-pulse rounded-lg border bg-muted motion-reduce:animate-none sm:h-[420px]" />}>
            <PetaPosko posko={semuaPosko} tanggal={tanggalTerakhir} tanpaTitikLokasi={tanpaTitikLokasi} />
          </Suspense>

          <section aria-label="Personil per Instansi" className="rounded-lg border">
            <h2 className="px-3 pt-3 text-sm font-medium">Personil per Instansi</h2>
            <p className="px-3 text-xs text-muted-foreground">Jumlah terbanyak dalam sehari, bukan jumlah antarhari.</p>
            {instansi.length === 0 ? (
              <p className="p-3 text-sm text-muted-foreground">Belum ada Personil tercatat.</p>
            ) : (
              <ul className="mt-2 divide-y">
                {instansi.map((i) => (
                  <li key={i.id} className="flex items-center justify-between gap-3 px-3 py-2 text-sm">
                    <span className="min-w-0 break-words">{i.nama}</span>
                    <span className="shrink-0 font-semibold tabular-nums">{angka(i.jumlah)}</span>
                  </li>
                ))}
              </ul>
            )}
          </section>

          {grup.map((g) => (
            <section key={g.id} aria-label={g.nama} className="space-y-1">
              <h2 className="text-sm font-medium">{g.nama}</h2>
              <Accordion type="multiple" defaultValue={semuaPosko.length === 1 ? [String(semuaPosko[0].id)] : []} className="rounded-lg border px-3">
                {g.posko.map((p) => (
                  <AccordionItem key={p.id} value={String(p.id)}>
                    <AccordionTrigger>
                      <span className="flex min-w-0 flex-col gap-1">
                        <span className="break-words">{p.nama}</span>
                        <span className="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs font-normal text-muted-foreground">
                          {p.kondisi_terakhir ? `${p.kondisi_terakhir.label} · ${tanggalPanjang(p.kondisi_terakhir.tanggal)}` : 'Belum ada Kondisi Lalu Lintas pada tanggal terakhir'}
                          {p.belum_lapor.length > 0 && (
                            <Badge variant="outline" className="bg-danger-soft text-danger-soft-foreground" title={p.belum_lapor.map(tanggalPanjang).join(', ')}>Belum Lapor · {p.belum_lapor.length} hari</Badge>
                          )}
                        </span>
                      </span>
                    </AccordionTrigger>
                    <AccordionContent>
                      {p.keterangan_lokasi && <p className="mb-2 text-xs text-muted-foreground break-words">{p.keterangan_lokasi}</p>}
                      {p.hari.length === 0 ? (
                        <p className="text-sm text-muted-foreground">Belum ada laporan di rentang ini.</p>
                      ) : (
                        <ul className="divide-y">
                          {p.hari.map((h) => (
                            <li key={h.tanggal} aria-label={`${p.nama} ${h.tanggal}`} className="space-y-1 py-2 text-sm">
                              <p className="font-medium">{tanggalPanjang(h.tanggal)}</p>
                              <dl className="grid grid-cols-2 gap-x-4 gap-y-1 text-xs sm:grid-cols-3">
                                <div><dt className="text-muted-foreground">Kondisi Lalu Lintas</dt><dd className="font-medium">{h.kondisi_lalu_lintas}</dd></div>
                                <div><dt className="text-muted-foreground">Kondisi Cuaca</dt><dd className="font-medium">{h.kondisi_cuaca}</dd></div>
                                <div><dt className="text-muted-foreground">Personil</dt><dd className="font-medium tabular-nums">{angka(h.personil_total)}</dd></div>
                                {PELAYANAN.map((pl) => (
                                  <div key={pl.kunci}><dt className="text-muted-foreground">{pl.label}</dt><dd className="font-medium tabular-nums">{angka(h.pelayanan[pl.kunci])}</dd></div>
                                ))}
                              </dl>
                            </li>
                          ))}
                        </ul>
                      )}
                    </AccordionContent>
                  </AccordionItem>
                ))}
              </Accordion>
            </section>
          ))}
        </>
      )}
    </section>
  )
}

/** Nama Simpul, atau nama Posko dengan kabupaten/kota-nya. */
const labelSumber = (s) => (s.kabupaten_kota ? `${s.label} (${s.kabupaten_kota})` : s.label)

export default function Index({ diambilPada, filter, opsi, rekap, periodes, labelH, perbandingan, kejadian, dokumentasi, rincian, simpulTanpaTitikLokasi, poskoTanpaTitikLokasi, posko, cctv, cctvTerhubung, relayUrl }) {
  // Token design.md hanya untuk dashboard publik; dipasang di <html> supaya portal Select/Popover ikut.
  useLayoutEffect(() => {
    document.documentElement.classList.add('tema-publik')
    return () => document.documentElement.classList.remove('tema-publik')
  }, [])

  const { auth } = usePage().props
  const sudahMasuk = auth?.roles?.some((r) => PERAN_LOGIN_PELAPORAN.includes(r)) ?? false

  const ubah = (perubahan) => {
    const query = { ...filter, ...perubahan }
    // Rentang tanggal yang diubah manual melepas Periode; memilih Periode menggantikan tanggal.
    if ('dari' in perubahan || 'sampai' in perubahan) query.periode = null
    if (query.periode) { delete query.dari; delete query.sampai }
    Object.keys(query).forEach((k) => (query[k] === null || query[k] === '') && delete query[k])
    router.get('/dashboard-transportasi', query, { preserveScroll: true, preserveState: true, replace: true })
  }

  const simpulPilihan = opsi.simpul.filter((s) => !filter.moda || s.moda === filter.moda)
  const dariSemua = (v) => (v === SEMUA ? null : v)

  const config = Object.fromEntries(
    opsi.moda.map((m) => [m.value, { label: m.label, color: WARNA_MODA[m.value] }]),
  )

  return (
    <>
      <Head title="Dashboard Pelaporan Transportasi Kalteng" />
      <header className="bg-primary text-primary-foreground">
        <div className="mx-auto flex max-w-7xl flex-wrap items-center gap-x-4 gap-y-2 px-4 py-3 sm:flex-nowrap">
          <a href="/" aria-label="Kembali ke beranda" className="h-[52px] shrink-0 rounded-md bg-white p-1.5">
            <img src="/storage/logos/5Vl25sS7kI1JU5Em69qAUhBFPha9drGEcjS7L5Um.png" alt="Logo Dishub Kalteng" width={3285} height={1114} className="h-full w-auto" />
          </a>
          <div className="order-last min-w-0 basis-full sm:order-none sm:basis-auto">
            <h1 className="text-balance text-lg font-bold leading-7">Dashboard Pelaporan Transportasi Kalteng</h1>
            <p className="text-xs">Dinas Perhubungan Provinsi Kalimantan Tengah</p>
          </div>
          {/* /login-pelaporan mengalihkan akun yang sudah masuk ke beranda perannya. */}
          <Button asChild variant="secondary" className="ml-auto">
            <Link href="/login-pelaporan">
              <LogIn aria-hidden="true" />
              {sudahMasuk ? 'Buka Pelaporan' : 'Masuk'}
            </Link>
          </Button>
        </div>
      </header>

      <main className="mx-auto max-w-7xl space-y-3 px-4 py-4">
        {diambilPada && (
          <p className="text-xs text-muted-foreground">
            Data diambil pada <time dateTime={diambilPada.replace(' ', 'T')}>{tanggalPanjang(diambilPada.slice(0, 10))}, {diambilPada.slice(11)} WIB</time>
          </p>
        )}
        <Card className="py-0" aria-label="Filter">
          <CardContent className="p-3">
            <form onSubmit={(e) => e.preventDefault()} className="grid grid-cols-1 items-end gap-3 sm:grid-cols-2 lg:grid-cols-4">
              <div className="space-y-1">
                <Label htmlFor="rentang" className="text-xs">Rentang tanggal</Label>
                <PilihRentang key={`${filter.dari}-${filter.sampai}`} dari={filter.dari} sampai={filter.sampai} onPilih={(dari, sampai) => ubah({ dari, sampai })} />
              </div>
              {periodes.length > 0 && (
                <div className="space-y-1">
                  <Label htmlFor="periode" className="text-xs">Periode Pemantauan</Label>
                  <Select value={filter.periode ? String(filter.periode) : SEMUA} onValueChange={(v) => ubah({ periode: dariSemua(v) })}>
                    <SelectTrigger id="periode" size="sm" className="w-full"><SelectValue /></SelectTrigger>
                    <SelectContent>
                      <SelectItem value={SEMUA}>Rentang tanggal sendiri</SelectItem>
                      {periodes.map((p) => (
                        <SelectItem key={p.id} value={String(p.id)}>{p.nama} ({tanggalPendek(p.dari)}–{tanggalPendek(p.sampai)})</SelectItem>
                      ))}
                    </SelectContent>
                  </Select>
                </div>
              )}
              <div className="space-y-1">
                <Label htmlFor="moda" className="text-xs">Moda</Label>
                <Select value={filter.moda ?? SEMUA} onValueChange={(v) => ubah({ moda: dariSemua(v), simpul: null })}>
                  <SelectTrigger id="moda" size="sm" className="w-full"><SelectValue /></SelectTrigger>
                  <SelectContent>
                    <SelectItem value={SEMUA}>Semua moda</SelectItem>
                    {opsi.moda.map((m) => <SelectItem key={m.value} value={m.value}>{m.label}</SelectItem>)}
                  </SelectContent>
                </Select>
              </div>
              <div className="space-y-1">
                <Label htmlFor="simpul" className="text-xs">Simpul</Label>
                <Select value={filter.simpul ? String(filter.simpul) : SEMUA} onValueChange={(v) => ubah({ simpul: dariSemua(v) })}>
                  <SelectTrigger id="simpul" size="sm" className="w-full"><SelectValue /></SelectTrigger>
                  <SelectContent>
                    <SelectItem value={SEMUA}>Semua simpul</SelectItem>
                    {simpulPilihan.map((s) => <SelectItem key={s.id} value={String(s.id)}>{s.nama}</SelectItem>)}
                  </SelectContent>
                </Select>
              </div>
            </form>
          </CardContent>
        </Card>

        <Card className="gap-0 py-0">
          <CardContent className="grid grid-cols-1 divide-y px-0 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            {KARTU.map((k) => <Kartu key={k.kunci} judul={k.judul} satuan={k.satuan} nilai={rekap.total[k.kunci]} />)}
          </CardContent>
        </Card>

        <Tabs defaultValue="tren">
          <div className="max-w-full overflow-x-auto">
            <TabsList>
              <TabsTrigger value="tren">Tren</TabsTrigger>
              <TabsTrigger value="rute">Rute</TabsTrigger>
              <TabsTrigger value="status">Status Simpul</TabsTrigger>
              <TabsTrigger value="posko">Posko</TabsTrigger>
              <TabsTrigger value="cctv">CCTV</TabsTrigger>
              <TabsTrigger value="kejadian">Kejadian <Badge variant="secondary" className="px-1.5">{kejadian.length}</Badge></TabsTrigger>
              <TabsTrigger value="dokumentasi">Dokumentasi <Badge variant="secondary" className="px-1.5">{dokumentasi.length}</Badge></TabsTrigger>
              {rincian && <TabsTrigger value="rincian">Rincian internal</TabsTrigger>}
            </TabsList>
          </div>

          <TabsContent value="tren" className="space-y-3">
            <TrenChart judul="Tren penumpang harian per moda" data={rekap.tren} moda={opsi.moda} config={config} labelH={labelH} />
            <TrenChart judul="Tren armada harian per moda" data={rekap.tren_armada} moda={opsi.moda} config={config} labelH={labelH} />
            <TrenChart judul="Tren kargo (kg) harian per moda" data={rekap.tren_kargo} moda={opsi.moda} config={config} labelH={labelH} />
            {perbandingan && <Perbandingan data={perbandingan} />}
          </TabsContent>

          <TabsContent value="rute">
            <Rute rute={rekap.rute} onKelompok={(kelompok) => ubah({ kelompok })} />
          </TabsContent>

          <TabsContent value="status" className="space-y-3">
            {rekap.simpul.length === 0 ? (
              <Kosong>Tidak ada Simpul untuk filter ini.</Kosong>
            ) : (
              <>
              <Suspense fallback={<div role="status" aria-label="Memuat peta" className="h-80 animate-pulse rounded-lg border bg-muted motion-reduce:animate-none sm:h-[420px]" />}>
                <PetaSebaranSimpul simpul={rekap.simpul} tanpaTitikLokasi={simpulTanpaTitikLokasi} />
              </Suspense>
              <div className="rounded-lg border">
                <Table>
                  <TableHeader>
                    <TableRow>
                      <TableHead>Simpul</TableHead>
                      {STATUS.map((s) => <TableHead key={s.kunci} className="text-right">{s.label}</TableHead>)}
                      <TableHead className="text-right">Armada</TableHead>
                      <TableHead>Belum Lapor</TableHead>
                    </TableRow>
                  </TableHeader>
                  <TableBody>
                    {rekap.simpul.map((s) => (
                      <TableRow key={s.id}>
                        <TableCell className="font-medium">
                          {s.nama}
                          <span className="block text-xs font-normal text-muted-foreground">{s.moda_label}{!s.aktif && ' · Nonaktif'}</span>
                        </TableCell>
                        {STATUS.map((st) => <TableCell key={st.kunci} className="text-right tabular-nums">{angka(s.status[st.kunci])}</TableCell>)}
                        <TableCell className="text-right font-medium tabular-nums">{angka(s.armada)}</TableCell>
                        <TableCell>
                          {s.belum_lapor.length > 0 ? (
                            <Badge variant="outline" className="bg-danger-soft text-danger-soft-foreground" title={s.belum_lapor.map(tanggalPanjang).join(', ')}>Belum Lapor · {s.belum_lapor.length} hari</Badge>
                          ) : (
                            <span className="text-muted-foreground">–</span>
                          )}
                        </TableCell>
                      </TableRow>
                    ))}
                  </TableBody>
                </Table>
              </div>
              </>
            )}
          </TabsContent>

          <TabsContent value="posko">
            <PoskoTab posko={posko} tanggalTerakhir={filter.sampai} tanpaTitikLokasi={poskoTanpaTitikLokasi} opsiKabupatenKota={opsi.kabupaten_kota} kabupatenKota={filter.kabupaten_kota} onKabupatenKota={(v) => ubah({ kabupaten_kota: v })} />
          </TabsContent>

          <TabsContent value="cctv" aria-label="CCTV">
            <TabCctv cctv={cctv} relayUrl={relayUrl} terhubung={cctvTerhubung} />
          </TabsContent>

          <TabsContent value="kejadian" aria-label="Kejadian Menonjol">
            {kejadian.length === 0 ? (
              <Kosong>Tidak ada Kejadian Menonjol untuk filter ini.</Kosong>
            ) : (
              <ul className="divide-y rounded-lg border">
                {kejadian.map((k) => (
                  <li key={k.id} className="space-y-1 p-3 text-sm">
                    <p className="flex flex-wrap items-center gap-x-1 text-xs text-muted-foreground">
                      {labelSumber(k)} · {tanggalPanjang(k.tanggal)}{k.waktu && ` · ${k.waktu} WIB`}
                      {labelH[k.tanggal] && ` · ${labelH[k.tanggal]}`}
                      {k.disembunyikan && <Badge variant="secondary" className="ml-1">Disembunyikan dari publik</Badge>}
                    </p>
                    <p className="font-medium">{k.judul}</p>
                    <p className="whitespace-pre-line text-muted-foreground">{k.uraian}</p>
                  </li>
                ))}
              </ul>
            )}
          </TabsContent>

          <TabsContent value="dokumentasi" aria-label="Dokumentasi">
            {dokumentasi.length === 0 ? (
              <Kosong>Tidak ada Dokumentasi untuk filter ini.</Kosong>
            ) : (
              <ul className="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-6">
                {dokumentasi.map((d) => (
                  <li key={d.id}>
                    <a href={d.url} target="_blank" rel="noreferrer" className="block overflow-hidden rounded-md border">
                      <img src={d.url} alt={`Dokumentasi ${labelSumber(d)}, ${tanggalPanjang(d.tanggal)}`} loading="lazy" className="aspect-[4/3] w-full object-cover" />
                    </a>
                    <p className="mt-1 text-xs text-muted-foreground">
                      {labelSumber(d)} · {tanggalPanjang(d.tanggal)}{labelH[d.tanggal] && ` · ${labelH[d.tanggal]}`}
                    </p>
                  </li>
                ))}
              </ul>
            )}
          </TabsContent>

          {rincian && (
            <TabsContent value="rincian">
              <RincianInternal rincian={rincian} labelH={labelH} />
            </TabsContent>
          )}
        </Tabs>
      </main>

      <footer className="mt-6 border-t border-border px-4 py-5 text-balance text-center text-sm text-muted-foreground">
        <p>&copy; {new Date().getFullYear()} Dinas Perhubungan Provinsi Kalimantan Tengah</p>
      </footer>
    </>
  )
}
