import { useMemo, useState } from 'react'
import { Head, Link, router } from '@inertiajs/react'
import { CalendarRange, Pencil, Plus, Search } from 'lucide-react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/components/ui/alert-dialog'
import { Badge } from '@/components/ui/badge'
import FormPosko from '@/components/FormPosko'
import BukaLaporanPosko from '@/components/BukaLaporanPosko'
import ResponsiveModal from '@/components/ResponsiveModal'
import { Button, buttonVariants } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import { cn } from '@/lib/utils'

const SEMUA = 'semua'

export default function Index({ poskos, hariIni, bisaPilihDaerah, daerah, filters, wilayahOptions }) {
  const [cari, setCari] = useState('')
  const [konfirmasi, setKonfirmasi] = useState(null)
  const [tambah, setTambah] = useState(false)
  const [ubah, setUbah] = useState(null)

  const kabupatenList = useMemo(() => wilayahOptions.flatMap((p) => p.kabupaten_kotas), [wilayahOptions])

  const tampil = useMemo(() => {
    const q = cari.trim().toLowerCase()
    return poskos.filter((p) => !q || [p.nama, p.keterangan_lokasi, p.kabupaten_kota].some((v) => v?.toLowerCase().includes(q)))
  }, [poskos, cari])

  const filterDaerah = (v) =>
    router.get('/pelaporan/kelola-posko', v === SEMUA ? {} : { kabupaten_kota_id: v }, { preserveState: true, preserveScroll: true })

  const ubahStatus = (p) => router.patch(`/pelaporan/kelola-posko/${p.id}/${p.is_active ? 'nonaktifkan' : 'aktifkan'}`, {}, { preserveScroll: true })

  const aksiStatus = (p) => (p.is_active ? setKonfirmasi(p) : ubahStatus(p))

  return (
    <PengelolaanLayout title="Posko">
      <Head title="Posko" />
      <div className="mb-3 flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
        <div className="relative sm:w-64">
          <Search className="pointer-events-none absolute left-2.5 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
          <Input value={cari} onChange={(e) => setCari(e.target.value)} placeholder="Cari nama atau lokasi Posko" aria-label="Cari Posko" className="pl-8 sm:h-8 sm:text-sm" />
        </div>
        {bisaPilihDaerah ? (
          <Select value={filters.kabupaten_kota_id ? String(filters.kabupaten_kota_id) : SEMUA} onValueChange={filterDaerah}>
            <SelectTrigger className="w-full sm:data-[size=default]:h-8 sm:w-56" aria-label="Filter kabupaten/kota"><SelectValue /></SelectTrigger>
            <SelectContent>
              <SelectItem value={SEMUA}>Semua kabupaten/kota</SelectItem>
              {kabupatenList.map((k) => <SelectItem key={k.id} value={String(k.id)}>{k.nama}</SelectItem>)}
            </SelectContent>
          </Select>
        ) : (
          <span className="text-sm text-muted-foreground">{daerah?.nama}</span>
        )}
        <span className="text-xs text-muted-foreground tabular-nums">{tampil.length} dari {poskos.length} Posko</span>
        <Button type="button" className="sm:ml-auto sm:h-8" onClick={() => setTambah(true)}>
          <Plus />Tambah Posko
        </Button>
      </div>

      <ul className="flex flex-col gap-2 md:hidden">
        {tampil.map((p) => (
          <li key={p.id} className={cn('rounded-lg border bg-card p-3', !p.is_active && 'text-muted-foreground')}>
            <div className="flex items-start justify-between gap-2">
              <p className="min-w-0 font-medium">{p.nama}</p>
              <Badge variant={p.is_active ? 'default' : 'secondary'}>{p.is_active ? 'Aktif' : 'Nonaktif'}</Badge>
            </div>
            <p className="mt-1 text-sm">{p.keterangan_lokasi}</p>
            <p className="mt-1 text-xs text-muted-foreground">{p.kabupaten_kota} · {p.jumlah_masa} Masa Operasional</p>
            <BukaLaporanPosko poskoId={p.id} hariIni={hariIni} className="mt-3 flex gap-2" />
            <div className="mt-2 grid grid-cols-3 gap-2">
              <Button asChild variant="outline" size="sm"><Link href={`/pelaporan/kelola-posko/${p.id}/masa-operasional`}><CalendarRange />Masa</Link></Button>
              <Button type="button" variant="outline" size="sm" onClick={() => setUbah(p)}><Pencil />Ubah</Button>
              <Button type="button" variant="outline" size="sm" onClick={() => aksiStatus(p)}>{p.is_active ? 'Nonaktifkan' : 'Aktifkan'}</Button>
            </div>
          </li>
        ))}
        {tampil.length === 0 && (
          <li className="rounded-lg border bg-card py-6 text-center text-sm text-muted-foreground">
            {poskos.length === 0 ? 'Belum ada Posko.' : 'Tidak ada Posko yang cocok.'}
          </li>
        )}
      </ul>

      <div className="hidden max-h-[calc(100vh-14rem)] overflow-y-auto rounded-lg border bg-card md:block">
        <Table>
          <TableHeader className="sticky top-0 z-10 bg-muted">
            <TableRow className="hover:bg-transparent">
              <TableHead className="h-8">Nama</TableHead>
              <TableHead className="h-8">Kabupaten/Kota</TableHead>
              <TableHead className="h-8">Keterangan lokasi</TableHead>
              <TableHead className="h-8">Masa</TableHead>
              <TableHead className="h-8">Status</TableHead>
              <TableHead className="h-8"><span className="sr-only">Aksi</span></TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {tampil.map((p) => (
              <TableRow key={p.id} className={p.is_active ? '' : 'text-muted-foreground'}>
                <TableCell className="py-1 font-medium">{p.nama}</TableCell>
                <TableCell className="py-1">{p.kabupaten_kota}</TableCell>
                <TableCell className="py-1">{p.keterangan_lokasi}</TableCell>
                <TableCell className="py-1 tabular-nums">{p.jumlah_masa}</TableCell>
                <TableCell className="py-1"><Badge variant={p.is_active ? 'default' : 'secondary'}>{p.is_active ? 'Aktif' : 'Nonaktif'}</Badge></TableCell>
                <TableCell className="py-1">
                  <div className="flex items-center justify-end gap-1">
                    <BukaLaporanPosko poskoId={p.id} hariIni={hariIni} className="flex gap-1" />
                    <Button asChild variant="ghost" size="xs"><Link href={`/pelaporan/kelola-posko/${p.id}/masa-operasional`}><CalendarRange />Masa Operasional</Link></Button>
                    <Button type="button" variant="ghost" size="xs" onClick={() => setUbah(p)}><Pencil />Ubah</Button>
                    <Button type="button" variant="outline" size="xs" onClick={() => aksiStatus(p)}>{p.is_active ? 'Nonaktifkan' : 'Aktifkan'}</Button>
                  </div>
                </TableCell>
              </TableRow>
            ))}
            {tampil.length === 0 && (
              <TableRow className="hover:bg-transparent">
                <TableCell colSpan={6} className="py-6 text-center text-muted-foreground">
                  {poskos.length === 0 ? 'Belum ada Posko.' : 'Tidak ada Posko yang cocok.'}
                </TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </div>

      <ResponsiveModal open={tambah} onOpenChange={setTambah} title="Tambah Posko" description={bisaPilihDaerah ? 'Isi data Posko baru.' : `Posko baru ditambahkan di ${daerah?.nama}.`}>
        <FormPosko
          bisaPilihDaerah={bisaPilihDaerah}
          wilayahOptions={wilayahOptions}
          onSelesai={() => setTambah(false)}
          batal={<Button type="button" variant="outline" onClick={() => setTambah(false)}>Batal</Button>}
        />
      </ResponsiveModal>

      <ResponsiveModal open={!!ubah} onOpenChange={(o) => !o && setUbah(null)} title="Ubah Posko" description={ubah ? `Ubah data ${ubah.nama}.` : undefined}>
        {ubah && (
          <FormPosko
            key={ubah.id}
            posko={ubah}
            bisaPilihDaerah={bisaPilihDaerah}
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
            <AlertDialogDescription>Data Posko dan laporannya tetap tersimpan. Posko bisa diaktifkan kembali.</AlertDialogDescription>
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
