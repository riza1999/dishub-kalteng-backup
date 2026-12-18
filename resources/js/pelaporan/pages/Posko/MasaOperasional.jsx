import { useState } from 'react'
import { Head, Link, router } from '@inertiajs/react'
import { ArrowLeft, Pencil, Plus, Trash2 } from 'lucide-react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/components/ui/alert-dialog'
import FormMasaOperasional from '@/components/FormMasaOperasional'
import ResponsiveModal from '@/components/ResponsiveModal'
import { Button, buttonVariants } from '@/components/ui/button'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'

const tanggal = (iso) =>
  new Date(`${iso}T00:00:00`).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })

const lamaHari = (m) => Math.round((new Date(m.sampai) - new Date(m.dari)) / 86400000) + 1

export default function MasaOperasional({ posko, masas, errors }) {
  const [tambah, setTambah] = useState(false)
  const [ubah, setUbah] = useState(null)
  const [konfirmasi, setKonfirmasi] = useState(null)

  const hapus = (m) => router.delete(`/pelaporan/kelola-posko/${posko.id}/masa-operasional/${m.id}`, { preserveScroll: true })

  return (
    <PengelolaanLayout title="Masa Operasional">
      <Head title={`Masa Operasional ${posko.nama}`} />
      {errors?.masa && <p role="alert" className="mb-3 rounded-md border border-destructive/40 p-3 text-sm text-destructive">{errors.masa}</p>}
      <div className="mb-3 flex flex-col gap-2 sm:flex-row sm:items-center">
        <Button asChild variant="ghost" size="sm" className="self-start sm:-ml-2">
          <Link href="/pelaporan/kelola-posko"><ArrowLeft />Daftar Posko</Link>
        </Button>
        <div className="min-w-0">
          <h2 className="truncate font-medium">{posko.nama}</h2>
          <p className="text-xs text-muted-foreground">{posko.kabupaten_kota} · {masas.length} Masa Operasional</p>
        </div>
        <Button type="button" className="sm:ml-auto sm:h-8" onClick={() => setTambah(true)}>
          <Plus />Tambah Masa Operasional
        </Button>
      </div>

      <ul className="flex flex-col gap-2 md:hidden">
        {masas.map((m) => (
          <li key={m.id} className="rounded-lg border bg-card p-3">
            <p className="font-medium">{tanggal(m.dari)} s.d. {tanggal(m.sampai)}</p>
            <p className="mt-0.5 text-xs text-muted-foreground tabular-nums">{lamaHari(m)} hari</p>
            <div className="mt-3 grid grid-cols-2 gap-2">
              <Button type="button" variant="outline" size="sm" onClick={() => setUbah(m)}><Pencil />Ubah</Button>
              <Button type="button" variant="outline" size="sm" onClick={() => setKonfirmasi(m)}><Trash2 />Hapus</Button>
            </div>
          </li>
        ))}
        {masas.length === 0 && <li className="rounded-lg border bg-card py-6 text-center text-sm text-muted-foreground">Belum ada Masa Operasional.</li>}
      </ul>

      <div className="hidden overflow-hidden rounded-lg border bg-card md:block">
        <Table>
          <TableHeader className="bg-muted">
            <TableRow className="hover:bg-transparent">
              <TableHead className="h-8">Mulai</TableHead>
              <TableHead className="h-8">Selesai</TableHead>
              <TableHead className="h-8">Lama</TableHead>
              <TableHead className="h-8"><span className="sr-only">Aksi</span></TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {masas.map((m) => (
              <TableRow key={m.id}>
                <TableCell className="py-1 font-medium">{tanggal(m.dari)}</TableCell>
                <TableCell className="py-1 font-medium">{tanggal(m.sampai)}</TableCell>
                <TableCell className="py-1 tabular-nums">{lamaHari(m)} hari</TableCell>
                <TableCell className="py-1">
                  <div className="flex justify-end gap-1">
                    <Button type="button" variant="ghost" size="xs" onClick={() => setUbah(m)}><Pencil />Ubah</Button>
                    <Button type="button" variant="outline" size="xs" onClick={() => setKonfirmasi(m)}><Trash2 />Hapus</Button>
                  </div>
                </TableCell>
              </TableRow>
            ))}
            {masas.length === 0 && (
              <TableRow className="hover:bg-transparent">
                <TableCell colSpan={4} className="py-6 text-center text-muted-foreground">Belum ada Masa Operasional.</TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </div>

      <ResponsiveModal open={tambah} onOpenChange={setTambah} title="Tambah Masa Operasional" description={`Rentang tanggal ${posko.nama} buka.`}>
        <FormMasaOperasional posko={posko} onSelesai={() => setTambah(false)} batal={<Button type="button" variant="outline" onClick={() => setTambah(false)}>Batal</Button>} />
      </ResponsiveModal>

      <ResponsiveModal open={!!ubah} onOpenChange={(o) => !o && setUbah(null)} title="Ubah Masa Operasional" description={`Rentang tanggal ${posko.nama} buka.`}>
        {ubah && (
          <FormMasaOperasional key={ubah.id} posko={posko} masa={ubah} onSelesai={() => setUbah(null)} batal={<Button type="button" variant="outline" onClick={() => setUbah(null)}>Batal</Button>} />
        )}
      </ResponsiveModal>

      <AlertDialog open={!!konfirmasi} onOpenChange={(o) => !o && setKonfirmasi(null)}>
        <AlertDialogContent>
          <AlertDialogHeader>
            <AlertDialogTitle>Hapus Masa Operasional ini?</AlertDialogTitle>
            <AlertDialogDescription>{konfirmasi && `${tanggal(konfirmasi.dari)} s.d. ${tanggal(konfirmasi.sampai)} akan dihapus dari ${posko.nama}.`}</AlertDialogDescription>
          </AlertDialogHeader>
          <AlertDialogFooter>
            <AlertDialogCancel>Batal</AlertDialogCancel>
            <AlertDialogAction className={buttonVariants({ variant: 'destructive' })} onClick={() => { hapus(konfirmasi); setKonfirmasi(null) }}>Hapus</AlertDialogAction>
          </AlertDialogFooter>
        </AlertDialogContent>
      </AlertDialog>
    </PengelolaanLayout>
  )
}
