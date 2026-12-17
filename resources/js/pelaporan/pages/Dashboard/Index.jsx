import { useState } from 'react'
import { Head, router } from '@inertiajs/react'
import { CartesianGrid, Line, LineChart, XAxis, YAxis } from 'recharts'
import {
  ChartContainer,
  ChartLegend,
  ChartLegendContent,
  ChartTooltip,
  ChartTooltipContent,
} from '@/components/ui/chart'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'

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
  udara: 'var(--chart-udara)',
  laut_sungai: 'var(--chart-laut)',
  darat: 'var(--chart-darat)',
}

const LABEL_STATUS = { normal: 'Normal', divert: 'Divert', delay: 'Delay', cancel: 'Cancel' }
const WARNA_STATUS = {
  normal: 'bg-emerald-100 text-emerald-900',
  divert: 'bg-sky-100 text-sky-900',
  delay: 'bg-amber-100 text-amber-900',
  cancel: 'bg-red-100 text-red-900',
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
      <span className={`shrink-0 rounded-full px-2 py-0.5 text-xs font-medium ${WARNA_STATUS[p.status]}`}>{LABEL_STATUS[p.status]}</span>
    </li>
  )
}

function RincianInternal({ rincian, labelH }) {
  return (
    <section className="rounded-lg border bg-card p-4" aria-label="Rincian internal">
      <h2 className="font-semibold">Rincian internal</h2>
      <p className="text-xs text-muted-foreground">Hanya terlihat oleh akun Pelaporan yang masuk.</p>
      {rincian.length === 0 ? (
        <p className="mt-3 text-sm text-muted-foreground">Tidak ada Laporan Harian untuk filter ini.</p>
      ) : (
        <div className="mt-3 space-y-2">
          {rincian.map((s) => (
            <details key={s.id} className="rounded-md border" open={rincian.length === 1}>
              <summary className="cursor-pointer px-3 py-2 text-sm font-medium">
                {s.nama} <span className="text-xs font-normal text-muted-foreground">· {s.moda_label} · {s.laporan.length} laporan</span>
              </summary>
              <div className="space-y-4 border-t px-3 py-3">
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
              </div>
            </details>
          ))}
        </div>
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
    <section className="rounded-lg border bg-card p-4" aria-label="Rute">
      <div className="flex flex-wrap items-end justify-between gap-3">
        <div>
          <h2 className="font-semibold">Rute</h2>
          <p className="text-xs text-muted-foreground">Tempat Lawan teratas menurut filter di atas.</p>
        </div>
        <div className="grid w-full grid-cols-2 gap-3 sm:w-auto">
          <div>
            <label id="rute-kelompok-label" className="mb-1 block text-xs font-medium">Kelompokkan per</label>
            <Select value={rute.kelompok} onValueChange={onKelompok}>
              <SelectTrigger aria-labelledby="rute-kelompok-label" className="w-full sm:w-44"><SelectValue /></SelectTrigger>
              <SelectContent>
                {KELOMPOK_RUTE.map((k) => <SelectItem key={k.value} value={k.value}>{k.label}</SelectItem>)}
              </SelectContent>
            </Select>
          </div>
          <div>
            <label id="rute-urut-label" className="mb-1 block text-xs font-medium">Urutkan menurut</label>
            <Select value={urut} onValueChange={setUrut}>
              <SelectTrigger aria-labelledby="rute-urut-label" className="w-full sm:w-36"><SelectValue /></SelectTrigger>
              <SelectContent>
                {URUTAN_RUTE.map((k) => <SelectItem key={k.value} value={k.value}>{k.label}</SelectItem>)}
              </SelectContent>
            </Select>
          </div>
        </div>
      </div>
      <div className="mt-4 grid gap-6 md:grid-cols-2">
        <DaftarRute judul="Berangkat" baris={rute.berangkat} urut={urut} />
        <DaftarRute judul="Datang" baris={rute.datang} urut={urut} />
      </div>
    </section>
  )
}

const persenTeks = (n) => (n == null ? '–' : `${n > 0 ? '+' : ''}${n.toLocaleString('id-ID', { maximumFractionDigits: 1 })}%`)
const warnaPersen = (n) => (n == null || n === 0 ? 'text-muted-foreground' : n > 0 ? 'text-emerald-700' : 'text-red-700')

function Perbandingan({ data }) {
  const [ukuran, setUkuran] = useState('penumpang')
  const kartu = KARTU.find((k) => k.kunci === ukuran)
  const nilai = (b, sisi) => b[sisi]?.[ukuran] ?? null
  const config = {
    sekarang: { label: data.periode.nama, color: 'var(--chart-udara)' },
    pembanding: { label: data.pembanding.nama, color: 'var(--chart-darat)' },
  }
  const seri = data.baris.map((b) => ({ label: b.label, sekarang: nilai(b, 'sekarang'), pembanding: nilai(b, 'pembanding') }))

  return (
    <section className="rounded-lg border bg-card p-4" aria-label="Perbandingan antartahun">
      <h2 className="font-semibold">Perbandingan dengan {data.pembanding.nama}</h2>
      <p className="text-xs text-muted-foreground">
        {data.periode.nama} dibandingkan hari demi hari menurut label H±n. Total hanya menghitung label yang ada di kedua periode.
      </p>

      <div className="mt-4 grid gap-3 md:grid-cols-3">
        {KARTU.map((k) => {
          const t = data.total[k.kunci]
          return (
            <section key={k.kunci} className="rounded-md border p-3" aria-label={`Total ${k.judul}`}>
              <h3 className="text-sm font-medium text-muted-foreground">{k.judul} <span className="font-normal">({k.satuan}, Gabungan)</span></h3>
              <p className="mt-1 flex flex-wrap items-baseline gap-x-2">
                <span className="text-2xl font-semibold tabular-nums">{angka(t.sekarang)}</span>
                <span className={`text-sm font-medium tabular-nums ${warnaPersen(t.persen)}`}>{persenTeks(t.persen)}</span>
              </p>
              <p className="text-xs text-muted-foreground">{data.pembanding.nama}: <span className="tabular-nums">{angka(t.pembanding)}</span></p>
            </section>
          )
        })}
      </div>

      <div className="mt-4 w-full sm:w-48">
        <label id="banding-ukuran-label" className="mb-1 block text-xs font-medium">Tampilkan</label>
        <Select value={ukuran} onValueChange={setUkuran}>
          <SelectTrigger aria-labelledby="banding-ukuran-label" className="w-full"><SelectValue /></SelectTrigger>
          <SelectContent>
            {KARTU.map((k) => <SelectItem key={k.kunci} value={k.kunci}>{k.judul}</SelectItem>)}
          </SelectContent>
        </Select>
      </div>

      <ChartContainer config={config} className="mt-3 aspect-auto h-64 w-full md:h-80">
        <LineChart data={seri} margin={{ left: 0, right: 12, top: 8 }}>
          <CartesianGrid vertical={false} />
          <XAxis dataKey="label" tickLine={false} axisLine={false} minTickGap={16} />
          <YAxis width={44} tickLine={false} axisLine={false} tickFormatter={angka} />
          <ChartTooltip content={<ChartTooltipContent />} />
          <ChartLegend content={<ChartLegendContent />} />
          <Line dataKey="sekarang" type="monotone" stroke="var(--color-sekarang)" strokeWidth={2} dot={seri.length <= 31} />
          <Line dataKey="pembanding" type="monotone" stroke="var(--color-pembanding)" strokeWidth={2} dot={seri.length <= 31} />
        </LineChart>
      </ChartContainer>

      <div className="mt-3 overflow-x-auto">
        <table className="w-full min-w-[28rem] text-sm">
          <caption className="sr-only">{kartu.judul} per label H±n, {data.periode.nama} dan {data.pembanding.nama}</caption>
          <thead>
            <tr className="border-b text-left text-xs text-muted-foreground">
              <th scope="col" className="py-2 pr-3 font-medium">Label</th>
              <th scope="col" className="px-2 py-2 text-right font-medium">{data.periode.nama}</th>
              <th scope="col" className="px-2 py-2 text-right font-medium">{data.pembanding.nama}</th>
              <th scope="col" className="py-2 pl-2 text-right font-medium">Perubahan</th>
            </tr>
          </thead>
          <tbody>
            {data.baris.map((b) => (
              <tr key={b.label} className="border-b last:border-0">
                <th scope="row" className="py-2 pr-3 text-left font-medium">
                  {b.label}
                  <span className="block text-xs font-normal text-muted-foreground">{tanggalPendek(b.tanggal)}</span>
                </th>
                <td className="px-2 py-2 text-right tabular-nums">{angka(nilai(b, 'sekarang'))}</td>
                <td className="px-2 py-2 text-right tabular-nums">{b.pembanding ? angka(nilai(b, 'pembanding')) : '–'}</td>
                <td className={`py-2 pl-2 text-right tabular-nums ${warnaPersen(b.persen?.[ukuran])}`}>{persenTeks(b.persen?.[ukuran])}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </section>
  )
}

function Kartu({ judul, satuan, nilai }) {
  return (
    <section className="rounded-lg border bg-card p-4" aria-label={judul}>
      <h2 className="text-sm font-medium text-muted-foreground">
        {judul} <span className="font-normal">({satuan})</span>
      </h2>
      <p className="mt-1 text-3xl font-semibold tabular-nums">{angka(nilai.gabungan)}</p>
      <p className="text-xs text-muted-foreground">Gabungan</p>
      <dl className="mt-3 grid grid-cols-2 gap-2 border-t pt-3 text-sm">
        <div>
          <dt className="text-xs text-muted-foreground">Berangkat</dt>
          <dd className="font-medium tabular-nums">{angka(nilai.berangkat)}</dd>
        </div>
        <div>
          <dt className="text-xs text-muted-foreground">Datang</dt>
          <dd className="font-medium tabular-nums">{angka(nilai.datang)}</dd>
        </div>
      </dl>
    </section>
  )
}

export default function Index({ filter, opsi, rekap, periodes, labelH, perbandingan, kejadian, dokumentasi, rincian }) {
  const ubah = (perubahan) => {
    const query = { ...filter, ...perubahan }
    // Rentang tanggal yang diubah manual melepas Periode; memilih Periode menggantikan tanggal.
    if ('dari' in perubahan || 'sampai' in perubahan) query.periode = null
    if (query.periode) { delete query.dari; delete query.sampai }
    Object.keys(query).forEach((k) => (query[k] === null || query[k] === '') && delete query[k])
    router.get('/dashboard-transportasi', query, { preserveScroll: true, preserveState: true, replace: true })
  }

  const simpulPilihan = opsi.simpul.filter((s) => !filter.moda || s.moda === filter.moda)

  const config = Object.fromEntries(
    opsi.moda.map((m) => [m.value, { label: m.label, color: WARNA_MODA[m.value] }]),
  )

  const kolomField = 'min-h-9 rounded-md border border-input bg-transparent px-3 py-1.5 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30'

  return (
    <>
      <Head title="Dashboard Pelaporan Transportasi Kalteng" />
      <header className="border-b bg-card">
        <div className="mx-auto flex max-w-7xl items-center gap-3 px-4 py-4">
          <a href="/" aria-label="Kembali ke beranda">
            <img src="/assets/images/logo-dishub.png" alt="Logo Dishub Kalteng" className="h-12 w-auto" />
          </a>
          <h1 className="text-lg font-semibold md:text-xl">Dashboard Pelaporan Transportasi Kalteng</h1>
        </div>
      </header>

      <main className="mx-auto max-w-7xl space-y-6 px-4 py-6">
        <form
          onSubmit={(e) => e.preventDefault()}
          className="grid grid-cols-2 gap-3 rounded-lg border bg-card p-4 md:grid-cols-4"
          aria-label="Filter"
        >
          <div>
            <label htmlFor="dari" className="mb-1 block text-xs font-medium">Dari</label>
            <input id="dari" type="date" className={`${kolomField} w-full`} value={filter.dari} max={filter.sampai}
              onChange={(e) => e.target.value && ubah({ dari: e.target.value })} />
          </div>
          <div>
            <label htmlFor="sampai" className="mb-1 block text-xs font-medium">Sampai</label>
            <input id="sampai" type="date" className={`${kolomField} w-full`} value={filter.sampai} min={filter.dari}
              onChange={(e) => e.target.value && ubah({ sampai: e.target.value })} />
          </div>
          <div>
            <label htmlFor="moda" className="mb-1 block text-xs font-medium">Moda</label>
            <select id="moda" className={`${kolomField} w-full`} value={filter.moda ?? ''}
              onChange={(e) => ubah({ moda: e.target.value || null, simpul: null })}>
              <option value="">Semua moda</option>
              {opsi.moda.map((m) => <option key={m.value} value={m.value}>{m.label}</option>)}
            </select>
          </div>
          <div>
            <label htmlFor="simpul" className="mb-1 block text-xs font-medium">Simpul</label>
            <select id="simpul" className={`${kolomField} w-full`} value={filter.simpul ?? ''}
              onChange={(e) => ubah({ simpul: e.target.value || null })}>
              <option value="">Semua simpul</option>
              {simpulPilihan.map((s) => <option key={s.id} value={s.id}>{s.nama}</option>)}
            </select>
          </div>
          {periodes.length > 0 && (
            <div className="col-span-2 md:col-span-4">
              <label htmlFor="periode" className="mb-1 block text-xs font-medium">Periode Pemantauan</label>
              <select id="periode" className={`${kolomField} w-full`} value={filter.periode ?? ''}
                onChange={(e) => ubah({ periode: e.target.value || null })}>
                <option value="">Rentang tanggal sendiri</option>
                {periodes.map((p) => (
                  <option key={p.id} value={p.id}>
                    {p.nama} ({tanggalPendek(p.dari)}–{tanggalPendek(p.sampai)})
                  </option>
                ))}
              </select>
            </div>
          )}
          <p className="col-span-2 text-xs text-muted-foreground md:col-span-4">
            Periode {tanggalPanjang(filter.dari)} – {tanggalPanjang(filter.sampai)} (WIB)
          </p>
        </form>

        <div className="grid gap-4 md:grid-cols-3">
          {KARTU.map((k) => <Kartu key={k.kunci} judul={k.judul} satuan={k.satuan} nilai={rekap.total[k.kunci]} />)}
        </div>

        <section className="rounded-lg border bg-card p-4">
          <h2 className="font-semibold">Tren penumpang harian per moda</h2>
          <ChartContainer config={config} className="mt-3 aspect-auto h-64 w-full md:h-80">
            <LineChart data={rekap.tren} margin={{ left: 0, right: 12, top: 8 }}>
              <CartesianGrid vertical={false} />
              <XAxis dataKey="tanggal" tickFormatter={(iso) => (labelH[iso] ? `${tanggalPendek(iso)} · ${labelH[iso]}` : tanggalPendek(iso))} tickLine={false} axisLine={false} minTickGap={24} />
              <YAxis width={44} tickLine={false} axisLine={false} tickFormatter={angka} />
              <ChartTooltip content={<ChartTooltipContent labelFormatter={(iso) => (labelH[iso] ? `${tanggalPanjang(iso)} (${labelH[iso]})` : tanggalPanjang(iso))} />} />
              <ChartLegend content={<ChartLegendContent />} />
              {opsi.moda.map((m) => (
                <Line key={m.value} dataKey={m.value} type="monotone" stroke={`var(--color-${m.value})`} strokeWidth={2} dot={rekap.tren.length <= 31} />
              ))}
            </LineChart>
          </ChartContainer>
        </section>

        {perbandingan && <Perbandingan data={perbandingan} />}

        <Rute rute={rekap.rute} onKelompok={(kelompok) => ubah({ kelompok })} />

        <section className="rounded-lg border bg-card p-4">
          <h2 className="font-semibold">Status Operasional per Simpul</h2>
          {rekap.simpul.length === 0 ? (
            <p className="mt-3 text-sm text-muted-foreground">Tidak ada Simpul untuk filter ini.</p>
          ) : (
            <div className="mt-3 overflow-x-auto">
              <table className="w-full min-w-[34rem] text-sm">
                <thead>
                  <tr className="border-b text-left text-xs text-muted-foreground">
                    <th scope="col" className="py-2 pr-3 font-medium">Simpul</th>
                    {STATUS.map((s) => <th key={s.kunci} scope="col" className="px-2 py-2 text-right font-medium">{s.label}</th>)}
                    <th scope="col" className="px-2 py-2 text-right font-medium">Armada</th>
                    <th scope="col" className="py-2 pl-3 font-medium">Belum Lapor</th>
                  </tr>
                </thead>
                <tbody>
                  {rekap.simpul.map((s) => (
                    <tr key={s.id} className="border-b last:border-0">
                      <th scope="row" className="py-2 pr-3 text-left font-medium">
                        {s.nama}
                        <span className="block text-xs font-normal text-muted-foreground">
                          {s.moda_label}{!s.aktif && ' · Nonaktif'}
                        </span>
                      </th>
                      {STATUS.map((st) => <td key={st.kunci} className="px-2 py-2 text-right tabular-nums">{angka(s.status[st.kunci])}</td>)}
                      <td className="px-2 py-2 text-right font-medium tabular-nums">{angka(s.armada)}</td>
                      <td className="py-2 pl-3">
                        {s.belum_lapor.length > 0 ? (
                          <span
                            className="inline-block rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-900"
                            title={s.belum_lapor.map(tanggalPanjang).join(', ')}
                          >
                            Belum Lapor · {s.belum_lapor.length} hari
                          </span>
                        ) : (
                          <span className="text-muted-foreground">–</span>
                        )}
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}
        </section>

        {rincian && <RincianInternal rincian={rincian} labelH={labelH} />}

        <section className="rounded-lg border bg-card p-4" aria-label="Kejadian Menonjol">
          <h2 className="font-semibold">Kejadian Menonjol</h2>
          {kejadian.length === 0 ? (
            <p className="mt-3 text-sm text-muted-foreground">Tidak ada Kejadian Menonjol untuk filter ini.</p>
          ) : (
            <ul className="mt-3 divide-y">
              {kejadian.map((k) => (
                <li key={k.id} className="space-y-1 py-3 text-sm first:pt-0 last:pb-0">
                  <p className="text-xs text-muted-foreground">
                    {k.simpul} · {tanggalPanjang(k.tanggal)}{k.waktu && ` · ${k.waktu} WIB`}
                    {labelH[k.tanggal] && ` · ${labelH[k.tanggal]}`}
                    {k.disembunyikan && (
                      <span className="ml-2 rounded-full bg-muted px-2 py-0.5 font-medium text-foreground">Disembunyikan dari publik</span>
                    )}
                  </p>
                  <p className="font-medium">{k.judul}</p>
                  <p className="whitespace-pre-line text-muted-foreground">{k.uraian}</p>
                </li>
              ))}
            </ul>
          )}
        </section>
        <section className="rounded-lg border bg-card p-4" aria-label="Dokumentasi">
          <h2 className="font-semibold">Dokumentasi</h2>
          {dokumentasi.length === 0 ? (
            <p className="mt-3 text-sm text-muted-foreground">Tidak ada Dokumentasi untuk filter ini.</p>
          ) : (
            <ul className="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
              {dokumentasi.map((d) => (
                <li key={d.id}>
                  <a href={d.url} target="_blank" rel="noreferrer" className="block overflow-hidden rounded-md border">
                    <img src={d.url} alt={`Dokumentasi ${d.simpul}, ${tanggalPanjang(d.tanggal)}`} loading="lazy" className="aspect-[4/3] w-full object-cover" />
                  </a>
                  <p className="mt-1 text-xs text-muted-foreground">
                    {d.simpul} · {tanggalPanjang(d.tanggal)}{labelH[d.tanggal] && ` · ${labelH[d.tanggal]}`}
                  </p>
                </li>
              ))}
            </ul>
          )}
        </section>
      </main>
    </>
  )
}
