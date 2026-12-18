import { useState } from 'react'
import { router } from '@inertiajs/react'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'

/** Buka Laporan Posko untuk tanggal mana pun sampai hari ini, termasuk yang sudah terisi. */
export default function BukaLaporanPosko({ poskoId, hariIni, className }) {
  const [tanggal, setTanggal] = useState(hariIni)
  return (
    <form
      className={className ?? 'flex gap-2'}
      onSubmit={(e) => {
        e.preventDefault()
        if (tanggal) router.get(`/pelaporan/laporan-posko/${poskoId}/${tanggal}`)
      }}
    >
      <Input type="date" max={hariIni} value={tanggal} onChange={(e) => setTanggal(e.target.value)} aria-label="Tanggal laporan" className="min-w-0" />
      <Button type="submit" variant="outline" size="sm">Laporan</Button>
    </form>
  )
}
