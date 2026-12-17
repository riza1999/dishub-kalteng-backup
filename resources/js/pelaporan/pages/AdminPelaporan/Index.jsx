import { Head, Link } from '@inertiajs/react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

export default function Index({ admins }) {
  return (
    <PengelolaanLayout title="Admin Pelaporan">
      <Head title="Admin Pelaporan" />
      <div className="mb-4">
        <Link href="/pelaporan/admin-pelaporan/create" className="inline-block rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground">
          Tambah Admin Pelaporan
        </Link>
      </div>
      <div className="overflow-x-auto rounded-lg border bg-card">
        <table className="w-full text-left text-sm">
          <thead className="border-b bg-muted">
            <tr>
              <th className="px-3 py-2">Nama</th>
              <th className="px-3 py-2">Username</th>
              <th className="px-3 py-2">Status</th>
            </tr>
          </thead>
          <tbody>
            {admins.map((a) => (
              <tr key={a.id} className="border-b last:border-0">
                <td className="px-3 py-2 font-medium">{a.name}</td>
                <td className="px-3 py-2">{a.username}</td>
                <td className="px-3 py-2">{a.is_active ? 'Aktif' : 'Nonaktif'}</td>
              </tr>
            ))}
            {admins.length === 0 && (
              <tr><td colSpan={3} className="px-3 py-6 text-center text-muted-foreground">Belum ada Admin Pelaporan.</td></tr>
            )}
          </tbody>
        </table>
      </div>
    </PengelolaanLayout>
  )
}
