import { useState } from 'react'
import { Head, router } from '@inertiajs/react'
import { KeyRound, Pencil, Plus } from 'lucide-react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/components/ui/alert-dialog'
import { Badge } from '@/components/ui/badge'
import { Button, buttonVariants } from '@/components/ui/button'
import FormAkun from '@/components/FormAkun'
import FormUbahOperatorPosko from '@/components/FormUbahOperatorPosko'
import FormResetPassword from '@/components/FormResetPassword'
import ResponsiveModal from '@/components/ResponsiveModal'
import { cn } from '@/lib/utils'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'

export default function Index({ operators, wilayahOptions }) {
  const [konfirmasi, setKonfirmasi] = useState(null)
  const [tambah, setTambah] = useState(false)
  const [reset, setReset] = useState(null)
  const [ubah, setUbah] = useState(null)

  const ubahStatus = (op) => router.patch(`/pelaporan/operator/${op.id}/${op.is_active ? 'nonaktifkan' : 'aktifkan'}`, {}, { preserveScroll: true })
  const toggle = (op) => (op.is_active ? setKonfirmasi(op) : ubahStatus(op))

  return (
    <PengelolaanLayout title="Operator Posko">
      <Head title="Operator Posko" />
      <div className="mb-3 flex flex-col gap-2 sm:flex-row sm:items-center">
        <span className="text-xs text-muted-foreground tabular-nums">{operators.length} operator</span>
        <Button type="button" className="sm:ml-auto sm:h-8" onClick={() => setTambah(true)}>
          <Plus />Tambah Operator Posko
        </Button>
      </div>

      <ul className="flex flex-col gap-2 md:hidden">
        {operators.map((op) => (
          <li key={op.id} className={cn('rounded-lg border bg-card p-3', !op.is_active && 'text-muted-foreground')}>
            <div className="flex items-start justify-between gap-2">
              <p className="min-w-0 font-medium">{op.name}</p>
              <Badge variant={op.is_active ? 'default' : 'secondary'}>{op.is_active ? 'Aktif' : 'Nonaktif'}</Badge>
            </div>
            <p className="mt-1 text-sm">{op.username}</p>
            <p className="text-sm text-muted-foreground">{op.kabupaten_kota}</p>
            <div className="mt-3 grid grid-cols-2 gap-2">
              <Button type="button" variant="outline" size="sm" className="col-span-2" onClick={() => setUbah(op)}><Pencil />Ubah</Button>
              <Button type="button" variant="outline" size="sm" onClick={() => setReset(op)}><KeyRound />Atur ulang password</Button>
              <Button type="button" variant="outline" size="sm" onClick={() => toggle(op)}>{op.is_active ? 'Nonaktifkan' : 'Aktifkan'}</Button>
            </div>
          </li>
        ))}
        {operators.length === 0 && (
          <li className="rounded-lg border bg-card py-6 text-center text-sm text-muted-foreground">Belum ada Operator Posko.</li>
        )}
      </ul>

      <div className="hidden max-h-[calc(100vh-14rem)] overflow-y-auto rounded-lg border bg-card md:block">
        <Table>
          <TableHeader className="sticky top-0 z-10 bg-muted">
            <TableRow className="hover:bg-transparent">
              <TableHead className="h-8">Nama</TableHead>
              <TableHead className="h-8">Username</TableHead>
              <TableHead className="h-8">Kabupaten/Kota</TableHead>
              <TableHead className="h-8">Status</TableHead>
              <TableHead className="h-8"><span className="sr-only">Aksi</span></TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {operators.map((op) => (
              <TableRow key={op.id} className={op.is_active ? '' : 'text-muted-foreground'}>
                <TableCell className="py-1 font-medium">{op.name}</TableCell>
                <TableCell className="py-1">{op.username}</TableCell>
                <TableCell className="py-1">{op.kabupaten_kota}</TableCell>
                <TableCell className="py-1"><Badge variant={op.is_active ? 'default' : 'secondary'}>{op.is_active ? 'Aktif' : 'Nonaktif'}</Badge></TableCell>
                <TableCell className="py-1">
                  <div className="flex justify-end gap-1">
                    <Button type="button" variant="ghost" size="xs" onClick={() => setUbah(op)}><Pencil />Ubah</Button>
                    <Button type="button" variant="ghost" size="xs" onClick={() => setReset(op)}><KeyRound />Atur ulang password</Button>
                    <Button type="button" variant="outline" size="xs" onClick={() => toggle(op)}>{op.is_active ? 'Nonaktifkan' : 'Aktifkan'}</Button>
                  </div>
                </TableCell>
              </TableRow>
            ))}
            {operators.length === 0 && (
              <TableRow className="hover:bg-transparent">
                <TableCell colSpan={5} className="py-6 text-center text-muted-foreground">Belum ada Operator Posko.</TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </div>

      <ResponsiveModal open={tambah} onOpenChange={setTambah} title="Tambah Operator Posko" description="Akun baru untuk satu kabupaten/kota.">
        <FormAkun
          action="/pelaporan/operator-posko"
          wilayahOptions={wilayahOptions}
          onSelesai={() => setTambah(false)}
          batal={<Button type="button" variant="outline" onClick={() => setTambah(false)}>Batal</Button>}
        />
      </ResponsiveModal>

      <ResponsiveModal open={!!ubah} onOpenChange={(o) => !o && setUbah(null)} title="Ubah Operator Posko" description={ubah ? `Akun ${ubah.username}.` : undefined}>
        {ubah && (
          <FormUbahOperatorPosko
            key={ubah.id}
            operator={ubah}
            wilayahOptions={wilayahOptions}
            onSelesai={() => setUbah(null)}
            batal={<Button type="button" variant="outline" onClick={() => setUbah(null)}>Batal</Button>}
          />
        )}
      </ResponsiveModal>

      <ResponsiveModal open={!!reset} onOpenChange={(o) => !o && setReset(null)} title="Atur ulang password" description={reset ? `Password baru untuk ${reset.username}.` : undefined}>
        {reset && (
          <FormResetPassword
            key={reset.id}
            action={`/pelaporan/operator/${reset.id}/reset-password`}
            onSelesai={() => setReset(null)}
            batal={<Button type="button" variant="outline" onClick={() => setReset(null)}>Batal</Button>}
          />
        )}
      </ResponsiveModal>

      <AlertDialog open={!!konfirmasi} onOpenChange={(o) => !o && setKonfirmasi(null)}>
        <AlertDialogContent>
          <AlertDialogHeader>
            <AlertDialogTitle>Nonaktifkan akun {konfirmasi?.username}?</AlertDialogTitle>
            <AlertDialogDescription>Operator tidak bisa masuk sampai akun diaktifkan kembali.</AlertDialogDescription>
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
