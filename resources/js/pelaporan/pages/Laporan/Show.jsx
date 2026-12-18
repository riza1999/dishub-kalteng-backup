import { useState } from 'react'
import { Head, Link, router, useForm, usePage } from '@inertiajs/react'
import { CalendarClock, CalendarDays, CalendarOff, CopyPlus, EyeOff, Eye, ImagePlus, Pencil, Plus, Trash2 } from 'lucide-react'
import { Alert, AlertDescription } from '@/components/ui/alert'
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/components/ui/alert-dialog'
import { Badge } from '@/components/ui/badge'
import { Button, buttonVariants } from '@/components/ui/button'
import { Calendar } from '@/components/ui/calendar'
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover'
import { id as localeId } from 'react-day-picker/locale'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs'
import { Textarea } from '@/components/ui/textarea'
import TempatCombobox from '@/components/TempatCombobox'
import { Field, SelectField } from '@/components/FormField'
import Persinggahan from '@/components/Persinggahan'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

const kosong = { arah: 'berangkat', tempat_lawan_id: '', persinggahan: [], kendaraan: '', waktu: '', penumpang: '0', kargo_kg: '', status: 'normal', menit_delay: '', tujuan_divert_id: '' }

const VARIAN_STATUS = { normal: 'secondary', delay: 'outline', divert: 'outline', cancel: 'destructive' }

/** Dialog konfirmasi hapus; `target` berisi { judul, deskripsi, aksi } atau null. */
function KonfirmasiHapus({ target, onTutup }) {
  return (
    <AlertDialog open={!!target} onOpenChange={(o) => !o && onTutup()}>
      <AlertDialogContent>
        <AlertDialogHeader>
          <AlertDialogTitle>{target?.judul}</AlertDialogTitle>
          <AlertDialogDescription>{target?.deskripsi}</AlertDialogDescription>
        </AlertDialogHeader>
        <AlertDialogFooter>
          <AlertDialogCancel>Batal</AlertDialogCancel>
          <AlertDialogAction className={buttonVariants({ variant: "destructive" })} onClick={() => { target.aksi(); onTutup() }}>Hapus</AlertDialogAction>
        </AlertDialogFooter>
      </AlertDialogContent>
    </AlertDialog>
  )
}

function FormPerjalanan({ awal, aksi, arahOptions, statusOptions, tempatOptions, simpulTempatId, onSelesai }) {
  const { data, setData, post, put, processing, errors, reset } = useForm(awal ?? kosong)
  const f = (k) => ({ id: k, value: data[k] ?? '', onChange: (e) => setData(k, e.target.value), 'aria-invalid': !!errors[k] || undefined })

  const submit = (e) => {
    e.preventDefault()
    const opsi = { preserveScroll: true, onSuccess: () => { reset(); onSelesai?.() } }
    if (aksi.method === 'put') put(aksi.url, opsi)
    else post(aksi.url, opsi)
  }

  return (
    <form onSubmit={submit} className="grid gap-3 sm:grid-cols-2">
      <Field id="arah" label="Arah" error={errors.arah}>
        <SelectField id="arah" value={data.arah} onChange={(v) => setData('arah', v)} options={arahOptions} invalid={!!errors.arah} />
      </Field>
      <Field id="status" label="Status Operasional" error={errors.status}>
        <SelectField id="status" value={data.status} onChange={(v) => setData('status', v)} options={statusOptions} invalid={!!errors.status} />
      </Field>
      <Field id="tempat_lawan_id" label={data.arah === 'datang' ? 'Tempat asal (Tempat Lawan)' : 'Tempat tujuan (Tempat Lawan)'} error={errors.tempat_lawan_id}>
        <TempatCombobox
          id="tempat_lawan_id"
          value={data.tempat_lawan_id}
          onChange={(id) => setData('tempat_lawan_id', id)}
          options={tempatOptions.filter((t) => t.id !== simpulTempatId && (t.aktif || t.id === data.tempat_lawan_id))}
          invalid={!!errors.tempat_lawan_id}
        />
      </Field>
      <Field id="kendaraan" label="Kendaraan (opsional)" error={errors.kendaraan}><Input {...f('kendaraan')} /></Field>
      <Persinggahan nilai={data.persinggahan} onChange={(v) => setData('persinggahan', v)} options={tempatOptions} errors={errors} />
      <Field id="waktu" label="Jam terjadwal (opsional)" error={errors.waktu}><Input type="time" {...f('waktu')} /></Field>
      <Field id="penumpang" label="Penumpang" error={errors.penumpang}><Input type="number" inputMode="numeric" min="0" {...f('penumpang')} /></Field>
      <Field id="kargo_kg" label="Kargo (kg, opsional)" error={errors.kargo_kg}><Input type="number" inputMode="numeric" min="0" {...f('kargo_kg')} /></Field>
      {data.status === 'delay' && (
        <Field id="menit_delay" label="Lama delay (menit)" error={errors.menit_delay}><Input type="number" inputMode="numeric" min="1" {...f('menit_delay')} /></Field>
      )}
      {data.status === 'divert' && (
        <Field id="tujuan_divert_id" label="Tujuan divert (opsional)" error={errors.tujuan_divert_id}>
          <TempatCombobox
            id="tujuan_divert_id"
            value={data.tujuan_divert_id}
            onChange={(id) => setData('tujuan_divert_id', id)}
            options={tempatOptions.filter((t) => t.aktif || t.id === data.tujuan_divert_id)}
            invalid={!!errors.tujuan_divert_id}
            placeholder="Pilih Tempat tujuan divert"
          />
        </Field>
      )}
      <div className="flex justify-end gap-2 sm:col-span-2">
        <Button type="button" variant="outline" onClick={onSelesai}>Batal</Button>
        <Button type="submit" disabled={processing}>Simpan</Button>
      </div>
    </form>
  )
}

function FormKejadian({ awal, aksi, onSelesai }) {
  const { data, setData, post, put, processing, errors, reset } = useForm(awal ?? { judul: '', waktu: '', uraian: '' })
  const submit = (e) => {
    e.preventDefault()
    const opsi = { preserveScroll: true, onSuccess: () => { reset(); onSelesai?.() } }
    if (aksi.method === 'put') put(aksi.url, opsi)
    else post(aksi.url, opsi)
  }
  return (
    <form onSubmit={submit} className="grid gap-3 sm:grid-cols-2">
      <Field id="kejadian-judul" label="Judul" error={errors.judul}>
        <Input id="kejadian-judul" value={data.judul} onChange={(e) => setData('judul', e.target.value)} aria-invalid={!!errors.judul || undefined} />
      </Field>
      <Field id="kejadian-waktu" label="Jam (opsional)" error={errors.waktu}>
        <Input id="kejadian-waktu" type="time" value={data.waktu ?? ''} onChange={(e) => setData('waktu', e.target.value)} aria-invalid={!!errors.waktu || undefined} />
      </Field>
      <div className="sm:col-span-2">
        <Field id="kejadian-uraian" label="Uraian" error={errors.uraian}>
          <Textarea id="kejadian-uraian" rows={3} value={data.uraian} onChange={(e) => setData('uraian', e.target.value)} aria-invalid={!!errors.uraian || undefined} />
        </Field>
      </div>
      <div className="flex justify-end gap-2 sm:col-span-2">
        <Button type="button" variant="outline" onClick={onSelesai}>Batal</Button>
        <Button type="submit" disabled={processing}>Simpan</Button>
      </div>
    </form>
  )
}

function Dokumentasi({ url, daftar, maks, label, onHapus }) {
  const { data, setData, post, processing, errors, reset, clearErrors } = useForm({ foto: [] })
  const penuh = daftar.length >= maks
  const kunci = `foto-${url}`
  const galat = errors.foto ?? Object.entries(errors).find(([k]) => k.startsWith('foto.'))?.[1]

  const kirim = (e) => {
    e.preventDefault()
    if (data.foto.length === 0) return
    post(url, { preserveScroll: true, forceFormData: true, onSuccess: () => reset() })
  }

  return (
    <div className="space-y-2" aria-label={`Dokumentasi ${label}`}>
      <div className="flex items-center gap-2 text-sm font-medium">
        Dokumentasi <Badge variant="secondary">{daftar.length}/{maks} foto</Badge>
      </div>
      {daftar.length > 0 && (
        <ul className="grid grid-cols-4 gap-2 sm:grid-cols-6 lg:grid-cols-8">
          {daftar.map((d) => (
            <li key={d.id} className="group relative overflow-hidden rounded-md border bg-card">
              <a href={d.url} target="_blank" rel="noreferrer"><img src={d.url} alt={`Foto Dokumentasi ${label}`} loading="lazy" className="aspect-square w-full object-cover" /></a>
              {d.bisa_hapus && (
                <Button type="button" variant="secondary" size="icon-xs" aria-label="Hapus foto" className="absolute right-1 top-1" onClick={() => onHapus({ judul: 'Hapus foto?', deskripsi: 'Foto akan dihapus dan tidak tampil lagi di dashboard publik.', aksi: () => router.delete(`/pelaporan/dokumentasi/${d.id}`, { preserveScroll: true }) })}>
                  <Trash2 />
                </Button>
              )}
            </li>
          ))}
        </ul>
      )}
      {penuh ? (
        <p className="text-xs text-muted-foreground">Batas {maks} foto tercapai. Hapus foto untuk menambah yang baru.</p>
      ) : (
        <form onSubmit={kirim} className="flex flex-wrap items-center gap-2">
          <label htmlFor={kunci} className="sr-only">Pilih foto {label}</label>
          <Input
            key={data.foto.length === 0 ? 'kosong' : 'isi'}
            id={kunci}
            type="file"
            accept="image/jpeg,image/png,image/webp"
            multiple
            onChange={(e) => { clearErrors(); setData('foto', Array.from(e.target.files ?? [])) }}
            className="h-8 max-w-xs py-0.5 text-sm"
          />
          <Button type="submit" size="sm" variant="outline" disabled={processing || data.foto.length === 0}><ImagePlus />Unggah</Button>
          <p className="w-full text-xs text-muted-foreground">Maks. {maks} foto per {label}, JPG/PNG/WebP, 2 MB per foto. Foto langsung tampil di dashboard publik.</p>
        </form>
      )}
      {galat && <p role="alert" className="text-sm text-destructive">{galat}</p>}
    </div>
  )
}

function KejadianMenonjol({ dasar, daftar, bisaSembunyikan, maksFoto, onHapus }) {
  const [form, setForm] = useState(null) // 'baru' | kejadian
  const ubahTampil = (k) => router.patch(`/pelaporan/kejadian/${k.id}/${k.is_hidden ? 'tampilkan' : 'sembunyikan'}`, {}, { preserveScroll: true })

  return (
    <section className="space-y-2" aria-label="Kejadian Menonjol">
      <div className="flex justify-end">
        <Button type="button" size="sm" onClick={() => setForm('baru')}><Plus />Tambah Kejadian</Button>
      </div>
      <Dialog open={form !== null} onOpenChange={(o) => !o && setForm(null)}>
        <DialogContent>
          <DialogHeader>
            <DialogTitle>{form === 'baru' ? 'Tambah Kejadian Menonjol' : 'Ubah Kejadian Menonjol'}</DialogTitle>
            <DialogDescription className="sr-only">Isi judul, jam, dan uraian kejadian.</DialogDescription>
          </DialogHeader>
          {form === 'baru' && <FormKejadian aksi={{ method: 'post', url: `${dasar}/kejadian` }} onSelesai={() => setForm(null)} />}
          {form && form !== 'baru' && (
            <FormKejadian awal={{ judul: form.judul, waktu: form.waktu ?? '', uraian: form.uraian }} aksi={{ method: 'put', url: `/pelaporan/kejadian/${form.id}` }} onSelesai={() => setForm(null)} />
          )}
        </DialogContent>
      </Dialog>
      {daftar.length === 0 && <p className="py-6 text-center text-sm text-muted-foreground">Belum ada Kejadian Menonjol pada tanggal ini.</p>}
      <ul className="divide-y rounded-lg border">
        {daftar.map((k) => (
          <li key={k.id} className="space-y-1.5 p-3 text-sm">
            <div className="flex flex-wrap items-center gap-2">
              <span className="font-medium">{k.judul}</span>
              {k.waktu && <Badge variant="outline">{k.waktu}</Badge>}
              {k.is_hidden && <Badge variant="secondary">Disembunyikan dari publik</Badge>}
              <span className="ml-auto flex gap-1">
                {bisaSembunyikan && (
                  <Button type="button" variant="ghost" size="icon-sm" aria-label={k.is_hidden ? 'Tampilkan ke publik' : 'Sembunyikan dari publik'} onClick={() => ubahTampil(k)}>{k.is_hidden ? <Eye /> : <EyeOff />}</Button>
                )}
                <Button type="button" variant="ghost" size="icon-sm" aria-label="Ubah kejadian" onClick={() => setForm(k)}><Pencil /></Button>
                <Button type="button" variant="ghost" size="icon-sm" aria-label="Hapus kejadian" onClick={() => onHapus({ judul: `Hapus kejadian "${k.judul}"?`, deskripsi: 'Kejadian beserta fotonya akan dihapus.', aksi: () => router.delete(`/pelaporan/kejadian/${k.id}`, { preserveScroll: true }) })}><Trash2 /></Button>
              </span>
            </div>
            <p className="whitespace-pre-line text-muted-foreground">{k.uraian}</p>
            <Dokumentasi url={`/pelaporan/kejadian/${k.id}/dokumentasi`} daftar={k.dokumentasi} maks={maksFoto} label="Kejadian Menonjol" onHapus={onHapus} />
          </li>
        ))}
      </ul>
    </section>
  )
}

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
  const { errors } = usePage().props
  const salin = () => router.post(`${dasar}/salin`, {}, { preserveScroll: true })
  const selesaikanTanpa = () => router.post(`${dasar}/tanpa-perjalanan`, {}, { preserveScroll: true })
  const batalkanTanpa = () => router.delete(`${dasar}/tanpa-perjalanan`, { preserveScroll: true })
  const isiJadwal = () => router.post(`${dasar}/isi-jadwal`, {}, { preserveScroll: true })
  const label = (opts, v) => opts.find((o) => o.value === v)?.label

  return (
    <PengelolaanLayout title={`Laporan Harian ${laporan.tanggal}: ${simpul.nama}`}>
      <Head title={`Laporan ${laporan.tanggal}`} />
      <div key={`${simpul.id}-${laporan.tanggal}`} className="space-y-3">
        {(bisaPilihSimpul || laporan.diubah_oleh) && (
          <div className="flex flex-wrap items-center justify-between gap-x-4 text-xs text-muted-foreground">
            {laporan.diubah_oleh ? <span>Terakhir diubah oleh {laporan.diubah_oleh} pada {laporan.diubah_pada} WIB</span> : <span />}
            {bisaPilihSimpul && <Button asChild variant="link" size="xs"><Link href="/pelaporan/laporan">Pilih Simpul/tanggal lain</Link></Button>}
          </div>
        )}

        <Ringkasan r={ringkasan} />

        {(errors?.salin || errors?.isiJadwal) && (
          <Alert variant="destructive"><AlertDescription>{errors.salin ?? errors.isiJadwal}</AlertDescription></Alert>
        )}

        <Tabs defaultValue="perjalanan">
          <TabsList>
            <TabsTrigger value="perjalanan">Perjalanan <Badge variant="secondary" className="px-1.5">{perjalanans.length}</Badge></TabsTrigger>
            <TabsTrigger value="kejadian">Kejadian Menonjol <Badge variant="secondary" className="px-1.5">{kejadian.length}</Badge></TabsTrigger>
            <TabsTrigger value="catatan">Dokumentasi &amp; Catatan</TabsTrigger>
          </TabsList>

          <TabsContent value="perjalanan" className="space-y-2">
            <div className="flex flex-wrap items-center justify-between gap-2">
              <PilihTanggal simpulId={simpul.id} tanggal={laporan.tanggal} riwayat={riwayat} />
              <div className="flex flex-wrap gap-2">
              {perjalanans.length === 0 && <Button type="button" variant="outline" size="sm" onClick={salin}><CopyPlus />Salin dari tanggal sebelumnya</Button>}
              {perjalanans.length === 0 && <Button type="button" variant="outline" size="sm" onClick={isiJadwal}><CalendarClock />Isi dari Jadwal Rutin</Button>}
              {perjalanans.length === 0 && !laporan.tanpa_perjalanan && <Button type="button" variant="outline" size="sm" onClick={() => setKonfirmasiTanpa(true)}><CalendarOff />Selesaikan tanpa keberangkatan/kedatangan</Button>}
              <Button type="button" size="sm" onClick={() => setFormP('baru')}><Plus />Tambah Perjalanan</Button>
              </div>
            </div>
            <Dialog open={formP !== null} onOpenChange={(o) => !o && setFormP(null)}>
              <DialogContent className="max-h-[90vh] overflow-y-auto overscroll-contain sm:max-w-2xl">
                <DialogHeader>
                  <DialogTitle>{formP === 'baru' ? 'Tambah Perjalanan' : 'Ubah Perjalanan'}</DialogTitle>
                  <DialogDescription className="sr-only">Isi data perjalanan pada Laporan Harian ini.</DialogDescription>
                </DialogHeader>
                {formP === 'baru' && <FormPerjalanan aksi={{ method: 'post', url: `${dasar}/perjalanan` }} onSelesai={() => setFormP(null)} {...opsi} />}
                {formP && formP !== 'baru' && (
                  <FormPerjalanan
                    awal={{ ...formP, rute: undefined, kendaraan: formP.kendaraan ?? '', waktu: formP.waktu ?? '', kargo_kg: formP.kargo_kg ?? '', menit_delay: formP.menit_delay ?? '', tujuan_divert_id: formP.tujuan_divert_id ?? '', tujuan_divert: undefined }}
                    aksi={{ method: 'put', url: `/pelaporan/perjalanan/${formP.id}` }}
                    onSelesai={() => setFormP(null)}
                    {...opsi}
                  />
                )}
              </DialogContent>
            </Dialog>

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
              <div className="rounded-lg border">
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
            )}
          </TabsContent>

          <TabsContent value="kejadian">
            <KejadianMenonjol dasar={dasar} daftar={kejadian} bisaSembunyikan={bisaSembunyikan} maksFoto={maksFoto} onHapus={setHapusTarget} />
          </TabsContent>

          <TabsContent value="catatan" className="grid gap-3 lg:grid-cols-2">
            <Card className="gap-3 py-4" aria-label="Dokumentasi Laporan Harian">
              <CardContent className="px-4"><Dokumentasi url={`${dasar}/dokumentasi`} daftar={dokumentasi} maks={maksFoto} label="Laporan Harian" onHapus={setHapusTarget} /></CardContent>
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
