import { useState } from 'react'
import { Head, router } from '@inertiajs/react'
import { Eye, Pencil, Plus } from 'lucide-react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/components/ui/alert-dialog'
import { Badge } from '@/components/ui/badge'
import FormCctv from '@/components/FormCctv'
import PlayerCctv from '@/components/PlayerCctv'
import ResponsiveModal from '@/components/ResponsiveModal'
import { Button, buttonVariants } from '@/components/ui/button'
import { cn } from '@/lib/utils'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'

export default function Index({ cctvs, urutanBerikutnya, relayUrl, terhubung }) {
  const [konfirmasi, setKonfirmasi] = useState(null)
  const [tambah, setTambah] = useState(false)
  const [ubah, setUbah] = useState(null)
  const [pratinjau, setPratinjau] = useState(null)

  const ubahStatus = (c) => router.patch(`/pelaporan/cctv/${c.id}/${c.is_active ? 'nonaktifkan' : 'aktifkan'}`, {}, { preserveScroll: true })
  // terhubung kosong selama pengecekan masih jalan; hanya false yang ditandai.
  const putus = (c) => c.is_active && terhubung?.[c.id] === false
  const klikStatus = (c) => (c.is_active ? setKonfirmasi(c) : ubahStatus(c))

  return (
    <PengelolaanLayout title="CCTV">
      <Head title="CCTV" />
      <div className="mb-3 flex items-center gap-2">
        <span className="text-xs text-muted-foreground tabular-nums">{cctvs.length} CCTV</span>
        <Button type="button" className="ml-auto sm:h-8" onClick={() => setTambah(true)}>
          <Plus />Tambah CCTV
        </Button>
      </div>

      <ul className="flex flex-col gap-2 md:hidden">
        {cctvs.map((c) => (
          <li key={c.id} className={cn('rounded-lg border bg-card p-3', !c.is_active && 'text-muted-foreground')}>
            <div className="flex items-start justify-between gap-2">
              <p className="min-w-0 font-medium">{c.nama}</p>
              <div className="flex shrink-0 flex-wrap justify-end gap-1">
                {putus(c) && <Badge variant="destructive">Tidak terhubung</Badge>}
                <Badge variant={c.is_active ? 'default' : 'secondary'}>{c.is_active ? 'Aktif' : 'Nonaktif'}</Badge>
              </div>
            </div>
            <p className="mt-1 text-xs text-muted-foreground">Urutan {c.urutan} · Transcode H.264 {c.transcode_h264 ? 'menyala' : 'mati'}</p>
            <p className="mt-1 break-all font-mono text-xs text-muted-foreground">{c.ringkasan}</p>
            {c.ringkasan_main && <p className="mt-1 break-all font-mono text-xs text-muted-foreground">HD: {c.ringkasan_main}</p>}
            <div className={cn('mt-3 grid gap-2', c.is_active ? 'grid-cols-3' : 'grid-cols-2')}>
              {c.is_active && <Button type="button" variant="outline" size="sm" onClick={() => setPratinjau(c)}><Eye />Pratinjau</Button>}
              <Button type="button" variant="outline" size="sm" onClick={() => setUbah(c)}><Pencil />Ubah</Button>
              <Button type="button" variant="outline" size="sm" onClick={() => klikStatus(c)}>
                {c.is_active ? 'Nonaktifkan' : 'Aktifkan'}
              </Button>
            </div>
          </li>
        ))}
        {cctvs.length === 0 && (
          <li className="rounded-lg border bg-card py-6 text-center text-sm text-muted-foreground">Belum ada CCTV.</li>
        )}
      </ul>

      <div className="hidden max-h-[calc(100vh-14rem)] overflow-y-auto rounded-lg border bg-card md:block">
        <Table>
          <TableHeader className="sticky top-0 z-10 bg-muted">
            <TableRow className="hover:bg-transparent">
              <TableHead className="h-8 w-24">Urutan</TableHead>
              <TableHead className="h-8">Nama</TableHead>
              <TableHead className="h-8">Sub Stream</TableHead>
              <TableHead className="h-8">Transcode H.264</TableHead>
              <TableHead className="h-8">Status</TableHead>
              <TableHead className="h-8"><span className="sr-only">Aksi</span></TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {cctvs.map((c) => (
              <TableRow key={c.id} className={c.is_active ? '' : 'text-muted-foreground'}>
                <TableCell className="py-1 tabular-nums">{c.urutan}</TableCell>
                <TableCell className="py-1 font-medium">{c.nama}</TableCell>
                <TableCell className="py-1 font-mono text-xs">{c.ringkasan}{c.ringkasan_main && <div className="text-muted-foreground">HD: {c.ringkasan_main}</div>}</TableCell>
                <TableCell className="py-1">{c.transcode_h264 ? 'Menyala' : 'Mati'}</TableCell>
                <TableCell className="py-1">
                  <div className="flex flex-wrap gap-1">
                    <Badge variant={c.is_active ? 'default' : 'secondary'}>{c.is_active ? 'Aktif' : 'Nonaktif'}</Badge>
                    {putus(c) && <Badge variant="destructive">Tidak terhubung</Badge>}
                  </div>
                </TableCell>
                <TableCell className="py-1">
                  <div className="flex justify-end gap-1">
                    {c.is_active && <Button type="button" variant="ghost" size="xs" onClick={() => setPratinjau(c)}><Eye />Pratinjau</Button>}
                    <Button type="button" variant="ghost" size="xs" onClick={() => setUbah(c)}><Pencil />Ubah</Button>
                    <Button type="button" variant="outline" size="xs" onClick={() => klikStatus(c)}>
                      {c.is_active ? 'Nonaktifkan' : 'Aktifkan'}
                    </Button>
                  </div>
                </TableCell>
              </TableRow>
            ))}
            {cctvs.length === 0 && (
              <TableRow className="hover:bg-transparent">
                <TableCell colSpan={6} className="py-6 text-center text-muted-foreground">Belum ada CCTV.</TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </div>

      <ResponsiveModal open={tambah} onOpenChange={setTambah} title="Tambah CCTV" description="Isi data CCTV baru.">
        <FormCctv
          urutanBerikutnya={urutanBerikutnya}
          onSelesai={() => setTambah(false)}
          batal={<Button type="button" variant="outline" onClick={() => setTambah(false)}>Batal</Button>}
        />
      </ResponsiveModal>

      <ResponsiveModal open={!!ubah} onOpenChange={(o) => !o && setUbah(null)} title="Ubah CCTV" description={ubah ? `Ubah data ${ubah.nama}.` : undefined}>
        {ubah && (
          <FormCctv
            key={ubah.id}
            cctv={ubah}
            onSelesai={() => setUbah(null)}
            batal={<Button type="button" variant="outline" onClick={() => setUbah(null)}>Batal</Button>}
          />
        )}
      </ResponsiveModal>

      <ResponsiveModal open={!!pratinjau} onOpenChange={(o) => !o && setPratinjau(null)} title={pratinjau ? `Pratinjau ${pratinjau.nama}` : 'Pratinjau CCTV'} description="Video langsung dari relay. Ditutup, koneksi ke DVR ikut berhenti.">
        {pratinjau && <PlayerCctv key={pratinjau.id} cctv={pratinjau} relayUrl={relayUrl} />}
      </ResponsiveModal>

      <AlertDialog open={!!konfirmasi} onOpenChange={(o) => !o && setKonfirmasi(null)}>
        <AlertDialogContent>
          <AlertDialogHeader>
            <AlertDialogTitle>Nonaktifkan {konfirmasi?.nama}?</AlertDialogTitle>
            <AlertDialogDescription>CCTV ini tidak lagi tayang di dashboard. Datanya tetap tersimpan dan bisa diaktifkan kembali.</AlertDialogDescription>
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
