import { useMemo, useState } from 'react'
import { Head, router } from '@inertiajs/react'
import { Pencil, Plus, Search } from 'lucide-react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/components/ui/alert-dialog'
import { Badge } from '@/components/ui/badge'
import FormTempat from '@/components/FormTempat'
import ModaBadge from '@/components/ModaBadge'
import ResponsiveModal from '@/components/ResponsiveModal'
import { Button, buttonVariants } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { cn } from '@/lib/utils'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'

const SEMUA = 'semua'

export default function Index({ tempats, modaOptions, wilayahOptions }) {
  const [cari, setCari] = useState('')
  const [moda, setModa] = useState(SEMUA)
  const [status, setStatus] = useState(SEMUA)
  const [konfirmasi, setKonfirmasi] = useState(null)
  const [tambah, setTambah] = useState(false)
  const [ubah, setUbah] = useState(null)

  const modaList = useMemo(() => [...new Map(tempats.map((t) => [t.moda, t.moda_label])).entries()], [tempats])
  const tampil = useMemo(() => {
    const q = cari.trim().toLowerCase()
    return tempats.filter((t) =>
      (moda === SEMUA || t.moda === moda) &&
      (status === SEMUA || t.is_active === (status === 'aktif')) &&
      (!q || [t.kode, t.nama, t.kabupaten_kota, t.provinsi].some((v) => v?.toLowerCase().includes(q))))
  }, [tempats, cari, moda, status])

  const kosong = tempats.length === 0 ? 'Belum ada Tempat.' : 'Tidak ada Tempat yang cocok.'

  const ubahStatus = (t) => router.patch(`/pelaporan/tempat/${t.id}/${t.is_active ? 'nonaktifkan' : 'aktifkan'}`, {}, { preserveScroll: true })
  const klikStatus = (t) => (t.is_active ? setKonfirmasi(t) : ubahStatus(t))

  return (
    <PengelolaanLayout title="Tempat">
      <Head title="Tempat" />
      <div className="mb-3 flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
        <div className="relative sm:w-64">
          <Search className="pointer-events-none absolute left-2.5 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
          <Input value={cari} onChange={(e) => setCari(e.target.value)} placeholder="Cari kode, nama, wilayah" aria-label="Cari tempat" className="pl-8 sm:h-8 sm:text-sm" />
        </div>
        <Select value={moda} onValueChange={setModa}>
          <SelectTrigger className="w-full sm:data-[size=default]:h-8 sm:w-40" aria-label="Filter moda"><SelectValue /></SelectTrigger>
          <SelectContent>
            <SelectItem value={SEMUA}>Semua moda</SelectItem>
            {modaList.map(([v, label]) => <SelectItem key={v} value={v}>{label}</SelectItem>)}
          </SelectContent>
        </Select>
        <Select value={status} onValueChange={setStatus}>
          <SelectTrigger className="w-full sm:data-[size=default]:h-8 sm:w-36" aria-label="Filter status"><SelectValue /></SelectTrigger>
          <SelectContent>
            <SelectItem value={SEMUA}>Semua status</SelectItem>
            <SelectItem value="aktif">Aktif</SelectItem>
            <SelectItem value="nonaktif">Nonaktif</SelectItem>
          </SelectContent>
        </Select>
        <span className="text-xs text-muted-foreground tabular-nums">{tampil.length} dari {tempats.length} tempat</span>
        <Button type="button" className="sm:ml-auto sm:h-8" onClick={() => setTambah(true)}>
          <Plus />Tambah Tempat
        </Button>
      </div>

      <ul className="flex flex-col gap-2 md:hidden">
        {tampil.map((t) => (
          <li key={t.id} className={cn('rounded-lg border bg-card p-3', !t.is_active && 'text-muted-foreground')}>
            <div className="flex items-start justify-between gap-2">
              <p className="min-w-0 font-medium">{t.nama}</p>
              <Badge variant={t.is_active ? 'default' : 'secondary'}>{t.is_active ? 'Aktif' : 'Nonaktif'}</Badge>
            </div>
            <div className="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm">
              <ModaBadge moda={t.moda} label={t.moda_label} />
              <span className="font-mono">{t.kode}</span>
            </div>
            <p className="mt-1 text-xs text-muted-foreground">{[t.kabupaten_kota, t.provinsi].filter(Boolean).join(', ')}</p>
            <div className="mt-3 grid grid-cols-2 gap-2">
              <Button type="button" variant="outline" size="sm" onClick={() => setUbah(t)}><Pencil />Ubah</Button>
              <Button type="button" variant="outline" size="sm" onClick={() => klikStatus(t)}>
                {t.is_active ? 'Nonaktifkan' : 'Aktifkan'}
              </Button>
            </div>
          </li>
        ))}
        {tampil.length === 0 && (
          <li className="rounded-lg border bg-card py-6 text-center text-sm text-muted-foreground">{kosong}</li>
        )}
      </ul>

      <div className="hidden max-h-[calc(100vh-14rem)] overflow-y-auto rounded-lg border bg-card md:block">
        <Table>
          <TableHeader className="sticky top-0 z-10 bg-muted">
            <TableRow className="hover:bg-transparent">
              <TableHead className="h-8">Kode</TableHead>
              <TableHead className="h-8">Nama</TableHead>
              <TableHead className="h-8">Moda</TableHead>
              <TableHead className="h-8">Kabupaten/Kota</TableHead>
              <TableHead className="h-8">Status</TableHead>
              <TableHead className="h-8"><span className="sr-only">Aksi</span></TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {tampil.map((t) => (
              <TableRow key={t.id} className={t.is_active ? '' : 'text-muted-foreground'}>
                <TableCell className="py-1 font-mono font-medium">{t.kode}</TableCell>
                <TableCell className="py-1">{t.nama}</TableCell>
                <TableCell className="py-1"><ModaBadge moda={t.moda} label={t.moda_label} /></TableCell>
                <TableCell className="py-1">
                  {t.kabupaten_kota}
                  {t.provinsi && <span className="text-xs text-muted-foreground">, {t.provinsi}</span>}
                </TableCell>
                <TableCell className="py-1"><Badge variant={t.is_active ? 'default' : 'secondary'}>{t.is_active ? 'Aktif' : 'Nonaktif'}</Badge></TableCell>
                <TableCell className="py-1">
                  <div className="flex justify-end gap-1">
                    <Button type="button" variant="ghost" size="xs" onClick={() => setUbah(t)}><Pencil />Ubah</Button>
                    <Button type="button" variant="outline" size="xs" onClick={() => klikStatus(t)}>
                      {t.is_active ? 'Nonaktifkan' : 'Aktifkan'}
                    </Button>
                  </div>
                </TableCell>
              </TableRow>
            ))}
            {tampil.length === 0 && (
              <TableRow className="hover:bg-transparent">
                <TableCell colSpan={6} className="py-6 text-center text-muted-foreground">{kosong}</TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </div>

      <ResponsiveModal open={tambah} onOpenChange={setTambah} title="Tambah Tempat" description="Isi data Tempat baru.">
        <FormTempat
          modaOptions={modaOptions}
          wilayahOptions={wilayahOptions}
          onSelesai={() => setTambah(false)}
          batal={<Button type="button" variant="outline" onClick={() => setTambah(false)}>Batal</Button>}
        />
      </ResponsiveModal>

      <ResponsiveModal open={!!ubah} onOpenChange={(o) => !o && setUbah(null)} title="Ubah Tempat" description={ubah ? `Ubah data ${ubah.nama}.` : undefined}>
        {ubah && (
          <FormTempat
            key={ubah.id}
            tempat={ubah}
            modaOptions={modaOptions}
            wilayahOptions={wilayahOptions}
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
