import { Head, Link, useForm } from '@inertiajs/react'
import { Input } from '@/components/ui/input'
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

export default function Form({ tempat, modaOptions, wilayahOptions }) {
  const { data, setData, post, put, processing, errors } = useForm({
    kode: tempat?.kode ?? '',
    nama: tempat?.nama ?? '',
    moda: tempat?.moda ?? '',
    kabupaten_kota_id: tempat?.kabupaten_kota_id ?? '',
  })

  const submit = (e) => {
    e.preventDefault()
    if (tempat) put(`/pelaporan/tempat/${tempat.id}`)
    else post('/pelaporan/tempat')
  }

  const judul = tempat ? 'Ubah Tempat' : 'Tambah Tempat'

  return (
    <PengelolaanLayout title={judul}>
      <Head title={judul} />
      <form onSubmit={submit} className="max-w-lg space-y-4 rounded-lg border bg-card p-6">
        <Field id="moda" label="Moda" error={errors.moda}>
          <Select value={data.moda} onValueChange={(v) => setData('moda', v)}>
            <SelectTrigger id="moda" className="w-full" aria-invalid={!!errors.moda || undefined}>
              <SelectValue placeholder="Pilih Moda" />
            </SelectTrigger>
            <SelectContent>
              {modaOptions.map((o) => <SelectItem key={o.value} value={o.value}>{o.label}</SelectItem>)}
            </SelectContent>
          </Select>
        </Field>
        <Field id="kode" label="Kode" error={errors.kode}>
          <Input id="kode" value={data.kode} onChange={(e) => setData('kode', e.target.value)} aria-invalid={!!errors.kode || undefined} />
        </Field>
        <Field id="nama" label="Nama" error={errors.nama}>
          <Input id="nama" value={data.nama} onChange={(e) => setData('nama', e.target.value)} aria-invalid={!!errors.nama || undefined} />
        </Field>
        <Field id="kabupaten_kota_id" label="Kabupaten/Kota" error={errors.kabupaten_kota_id}>
          <WilayahCombobox id="kabupaten_kota_id" value={data.kabupaten_kota_id} onChange={(v) => setData('kabupaten_kota_id', v)} options={wilayahOptions} invalid={!!errors.kabupaten_kota_id} />
        </Field>
        <div className="flex gap-2">
          <button type="submit" disabled={processing} className="rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground disabled:opacity-60">
            Simpan
          </button>
          <Link href="/pelaporan/tempat" className="rounded-md border px-3 py-2 text-sm hover:bg-accent">Batal</Link>
        </div>
      </form>
    </PengelolaanLayout>
  )
}
