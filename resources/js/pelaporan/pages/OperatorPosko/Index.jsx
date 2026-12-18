import { useEffect, useRef, useState } from 'react'
import { Head, router } from '@inertiajs/react'
import { KeyRound, Pencil, Plus, Search } from 'lucide-react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/components/ui/alert-dialog'
import { Badge } from '@/components/ui/badge'
import { Button, buttonVariants } from '@/components/ui/button'
import FormAkun from '@/components/FormAkun'
import FormUbahOperatorPosko from '@/components/FormUbahOperatorPosko'
import FormResetPassword from '@/components/FormResetPassword'
import ResponsiveModal from '@/components/ResponsiveModal'
import { Input } from '@/components/ui/input'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import { cn } from '@/lib/utils'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'

export default function Index({ operators, wilayahOptions, filters }) {
  const [konfirmasi, setKonfirmasi] = useState(null)
  const [tambah, setTambah] = useState(false)
  const [reset, setReset] = useState(null)
  const [ubah, setUbah] = useState(null)
  const [q, setQ] = useState(filters.q)
  const awal = useRef(true)

  const saring = (baru) => {
    const query = { q: baru.q, status: baru.status }
    if (!query.q) delete query.q
    if (query.status === 'semua') delete query.status
    router.get('/pelaporan/operator-posko', query, { preserveScroll: true, preserveState: true, replace: true })
  }

  useEffect(() => {
    if (awal.current) { awal.current = false; return }
    const t = setTimeout(() => saring({ q: q.trim(), status: filters.status }), 300)
    return () => clearTimeout(t)
  }, [q])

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

      <div className="mb-3 flex flex-col gap-2 sm:flex-row">
        <div className="relative sm:max-w-xs sm:flex-1">
          <Search className="pointer-events-none absolute left-2.5 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" aria-hidden="true" />
          <Input type="search" aria-label="Cari nama, username, atau wilayah" placeholder="Cari nama, username, atau wilayah" className="pl-8" value={q} onChange={(e) => setQ(e.target.value)} />
        </div>
        <Select value={filters.status} onValueChange={(v) => saring({ q: q.trim(), status: v })}>
          <SelectTrigger aria-label="Status akun" className="w-full sm:w-40"><SelectValue /></SelectTrigger>
          <SelectContent>
            <SelectItem value="semua">Semua status</SelectItem>
            <SelectItem value="aktif">Aktif</SelectItem>
            <SelectItem value="nonaktif">Nonaktif</SelectItem>
          </SelectContent>
        </Select>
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
          <li className="rounded-lg border bg-card py-6 text-center text-sm text-muted-foreground">{filters.q || filters.status !== 'semua' ? 'Tidak ada Operator Posko yang cocok.' : 'Belum ada Operator Posko.'}</li>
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
                <TableCell colSpan={5} className="py-6 text-center text-muted-foreground">{filters.q || filters.status !== 'semua' ? 'Tidak ada Operator Posko yang cocok.' : 'Belum ada Operator Posko.'}</TableCell>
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
