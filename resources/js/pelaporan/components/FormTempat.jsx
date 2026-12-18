import { useForm } from '@inertiajs/react'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import WilayahCombobox from '@/components/WilayahCombobox'

function Field({ id, label, error, children }) {
  return (
    <div className="grid gap-1.5">
      <Label htmlFor={id}>{label}</Label>
      {children}
      {error && <p role="alert" className="text-sm text-destructive">{error}</p>}
    </div>
  )
}

/** Isian Tempat, dipakai di modal Tambah/Ubah (Tempat/Index) dan halaman Tempat/Form. */
export default function FormTempat({ tempat, modaOptions, wilayahOptions, onSelesai, batal }) {
  const { data, setData, post, put, processing, errors } = useForm({
    kode: tempat?.kode ?? '',
    nama: tempat?.nama ?? '',
    moda: tempat?.moda ?? '',
    kabupaten_kota_id: tempat?.kabupaten_kota_id ?? '',
  })

  const submit = (e) => {
    e.preventDefault()
    const opsi = { preserveScroll: true, onSuccess: () => onSelesai?.() }
    if (tempat) put(`/pelaporan/tempat/${tempat.id}`, opsi)
    else post('/pelaporan/tempat', opsi)
  }

  return (
    <form onSubmit={submit} className="grid gap-4">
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
      <div className="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        {batal}
        <Button type="submit" disabled={processing}>Simpan</Button>
      </div>
    </form>
  )
}
