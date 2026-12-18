import { useState } from 'react'
import { Head, router } from '@inertiajs/react'
import { Pencil, Plus, Trash2 } from 'lucide-react'
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/components/ui/alert-dialog'
import { Button, buttonVariants } from '@/components/ui/button'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import FormJadwalRutin, { HARI } from '@/components/FormJadwalRutin'
import ResponsiveModal from '@/components/ResponsiveModal'
import { Field, SelectField } from '@/components/FormField'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

function ringkasHari(hari) {
  return hari.length === 7 ? 'Setiap hari' : HARI.filter((h) => hari.includes(h.n)).map((h) => h.singkat).join(', ')
}

export default function Index({ simpul, simpuls, bisaPilihSimpul, jadwals, tempatOptions, arahOptions }) {
  const [tambah, setTambah] = useState(false)
  const [ubah, setUbah] = useState(null)
  const [konfirmasi, setKonfirmasi] = useState(null)
  const dasar = `/pelaporan/jadwal-rutin/${simpul.id}`
  const arahLabel = Object.fromEntries(arahOptions.map((a) => [a.value, a.label]))
  const hapus = (j) => router.delete(`${dasar}/${j.id}`, { preserveScroll: true })
  const propsForm = { simpul, arahOptions, tempatOptions }

  return (
    <PengelolaanLayout title={`Jadwal Rutin ${simpul.nama}`}>
      <Head title={`Jadwal Rutin ${simpul.nama}`} />
      <p className="mb-3 text-sm text-muted-foreground">
        Daftar Perjalanan baku Simpul ini beserta hari berlakunya. Mengubahnya tidak mengubah Laporan Harian yang sudah ada.
      </p>

      <div className="mb-3 flex flex-col gap-2 sm:flex-row sm:items-end">
        {bisaPilihSimpul && (
          <div className="sm:w-64">
            <Field id="pilih-simpul" label="Simpul">
              <SelectField
                id="pilih-simpul"
                value={String(simpul.id)}
                onChange={(v) => router.get(`/pelaporan/jadwal-rutin/${v}`)}
                options={simpuls.map((s) => ({ value: String(s.id), label: s.nama }))}
              />
            </Field>
          </div>
        )}
        <Button type="button" className="sm:ml-auto sm:h-8" onClick={() => setTambah(true)}>
          <Plus />Tambah Jadwal
        </Button>
      </div>

      <ul className="flex flex-col gap-2 md:hidden">
        {jadwals.map((j) => (
          <li key={j.id} className="rounded-lg border bg-card p-3">
            <p className="font-medium">{j.rute}</p>
            <p className="text-sm text-muted-foreground">{arahLabel[j.arah]}</p>
            <dl className="mt-2 grid gap-y-1 text-sm">
              <div><dt className="inline text-muted-foreground">Jam: </dt><dd className="inline">{j.waktu ?? '–'}</dd></div>
              <div><dt className="inline text-muted-foreground">Kendaraan: </dt><dd className="inline">{j.kendaraan ?? '–'}</dd></div>
              <div><dt className="inline text-muted-foreground">Hari: </dt><dd className="inline">{ringkasHari(j.hari)}</dd></div>
            </dl>
            <div className="mt-3 grid grid-cols-2 gap-2">
              <Button type="button" variant="outline" size="sm" onClick={() => setUbah(j)}><Pencil />Ubah</Button>
              <Button type="button" variant="outline" size="sm" onClick={() => setKonfirmasi(j)}><Trash2 />Hapus</Button>
            </div>
          </li>
        ))}
        {jadwals.length === 0 && (
          <li className="rounded-lg border bg-card py-6 text-center text-sm text-muted-foreground">Belum ada Jadwal Rutin.</li>
        )}
      </ul>

      <div className="hidden max-h-[calc(100vh-18rem)] overflow-y-auto rounded-lg border bg-card md:block">
        <Table>
          <TableHeader className="sticky top-0 z-10 bg-muted">
            <TableRow className="hover:bg-transparent">
              <TableHead className="h-8">Rute</TableHead>
              <TableHead className="h-8">Arah</TableHead>
              <TableHead className="h-8">Jam</TableHead>
              <TableHead className="h-8">Kendaraan</TableHead>
              <TableHead className="h-8">Hari</TableHead>
              <TableHead className="h-8"><span className="sr-only">Aksi</span></TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {jadwals.map((j) => (
              <TableRow key={j.id}>
                <TableCell className="py-1 font-medium">{j.rute}</TableCell>
                <TableCell className="py-1">{arahLabel[j.arah]}</TableCell>
                <TableCell className="py-1">{j.waktu ?? '–'}</TableCell>
                <TableCell className="py-1">{j.kendaraan ?? '–'}</TableCell>
                <TableCell className="py-1">{ringkasHari(j.hari)}</TableCell>
                <TableCell className="py-1">
                  <div className="flex justify-end gap-1">
                    <Button type="button" variant="ghost" size="xs" onClick={() => setUbah(j)}><Pencil />Ubah</Button>
                    <Button type="button" variant="outline" size="xs" onClick={() => setKonfirmasi(j)}>Hapus</Button>
                  </div>
                </TableCell>
              </TableRow>
            ))}
            {jadwals.length === 0 && (
              <TableRow className="hover:bg-transparent">
                <TableCell colSpan={6} className="py-6 text-center text-muted-foreground">Belum ada Jadwal Rutin.</TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </div>

      <ResponsiveModal open={tambah} onOpenChange={setTambah} title="Tambah Jadwal Rutin" description={`Jadwal baku untuk ${simpul.nama}.`}>
        <FormJadwalRutin
          {...propsForm}
          onSelesai={() => setTambah(false)}
          batal={<Button type="button" variant="outline" onClick={() => setTambah(false)}>Batal</Button>}
        />
      </ResponsiveModal>

      <ResponsiveModal open={!!ubah} onOpenChange={(o) => !o && setUbah(null)} title="Ubah Jadwal Rutin" description={ubah ? `Ubah jadwal ${ubah.rute}.` : undefined}>
        {ubah && (
          <FormJadwalRutin
            key={ubah.id}
            jadwal={ubah}
            {...propsForm}
            onSelesai={() => setUbah(null)}
            batal={<Button type="button" variant="outline" onClick={() => setUbah(null)}>Batal</Button>}
          />
        )}
      </ResponsiveModal>

      <AlertDialog open={!!konfirmasi} onOpenChange={(o) => !o && setKonfirmasi(null)}>
        <AlertDialogContent>
          <AlertDialogHeader>
            <AlertDialogTitle>Hapus Jadwal Rutin {konfirmasi?.rute}?</AlertDialogTitle>
            <AlertDialogDescription>Laporan Harian yang sudah ada tidak berubah.</AlertDialogDescription>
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
