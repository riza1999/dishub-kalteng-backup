import { Head } from '@inertiajs/react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

export default function Beranda({ kabupatenKota }) {
  return (
    <PengelolaanLayout title="Beranda Posko">
      <Head title="Beranda Posko" />
      <div className="rounded-lg border bg-card p-4">
        <p className="text-xs text-muted-foreground">Kabupaten/Kota</p>
        <h2 className="text-lg font-semibold">{kabupatenKota.nama}</h2>
        <p className="mt-3 text-sm text-muted-foreground">Belum ada Posko yang bisa dilaporkan.</p>
      </div>
    </PengelolaanLayout>
  )
}
