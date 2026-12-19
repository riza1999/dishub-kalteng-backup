import { useState } from 'react'
import { Video } from 'lucide-react'
import { Map, MapControls, MapMarker, MarkerContent } from '@/components/ui/map'
import { AWAL, BAHASA_PETA, BatasGalat, PasKeMarker, SebarMarkerBertumpuk } from '@/components/PetaDasar'
import { cn } from '@/lib/utils'

function Penanda({ c, geser, terpilih, putus, onPilih }) {
  return (
    <MapMarker longitude={c.longitude} latitude={c.latitude} offset={geser}>
      <MarkerContent>
        <button
          type="button"
          aria-label={putus ? `${c.nama}, tidak terhubung` : c.nama}
          aria-pressed={terpilih}
          disabled={putus}
          onClick={() => onPilih(c.id)}
          className="group flex size-11 cursor-pointer items-center justify-center rounded-full focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-ring disabled:cursor-not-allowed"
        >
          <span
            aria-hidden="true"
            className={cn(
              'flex size-8 items-center justify-center rounded-full border-2 border-background shadow-sm transition-transform group-hover:scale-110 motion-reduce:transition-none',
              putus && 'bg-destructive text-white group-hover:scale-100',
              !putus && terpilih ? 'scale-125 bg-primary text-primary-foreground ring-2 ring-primary ring-offset-2 ring-offset-background' : 'bg-muted-foreground text-white',
            )}
          >
            <Video className="size-4" />
          </span>
        </button>
      </MarkerContent>
    </MapMarker>
  )
}

/** Peta CCTV aktif. Memilih marker memakai state yang sama dengan daftar di TabCctv. CCTV yang putus tampil merah dan tidak bisa dipilih. */
export default function PetaCctv({ cctv, terpilihId, onPilih, terhubung }) {
  const [geser, setGeser] = useState({})
  const titik = cctv.filter((c) => c.latitude != null && c.longitude != null)
  const layarSentuh = window.matchMedia('(pointer: coarse)').matches
  const tema = document.documentElement.classList.contains('dark') ? 'dark' : 'light'

  return (
    <section aria-label="Peta CCTV" className="overflow-hidden rounded-lg border">
      {titik.length === 0 ? (
        <p className="px-4 py-10 text-center text-sm text-muted-foreground">Belum ada CCTV dengan Titik Lokasi.</p>
      ) : (
        <div className="relative h-64 sm:h-80">
          <BatasGalat>
            <Map theme={tema} center={AWAL.center} zoom={AWAL.zoom} cooperativeGestures={layarSentuh} locale={BAHASA_PETA}>
              <PasKeMarker titik={titik} padding={48} />
              <SebarMarkerBertumpuk titik={titik} onGeser={setGeser} />
              {titik.map((c) => <Penanda key={c.id} c={c} geser={geser[c.id]} terpilih={c.id === terpilihId} putus={terhubung?.[c.id] === false} onPilih={onPilih} />)}
              <MapControls position="bottom-right" />
            </Map>
          </BatasGalat>
        </div>
      )}
    </section>
  )
}
