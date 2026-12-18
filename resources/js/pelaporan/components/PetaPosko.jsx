import { useEffect, useRef, useState } from 'react'
import { X } from 'lucide-react'
import { Badge } from '@/components/ui/badge'
import { Map, MapControls, MapMarker, MapPopup, MarkerContent } from '@/components/ui/map'
import { AWAL, BAHASA_PETA, BatasGalat, PasKeMarker, SebarMarkerBertumpuk, TutupSaatKlikPeta, offsetPopup } from '@/components/PetaDasar'
import { cn } from '@/lib/utils'

// Urutan dan warna sama dengan enum KondisiLaluLintas; angka di marker menjaga arti tetap terbaca tanpa warna.
const TINGKAT = [
  ['lengang', 'Lengang', '#16a34a'],
  ['lancar', 'Lancar', '#65a30d'],
  ['ramai_lancar', 'Ramai Lancar', '#ca8a04'],
  ['ramai_padat', 'Ramai Padat/Tersendat', '#ea580c'],
  ['padat_merayap', 'Padat Merayap', '#dc2626'],
  ['macet', 'Macet', '#b91c1c'],
  ['macet_total', 'Macet Total', '#7f1d1d'],
]
const NOMOR = Object.fromEntries(TINGKAT.map(([v], i) => [v, i + 1]))

const tanggalPanjang = (iso) =>
  new Date(`${iso}T00:00:00`).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })

function keadaan(p) {
  if (p.status_terakhir === 'di_luar_masa') return 'Di luar Masa Operasional'
  if (p.status_terakhir === 'belum_lapor') return 'Belum Lapor'
  return p.kondisi_terakhir?.label ?? ''
}

function Penanda({ p, geser, terpilih, onPilih }) {
  const luar = p.status_terakhir === 'di_luar_masa'
  const belumLapor = p.status_terakhir === 'belum_lapor'
  const kondisi = p.kondisi_terakhir
  const label = [p.nama, p.kabupaten_kota, keadaan(p)].filter(Boolean).join(', ')

  return (
    <MapMarker longitude={p.longitude} latitude={p.latitude} offset={geser}>
      <MarkerContent>
        <button
          type="button"
          data-marker-peta={p.id}
          aria-label={label}
          aria-expanded={terpilih}
          onClick={() => onPilih(terpilih ? null : p.id)}
          className="group flex size-11 cursor-pointer items-center justify-center rounded-full focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-ring"
        >
          <span
            aria-hidden="true"
            style={kondisi && !luar ? { backgroundColor: kondisi.warna } : undefined}
            className={cn(
              'flex size-8 items-center justify-center rounded-full border-2 border-background text-xs font-semibold text-white shadow-sm transition-transform group-hover:scale-110 motion-reduce:transition-none',
              (luar || !kondisi) && 'bg-muted-foreground',
              belumLapor && 'ring-2 ring-destructive ring-offset-1 ring-offset-background',
              terpilih && 'scale-110',
            )}
          >
            {kondisi && !luar ? NOMOR[kondisi.value] : ''}
          </span>
        </button>
      </MarkerContent>
    </MapMarker>
  )
}

function IsiPopup({ p, tanggal, onTutup }) {
  const k = p.kondisi_terakhir
  return (
    <div className="grid gap-1.5 pr-6 text-sm">
      <button
        type="button"
        onClick={onTutup}
        aria-label={`Tutup info ${p.nama}`}
        className="absolute top-1 right-1 inline-flex size-7 cursor-pointer items-center justify-center rounded-sm text-muted-foreground hover:bg-muted hover:text-foreground focus-visible:outline-2 focus-visible:outline-ring"
      >
        <X aria-hidden="true" className="size-4" />
      </button>
      <p className="font-medium leading-snug">{p.nama}</p>
      <p className="text-xs text-muted-foreground">{p.kabupaten_kota} · {tanggalPanjang(tanggal)}</p>
      {p.status_terakhir === 'di_luar_masa' && <Badge variant="outline" className="w-fit">Di luar Masa Operasional</Badge>}
      {p.status_terakhir === 'belum_lapor' && (
        <Badge variant="outline" className="w-fit bg-danger-soft text-danger-soft-foreground">Belum Lapor</Badge>
      )}
      {k && (
        <dl className="grid grid-cols-[auto_1fr] gap-x-3 gap-y-0.5">
          <dt className="text-muted-foreground">Lalu lintas</dt><dd className="font-medium">{k.label}</dd>
          <dt className="text-muted-foreground">Cuaca</dt><dd className="font-medium">{k.cuaca}</dd>
        </dl>
      )}
    </div>
  )
}

function Legenda({ className }) {
  return (
    <ul aria-label="Keterangan peta" className={cn('flex flex-wrap gap-x-4 gap-y-1.5 text-xs', className)}>
      {TINGKAT.map(([v, label, warna], i) => (
        <li key={v} className="flex items-center gap-1.5">
          <span aria-hidden="true" style={{ backgroundColor: warna }} className="flex size-5 items-center justify-center rounded-full text-[10px] font-semibold text-white">{i + 1}</span>
          {label}
        </li>
      ))}
      <li className="flex items-center gap-1.5">
        <span aria-hidden="true" className="flex size-5 items-center justify-center"><span className="size-4 rounded-full border-2 border-background bg-muted-foreground ring-2 ring-destructive" /></span>
        Belum Lapor
      </li>
      <li className="flex items-center gap-1.5">
        <span aria-hidden="true" className="flex size-5 items-center justify-center"><span className="size-4 rounded-full bg-muted-foreground" /></span>
        Di luar Masa Operasional
      </li>
    </ul>
  )
}

export default function PetaPosko({ posko, tanggal, tanpaTitikLokasi }) {
  const [pilihId, setPilihId] = useState(null)
  const [geser, setGeser] = useState({})
  // Belum Lapor digambar terakhir agar tidak tertutup marker lain di titik yang berdekatan.
  const titik = posko
    .filter((p) => p.latitude != null && p.longitude != null)
    .sort((a, b) => Number(a.status_terakhir === 'belum_lapor') - Number(b.status_terakhir === 'belum_lapor'))
  const terpilih = titik.find((p) => p.id === pilihId)
  const tutup = useRef(() => setPilihId(null)).current
  const layarSentuh = window.matchMedia('(pointer: coarse)').matches
  const tema = document.documentElement.classList.contains('dark') ? 'dark' : 'light'

  useEffect(() => {
    if (!terpilih) return
    const tekan = (e) => {
      if (e.key !== 'Escape') return
      document.querySelector(`[data-marker-peta="${terpilih.id}"]`)?.focus()
      setPilihId(null)
    }
    document.addEventListener('keydown', tekan)
    return () => document.removeEventListener('keydown', tekan)
  }, [terpilih])

  return (
    <section aria-label="Peta Posko" className="overflow-hidden rounded-lg border">
      <p className="border-b px-3 py-2 text-xs text-muted-foreground">Kondisi Lalu Lintas pada {tanggalPanjang(tanggal)}, tanggal terakhir rentang.</p>
      {titik.length === 0 ? (
        <p className="px-4 py-10 text-center text-sm text-muted-foreground">Belum ada Posko dengan Titik Lokasi untuk filter ini.</p>
      ) : (
        <div className="relative h-80 sm:h-[420px]">
          <BatasGalat>
            <Map theme={tema} center={AWAL.center} zoom={AWAL.zoom} cooperativeGestures={layarSentuh} locale={BAHASA_PETA}>
              <PasKeMarker titik={titik} />
              <TutupSaatKlikPeta onTutup={tutup} />
              <SebarMarkerBertumpuk titik={titik} onGeser={setGeser} />
              {titik.map((p) => <Penanda key={p.id} p={p} geser={geser[p.id]} terpilih={p.id === pilihId} onPilih={setPilihId} />)}
              {terpilih && (
                <MapPopup key={terpilih.id} longitude={terpilih.longitude} latitude={terpilih.latitude} offset={offsetPopup(geser[terpilih.id])} closeOnClick={false} onClose={tutup}>
                  <IsiPopup p={terpilih} tanggal={tanggal} onTutup={tutup} />
                </MapPopup>
              )}
              <MapControls position="bottom-right" />
            </Map>
          </BatasGalat>
        </div>
      )}
      {titik.length > 0 && <Legenda className="border-t px-3 py-2" />}
      {tanpaTitikLokasi > 0 && (
        <p className="border-t px-3 py-2 text-sm text-muted-foreground">
          {tanpaTitikLokasi} Posko belum punya Titik Lokasi sehingga tidak tampil di peta.{' '}
          <a href="/pelaporan/kelola-posko" className="font-medium text-foreground underline underline-offset-2">Isi di halaman Posko</a>
        </p>
      )}
    </section>
  )
}
