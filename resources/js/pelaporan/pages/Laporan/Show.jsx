import { useState } from 'react'
import { Head, Link, router, useForm, usePage } from '@inertiajs/react'
import { CalendarClock, CalendarDays, CalendarOff, CopyPlus, Pencil, Plus, Trash2 } from 'lucide-react'
import { Alert, AlertDescription } from '@/components/ui/alert'
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/components/ui/alert-dialog'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { Calendar } from '@/components/ui/calendar'
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover'
import { id as localeId } from 'react-day-picker/locale'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs'
import { Textarea } from '@/components/ui/textarea'
import { Field } from '@/components/FormField'
import DokumentasiFoto from '@/components/DokumentasiFoto'
import KejadianMenonjolPanel from '@/components/KejadianMenonjolPanel'
import KonfirmasiHapus from '@/components/KonfirmasiHapus'
import FormPerjalanan from '@/components/FormPerjalanan'
import ResponsiveModal from '@/components/ResponsiveModal'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

const VARIAN_STATUS = { normal: 'secondary', delay: 'outline', divert: 'outline', cancel: 'destructive' }

function Catatan({ url, awal }) {
  const { data, setData, put, processing, errors } = useForm({ catatan: awal ?? '' })
  return (
    <form onSubmit={(e) => { e.preventDefault(); put(url, { preserveScroll: true }) }} className="space-y-2">
      <Field id="catatan" label="Catatan hari ini" error={errors.catatan}>
        <Textarea id="catatan" rows={3} value={data.catatan} onChange={(e) => setData('catatan', e.target.value)} aria-invalid={!!errors.catatan || undefined} />
      </Field>
      <Button type="submit" size="sm" disabled={processing}>Simpan catatan</Button>
    </form>
  )
}

function Ringkasan({ r }) {
  const sel = (label, nilai) => (
    <div className="px-3 py-2">
      <div className="truncate text-[11px] text-muted-foreground">{label}</div>
      <div className="text-base font-semibold tabular-nums">{nilai}</div>
    </div>
  )
  return (
    <Card className="gap-0 py-0" aria-label="Ringkasan">
      <CardContent className="grid grid-cols-3 divide-x divide-y px-0 sm:grid-cols-5 lg:grid-cols-9 lg:divide-y-0 [&>*]:border-border">
        {sel('Armada', r.armada)}
        {sel('Penumpang Berangkat', r.penumpang.berangkat)}
        {sel('Penumpang Datang', r.penumpang.datang)}
        {sel('Kargo Berangkat (kg)', r.kargo.berangkat)}
        {sel('Kargo Datang (kg)', r.kargo.datang)}
        {sel('Normal', r.status.normal)}
        {sel('Divert', r.status.divert)}
        {sel('Delay', r.status.delay)}
        {sel('Cancel', r.status.cancel)}
      </CardContent>
    </Card>
  )
}

const keDate = (t) => { const [y, m, d] = t.split('-').map(Number); return new Date(y, m - 1, d) }
const keTanggal = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`

/** Pilih tanggal Laporan Harian lewat kalender; tanggal yang belum dilaporkan ditandai merah. */
function PilihTanggal({ simpulId, tanggal, riwayat }) {
  const [buka, setBuka] = useState(false)
  const belum = riwayat.filter((h) => h.belum_lapor).map((h) => keDate(h.tanggal))
  const semua = [...riwayat.map((h) => h.tanggal), tanggal].sort()
  const maks = keDate(semua[semua.length - 1])
  maks.setDate(maks.getDate() + 1) // hari ini = hari terbaru di riwayat + 1
  const awal = keDate(semua[0])
  const dipilih = keDate(tanggal)
  const pilih = (d) => {
    if (!d) return
    setBuka(false)
    router.visit(`/pelaporan/laporan/${simpulId}/${keTanggal(d)}`)
  }

  return (
    <div className="flex flex-wrap items-center gap-2 text-sm">
      <span className="text-muted-foreground">Tanggal sebelumnya:</span>
      <Popover open={buka} onOpenChange={setBuka}>
        <PopoverTrigger asChild>
          <Button type="button" variant="outline" size="sm"><CalendarDays />{dipilih.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })}</Button>
        </PopoverTrigger>
        <PopoverContent className="w-auto p-3" align="start">
          <Calendar
            mode="single"
            locale={localeId}
            selected={dipilih}
            defaultMonth={dipilih}
            onSelect={pilih}
            disabled={{ before: awal, after: maks }}
            modifiers={{ belumLapor: belum }}
            modifiersClassNames={{ belumLapor: '[&>button]:bg-destructive/10 [&>button]:font-semibold [&>button]:text-destructive [&>button]:hover:bg-destructive/20 [&>button]:hover:text-destructive' }}
          />
          <p className="mt-2 flex items-center gap-1.5 border-t pt-2 text-xs text-muted-foreground"><span className="size-2 rounded-full bg-destructive" />Merah: belum ada laporan</p>
        </PopoverContent>
      </Popover>
      {belum.length > 0 && <Badge variant="destructive">{belum.length} hari belum lapor</Badge>}
    </div>
  )
}

export default function Show({ dokumentasi, maksFoto, kejadian, bisaSembunyikan, simpul, laporan, perjalanans, ringkasan, riwayat, tempatOptions, arahOptions, statusOptions, bisaPilihSimpul }) {
  const [formP, setFormP] = useState(null) // 'baru' | perjalanan
  const [hapusTarget, setHapusTarget] = useState(null)
  const [konfirmasiTanpa, setKonfirmasiTanpa] = useState(false)
  const dasar = `/pelaporan/laporan/${simpul.id}/${laporan.tanggal}`
  const opsi = { arahOptions, statusOptions, tempatOptions, simpulTempatId: simpul.tempat_id }
  const { props: { errors }, url } = usePage()
  const diBeranda = url.split('?')[0] === '/pelaporan/beranda'
  const salin = () => router.post(`${dasar}/salin`, {}, { preserveScroll: true })
  const selesaikanTanpa = () => router.post(`${dasar}/tanpa-perjalanan`, {}, { preserveScroll: true })
  const batalkanTanpa = () => router.delete(`${dasar}/tanpa-perjalanan`, { preserveScroll: true })
  const isiJadwal = () => router.post(`${dasar}/isi-jadwal`, {}, { preserveScroll: true })
  const label = (opts, v) => opts.find((o) => o.value === v)?.label

  return (
    <PengelolaanLayout title={`Laporan Harian ${laporan.tanggal}: ${simpul.nama}`}>
      <Head title={`Laporan ${laporan.tanggal}`} />
      <div key={`${simpul.id}-${laporan.tanggal}`} className="min-w-0 space-y-3">
        {(bisaPilihSimpul || laporan.diubah_oleh) && (
          <div className="flex flex-wrap items-center justify-between gap-x-4 text-xs text-muted-foreground">
            {laporan.diubah_oleh ? <span>Terakhir diubah oleh {laporan.diubah_oleh} pada {laporan.diubah_pada} WIB</span> : <span />}
            {bisaPilihSimpul && <Button asChild variant="link" size="xs"><Link href="/pelaporan/laporan">Pilih Simpul/tanggal lain</Link></Button>}
          </div>
        )}

        {diBeranda && (
          <p className="text-xs text-muted-foreground">
            Baru pertama kali? <Link href="/pelaporan/panduan/simpul" className="underline underline-offset-4">Baca panduan Operator Simpul</Link>
          </p>
        )}

        <Ringkasan r={ringkasan} />

        {(errors?.salin || errors?.isiJadwal) && (
          <Alert variant="destructive"><AlertDescription>{errors.salin ?? errors.isiJadwal}</AlertDescription></Alert>
        )}

        <Tabs defaultValue="perjalanan" className="min-w-0">
          <TabsList className="w-full sm:w-auto">
            <TabsTrigger value="perjalanan" className="px-1.5 text-xs sm:px-2 sm:text-sm">Perjalanan <Badge variant="secondary" className="px-1.5">{perjalanans.length}</Badge></TabsTrigger>
            <TabsTrigger value="kejadian" className="px-1.5 text-xs sm:px-2 sm:text-sm">Kejadian<span className="hidden sm:inline"> Menonjol</span> <Badge variant="secondary" className="px-1.5">{kejadian.length}</Badge></TabsTrigger>
            <TabsTrigger value="catatan" className="px-1.5 text-xs sm:px-2 sm:text-sm">Dokumentasi<span className="hidden sm:inline"> &amp; Catatan</span></TabsTrigger>
          </TabsList>

          <TabsContent value="perjalanan" className="space-y-2">
            <div className="flex flex-wrap items-center justify-between gap-2">
              <PilihTanggal simpulId={simpul.id} tanggal={laporan.tanggal} riwayat={riwayat} />
              <div className="flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:flex-wrap">
              {perjalanans.length === 0 && <Button type="button" variant="outline" size="sm" onClick={salin}><CopyPlus />Salin dari tanggal sebelumnya</Button>}
              {perjalanans.length === 0 && <Button type="button" variant="outline" size="sm" onClick={isiJadwal}><CalendarClock />Isi dari Jadwal Rutin</Button>}
              {perjalanans.length === 0 && !laporan.tanpa_perjalanan && <Button type="button" variant="outline" size="sm" onClick={() => setKonfirmasiTanpa(true)}><CalendarOff />Selesaikan tanpa keberangkatan/kedatangan</Button>}
              <Button type="button" size="sm" onClick={() => setFormP('baru')}><Plus />Tambah Perjalanan</Button>
              </div>
            </div>
            <ResponsiveModal open={formP === 'baru'} onOpenChange={(o) => !o && setFormP(null)} title="Tambah Perjalanan" description="Isi data perjalanan pada Laporan Harian ini.">
              <FormPerjalanan dasar={dasar} onSelesai={() => setFormP(null)} batal={<Button type="button" variant="outline" onClick={() => setFormP(null)}>Batal</Button>} {...opsi} />
            </ResponsiveModal>
            <ResponsiveModal open={!!formP && formP !== 'baru'} onOpenChange={(o) => !o && setFormP(null)} title="Ubah Perjalanan" description={formP && formP !== 'baru' ? `Ubah perjalanan ${formP.rute}.` : undefined}>
              {formP && formP !== 'baru' && (
                <FormPerjalanan key={formP.id} perjalanan={formP} onSelesai={() => setFormP(null)} batal={<Button type="button" variant="outline" onClick={() => setFormP(null)}>Batal</Button>} {...opsi} />
              )}
            </ResponsiveModal>

            {perjalanans.length === 0 && laporan.tanpa_perjalanan && (
              <Alert>
                <CalendarOff />
                <AlertDescription className="flex flex-wrap items-center justify-between gap-2">
                  <span>Laporan diselesaikan: tidak ada keberangkatan maupun kedatangan pada tanggal ini.</span>
                  <Button type="button" variant="outline" size="sm" onClick={batalkanTanpa}>Batalkan</Button>
                </AlertDescription>
              </Alert>
            )}
            {perjalanans.length === 0 ? (
              !laporan.tanpa_perjalanan && <p className="py-6 text-center text-sm text-muted-foreground">Belum ada Perjalanan pada tanggal ini.</p>
            ) : (
              <>
              <ul className="flex flex-col gap-2 md:hidden">
                {perjalanans.map((p) => (
                  <li key={p.id} className="rounded-lg border bg-card p-3">
                    <div className="flex items-start justify-between gap-2">
                      <div>
                        <p className="font-medium">{p.rute}</p>
                        <p className="text-sm text-muted-foreground">{p.arah === 'berangkat' ? 'Berangkat' : 'Datang'}</p>
                      </div>
                      <Badge variant={VARIAN_STATUS[p.status] ?? 'secondary'}>
                        {label(statusOptions, p.status)}
                        {p.status === 'delay' && ` ${p.menit_delay} menit`}
                        {p.status === 'divert' && p.tujuan_divert && ` ke ${p.tujuan_divert}`}
                      </Badge>
                    </div>
                    <dl className="mt-2 grid gap-y-1 text-sm">
                      <div><dt className="inline text-muted-foreground">Jam: </dt><dd className="inline tabular-nums">{p.waktu ?? '-'}</dd></div>
                      <div><dt className="inline text-muted-foreground">Kendaraan: </dt><dd className="inline">{p.kendaraan ?? '-'}</dd></div>
                      <div><dt className="inline text-muted-foreground">Penumpang: </dt><dd className="inline tabular-nums">{p.penumpang}</dd></div>
                      <div><dt className="inline text-muted-foreground">Kargo (kg): </dt><dd className="inline tabular-nums">{p.kargo_kg ?? '-'}</dd></div>
                    </dl>
                    <div className="mt-3 grid grid-cols-2 gap-2">
                      <Button type="button" variant="outline" size="sm" onClick={() => setFormP(p)}><Pencil />Ubah</Button>
                      <Button type="button" variant="outline" size="sm" onClick={() => setHapusTarget({ judul: `Hapus perjalanan ${p.rute}?`, deskripsi: 'Perjalanan ini akan dihapus dari Laporan Harian.', aksi: () => router.delete(`/pelaporan/perjalanan/${p.id}`, { preserveScroll: true }) })}><Trash2 />Hapus</Button>
                    </div>
                  </li>
                ))}
              </ul>
              <div className="hidden rounded-lg border md:block">
                <Table>
                  <TableHeader>
                    <TableRow>
                      <TableHead>Rute</TableHead>
                      <TableHead>Arah</TableHead>
                      <TableHead>Jam</TableHead>
                      <TableHead>Kendaraan</TableHead>
                      <TableHead className="text-right">Penumpang</TableHead>
                      <TableHead className="text-right">Kargo (kg)</TableHead>
                      <TableHead>Status</TableHead>
                      <TableHead><span className="sr-only">Aksi</span></TableHead>
                    </TableRow>
                  </TableHeader>
                  <TableBody>
                    {perjalanans.map((p) => (
                      <TableRow key={p.id}>
                        <TableCell className="font-medium whitespace-normal">{p.rute}</TableCell>
                        <TableCell>{p.arah === 'berangkat' ? 'Berangkat' : 'Datang'}</TableCell>
                        <TableCell className="tabular-nums">{p.waktu ?? '-'}</TableCell>
                        <TableCell>{p.kendaraan ?? '-'}</TableCell>
                        <TableCell className="text-right tabular-nums">{p.penumpang}</TableCell>
                        <TableCell className="text-right tabular-nums">{p.kargo_kg ?? '-'}</TableCell>
                        <TableCell>
                          <Badge variant={VARIAN_STATUS[p.status] ?? 'secondary'}>
                            {label(statusOptions, p.status)}
                            {p.status === 'delay' && ` ${p.menit_delay} menit`}
                            {p.status === 'divert' && p.tujuan_divert && ` ke ${p.tujuan_divert}`}
                          </Badge>
                        </TableCell>
                        <TableCell className="text-right whitespace-nowrap">
                          <Button type="button" variant="ghost" size="icon-sm" aria-label={`Ubah perjalanan ${p.rute}`} onClick={() => setFormP(p)}><Pencil /></Button>
                          <Button type="button" variant="ghost" size="icon-sm" aria-label={`Hapus perjalanan ${p.rute}`} onClick={() => setHapusTarget({ judul: `Hapus perjalanan ${p.rute}?`, deskripsi: 'Perjalanan ini akan dihapus dari Laporan Harian.', aksi: () => router.delete(`/pelaporan/perjalanan/${p.id}`, { preserveScroll: true }) })}><Trash2 /></Button>
                        </TableCell>
                      </TableRow>
                    ))}
                  </TableBody>
                </Table>
              </div>
              </>
            )}
          </TabsContent>

          <TabsContent value="kejadian">
            <KejadianMenonjolPanel dasar={dasar} daftar={kejadian} bisaSembunyikan={bisaSembunyikan} maksFoto={maksFoto} onHapus={setHapusTarget} />
          </TabsContent>

          <TabsContent value="catatan" className="grid gap-3 lg:grid-cols-2">
            <Card className="gap-3 py-4" aria-label="Dokumentasi Laporan Harian">
              <CardContent className="px-4"><DokumentasiFoto url={`${dasar}/dokumentasi`} daftar={dokumentasi} maks={maksFoto} label="Laporan Harian" onHapus={setHapusTarget} /></CardContent>
            </Card>
            <Card className="gap-3 py-4">
              <CardContent className="px-4"><Catatan url={dasar} awal={laporan.catatan} /></CardContent>
            </Card>
          </TabsContent>
        </Tabs>

      </div>
      <KonfirmasiHapus target={hapusTarget} onTutup={() => setHapusTarget(null)} />
      <AlertDialog open={konfirmasiTanpa} onOpenChange={setKonfirmasiTanpa}>
        <AlertDialogContent>
          <AlertDialogHeader>
            <AlertDialogTitle>Selesaikan laporan tanpa keberangkatan dan kedatangan?</AlertDialogTitle>
            <AlertDialogDescription>Tanggal {laporan.tanggal} dicatat sudah dilaporkan, dengan nol Perjalanan. Menambah Perjalanan nanti membatalkan penandaan ini.</AlertDialogDescription>
          </AlertDialogHeader>
          <AlertDialogFooter>
            <AlertDialogCancel>Batal</AlertDialogCancel>
            <AlertDialogAction onClick={selesaikanTanpa}>Selesaikan</AlertDialogAction>
          </AlertDialogFooter>
        </AlertDialogContent>
      </AlertDialog>
    </PengelolaanLayout>
  )
}
