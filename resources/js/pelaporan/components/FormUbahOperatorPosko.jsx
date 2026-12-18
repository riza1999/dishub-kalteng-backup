import { useForm } from '@inertiajs/react'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import WilayahCombobox from '@/components/WilayahCombobox'

/** Ubah nama dan kabupaten/kota akun Operator Posko. Beri `key={operator.id}` agar nilai awal terisi ulang. */
export default function FormUbahOperatorPosko({ operator, wilayahOptions, onSelesai, batal }) {
  const { data, setData, put, processing, errors } = useForm({
    name: operator.name,
    kabupaten_kota_id: String(operator.kabupaten_kota_id ?? ''),
  })

  const submit = (e) => {
    e.preventDefault()
    put(`/pelaporan/operator-posko/${operator.id}`, { preserveScroll: true, onSuccess: () => onSelesai?.() })
  }

  return (
    <form onSubmit={submit} className="grid gap-4">
      <div className="grid gap-1.5">
        <Label htmlFor="ubah_name">Nama</Label>
        <Input id="ubah_name" value={data.name} onChange={(e) => setData('name', e.target.value)} aria-invalid={!!errors.name || undefined} />
        {errors.name && <p role="alert" className="text-sm text-destructive">{errors.name}</p>}
      </div>
      <div className="grid gap-1.5">
        <Label htmlFor="ubah_kabupaten_kota_id">Kabupaten/Kota</Label>
        <WilayahCombobox id="ubah_kabupaten_kota_id" value={data.kabupaten_kota_id} onChange={(v) => setData('kabupaten_kota_id', v)} options={wilayahOptions} invalid={!!errors.kabupaten_kota_id} />
        {errors.kabupaten_kota_id && <p role="alert" className="text-sm text-destructive">{errors.kabupaten_kota_id}</p>}
      </div>
      <div className="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        {batal}
        <Button type="submit" disabled={processing}>Simpan</Button>
      </div>
    </form>
  )
}
