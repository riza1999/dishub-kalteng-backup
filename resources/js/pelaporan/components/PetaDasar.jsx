import { Component, useEffect, useRef } from 'react'
import { useMap } from '@/components/ui/map'

// Tampilan awal sebelum peta menyesuaikan diri ke marker: seluruh Kalimantan Tengah.
export const AWAL = { center: [113.4, -1.6], zoom: 5.6 }

// Petunjuk gestur MapLibre, hanya muncul di layar sentuh (cooperativeGestures).
export const BAHASA_PETA = {
  'CooperativeGesturesHandler.MobileHelpText': 'Geser peta dengan dua jari',
  'CooperativeGesturesHandler.WindowsHelpText': 'Tekan Ctrl sambil menggulir untuk memperbesar peta',
  'CooperativeGesturesHandler.MacHelpText': 'Tekan ⌘ sambil menggulir untuk memperbesar peta',
}

const kurangiGerak = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches

/** Pindahkan peta agar semua marker terlihat, setiap kali isi marker berubah karena filter. */
export function PasKeMarker({ titik, padding }) {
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
      padding: padding ?? (window.matchMedia('(min-width: 640px)').matches ? { top: 56, right: 56, bottom: 56, left: 200 } : 48),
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
export function SebarMarkerBertumpuk({ titik, onGeser }) {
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
export const offsetPopup = ([x, y] = [0, 0]) => ({
  center: [x, y], top: [x, y + 24], bottom: [x, y - 24], left: [x + 24, y], right: [x - 24, y],
  'top-left': [x + 18, y + 18], 'top-right': [x - 18, y + 18], 'bottom-left': [x + 18, y - 18], 'bottom-right': [x - 18, y - 18],
})

/** Klik di luar marker menutup popup. */
export function TutupSaatKlikPeta({ onTutup }) {
  const { map } = useMap()

  useEffect(() => {
    if (!map) return
    const klik = (e) => {
      if (!e.originalEvent.target.closest?.('[data-marker-peta]')) onTutup()
    }
    map.on('click', klik)
    return () => map.off('click', klik)
  }, [map, onTutup])

  return null
}

/** Peta gagal dimuat (misalnya WebGL tidak tersedia): daftar di bawahnya tetap bisa dipakai. */
export class BatasGalat extends Component {
  state = { galat: false }

  static getDerivedStateFromError() {
    return { galat: true }
  }

  render() {
    if (this.state.galat) {
      return (
        <p role="status" className="flex h-full items-center justify-center px-6 text-center text-sm text-muted-foreground">
          Peta tidak bisa ditampilkan di peramban ini. Datanya tetap ada di daftar di bawah.
        </p>
      )
    }
    return this.props.children
  }
}

