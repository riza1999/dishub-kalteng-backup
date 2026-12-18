import { useForm } from '@inertiajs/react'
import { Field, SelectField } from '@/components/FormField'
import DatePicker from '@/components/DatePicker'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'

const TANPA = 'none'

/** Isian Periode Pemantauan, dipakai di modal Tambah/Ubah (Periode/Index) dan halaman Periode/Form. */
export default function FormPeriode({ periode, kandidatPembanding = [], onSelesai, batal }) {
  const { data, setData, post, put, processing, errors } = useForm({
    nama: periode?.nama ?? '',
    tanggal_mulai: periode?.dari ?? '',
    tanggal_selesai: periode?.sampai ?? '',
    hari_h: periode?.hari_h ?? '',
    periode_pembanding_id: periode?.periode_pembanding_id ?? '',
  })

  const submit = (e) => {
    e.preventDefault()
    const opsi = { preserveScroll: true, onSuccess: () => onSelesai?.() }
    if (periode) put(`/pelaporan/periode/${periode.id}`, opsi)
    else post('/pelaporan/periode', opsi)
  }

  return (
    <form onSubmit={submit} className="grid gap-4">
      <Field id="nama" label="Nama" error={errors.nama}>
        <Input id="nama" value={data.nama} onChange={(e) => setData('nama', e.target.value)} aria-invalid={!!errors.nama || undefined} />
      </Field>
      <Field id="tanggal_mulai" label="Tanggal mulai" error={errors.tanggal_mulai}>
        <DatePicker id="tanggal_mulai" value={data.tanggal_mulai} onChange={(v) => setData('tanggal_mulai', v)} invalid={!!errors.tanggal_mulai} />
      </Field>
      <Field id="tanggal_selesai" label="Tanggal selesai" error={errors.tanggal_selesai}>
        <DatePicker id="tanggal_selesai" value={data.tanggal_selesai} min={data.tanggal_mulai} onChange={(v) => setData('tanggal_selesai', v)} invalid={!!errors.tanggal_selesai} />
      </Field>
      <Field id="hari_h" label="Hari-H" error={errors.hari_h}>
        <DatePicker id="hari_h" value={data.hari_h} min={data.tanggal_mulai} max={data.tanggal_selesai} onChange={(v) => setData('hari_h', v)} invalid={!!errors.hari_h} />
      </Field>
      <Field id="periode_pembanding_id" label="Periode Pembanding (opsional)" error={errors.periode_pembanding_id}>
        <SelectField
          id="periode_pembanding_id"
          value={data.periode_pembanding_id === '' || data.periode_pembanding_id == null ? TANPA : String(data.periode_pembanding_id)}
          onChange={(v) => setData('periode_pembanding_id', v === TANPA ? '' : v)}
          invalid={!!errors.periode_pembanding_id}
          options={[
            { value: TANPA, label: 'Tanpa Periode Pembanding' },
            ...kandidatPembanding.filter((k) => k.id !== periode?.id).map((k) => ({ value: String(k.id), label: `${k.nama} (${k.dari} s.d. ${k.sampai})` })),
          ]}
        />
      </Field>
      <div className="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        {batal}
        <Button type="submit" disabled={processing}>Simpan</Button>
      </div>
    </form>
  )
}
