import { useMemo, useState } from 'react'
import { Head, Link, router } from '@inertiajs/react'
import { Pencil, Plus, Search, Users } from 'lucide-react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/components/ui/alert-dialog'
import { Badge } from '@/components/ui/badge'
import FormSimpul from '@/components/FormSimpul'
import ModaBadge from '@/components/ModaBadge'
import ResponsiveModal from '@/components/ResponsiveModal'
import { Button, buttonVariants } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { cn } from '@/lib/utils'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'

const SEMUA = 'semua'

export default function Index({ simpuls, modaOptions, wilayahOptions, tempatOptions }) {
  const [cari, setCari] = useState('')
  const [moda, setModa] = useState(SEMUA)
  const [konfirmasi, setKonfirmasi] = useState(null)
  const [tambah, setTambah] = useState(false)
  const [ubah, setUbah] = useState(null)

  const modaList = useMemo(() => [...new Map(simpuls.map((s) => [s.moda, s.moda_label])).entries()], [simpuls])

  const tampil = useMemo(() => {
    const q = cari.trim().toLowerCase()
    return simpuls.filter((s) =>
      (moda === SEMUA || s.moda === moda) &&
      (!q || [s.nama, s.tempat, s.kabupaten_kota, s.provinsi].some((v) => v?.toLowerCase().includes(q))))
  }, [simpuls, cari, moda])

  const ubahStatus = (s) => router.patch(`/pelaporan/simpul/${s.id}/${s.is_active ? 'nonaktifkan' : 'aktifkan'}`, {}, { preserveScroll: true })

  return (
    <PengelolaanLayout title="Simpul">
      <Head title="Simpul" />
      <div className="mb-3 flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
        <div className="relative sm:w-64">
          <Search className="pointer-events-none absolute left-2.5 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
          <Input value={cari} onChange={(e) => setCari(e.target.value)} placeholder="Cari simpul, tempat, wilayah" aria-label="Cari simpul" className="pl-8 sm:h-8 sm:text-sm" />
        </div>
        <Select value={moda} onValueChange={setModa}>
          <SelectTrigger className="w-full sm:data-[size=default]:h-8 sm:w-40" aria-label="Filter moda"><SelectValue /></SelectTrigger>
          <SelectContent>
            <SelectItem value={SEMUA}>Semua moda</SelectItem>
            {modaList.map(([v, label]) => <SelectItem key={v} value={v}>{label}</SelectItem>)}
          </SelectContent>
        </Select>
        <span className="text-xs text-muted-foreground tabular-nums">{tampil.length} dari {simpuls.length} simpul</span>
        <Button type="button" className="sm:ml-auto sm:h-8" onClick={() => setTambah(true)}>
          <Plus />Tambah Simpul
        </Button>
      </div>

      <ul className="flex flex-col gap-2 md:hidden">
        {tampil.map((s) => (
          <li key={s.id} className={cn('rounded-lg border bg-card p-3', !s.is_active && 'text-muted-foreground')}>
            <div className="flex items-start justify-between gap-2">
              <p className="min-w-0 font-medium">{s.nama}</p>
              <Badge variant={s.is_active ? 'default' : 'secondary'}>{s.is_active ? 'Aktif' : 'Nonaktif'}</Badge>
            </div>
            <div className="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm">
              <ModaBadge moda={s.moda} label={s.moda_label} />
              <span>{s.tempat ?? '-'}</span>
            </div>
            <p className="mt-1 text-xs text-muted-foreground">{[s.kabupaten_kota, s.provinsi].filter(Boolean).join(', ')}</p>
            <div className="mt-3 grid grid-cols-3 gap-2">
              <Button asChild variant="outline" size="sm"><Link href={`/pelaporan/simpul/${s.id}/operator`}><Users />Operator</Link></Button>
              <Button type="button" variant="outline" size="sm" onClick={() => setUbah(s)}><Pencil />Ubah</Button>
              <Button type="button" variant="outline" size="sm" onClick={() => (s.is_active ? setKonfirmasi(s) : ubahStatus(s))}>
                {s.is_active ? 'Nonaktifkan' : 'Aktifkan'}
              </Button>
            </div>
          </li>
        ))}
        {tampil.length === 0 && (
          <li className="rounded-lg border bg-card py-6 text-center text-sm text-muted-foreground">
            {simpuls.length === 0 ? 'Belum ada Simpul.' : 'Tidak ada Simpul yang cocok.'}
          </li>
        )}
      </ul>

      <div className="hidden max-h-[calc(100vh-14rem)] overflow-y-auto rounded-lg border bg-card md:block">
        <Table>
          <TableHeader className="sticky top-0 z-10 bg-muted">
            <TableRow className="hover:bg-transparent">
              <TableHead className="h-8">Nama</TableHead>
              <TableHead className="h-8">Moda</TableHead>
              <TableHead className="h-8">Tempat</TableHead>
              <TableHead className="h-8">Wilayah</TableHead>
              <TableHead className="h-8">Status</TableHead>
              <TableHead className="h-8"><span className="sr-only">Aksi</span></TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {tampil.map((s) => (
              <TableRow key={s.id} className={s.is_active ? '' : 'text-muted-foreground'}>
                <TableCell className="py-1 font-medium">{s.nama}</TableCell>
                <TableCell className="py-1"><ModaBadge moda={s.moda} label={s.moda_label} /></TableCell>
                <TableCell className="py-1">{s.tempat ?? '-'}</TableCell>
                <TableCell className="py-1">
                  {s.kabupaten_kota}
                  {s.provinsi && <span className="text-xs text-muted-foreground">, {s.provinsi}</span>}
                </TableCell>
                <TableCell className="py-1"><Badge variant={s.is_active ? 'default' : 'secondary'}>{s.is_active ? 'Aktif' : 'Nonaktif'}</Badge></TableCell>
                <TableCell className="py-1">
                  <div className="flex justify-end gap-1">
                    <Button asChild variant="ghost" size="xs"><Link href={`/pelaporan/simpul/${s.id}/operator`}><Users />Operator</Link></Button>
                    <Button type="button" variant="ghost" size="xs" onClick={() => setUbah(s)}><Pencil />Ubah</Button>
                    <Button
                      type="button"
                      variant="outline"
                      size="xs"
                      onClick={() => (s.is_active ? setKonfirmasi(s) : ubahStatus(s))}
                    >
                      {s.is_active ? 'Nonaktifkan' : 'Aktifkan'}
                    </Button>
                  </div>
                </TableCell>
              </TableRow>
            ))}
            {tampil.length === 0 && (
              <TableRow className="hover:bg-transparent">
                <TableCell colSpan={6} className="py-6 text-center text-muted-foreground">
                  {simpuls.length === 0 ? 'Belum ada Simpul.' : 'Tidak ada Simpul yang cocok.'}
                </TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </div>

      <ResponsiveModal open={tambah} onOpenChange={setTambah} title="Tambah Simpul" description="Isi data Simpul baru.">
        <FormSimpul
          modaOptions={modaOptions}
          wilayahOptions={wilayahOptions}
          tempatOptions={tempatOptions}
          onSelesai={() => setTambah(false)}
          batal={<Button type="button" variant="outline" onClick={() => setTambah(false)}>Batal</Button>}
        />
      </ResponsiveModal>

      <ResponsiveModal open={!!ubah} onOpenChange={(o) => !o && setUbah(null)} title="Ubah Simpul" description={ubah ? `Ubah data ${ubah.nama}.` : undefined}>
        {ubah && (
          <FormSimpul
            key={ubah.id}
            simpul={ubah}
            modaOptions={modaOptions}
            wilayahOptions={wilayahOptions}
            tempatOptions={tempatOptions}
            onSelesai={() => setUbah(null)}
            batal={<Button type="button" variant="outline" onClick={() => setUbah(null)}>Batal</Button>}
          />
        )}
      </ResponsiveModal>

      <AlertDialog open={!!konfirmasi} onOpenChange={(o) => !o && setKonfirmasi(null)}>
        <AlertDialogContent>
          <AlertDialogHeader>
            <AlertDialogTitle>Nonaktifkan {konfirmasi?.nama}?</AlertDialogTitle>
            <AlertDialogDescription>Data laporan lama tetap tersimpan.</AlertDialogDescription>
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
