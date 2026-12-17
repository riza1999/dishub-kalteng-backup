import { useState } from 'react'
import { Head, router } from '@inertiajs/react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

export default function Pilih({ simpuls, tanggal }) {
  const [simpulId, setSimpulId] = useState(simpuls[0]?.id ?? '')
  const [tgl, setTgl] = useState(tanggal)

  const buka = (e) => {
    e.preventDefault()
    if (simpulId) router.visit(`/pelaporan/laporan/${simpulId}/${tgl}`)
  }

  return (
    <PengelolaanLayout title="Laporan Harian">
      <Head title="Laporan Harian" />
      <form onSubmit={buka} className="max-w-lg space-y-4 rounded-lg border bg-card p-6">
        <div>
          <label htmlFor="simpul" className="mb-1 block text-sm font-medium">Simpul</label>
          <select id="simpul" value={simpulId} onChange={(e) => setSimpulId(e.target.value)} className="min-h-9 w-full rounded-md border border-input bg-transparent px-3 py-1.5 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30">
            {simpuls.map((s) => <option key={s.id} value={s.id}>{s.nama}</option>)}
          </select>
        </div>
        <div>
          <label htmlFor="tanggal" className="mb-1 block text-sm font-medium">Tanggal</label>
          <input id="tanggal" type="date" max={tanggal} value={tgl} onChange={(e) => setTgl(e.target.value)} className="min-h-9 w-full rounded-md border border-input bg-transparent px-3 py-1.5 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30" />
        </div>
        <button type="submit" className="rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground">Buka</button>
      </form>
    </PengelolaanLayout>
  )
}
