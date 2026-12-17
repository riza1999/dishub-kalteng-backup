import { Head, Link, router } from '@inertiajs/react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

const tanggal = (iso) =>
  new Date(`${iso}T00:00:00`).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })

export default function Index({ periodes }) {
  const hapus = (periode) => {
    if (!window.confirm(`Hapus Periode Pemantauan "${periode.nama}"? Data laporan tidak terpengaruh.`)) return
    router.delete(`/pelaporan/periode/${periode.id}`)
  }

  return (
    <PengelolaanLayout title="Periode Pemantauan">
      <Head title="Periode Pemantauan" />
      <div className="mb-4">
        <Link href="/pelaporan/periode/create" className="inline-block rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground">
          Tambah Periode
        </Link>
      </div>
      <div className="overflow-x-auto rounded-lg border bg-card">
        <table className="w-full text-left text-sm">
          <thead className="border-b bg-muted">
            <tr>
              <th className="px-3 py-2">Nama</th>
              <th className="px-3 py-2">Mulai</th>
              <th className="px-3 py-2">Selesai</th>
              <th className="px-3 py-2">Hari-H</th>
              <th className="px-3 py-2">Periode Pembanding</th>
              <th className="px-3 py-2"><span className="sr-only">Aksi</span></th>
            </tr>
          </thead>
          <tbody>
            {periodes.map((p) => (
              <tr key={p.id} className="border-b last:border-0">
                <td className="px-3 py-2 font-medium">{p.nama}</td>
                <td className="px-3 py-2">{tanggal(p.dari)}</td>
                <td className="px-3 py-2">{tanggal(p.sampai)}</td>
                <td className="px-3 py-2">{tanggal(p.hari_h)}</td>
                <td className="px-3 py-2">{p.pembanding ?? '—'}</td>
                <td className="flex justify-end gap-2 px-3 py-2">
                  <Link href={`/pelaporan/periode/${p.id}/edit`} className="rounded-md border px-2 py-1 hover:bg-accent">Ubah</Link>
                  <button type="button" onClick={() => hapus(p)} className="rounded-md border px-2 py-1 hover:bg-accent">Hapus</button>
                </td>
              </tr>
            ))}
            {periodes.length === 0 && (
              <tr><td colSpan={6} className="px-3 py-6 text-center text-muted-foreground">Belum ada Periode Pemantauan.</td></tr>
            )}
          </tbody>
        </table>
      </div>
    </PengelolaanLayout>
  )
}
