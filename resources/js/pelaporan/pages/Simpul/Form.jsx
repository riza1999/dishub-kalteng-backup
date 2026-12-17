import { Head, Link, useForm } from '@inertiajs/react'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import WilayahCombobox from '@/components/WilayahCombobox'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

function Field({ id, label, error, children }) {
  return (
    <div>
      <label htmlFor={id} className="mb-1 block text-sm font-medium">{label}</label>
      {children}
      {error && <p role="alert" className="mt-1 text-sm text-destructive">{error}</p>}
    </div>
  )
}

export default function Form({ simpul, modaOptions, wilayahOptions, tempatOptions }) {
  const { data, setData, post, put, processing, errors } = useForm({
    nama: simpul?.nama ?? '',
    moda: simpul?.moda ?? '',
    kabupaten_kota_id: simpul?.kabupaten_kota_id ?? '',
    tempat_id: simpul?.tempat_id ?? '',
  })

  // Tempat harus semoda dengan Simpul.
  const tempatSemoda = tempatOptions.filter((t) => t.moda === data.moda)
  const ubahModa = (moda) => {
    setData((d) => ({ ...d, moda, tempat_id: tempatOptions.some((t) => t.id === d.tempat_id && t.moda === moda) ? d.tempat_id : '' }))
  }

  const submit = (e) => {
    e.preventDefault()
    if (simpul) put(`/pelaporan/simpul/${simpul.id}`)
    else post('/pelaporan/simpul')
  }

  const input = 'min-h-9 w-full rounded-md border border-input bg-transparent px-3 py-1.5 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30'
  const judul = simpul ? 'Ubah Simpul' : 'Tambah Simpul'

  return (
    <PengelolaanLayout title={judul}>
      <Head title={judul} />
      <form onSubmit={submit} className="max-w-lg space-y-4 rounded-lg border bg-card p-6">
        <Field id="nama" label="Nama" error={errors.nama}>
          <input id="nama" className={input} value={data.nama} onChange={(e) => setData('nama', e.target.value)} />
        </Field>
        <Field id="moda" label="Moda" error={errors.moda}>
          <Select value={data.moda} onValueChange={ubahModa}>
            <SelectTrigger id="moda" className="w-full" aria-invalid={!!errors.moda || undefined}>
              <SelectValue placeholder="Pilih Moda" />
            </SelectTrigger>
            <SelectContent>
              {modaOptions.map((o) => <SelectItem key={o.value} value={o.value}>{o.label}</SelectItem>)}
            </SelectContent>
          </Select>
        </Field>
        <Field id="kabupaten_kota_id" label="Kabupaten/Kota" error={errors.kabupaten_kota_id}>
          <WilayahCombobox id="kabupaten_kota_id" value={data.kabupaten_kota_id} onChange={(v) => setData('kabupaten_kota_id', v)} options={wilayahOptions} invalid={!!errors.kabupaten_kota_id} />
        </Field>
        <Field id="tempat_id" label="Tempat" error={errors.tempat_id}>
          <Select value={data.tempat_id ? String(data.tempat_id) : ''} onValueChange={(v) => setData('tempat_id', Number(v))} disabled={!data.moda}>
            <SelectTrigger id="tempat_id" className="w-full" aria-invalid={!!errors.tempat_id || undefined}>
              <SelectValue placeholder={data.moda ? 'Pilih Tempat' : 'Pilih Moda dulu'} />
            </SelectTrigger>
            <SelectContent>
              {tempatSemoda.map((t) => <SelectItem key={t.id} value={String(t.id)}>{t.nama} ({t.kode})</SelectItem>)}
            </SelectContent>
          </Select>
        </Field>
        <div className="flex gap-2">
          <button type="submit" disabled={processing} className="rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground disabled:opacity-60">
            Simpan
          </button>
          <Link href="/pelaporan/simpul" className="rounded-md border px-3 py-2 text-sm hover:bg-accent">Batal</Link>
        </div>
      </form>
    </PengelolaanLayout>
  )
}
