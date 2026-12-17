import { useState } from 'react'
import { Head, Link, router, useForm, usePage } from '@inertiajs/react'
import { ArrowDown, ArrowUp, X } from 'lucide-react'
import { Button } from '@/components/ui/button'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import TempatCombobox, { labelTempat } from '@/components/TempatCombobox'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

const input = 'min-h-9 w-full rounded-md border border-input bg-transparent px-3 py-1.5 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30'

function Field({ id, label, error, children }) {
  return (
    <div>
      <label htmlFor={id} className="mb-1 block text-sm font-medium">{label}</label>
      {children}
      {error && <p role="alert" className="mt-1 text-sm text-destructive">{error}</p>}
    </div>
  )
}

function SelectField({ id, value, onChange, options, invalid }) {
  return (
    <Select value={value} onValueChange={onChange}>
      <SelectTrigger id={id} className="w-full" aria-invalid={invalid || undefined}>
        <SelectValue />
      </SelectTrigger>
      <SelectContent>
        {options.map((o) => <SelectItem key={o.value} value={o.value}>{o.label}</SelectItem>)}
      </SelectContent>
    </Select>
  )
}

const kosong = { arah: 'berangkat', tempat_lawan_id: '', persinggahan: [], kendaraan: '', waktu: '', penumpang: '0', kargo_kg: '', status: 'normal', menit_delay: '', tujuan_divert_id: '' }

/** Daftar Persinggahan berurutan: tambah lewat combobox, ubah urutan, hapus. */
function Persinggahan({ nilai, onChange, options, errors }) {
  const nama = (id) => options.find((t) => t.id === id)
  const geser = (i, arah) => {
    const baru = [...nilai]
    ;[baru[i], baru[i + arah]] = [baru[i + arah], baru[i]]
    onChange(baru)
  }
  const galat = errors.persinggahan ?? Object.entries(errors).find(([k]) => k.startsWith('persinggahan.'))?.[1]

  return (
    <div className="space-y-2 sm:col-span-2">
      <label htmlFor="persinggahan-tambah" className="block text-sm font-medium">Persinggahan (opsional, berurutan)</label>
      {nilai.length > 0 && (
        <ol className="space-y-1">
          {nilai.map((id, i) => (
            <li key={`${id}-${i}`} className="flex items-center gap-2 rounded-md border bg-background px-3 py-1 text-sm">
              <span className="w-5 text-muted-foreground">{i + 1}.</span>
              <span className="flex-1">{nama(id) ? labelTempat(nama(id)) : `Tempat #${id}`}</span>
              <Button type="button" variant="ghost" size="icon-xs" disabled={i === 0} onClick={() => geser(i, -1)} aria-label="Naikkan"><ArrowUp /></Button>
              <Button type="button" variant="ghost" size="icon-xs" disabled={i === nilai.length - 1} onClick={() => geser(i, 1)} aria-label="Turunkan"><ArrowDown /></Button>
              <Button type="button" variant="ghost" size="icon-xs" onClick={() => onChange(nilai.filter((_, j) => j !== i))} aria-label="Hapus Persinggahan"><X /></Button>
            </li>
          ))}
        </ol>
      )}
      <TempatCombobox id="persinggahan-tambah" value="" options={options.filter((t) => t.aktif)} onChange={(id) => onChange([...nilai, id])} placeholder="Tambah Persinggahan" invalid={!!galat} />
      {galat && <p role="alert" className="text-sm text-destructive">{galat}</p>}
    </div>
  )
}

function FormPerjalanan({ awal, aksi, arahOptions, statusOptions, tempatOptions, simpulTempatId, onSelesai }) {
  const { data, setData, post, put, processing, errors, reset } = useForm(awal ?? kosong)
  const f = (k) => ({ id: k, className: input, value: data[k] ?? '', onChange: (e) => setData(k, e.target.value) })

  const submit = (e) => {
    e.preventDefault()
    const opsi = { preserveScroll: true, onSuccess: () => { reset(); onSelesai?.() } }
    if (aksi.method === 'put') put(aksi.url, opsi)
    else post(aksi.url, opsi)
  }

  return (
    <form onSubmit={submit} className="grid gap-3 rounded-lg border bg-card p-4 sm:grid-cols-2">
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
      <Persinggahan nilai={data.persinggahan} onChange={(v) => setData('persinggahan', v)} options={tempatOptions} errors={errors} />
      <Field id="kendaraan" label="Kendaraan (opsional)" error={errors.kendaraan}><input {...f('kendaraan')} /></Field>
      <Field id="waktu" label="Jam terjadwal (opsional)" error={errors.waktu}><input type="time" {...f('waktu')} /></Field>
      <Field id="penumpang" label="Penumpang" error={errors.penumpang}><input type="number" inputMode="numeric" min="0" {...f('penumpang')} /></Field>
      <Field id="kargo_kg" label="Kargo (kg, opsional)" error={errors.kargo_kg}><input type="number" inputMode="numeric" min="0" {...f('kargo_kg')} /></Field>
      {data.status === 'delay' && (
        <Field id="menit_delay" label="Lama delay (menit)" error={errors.menit_delay}><input type="number" inputMode="numeric" min="1" {...f('menit_delay')} /></Field>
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
      <div className="flex gap-2 sm:col-span-2">
        <button type="submit" disabled={processing} className="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground disabled:opacity-60">Simpan</button>
        {onSelesai && <button type="button" onClick={onSelesai} className="rounded-md border px-4 py-2 text-sm hover:bg-accent">Batal</button>}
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
    <form onSubmit={submit} className="grid gap-3 rounded-lg border bg-card p-4 sm:grid-cols-2">
      <Field id="kejadian-judul" label="Judul" error={errors.judul}>
        <input id="kejadian-judul" className={input} value={data.judul} onChange={(e) => setData('judul', e.target.value)} />
      </Field>
      <Field id="kejadian-waktu" label="Jam (opsional)" error={errors.waktu}>
        <input id="kejadian-waktu" type="time" className={input} value={data.waktu ?? ''} onChange={(e) => setData('waktu', e.target.value)} />
      </Field>
      <div className="sm:col-span-2">
        <Field id="kejadian-uraian" label="Uraian" error={errors.uraian}>
          <textarea id="kejadian-uraian" rows={3} className={input} value={data.uraian} onChange={(e) => setData('uraian', e.target.value)} />
        </Field>
      </div>
      <div className="flex gap-2 sm:col-span-2">
        <button type="submit" disabled={processing} className="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground disabled:opacity-60">Simpan</button>
        <button type="button" onClick={onSelesai} className="rounded-md border px-4 py-2 text-sm hover:bg-accent">Batal</button>
      </div>
    </form>
  )
}

function Dokumentasi({ url, daftar, maks, label }) {
  const { data, setData, post, processing, errors, reset, clearErrors } = useForm({ foto: [] })
  const penuh = daftar.length >= maks
  const kunci = `foto-${url}`
  const galat = errors.foto ?? Object.entries(errors).find(([k]) => k.startsWith('foto.'))?.[1]

  const kirim = (e) => {
    e.preventDefault()
    if (data.foto.length === 0) return
    post(url, { preserveScroll: true, forceFormData: true, onSuccess: () => reset() })
  }
  const hapus = (d) => {
    if (window.confirm('Hapus foto ini?')) router.delete(`/pelaporan/dokumentasi/${d.id}`, { preserveScroll: true })
  }

  return (
    <div className="space-y-2" aria-label={`Dokumentasi ${label}`}>
      <h3 className="text-sm font-medium">Dokumentasi <span className="font-normal text-muted-foreground">({daftar.length}/{maks} foto)</span></h3>
      {daftar.length > 0 && (
        <ul className="grid grid-cols-2 gap-2 sm:grid-cols-5">
          {daftar.map((d) => (
            <li key={d.id} className="relative overflow-hidden rounded-md border bg-card">
              <a href={d.url} target="_blank" rel="noreferrer"><img src={d.url} alt={`Foto Dokumentasi ${label}`} loading="lazy" className="aspect-square w-full object-cover" /></a>
              {d.bisa_hapus && (
                <button type="button" onClick={() => hapus(d)} aria-label="Hapus foto" className="absolute right-1 top-1 rounded bg-background/90 px-2 py-1 text-xs hover:bg-accent">Hapus</button>
              )}
            </li>
          ))}
        </ul>
      )}
      {penuh ? (
        <p className="text-sm text-muted-foreground">Batas {maks} foto tercapai. Hapus foto untuk menambah yang baru.</p>
      ) : (
        <form onSubmit={kirim} className="flex flex-wrap items-center gap-2">
          <label htmlFor={kunci} className="sr-only">Pilih foto {label}</label>
          <input
            key={data.foto.length === 0 ? 'kosong' : 'isi'}
            id={kunci}
            type="file"
            accept="image/jpeg,image/png,image/webp"
            multiple
            onChange={(e) => { clearErrors(); setData('foto', Array.from(e.target.files ?? [])) }}
            className="max-w-full text-sm file:mr-3 file:rounded-md file:border file:bg-background file:px-3 file:py-2 file:text-sm"
          />
          <button type="submit" disabled={processing || data.foto.length === 0} className="rounded-md border px-3 py-2 text-sm hover:bg-accent disabled:opacity-60">Unggah foto</button>
          <p className="w-full text-xs text-muted-foreground">Maksimal {maks} foto per {label}, JPG/PNG/WebP, 2 MB per foto. Foto langsung tampil di dashboard publik.</p>
        </form>
      )}
      {galat && <p role="alert" className="text-sm text-destructive">{galat}</p>}
    </div>
  )
}

function KejadianMenonjol({ dasar, daftar, bisaSembunyikan, maksFoto }) {
  const [tambah, setTambah] = useState(false)
  const [edit, setEdit] = useState(null)
  const hapus = (k) => {
    if (window.confirm(`Hapus kejadian "${k.judul}"?`)) router.delete(`/pelaporan/kejadian/${k.id}`, { preserveScroll: true })
  }
  const ubahTampil = (k) => router.patch(`/pelaporan/kejadian/${k.id}/${k.is_hidden ? 'tampilkan' : 'sembunyikan'}`, {}, { preserveScroll: true })

  return (
    <section className="space-y-3" aria-label="Kejadian Menonjol">
      <div className="flex items-center justify-between">
        <h2 className="font-semibold">Kejadian Menonjol</h2>
        {!tambah && <button type="button" onClick={() => setTambah(true)} className="rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground">Tambah Kejadian</button>}
      </div>
      {tambah && <FormKejadian aksi={{ method: 'post', url: `${dasar}/kejadian` }} onSelesai={() => setTambah(false)} />}
      <ul className="space-y-2">
        {daftar.map((k) => (
          <li key={k.id}>
            {edit === k.id ? (
              <FormKejadian awal={{ judul: k.judul, waktu: k.waktu ?? '', uraian: k.uraian }} aksi={{ method: 'put', url: `/pelaporan/kejadian/${k.id}` }} onSelesai={() => setEdit(null)} />
            ) : (
              <div className="space-y-1 rounded-lg border bg-card p-3 text-sm">
                <div className="flex flex-wrap items-center gap-x-3">
                  <span className="font-medium">{k.judul}</span>
                  {k.waktu && <span>{k.waktu}</span>}
                  {k.is_hidden && <span className="rounded bg-secondary px-2 py-0.5 text-xs">Disembunyikan dari publik</span>}
                  <span className="ml-auto flex gap-2">
                    {bisaSembunyikan && <button type="button" onClick={() => ubahTampil(k)} className="rounded-md border px-2 py-1 hover:bg-accent">{k.is_hidden ? 'Tampilkan' : 'Sembunyikan'}</button>}
                    <button type="button" onClick={() => setEdit(k.id)} className="rounded-md border px-2 py-1 hover:bg-accent">Ubah</button>
                    <button type="button" onClick={() => hapus(k)} className="rounded-md border px-2 py-1 hover:bg-accent">Hapus</button>
                  </span>
                </div>
                <p className="whitespace-pre-line text-muted-foreground">{k.uraian}</p>
                <Dokumentasi url={`/pelaporan/kejadian/${k.id}/dokumentasi`} daftar={k.dokumentasi} maks={maksFoto} label="Kejadian Menonjol" />
              </div>
            )}
          </li>
        ))}
        {daftar.length === 0 && <li className="text-sm text-muted-foreground">Belum ada Kejadian Menonjol pada tanggal ini.</li>}
      </ul>
    </section>
  )
}

function Catatan({ url, awal }) {
  const { data, setData, put, processing, errors } = useForm({ catatan: awal ?? '' })
  return (
    <form onSubmit={(e) => { e.preventDefault(); put(url, { preserveScroll: true }) }} className="space-y-2 rounded-lg border bg-card p-4">
      <Field id="catatan" label="Catatan hari ini" error={errors.catatan}>
        <textarea id="catatan" rows={3} className={input} value={data.catatan} onChange={(e) => setData('catatan', e.target.value)} />
      </Field>
      <button type="submit" disabled={processing} className="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground disabled:opacity-60">Simpan catatan</button>
    </form>
  )
}

function Ringkasan({ r }) {
  const sel = (label, nilai) => (
    <div className="rounded-md border bg-card p-3">
      <div className="text-xs text-muted-foreground">{label}</div>
      <div className="text-lg font-semibold">{nilai}</div>
    </div>
  )
  return (
    <section aria-label="Ringkasan" className="grid grid-cols-2 gap-2 sm:grid-cols-4">
      {sel('Armada', r.armada)}
      {sel('Penumpang Berangkat', r.penumpang.berangkat)}
      {sel('Penumpang Datang', r.penumpang.datang)}
      {sel('Kargo Berangkat (kg)', r.kargo.berangkat)}
      {sel('Kargo Datang (kg)', r.kargo.datang)}
      {sel('Normal', r.status.normal)}
      {sel('Divert', r.status.divert)}
      {sel('Delay', r.status.delay)}
      {sel('Cancel', r.status.cancel)}
    </section>
  )
}

export default function Show({ dokumentasi, maksFoto, kejadian, bisaSembunyikan, simpul, laporan, perjalanans, ringkasan, riwayat, tempatOptions, arahOptions, statusOptions, bisaPilihSimpul }) {
  const [tambah, setTambah] = useState(false)
  const [edit, setEdit] = useState(null)
  const dasar = `/pelaporan/laporan/${simpul.id}/${laporan.tanggal}`
  const opsi = { arahOptions, statusOptions, tempatOptions, simpulTempatId: simpul.tempat_id }
  const { errors } = usePage().props
  const salin = () => router.post(`${dasar}/salin`, {}, { preserveScroll: true })

  const hapus = (p) => {
    if (window.confirm(`Hapus perjalanan ${p.rute}?`)) router.delete(`/pelaporan/perjalanan/${p.id}`, { preserveScroll: true })
  }

  return (
    <PengelolaanLayout title={`Laporan Harian ${laporan.tanggal}: ${simpul.nama}`}>
      <Head title={`Laporan ${laporan.tanggal}`} />
      <div key={`${simpul.id}-${laporan.tanggal}`} className="space-y-6">
        {bisaPilihSimpul && <Link href="/pelaporan/laporan" className="text-sm underline">Pilih Simpul/tanggal lain</Link>}
        {laporan.diubah_oleh && (
          <p className="text-sm text-muted-foreground">Terakhir diubah oleh {laporan.diubah_oleh} pada {laporan.diubah_pada} WIB</p>
        )}

        <Ringkasan r={ringkasan} />

        <section className="space-y-3">
          <div className="flex items-center justify-between">
            <h2 className="font-semibold">Perjalanan</h2>
            {!tambah && (
              <div className="flex gap-2">
                {perjalanans.length === 0 && <button type="button" onClick={salin} className="rounded-md border px-3 py-2 text-sm hover:bg-accent">Salin dari tanggal sebelumnya</button>}
                <button type="button" onClick={() => setTambah(true)} className="rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground">Tambah Perjalanan</button>
              </div>
            )}
          </div>
          {errors?.salin && <p role="alert" className="text-sm text-destructive">{errors.salin}</p>}
          {tambah && <FormPerjalanan aksi={{ method: 'post', url: `${dasar}/perjalanan` }} onSelesai={() => setTambah(false)} {...opsi} />}
          <ul className="space-y-2">
            {perjalanans.map((p) => (
              <li key={p.id}>
                {edit === p.id ? (
                  <FormPerjalanan
                    awal={{ ...p, rute: undefined, kendaraan: p.kendaraan ?? '', waktu: p.waktu ?? '', kargo_kg: p.kargo_kg ?? '', menit_delay: p.menit_delay ?? '', tujuan_divert_id: p.tujuan_divert_id ?? '', tujuan_divert: undefined }}
                    aksi={{ method: 'put', url: `/pelaporan/perjalanan/${p.id}` }}
                    onSelesai={() => setEdit(null)}
                    {...opsi}
                  />
                ) : (
                  <div className="flex flex-wrap items-center gap-x-4 gap-y-1 rounded-lg border bg-card p-3 text-sm">
                    <span className="font-medium">{p.rute}</span>
                    <span>{p.arah === 'berangkat' ? 'Berangkat' : 'Datang'}</span>
                    {p.waktu && <span>{p.waktu}</span>}
                    {p.kendaraan && <span>{p.kendaraan}</span>}
                    <span>{p.penumpang} penumpang</span>
                    {p.kargo_kg != null && <span>{p.kargo_kg} kg</span>}
                    <span className="rounded bg-secondary px-2 py-0.5">
                      {statusOptions.find((s) => s.value === p.status)?.label}
                      {p.status === 'delay' && ` ${p.menit_delay} menit`}
                      {p.status === 'divert' && p.tujuan_divert && ` ke ${p.tujuan_divert}`}
                    </span>
                    <span className="ml-auto flex gap-2">
                      <button type="button" onClick={() => setEdit(p.id)} className="rounded-md border px-2 py-1 hover:bg-accent">Ubah</button>
                      <button type="button" onClick={() => hapus(p)} className="rounded-md border px-2 py-1 hover:bg-accent">Hapus</button>
                    </span>
                  </div>
                )}
              </li>
            ))}
            {perjalanans.length === 0 && <li className="text-sm text-muted-foreground">Belum ada Perjalanan pada tanggal ini.</li>}
          </ul>
        </section>

        <KejadianMenonjol dasar={dasar} daftar={kejadian} bisaSembunyikan={bisaSembunyikan} maksFoto={maksFoto} />

        <section className="space-y-3 rounded-lg border bg-card p-4" aria-label="Dokumentasi Laporan Harian">
          <Dokumentasi url={`${dasar}/dokumentasi`} daftar={dokumentasi} maks={maksFoto} label="Laporan Harian" />
        </section>

        <Catatan url={dasar} awal={laporan.catatan} />

        <section>
          <h2 className="mb-2 font-semibold">Tanggal sebelumnya</h2>
          <ul className="grid grid-cols-2 gap-2 sm:grid-cols-4">
            {riwayat.map((h) => (
              <li key={h.tanggal}>
                <Link href={`/pelaporan/laporan/${simpul.id}/${h.tanggal}`} className="flex items-center justify-between rounded-md border bg-card px-3 py-2 text-sm hover:bg-accent">
                  <span>{h.tanggal}</span>
                  {h.belum_lapor && <span className="rounded bg-destructive/10 px-1.5 py-0.5 text-xs text-destructive">Belum Lapor</span>}
                </Link>
              </li>
            ))}
          </ul>
        </section>
      </div>
    </PengelolaanLayout>
  )
}
