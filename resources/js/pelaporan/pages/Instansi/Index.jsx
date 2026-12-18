import { useState } from 'react'
import { Head, router } from '@inertiajs/react'
import { Pencil, Plus } from 'lucide-react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/components/ui/alert-dialog'
import { Badge } from '@/components/ui/badge'
import FormInstansi from '@/components/FormInstansi'
import ResponsiveModal from '@/components/ResponsiveModal'
import { Button, buttonVariants } from '@/components/ui/button'
import { cn } from '@/lib/utils'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'

export default function Index({ instansis, urutanBerikutnya }) {
  const [konfirmasi, setKonfirmasi] = useState(null)
  const [tambah, setTambah] = useState(false)
  const [ubah, setUbah] = useState(null)

  const ubahStatus = (i) => router.patch(`/pelaporan/instansi/${i.id}/${i.is_active ? 'nonaktifkan' : 'aktifkan'}`, {}, { preserveScroll: true })
  const klikStatus = (i) => (i.is_active ? setKonfirmasi(i) : ubahStatus(i))

  return (
    <PengelolaanLayout title="Instansi">
      <Head title="Instansi" />
      <div className="mb-3 flex items-center gap-2">
        <span className="text-xs text-muted-foreground tabular-nums">{instansis.length} instansi</span>
        <Button type="button" className="ml-auto sm:h-8" onClick={() => setTambah(true)}>
          <Plus />Tambah Instansi
        </Button>
      </div>

      <ul className="flex flex-col gap-2 md:hidden">
        {instansis.map((i) => (
          <li key={i.id} className={cn('rounded-lg border bg-card p-3', !i.is_active && 'text-muted-foreground')}>
            <div className="flex items-start justify-between gap-2">
              <p className="min-w-0 font-medium">{i.nama}</p>
              <Badge variant={i.is_active ? 'default' : 'secondary'}>{i.is_active ? 'Aktif' : 'Nonaktif'}</Badge>
            </div>
            <p className="mt-1 text-xs text-muted-foreground">Urutan {i.urutan}</p>
            <div className="mt-3 grid grid-cols-2 gap-2">
              <Button type="button" variant="outline" size="sm" onClick={() => setUbah(i)}><Pencil />Ubah</Button>
              <Button type="button" variant="outline" size="sm" onClick={() => klikStatus(i)}>
                {i.is_active ? 'Nonaktifkan' : 'Aktifkan'}
              </Button>
            </div>
          </li>
        ))}
        {instansis.length === 0 && (
          <li className="rounded-lg border bg-card py-6 text-center text-sm text-muted-foreground">Belum ada Instansi.</li>
        )}
      </ul>

      <div className="hidden max-h-[calc(100vh-14rem)] overflow-y-auto rounded-lg border bg-card md:block">
        <Table>
          <TableHeader className="sticky top-0 z-10 bg-muted">
            <TableRow className="hover:bg-transparent">
              <TableHead className="h-8 w-24">Urutan</TableHead>
              <TableHead className="h-8">Nama</TableHead>
              <TableHead className="h-8">Status</TableHead>
              <TableHead className="h-8"><span className="sr-only">Aksi</span></TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {instansis.map((i) => (
              <TableRow key={i.id} className={i.is_active ? '' : 'text-muted-foreground'}>
                <TableCell className="py-1 tabular-nums">{i.urutan}</TableCell>
                <TableCell className="py-1 font-medium">{i.nama}</TableCell>
                <TableCell className="py-1"><Badge variant={i.is_active ? 'default' : 'secondary'}>{i.is_active ? 'Aktif' : 'Nonaktif'}</Badge></TableCell>
                <TableCell className="py-1">
                  <div className="flex justify-end gap-1">
                    <Button type="button" variant="ghost" size="xs" onClick={() => setUbah(i)}><Pencil />Ubah</Button>
                    <Button type="button" variant="outline" size="xs" onClick={() => klikStatus(i)}>
                      {i.is_active ? 'Nonaktifkan' : 'Aktifkan'}
                    </Button>
                  </div>
                </TableCell>
              </TableRow>
            ))}
            {instansis.length === 0 && (
              <TableRow className="hover:bg-transparent">
                <TableCell colSpan={4} className="py-6 text-center text-muted-foreground">Belum ada Instansi.</TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </div>

      <ResponsiveModal open={tambah} onOpenChange={setTambah} title="Tambah Instansi" description="Isi data Instansi baru.">
        <FormInstansi
          urutanBerikutnya={urutanBerikutnya}
          onSelesai={() => setTambah(false)}
          batal={<Button type="button" variant="outline" onClick={() => setTambah(false)}>Batal</Button>}
        />
      </ResponsiveModal>

      <ResponsiveModal open={!!ubah} onOpenChange={(o) => !o && setUbah(null)} title="Ubah Instansi" description={ubah ? `Ubah data ${ubah.nama}.` : undefined}>
        {ubah && (
          <FormInstansi
            key={ubah.id}
            instansi={ubah}
            onSelesai={() => setUbah(null)}
            batal={<Button type="button" variant="outline" onClick={() => setUbah(null)}>Batal</Button>}
          />
        )}
      </ResponsiveModal>

      <AlertDialog open={!!konfirmasi} onOpenChange={(o) => !o && setKonfirmasi(null)}>
        <AlertDialogContent>
          <AlertDialogHeader>
            <AlertDialogTitle>Nonaktifkan {konfirmasi?.nama}?</AlertDialogTitle>
            <AlertDialogDescription>Laporan Posko lama tetap menampilkan Instansi ini.</AlertDialogDescription>
          </AlertDialogHeader>
          <AlertDialogFooter>
            <AlertDialogCancel>Batal</AlertDialogCancel>
            <AlertDialogAction className={buttonVariants({ variant: 'destructive' })} onClick={() => { ubahStatus(konfirmasi); setKonfirmasi(null) }}>
              Nonaktifkan
            </AlertDialogAction>
          </AlertDialogFooter>
        </AlertDialogContent>
      </AlertDialog>
    </PengelolaanLayout>
  )
}
