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

/** Isian Simpul, dipakai di modal Tambah (Simpul/Index) dan halaman Ubah (Simpul/Form). */
export default function FormSimpul({ simpul, modaOptions, wilayahOptions, tempatOptions, onSelesai, batal }) {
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
    const opsi = { preserveScroll: true, onSuccess: () => onSelesai?.() }
    if (simpul) put(`/pelaporan/simpul/${simpul.id}`, opsi)
    else post('/pelaporan/simpul', opsi)
  }

  return (
    <form onSubmit={submit} className="grid gap-4">
      <Field id="nama" label="Nama" error={errors.nama}>
        <Input id="nama" value={data.nama} onChange={(e) => setData('nama', e.target.value)} aria-invalid={!!errors.nama || undefined} />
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
      <div className="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        {batal}
        <Button type="submit" disabled={processing}>Simpan</Button>
      </div>
    </form>
  )
}
