import { Head, Link, router } from '@inertiajs/react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

export default function Index({ simpuls }) {
  const ubahStatus = (simpul) => {
    const aksi = simpul.is_active ? 'nonaktifkan' : 'aktifkan'
    if (simpul.is_active && !window.confirm(`Nonaktifkan ${simpul.nama}? Data laporan lama tetap tersimpan.`)) return
    router.patch(`/pelaporan/simpul/${simpul.id}/${aksi}`)
  }

  return (
    <PengelolaanLayout title="Simpul">
      <Head title="Simpul" />
      <div className="mb-4">
        <Link href="/pelaporan/simpul/create" className="inline-block rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground">
          Tambah Simpul
        </Link>
      </div>
      <div className="overflow-x-auto rounded-lg border bg-card">
        <table className="w-full text-left text-sm">
          <thead className="border-b bg-muted">
            <tr>
              <th className="px-3 py-2">Nama</th>
              <th className="px-3 py-2">Moda</th>
              <th className="px-3 py-2">Tempat</th>
              <th className="px-3 py-2">Kabupaten/Kota</th>
              <th className="px-3 py-2">Status</th>
              <th className="px-3 py-2"><span className="sr-only">Aksi</span></th>
            </tr>
          </thead>
          <tbody>
            {simpuls.map((s) => (
              <tr key={s.id} className="border-b last:border-0">
                <td className="px-3 py-2 font-medium">{s.nama}</td>
                <td className="px-3 py-2">{s.moda_label}</td>
                <td className="px-3 py-2">{s.tempat}</td>
                <td className="px-3 py-2">{s.kabupaten_kota}<span className="block text-xs text-muted-foreground">{s.provinsi}</span></td>
                <td className="px-3 py-2">{s.is_active ? 'Aktif' : 'Nonaktif'}</td>
                <td className="flex justify-end gap-2 px-3 py-2">
                  <Link href={`/pelaporan/simpul/${s.id}/operator`} className="rounded-md border px-2 py-1 hover:bg-accent">Operator</Link>
                  <Link href={`/pelaporan/simpul/${s.id}/edit`} className="rounded-md border px-2 py-1 hover:bg-accent">Ubah</Link>
                  <button type="button" onClick={() => ubahStatus(s)} className="rounded-md border px-2 py-1 hover:bg-accent">
                    {s.is_active ? 'Nonaktifkan' : 'Aktifkan'}
                  </button>
                </td>
              </tr>
            ))}
            {simpuls.length === 0 && (
              <tr><td colSpan={6} className="px-3 py-6 text-center text-muted-foreground">Belum ada Simpul.</td></tr>
            )}
          </tbody>
        </table>
      </div>
    </PengelolaanLayout>
  )
}
