import { Head, Link } from '@inertiajs/react'
import { Eye } from 'lucide-react'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import ModaBadge from '@/components/ModaBadge'
import { cn } from '@/lib/utils'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

export default function Daftar({ simpuls }) {
  return (
    <PengelolaanLayout title="Jadwal Rutin">
      <Head title="Jadwal Rutin" />
      <p className="mb-3 text-sm text-muted-foreground">Pilih Simpul untuk melihat dan mengelola Jadwal Rutin-nya.</p>

      <ul className="flex flex-col gap-2 md:hidden">
        {simpuls.map((s) => (
          <li key={s.id} className={cn('rounded-lg border bg-card p-3', !s.is_active && 'text-muted-foreground')}>
            <div className="flex items-start justify-between gap-2">
              <p className="min-w-0 font-medium">{s.nama}</p>
              {!s.is_active && <Badge variant="secondary">Nonaktif</Badge>}
            </div>
            <div className="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm">
              <ModaBadge moda={s.moda} label={s.moda_label} />
              <span>{s.jumlah_jadwal} jadwal</span>
            </div>
            <Button asChild variant="outline" size="sm" className="mt-3 w-full">
              <Link href={`/pelaporan/jadwal-rutin/${s.id}`}><Eye />Detail</Link>
            </Button>
          </li>
        ))}
        {simpuls.length === 0 && (
          <li className="rounded-lg border bg-card py-6 text-center text-sm text-muted-foreground">Belum ada Simpul.</li>
        )}
      </ul>

      <div className="hidden max-h-[calc(100vh-12rem)] overflow-y-auto rounded-lg border bg-card md:block">
        <Table>
          <TableHeader className="sticky top-0 z-10 bg-muted">
            <TableRow className="hover:bg-transparent">
              <TableHead className="h-8">Simpul</TableHead>
              <TableHead className="h-8 text-right">Jumlah Jadwal</TableHead>
              <TableHead className="h-8"><span className="sr-only">Aksi</span></TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {simpuls.map((s) => (
              <TableRow key={s.id} className={s.is_active ? '' : 'text-muted-foreground'}>
                <TableCell className="py-1">
                  <div className="flex items-center gap-2">
                    <span className="font-medium">{s.nama}</span>
                    <ModaBadge moda={s.moda} label={s.moda_label} />
                    {!s.is_active && <Badge variant="secondary">Nonaktif</Badge>}
                  </div>
                </TableCell>
                <TableCell className="py-1 text-right tabular-nums">{s.jumlah_jadwal}</TableCell>
                <TableCell className="py-1">
                  <div className="flex justify-end">
                    <Button asChild variant="outline" size="xs"><Link href={`/pelaporan/jadwal-rutin/${s.id}`}><Eye />Detail</Link></Button>
                  </div>
                </TableCell>
              </TableRow>
            ))}
            {simpuls.length === 0 && (
              <TableRow className="hover:bg-transparent">
                <TableCell colSpan={3} className="py-6 text-center text-muted-foreground">Belum ada Simpul.</TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </div>
    </PengelolaanLayout>
  )
}
