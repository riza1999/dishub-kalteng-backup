import { useState } from 'react'
import { Video } from 'lucide-react'
import { Badge } from '@/components/ui/badge'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { cn } from '@/lib/utils'
import PetaCctv from './PetaCctv'
import PlayerCctv from './PlayerCctv'

/** Isi tab CCTV: player, peta, dan daftar. Di HP berurutan; di desktop peta dan daftar di kanan player. */
export default function TabCctv({ cctv, relayUrl, terhubung }) {
  const [pilihId, setPilihId] = useState(null)

  if (cctv.length === 0) {
    return (
      <Card>
        <CardContent className="flex flex-col items-center gap-2 py-10 text-center text-sm text-muted-foreground">
          <Video className="size-6" aria-hidden />
          Belum ada CCTV aktif.
        </CardContent>
      </Card>
    )
  }

  // terhubung kosong selama pengecekan masih jalan; hanya false yang ditandai.
  const putus = (c) => terhubung?.[c.id] === false
  // CCTV yang putus tidak bisa dipilih; bila yang terpilih ternyata putus, pindah ke yang pertama masih terhubung.
  const bisaDipilih = (c) => !putus(c)
  const terpilih = cctv.find((c) => c.id === pilihId && bisaDipilih(c)) ?? cctv.find(bisaDipilih) ?? null

  return (
    <div className="grid gap-3 lg:grid-cols-[minmax(0,1fr)_20rem] lg:grid-rows-[auto_1fr] lg:items-start">
      <div className="space-y-2 lg:row-span-2">
        {terpilih ? (
          <>
            <PlayerCctv key={terpilih.id} cctv={terpilih} relayUrl={relayUrl} />
            <h3 className="text-lg font-semibold sm:text-xl">{terpilih.nama}</h3>
          </>
        ) : (
          <div role="status" className="flex aspect-video flex-col items-center justify-center gap-2 rounded-lg border bg-card p-4 text-center text-sm text-muted-foreground">
            <Video className="size-6" aria-hidden />
            Semua CCTV sedang tidak terhubung.
          </div>
        )}
      </div>
      <PetaCctv cctv={cctv} terpilihId={terpilih?.id} onPilih={setPilihId} terhubung={terhubung} />
      <Card className="gap-0 py-0">
        <CardHeader className="border-b px-4 py-3">
          <CardTitle className="text-sm">Daftar CCTV</CardTitle>
        </CardHeader>
        <CardContent className="max-h-72 overflow-y-auto p-0">
          <ul>
            {cctv.map((c) => {
              const aktif = c.id === terpilih?.id
              const mati = putus(c)
              return (
                <li key={c.id}>
                  <button
                    type="button"
                    onClick={() => setPilihId(c.id)}
                    disabled={mati}
                    aria-current={aktif ? 'true' : undefined}
                    className={cn(
                      'flex w-full items-center gap-2 border-b px-4 py-3 text-left text-sm last:border-b-0 hover:bg-muted/60',
                      aktif && 'bg-muted font-medium',
                      mati && 'cursor-not-allowed text-muted-foreground hover:bg-transparent',
                    )}
                  >
                    <Video className="size-4 shrink-0 text-muted-foreground" aria-hidden />
                    <span className="min-w-0 flex-1 truncate">{c.nama}</span>
                    {putus(c) && <Badge variant="destructive" className="shrink-0">Tidak terhubung</Badge>}
                    {aktif && <span className="shrink-0 text-xs text-muted-foreground">Diputar</span>}
                  </button>
                </li>
              )
            })}
          </ul>
        </CardContent>
      </Card>
    </div>
  )
}
