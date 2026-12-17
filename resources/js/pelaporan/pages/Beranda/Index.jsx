import { Head } from '@inertiajs/react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

export default function Index({ simpul, tanggal }) {
  return (
    <PengelolaanLayout title={`Laporan Harian hari ini: ${simpul.nama}`}>
      <Head title="Beranda" />
      <div className="rounded-lg border bg-card p-6">
        <p className="text-sm text-muted-foreground">Tanggal {tanggal}</p>
        <p className="mt-2">Pengisian Laporan Harian untuk {simpul.nama} akan tersedia di sini.</p>
      </div>
    </PengelolaanLayout>
  )
}
