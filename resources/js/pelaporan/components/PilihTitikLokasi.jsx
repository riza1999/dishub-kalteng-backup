import { useEffect } from 'react'
import { MapPin } from 'lucide-react'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Map, MapControls, MapMarker, MarkerContent, useMap } from '@/components/ui/map'
import { AWAL, BAHASA_PETA, BatasGalat } from '@/components/PetaDasar'

const ZOOM_PILIH = 13

const ke6 = (n) => n.toFixed(6)

function angka(teks) {
  if (teks == null || String(teks).trim() === '') return null
  const n = Number(String(teks).trim())
  return Number.isFinite(n) ? n : null
}

/** Klik peta memilih titik; marker yang digeser ikut memilih. Isian ketikan di luar tampilan menggeser peta ke marker. */
function PenangkapKlik({ titik, onPilih }) {
  const { map, isLoaded } = useMap()

  useEffect(() => {
    if (!map || !isLoaded) return
    const klik = (e) => onPilih(e.lngLat.lat, e.lngLat.lng)
    map.on('click', klik)
    return () => map.off('click', klik)
  }, [map, isLoaded, onPilih])

  useEffect(() => {
    if (!map || !isLoaded || !titik) return
    if (!map.getBounds().contains([titik.lng, titik.lat])) {
      const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches
      map.easeTo({ center: [titik.lng, titik.lat], zoom: Math.max(map.getZoom(), ZOOM_PILIH), duration: kurangiGerak ? 0 : 500 })
    }
  }, [map, isLoaded, titik?.lat, titik?.lng]) // eslint-disable-line react-hooks/exhaustive-deps

  return null
}

/**
 * Pilih Titik Lokasi: klik peta untuk menaruh atau memindah marker, atau ketik lintang dan bujur.
 * `latitude` dan `longitude` berupa teks isian; `onChange(lintang, bujur)` menerima teks juga.
 * Validasi tetap di server, jadi isian yang tidak valid cukup tidak menampilkan marker.
 */
export default function PilihTitikLokasi({ latitude, longitude, onChange, errors = {} }) {
  const lat = angka(latitude)
  const lng = angka(longitude)
  const titik = lat !== null && lng !== null && Math.abs(lat) <= 90 && Math.abs(lng) <= 180 ? { lat, lng } : null
  const layarSentuh = window.matchMedia('(pointer: coarse)').matches
  const tema = document.documentElement.classList.contains('dark') ? 'dark' : 'light'

  const pilih = (a, b) => onChange(ke6(a), ke6(b))

  return (
    <div className="grid gap-3">
      <div className="grid grid-cols-2 gap-3">
        <div className="grid gap-1.5">
          <Label htmlFor="latitude">Lintang</Label>
          <Input id="latitude" inputMode="decimal" value={latitude} onChange={(e) => onChange(e.target.value, longitude)} placeholder="-2.224195" autoComplete="off" aria-invalid={!!errors.latitude || undefined} />
          {errors.latitude && <p role="alert" className="text-sm text-destructive">{errors.latitude}</p>}
        </div>
        <div className="grid gap-1.5">
          <Label htmlFor="longitude">Bujur</Label>
          <Input id="longitude" inputMode="decimal" value={longitude} onChange={(e) => onChange(latitude, e.target.value)} placeholder="113.945254" autoComplete="off" aria-invalid={!!errors.longitude || undefined} />
          {errors.longitude && <p role="alert" className="text-sm text-destructive">{errors.longitude}</p>}
        </div>
      </div>

      <div className="grid gap-1.5">
        <div className="relative h-56 overflow-hidden rounded-lg border sm:h-64">
          <BatasGalat>
            <Map theme={tema} center={titik ? [titik.lng, titik.lat] : AWAL.center} zoom={titik ? ZOOM_PILIH : AWAL.zoom} cooperativeGestures={layarSentuh} locale={BAHASA_PETA}>
              <PenangkapKlik titik={titik} onPilih={pilih} />
              {titik && (
                <MapMarker longitude={titik.lng} latitude={titik.lat} draggable onDragEnd={({ lng: b, lat: a }) => pilih(a, b)}>
                  <MarkerContent>
                    <MapPin className="size-8 -translate-y-1/2 fill-primary text-primary-foreground drop-shadow" aria-hidden />
                  </MarkerContent>
                </MapMarker>
              )}
              <MapControls position="bottom-right" />
            </Map>
          </BatasGalat>
        </div>
        <p className="text-xs text-muted-foreground">Klik peta untuk menaruh titik, atau geser marker. Lintang dan bujur ikut terisi.</p>
      </div>
    </div>
  )
}
