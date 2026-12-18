import { Head, Link, router } from '@inertiajs/react'
import ModaBadge from '@/components/ModaBadge'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

export default function Index({ tempats }) {
  const ubahStatus = (tempat) => {
    const aksi = tempat.is_active ? 'nonaktifkan' : 'aktifkan'
    if (tempat.is_active && !window.confirm(`Nonaktifkan ${tempat.nama}? Data laporan lama tetap tersimpan.`)) return
    router.patch(`/pelaporan/tempat/${tempat.id}/${aksi}`)
  }

  return (
    <PengelolaanLayout title="Tempat">
      <Head title="Tempat" />
      <div className="mb-4">
        <Link href="/pelaporan/tempat/create" className="inline-block rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground">
          Tambah Tempat
        </Link>
      </div>
      <div className="overflow-x-auto rounded-lg border bg-card">
        <table className="w-full text-left text-sm">
          <thead className="border-b bg-muted">
            <tr>
              <th className="px-3 py-2">Kode</th>
              <th className="px-3 py-2">Nama</th>
              <th className="px-3 py-2">Moda</th>
              <th className="px-3 py-2">Kabupaten/Kota</th>
              <th className="px-3 py-2">Status</th>
              <th className="px-3 py-2"><span className="sr-only">Aksi</span></th>
            </tr>
          </thead>
          <tbody>
            {tempats.map((t) => (
              <tr key={t.id} className={`border-b last:border-0 ${t.is_active ? '' : 'text-muted-foreground'}`}>
                <td className="px-3 py-2 font-mono font-medium">{t.kode}</td>
                <td className="px-3 py-2">{t.nama}</td>
                <td className="px-3 py-2"><ModaBadge moda={t.moda} label={t.moda_label} /></td>
                <td className="px-3 py-2">{t.kabupaten_kota}<span className="block text-xs text-muted-foreground">{t.provinsi}</span></td>
                <td className="px-3 py-2">{t.is_active ? 'Aktif' : 'Nonaktif'}</td>
                <td className="flex justify-end gap-2 px-3 py-2">
                  <Link href={`/pelaporan/tempat/${t.id}/edit`} className="rounded-md border px-2 py-1 hover:bg-accent">Ubah</Link>
                  <button type="button" onClick={() => ubahStatus(t)} className="rounded-md border px-2 py-1 hover:bg-accent">
                    {t.is_active ? 'Nonaktifkan' : 'Aktifkan'}
                  </button>
                </td>
              </tr>
            ))}
            {tempats.length === 0 && (
              <tr><td colSpan={6} className="px-3 py-6 text-center text-muted-foreground">Belum ada Tempat.</td></tr>
            )}
          </tbody>
        </table>
      </div>
    </PengelolaanLayout>
  )
}
