import { useState } from 'react'
import { Head, router } from '@inertiajs/react'
import { Pencil, Plus, Trash2 } from 'lucide-react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/components/ui/alert-dialog'
import FormPeriode from '@/components/FormPeriode'
import ResponsiveModal from '@/components/ResponsiveModal'
import { Button, buttonVariants } from '@/components/ui/button'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'

const tanggal = (iso) =>
  new Date(`${iso}T00:00:00`).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })

export default function Index({ periodes }) {
  const [tambah, setTambah] = useState(false)
  const [ubah, setUbah] = useState(null)
  const [konfirmasi, setKonfirmasi] = useState(null)

  const hapus = (p) => router.delete(`/pelaporan/periode/${p.id}`, { preserveScroll: true })

  return (
    <PengelolaanLayout title="Periode Pemantauan">
      <Head title="Periode Pemantauan" />
      <div className="mb-3 flex flex-col gap-2 sm:flex-row sm:items-center">
        <span className="text-xs text-muted-foreground tabular-nums">{periodes.length} periode</span>
        <Button type="button" className="sm:ml-auto sm:h-8" onClick={() => setTambah(true)}>
          <Plus />Tambah Periode
        </Button>
      </div>

      <ul className="flex flex-col gap-2 md:hidden">
        {periodes.map((p) => (
          <li key={p.id} className="rounded-lg border bg-card p-3">
            <p className="font-medium">{p.nama}</p>
            <p className="mt-1 text-sm">{tanggal(p.dari)} – {tanggal(p.sampai)}</p>
            <p className="mt-1 text-xs text-muted-foreground">Hari-H {tanggal(p.hari_h)}</p>
            <p className="text-xs text-muted-foreground">Pembanding: {p.pembanding ?? '—'}</p>
            <div className="mt-3 grid grid-cols-2 gap-2">
              <Button type="button" variant="outline" size="sm" onClick={() => setUbah(p)}><Pencil />Ubah</Button>
              <Button type="button" variant="outline" size="sm" onClick={() => setKonfirmasi(p)}><Trash2 />Hapus</Button>
            </div>
          </li>
        ))}
        {periodes.length === 0 && (
          <li className="rounded-lg border bg-card py-6 text-center text-sm text-muted-foreground">Belum ada Periode Pemantauan.</li>
        )}
      </ul>

      <div className="hidden max-h-[calc(100vh-14rem)] overflow-y-auto rounded-lg border bg-card md:block">
        <Table>
          <TableHeader className="sticky top-0 z-10 bg-muted">
            <TableRow className="hover:bg-transparent">
              <TableHead className="h-8">Nama</TableHead>
              <TableHead className="h-8">Mulai</TableHead>
              <TableHead className="h-8">Selesai</TableHead>
              <TableHead className="h-8">Hari-H</TableHead>
              <TableHead className="h-8">Periode Pembanding</TableHead>
              <TableHead className="h-8"><span className="sr-only">Aksi</span></TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {periodes.map((p) => (
              <TableRow key={p.id}>
                <TableCell className="py-1 font-medium">{p.nama}</TableCell>
                <TableCell className="py-1">{tanggal(p.dari)}</TableCell>
                <TableCell className="py-1">{tanggal(p.sampai)}</TableCell>
                <TableCell className="py-1">{tanggal(p.hari_h)}</TableCell>
                <TableCell className="py-1">{p.pembanding ?? '—'}</TableCell>
                <TableCell className="py-1">
                  <div className="flex justify-end gap-1">
                    <Button type="button" variant="ghost" size="xs" onClick={() => setUbah(p)}><Pencil />Ubah</Button>
                    <Button type="button" variant="outline" size="xs" onClick={() => setKonfirmasi(p)}>Hapus</Button>
                  </div>
                </TableCell>
              </TableRow>
            ))}
            {periodes.length === 0 && (
              <TableRow className="hover:bg-transparent">
                <TableCell colSpan={6} className="py-6 text-center text-muted-foreground">Belum ada Periode Pemantauan.</TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </div>

      <ResponsiveModal open={tambah} onOpenChange={setTambah} title="Tambah Periode Pemantauan" description="Isi data Periode baru.">
        <FormPeriode
          kandidatPembanding={periodes}
          onSelesai={() => setTambah(false)}
          batal={<Button type="button" variant="outline" onClick={() => setTambah(false)}>Batal</Button>}
        />
      </ResponsiveModal>

      <ResponsiveModal open={!!ubah} onOpenChange={(o) => !o && setUbah(null)} title="Ubah Periode Pemantauan" description={ubah ? `Ubah data ${ubah.nama}.` : undefined}>
        {ubah && (
          <FormPeriode
            key={ubah.id}
            periode={ubah}
            kandidatPembanding={periodes}
            onSelesai={() => setUbah(null)}
            batal={<Button type="button" variant="outline" onClick={() => setUbah(null)}>Batal</Button>}
          />
        )}
      </ResponsiveModal>

      <AlertDialog open={!!konfirmasi} onOpenChange={(o) => !o && setKonfirmasi(null)}>
        <AlertDialogContent>
          <AlertDialogHeader>
            <AlertDialogTitle>Hapus Periode Pemantauan &ldquo;{konfirmasi?.nama}&rdquo;?</AlertDialogTitle>
            <AlertDialogDescription>Data laporan tidak terpengaruh.</AlertDialogDescription>
          </AlertDialogHeader>
          <AlertDialogFooter>
            <AlertDialogCancel>Batal</AlertDialogCancel>
            <AlertDialogAction className={buttonVariants({ variant: 'destructive' })} onClick={() => { hapus(konfirmasi); setKonfirmasi(null) }}>
              Hapus
            </AlertDialogAction>
          </AlertDialogFooter>
        </AlertDialogContent>
      </AlertDialog>
    </PengelolaanLayout>
  )
}
