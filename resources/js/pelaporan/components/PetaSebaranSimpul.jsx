import { Component, useEffect, useRef, useState } from 'react'
import { Bus, Plane, Ship, X } from 'lucide-react'
import { Badge } from '@/components/ui/badge'
import { Map, MapControls, MapMarker, MapPopup, MarkerContent, useMap } from '@/components/ui/map'
import { cn } from '@/lib/utils'

const IKON_MODA = { udara: Plane, laut_sungai: Ship, darat: Bus }

// Tampilan awal sebelum peta menyesuaikan diri ke marker: seluruh Kalimantan Tengah.
const AWAL = { center: [113.4, -1.6], zoom: 5.6 }

// Petunjuk gestur MapLibre, hanya muncul di layar sentuh (cooperativeGestures).
const BAHASA_PETA = {
  'CooperativeGesturesHandler.MobileHelpText': 'Geser peta dengan dua jari',
  'CooperativeGesturesHandler.WindowsHelpText': 'Tekan Ctrl sambil menggulir untuk memperbesar peta',
  'CooperativeGesturesHandler.MacHelpText': 'Tekan ⌘ sambil menggulir untuk memperbesar peta',
}

const angka = (n) => Number(n ?? 0).toLocaleString('id-ID')

const kurangiGerak = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches

/** Pindahkan peta agar semua marker terlihat, setiap kali isi marker berubah karena filter. */
function PasKeMarker({ titik }) {
  const { map, isLoaded } = useMap()
  const kunci = titik.map((t) => t.id).join(',')
  const terakhir = useRef(null)

  useEffect(() => {
    if (!map || !isLoaded || titik.length === 0 || terakhir.current === kunci) return
    const pertama = terakhir.current === null
    terakhir.current = kunci

    const lng = titik.map((t) => t.longitude)
    const lat = titik.map((t) => t.latitude)
    map.fitBounds([[Math.min(...lng), Math.min(...lat)], [Math.max(...lng), Math.max(...lat)]], {
      // Di desktop legenda menempati pojok kiri atas peta.
      padding: window.matchMedia('(min-width: 640px)').matches ? { top: 56, right: 56, bottom: 56, left: 200 } : 48,
      maxZoom: 9,
      duration: pertama || kurangiGerak() ? 0 : 600,
    })
  }, [map, isLoaded, kunci, titik])

  return null
}

const JARAK_MIN = 34 // px; lingkaran marker 32px.

/**
 * Simpul yang berdekatan (bandara, pelabuhan, dan terminal satu kota) saling menimpa di zoom provinsi.
 * Setiap zoom selesai, marker yang terlalu dekat di layar disebar melingkar di sekitar titik tengahnya.
 */
function SebarMarkerBertumpuk({ titik, onGeser }) {
  const { map, isLoaded } = useMap()
  const kunci = titik.map((t) => t.id).join(',')

  useEffect(() => {
    if (!map || !isLoaded) return
    const hitung = () => {
      const kelompok = []
      for (const t of titik) {
        const p = map.project([t.longitude, t.latitude])
        const dekat = kelompok.find((k) => Math.hypot(k.x - p.x, k.y - p.y) < JARAK_MIN)
        if (dekat) dekat.ids.push(t.id)
        else kelompok.push({ x: p.x, y: p.y, ids: [t.id] })
      }
      const geser = {}
      for (const { ids } of kelompok) {
        if (ids.length < 2) continue
        const r = Math.max(JARAK_MIN / (2 * Math.sin(Math.PI / ids.length)), 18)
        ids.forEach((id, i) => {
          const sudut = -Math.PI / 2 + (2 * Math.PI * i) / ids.length
          geser[id] = [Math.round(r * Math.cos(sudut)), Math.round(r * Math.sin(sudut))]
        })
      }
      onGeser(geser)
    }
    hitung()
    map.on('zoomend', hitung)
    return () => map.off('zoomend', hitung)
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [map, isLoaded, kunci])

  return null
}

// Popup ikut bergeser bersama markernya, tetap berjarak 24px dari lingkaran.
const offsetPopup = ([x, y] = [0, 0]) => ({
  center: [x, y], top: [x, y + 24], bottom: [x, y - 24], left: [x + 24, y], right: [x - 24, y],
  'top-left': [x + 18, y + 18], 'top-right': [x - 18, y + 18], 'bottom-left': [x + 18, y - 18], 'bottom-right': [x - 18, y - 18],
})

/** Klik di luar marker menutup popup. */
function TutupSaatKlikPeta({ onTutup }) {
  const { map } = useMap()

  useEffect(() => {
    if (!map) return
    const klik = (e) => {
      if (!e.originalEvent.target.closest?.('[data-marker-simpul]')) onTutup()
    }
    map.on('click', klik)
    return () => map.off('click', klik)
  }, [map, onTutup])

  return null
}

function Penanda({ s, geser, terpilih, onPilih }) {
  const Ikon = IKON_MODA[s.moda] ?? Plane
  const belumLapor = s.belum_lapor.length > 0
  const label = [s.nama, s.moda_label, !s.aktif && 'nonaktif', belumLapor && `Belum Lapor ${s.belum_lapor.length} hari`]
    .filter(Boolean).join(', ')

  return (
    <MapMarker longitude={s.longitude} latitude={s.latitude} offset={geser}>
      <MarkerContent>
        <button
          type="button"
          data-marker-simpul={s.id}
          aria-label={label}
          aria-expanded={terpilih}
          onClick={() => onPilih(terpilih ? null : s.id)}
          className="group flex size-11 cursor-pointer items-center justify-center rounded-full focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-ring"
        >
          <span
            aria-hidden="true"
            className={cn(
              'flex size-8 items-center justify-center rounded-full border-2 border-background shadow-sm transition-transform group-hover:scale-110 motion-reduce:transition-none',
              s.aktif ? 'bg-primary text-primary-foreground' : 'bg-muted-foreground text-background',
              belumLapor && 'ring-2 ring-destructive ring-offset-1 ring-offset-background',
              terpilih && 'scale-110',
            )}
          >
            <Ikon className="size-4" />
          </span>
        </button>
      </MarkerContent>
    </MapMarker>
  )
}

function IsiPopup({ s, onTutup }) {
  return (
    <div className="grid gap-1.5 pr-6 text-sm">
      <button
        type="button"
        onClick={onTutup}
        aria-label={`Tutup info ${s.nama}`}
        className="absolute top-1 right-1 inline-flex size-7 cursor-pointer items-center justify-center rounded-sm text-muted-foreground hover:bg-muted hover:text-foreground focus-visible:outline-2 focus-visible:outline-ring"
      >
        <X aria-hidden="true" className="size-4" />
      </button>
      <p className="font-medium leading-snug">{s.nama}</p>
      <p className="text-xs text-muted-foreground">{s.moda_label}{!s.aktif && ' · Nonaktif'}</p>
      <p>Armada <span className="font-medium tabular-nums">{angka(s.armada)}</span> perjalanan</p>
      {s.belum_lapor.length > 0 && (
        <Badge variant="outline" className="w-fit bg-danger-soft text-danger-soft-foreground">Belum Lapor · {s.belum_lapor.length} hari</Badge>
      )}
    </div>
  )
}

function Legenda({ className }) {
  const butir = [
    ...[['udara', 'Udara'], ['laut_sungai', 'Laut & Sungai'], ['darat', 'Darat']].map(([moda, label]) => {
      const Ikon = IKON_MODA[moda]
      return { label, simbol: <span className="flex size-5 items-center justify-center rounded-full bg-primary text-primary-foreground"><Ikon className="size-3" /></span> }
    }),
    { label: 'Belum Lapor', simbol: <span className="size-4 rounded-full border-2 border-background ring-2 ring-destructive" /> },
    { label: 'Nonaktif', simbol: <span className="size-4 rounded-full bg-muted-foreground" /> },
  ]

  return (
    <ul aria-label="Keterangan peta" className={cn('flex flex-wrap gap-x-4 gap-y-1.5 text-xs', className)}>
      {butir.map((b) => (
        <li key={b.label} className="flex items-center gap-1.5">
          <span aria-hidden="true" className="flex size-5 items-center justify-center">{b.simbol}</span>
          {b.label}
        </li>
      ))}
    </ul>
  )
}

/** Peta gagal dimuat (misalnya WebGL tidak tersedia): tabel di bawahnya tetap bisa dipakai. */
class BatasGalat extends Component {
  state = { galat: false }

  static getDerivedStateFromError() {
    return { galat: true }
  }

  render() {
    if (this.state.galat) {
      return (
        <p role="status" className="flex h-full items-center justify-center px-6 text-center text-sm text-muted-foreground">
          Peta tidak bisa ditampilkan di peramban ini. Data setiap Simpul tetap ada di tabel di bawah.
        </p>
      )
    }
    return this.props.children
  }
}

export default function PetaSebaranSimpul({ simpul, tanpaTitikLokasi }) {
  const [pilihId, setPilihId] = useState(null)
  const [geser, setGeser] = useState({})
  // Belum Lapor digambar terakhir agar tidak tertutup marker lain di titik yang berdekatan.
  const titik = simpul
    .filter((s) => s.latitude != null && s.longitude != null)
    .sort((a, b) => Number(a.belum_lapor.length > 0) - Number(b.belum_lapor.length > 0))
  const terpilih = titik.find((s) => s.id === pilihId)
  const tutup = useRef(() => setPilihId(null)).current
  const layarSentuh = window.matchMedia('(pointer: coarse)').matches
  // Halaman Pelaporan gelap hanya lewat kelas `dark` di <html>, bukan preferensi sistem.
  const tema = document.documentElement.classList.contains('dark') ? 'dark' : 'light'

  useEffect(() => {
    if (!terpilih) return
    const tekan = (e) => {
      if (e.key !== 'Escape') return
      document.querySelector(`[data-marker-simpul="${terpilih.id}"]`)?.focus()
      setPilihId(null)
    }
    document.addEventListener('keydown', tekan)
    return () => document.removeEventListener('keydown', tekan)
  }, [terpilih])

  return (
    <section aria-label="Peta sebaran Simpul" className="overflow-hidden rounded-lg border">
      {titik.length === 0 ? (
        <p className="px-4 py-10 text-center text-sm text-muted-foreground">Belum ada Simpul dengan Titik Lokasi untuk filter ini.</p>
      ) : (
        <div className="relative h-80 sm:h-[420px]">
          <BatasGalat>
            <Map theme={tema} center={AWAL.center} zoom={AWAL.zoom} cooperativeGestures={layarSentuh} locale={BAHASA_PETA}>
              <PasKeMarker titik={titik} />
              <TutupSaatKlikPeta onTutup={tutup} />
              <SebarMarkerBertumpuk titik={titik} onGeser={setGeser} />
              {titik.map((s) => <Penanda key={s.id} s={s} geser={geser[s.id]} terpilih={s.id === pilihId} onPilih={setPilihId} />)}
              {terpilih && (
                <MapPopup key={terpilih.id} longitude={terpilih.longitude} latitude={terpilih.latitude} offset={offsetPopup(geser[terpilih.id])} closeOnClick={false} onClose={tutup}>
                  <IsiPopup s={terpilih} onTutup={tutup} />
                </MapPopup>
              )}
              <MapControls position="bottom-right" />
            </Map>
          </BatasGalat>
          <Legenda className="absolute top-2 left-2 z-10 hidden max-w-44 flex-col rounded-md border bg-background/95 p-2 sm:flex" />
        </div>
      )}
      {titik.length > 0 && <Legenda className="border-t px-3 py-2 sm:hidden" />}
      {tanpaTitikLokasi > 0 && (
        <p className="border-t px-3 py-2 text-sm text-muted-foreground">
          {tanpaTitikLokasi} Simpul belum punya Titik Lokasi sehingga tidak tampil di peta.{' '}
          <a href="/pelaporan/simpul" className="font-medium text-foreground underline underline-offset-2">Isi di halaman Simpul</a>
        </p>
      )}
    </section>
  )
}
