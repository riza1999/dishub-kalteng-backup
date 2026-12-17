import { Head, Link, router } from '@inertiajs/react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

export default function Index({ simpul, operators }) {
  const ubahStatus = (op) => {
    const aksi = op.is_active ? 'nonaktifkan' : 'aktifkan'
    if (op.is_active && !window.confirm(`Nonaktifkan akun ${op.username}?`)) return
    router.patch(`/pelaporan/operator/${op.id}/${aksi}`)
  }

  const resetPassword = (op) => {
    const password = window.prompt(`Password baru untuk ${op.username} (minimal 8 karakter):`)
    if (password) router.patch(`/pelaporan/operator/${op.id}/reset-password`, { password })
  }

  return (
    <PengelolaanLayout title={`Operator Simpul: ${simpul.nama}`}>
      <Head title={`Operator ${simpul.nama}`} />
      <div className="mb-4 flex gap-2">
        <Link href={`/pelaporan/simpul/${simpul.id}/operator/create`} className="inline-block rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground">
          Tambah Operator Simpul
        </Link>
        <Link href="/pelaporan/simpul" className="inline-block rounded-md border px-3 py-2 text-sm hover:bg-accent">Kembali ke Simpul</Link>
      </div>
      <div className="overflow-x-auto rounded-lg border bg-card">
        <table className="w-full text-left text-sm">
          <thead className="border-b bg-muted">
            <tr>
              <th className="px-3 py-2">Nama</th>
              <th className="px-3 py-2">Username</th>
              <th className="px-3 py-2">Status</th>
              <th className="px-3 py-2"><span className="sr-only">Aksi</span></th>
            </tr>
          </thead>
          <tbody>
            {operators.map((op) => (
              <tr key={op.id} className="border-b last:border-0">
                <td className="px-3 py-2 font-medium">{op.name}</td>
                <td className="px-3 py-2">{op.username}</td>
                <td className="px-3 py-2">{op.is_active ? 'Aktif' : 'Nonaktif'}</td>
                <td className="flex justify-end gap-2 px-3 py-2">
                  <button type="button" onClick={() => resetPassword(op)} className="rounded-md border px-2 py-1 hover:bg-accent">Atur ulang password</button>
                  <button type="button" onClick={() => ubahStatus(op)} className="rounded-md border px-2 py-1 hover:bg-accent">
                    {op.is_active ? 'Nonaktifkan' : 'Aktifkan'}
                  </button>
                </td>
              </tr>
            ))}
            {operators.length === 0 && (
              <tr><td colSpan={4} className="px-3 py-6 text-center text-muted-foreground">Belum ada Operator Simpul.</td></tr>
            )}
          </tbody>
        </table>
      </div>
    </PengelolaanLayout>
  )
}
