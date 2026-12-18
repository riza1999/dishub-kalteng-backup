import { useForm } from '@inertiajs/react'
import DatePicker from '@/components/DatePicker'
import { Field } from '@/components/FormField'
import { Button } from '@/components/ui/button'

/** Isian Masa Operasional satu Posko, dipakai di modal Tambah dan Ubah (Posko/MasaOperasional). */
export default function FormMasaOperasional({ posko, masa, onSelesai, batal }) {
  const { data, setData, post, put, processing, errors } = useForm({
    tanggal_mulai: masa?.dari ?? '',
    tanggal_selesai: masa?.sampai ?? '',
  })

  const submit = (e) => {
    e.preventDefault()
    const opsi = { preserveScroll: true, onSuccess: () => onSelesai?.() }
    const dasar = `/pelaporan/kelola-posko/${posko.id}/masa-operasional`
    if (masa) put(`${dasar}/${masa.id}`, opsi)
    else post(dasar, opsi)
  }

  return (
    <form onSubmit={submit} className="grid gap-4">
      <Field id="tanggal_mulai" label="Tanggal mulai" error={errors.tanggal_mulai}>
        <DatePicker id="tanggal_mulai" value={data.tanggal_mulai} onChange={(v) => setData('tanggal_mulai', v)} invalid={!!errors.tanggal_mulai} />
      </Field>
      <Field id="tanggal_selesai" label="Tanggal selesai" error={errors.tanggal_selesai}>
        <DatePicker id="tanggal_selesai" value={data.tanggal_selesai} min={data.tanggal_mulai} onChange={(v) => setData('tanggal_selesai', v)} invalid={!!errors.tanggal_selesai} />
      </Field>
      <div className="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        {batal}
        <Button type="submit" disabled={processing}>Simpan</Button>
      </div>
    </form>
  )
}
