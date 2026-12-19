import { useState } from 'react'
import { Video } from 'lucide-react'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { cn } from '@/lib/utils'
import PlayerCctv from './PlayerCctv'

/** Isi tab CCTV: player besar dan daftar. Ruang kolom kanan bawah disiapkan untuk peta. */
export default function TabCctv({ cctv, relayUrl }) {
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

  const terpilih = cctv.find((c) => c.id === pilihId) ?? cctv[0]

  return (
    <div className="grid gap-3 lg:grid-cols-[minmax(0,1fr)_20rem]">
      <div className="space-y-2">
        <PlayerCctv key={terpilih.id} cctv={terpilih} relayUrl={relayUrl} />
        <h3 className="text-sm font-medium">{terpilih.nama}</h3>
      </div>
      <Card className="gap-0 py-0">
        <CardHeader className="border-b px-4 py-3">
          <CardTitle className="text-sm">Daftar CCTV</CardTitle>
        </CardHeader>
        <CardContent className="max-h-72 overflow-y-auto p-0 lg:max-h-[32rem]">
          <ul>
            {cctv.map((c) => {
              const aktif = c.id === terpilih.id
              return (
                <li key={c.id}>
                  <button
                    type="button"
                    onClick={() => setPilihId(c.id)}
                    aria-current={aktif ? 'true' : undefined}
                    className={cn(
                      'flex w-full items-center gap-2 border-b px-4 py-3 text-left text-sm last:border-b-0 hover:bg-muted/60',
                      aktif && 'bg-muted font-medium',
                    )}
                  >
                    <Video className="size-4 shrink-0 text-muted-foreground" aria-hidden />
                    <span className="min-w-0 flex-1 truncate">{c.nama}</span>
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
