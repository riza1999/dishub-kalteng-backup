import { useForm } from '@inertiajs/react'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Textarea } from '@/components/ui/textarea'
import { Field } from '@/components/FormField'

/** Isian Kejadian Menonjol, dipakai di modal Tambah/Ubah (Laporan/Show). `kejadian` ada = Ubah (put), kosong = Tambah (post). */
export default function FormKejadian({ kejadian, dasar, onSelesai, batal }) {
  const { data, setData, post, put, processing, errors } = useForm({
    judul: kejadian?.judul ?? '',
    waktu: kejadian?.waktu ?? '',
    uraian: kejadian?.uraian ?? '',
  })
  const submit = (e) => {
    e.preventDefault()
    const opsi = { preserveScroll: true, onSuccess: () => onSelesai?.() }
    if (kejadian) put(`/pelaporan/kejadian/${kejadian.id}`, opsi)
    else post(`${dasar}/kejadian`, opsi)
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
      <div className="flex flex-col-reverse gap-2 sm:col-span-2 sm:flex-row sm:justify-end">
        {batal}
        <Button type="submit" disabled={processing}>Simpan</Button>
      </div>
    </form>
  )
}
