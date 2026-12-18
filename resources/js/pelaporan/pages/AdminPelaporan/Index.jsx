import { useState } from 'react'
import { Head } from '@inertiajs/react'
import { Plus } from 'lucide-react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import FormAkun from '@/components/FormAkun'
import ResponsiveModal from '@/components/ResponsiveModal'
import { cn } from '@/lib/utils'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'

export default function Index({ admins }) {
  const [tambah, setTambah] = useState(false)

  return (
    <PengelolaanLayout title="Admin Pelaporan">
      <Head title="Admin Pelaporan" />
      <div className="mb-3 flex flex-col gap-2 sm:flex-row sm:items-center">
        <span className="text-xs text-muted-foreground tabular-nums">{admins.length} admin</span>
        <Button type="button" className="sm:ml-auto sm:h-8" onClick={() => setTambah(true)}>
          <Plus />Tambah Admin Pelaporan
        </Button>
      </div>

      <ul className="flex flex-col gap-2 md:hidden">
        {admins.map((a) => (
          <li key={a.id} className={cn('rounded-lg border bg-card p-3', !a.is_active && 'text-muted-foreground')}>
            <div className="flex items-start justify-between gap-2">
              <p className="min-w-0 font-medium">{a.name}</p>
              <Badge variant={a.is_active ? 'default' : 'secondary'}>{a.is_active ? 'Aktif' : 'Nonaktif'}</Badge>
            </div>
            <p className="mt-1 text-sm">{a.username}</p>
          </li>
        ))}
        {admins.length === 0 && (
          <li className="rounded-lg border bg-card py-6 text-center text-sm text-muted-foreground">Belum ada Admin Pelaporan.</li>
        )}
      </ul>

      <div className="hidden max-h-[calc(100vh-14rem)] overflow-y-auto rounded-lg border bg-card md:block">
        <Table>
          <TableHeader className="sticky top-0 z-10 bg-muted">
            <TableRow className="hover:bg-transparent">
              <TableHead className="h-8">Nama</TableHead>
              <TableHead className="h-8">Username</TableHead>
              <TableHead className="h-8">Status</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {admins.map((a) => (
              <TableRow key={a.id} className={a.is_active ? '' : 'text-muted-foreground'}>
                <TableCell className="py-1 font-medium">{a.name}</TableCell>
                <TableCell className="py-1">{a.username}</TableCell>
                <TableCell className="py-1"><Badge variant={a.is_active ? 'default' : 'secondary'}>{a.is_active ? 'Aktif' : 'Nonaktif'}</Badge></TableCell>
              </TableRow>
            ))}
            {admins.length === 0 && (
              <TableRow className="hover:bg-transparent">
                <TableCell colSpan={3} className="py-6 text-center text-muted-foreground">Belum ada Admin Pelaporan.</TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </div>

      <ResponsiveModal open={tambah} onOpenChange={setTambah} title="Tambah Admin Pelaporan" description="Akun baru dengan peran Admin Pelaporan.">
        <FormAkun
          action="/pelaporan/admin-pelaporan"
          onSelesai={() => setTambah(false)}
          batal={<Button type="button" variant="outline" onClick={() => setTambah(false)}>Batal</Button>}
        />
      </ResponsiveModal>
    </PengelolaanLayout>
  )
}
