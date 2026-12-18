import { useForm } from '@inertiajs/react'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'

function Field({ id, label, hint, error, children }) {
  return (
    <div className="grid gap-1.5">
      <Label htmlFor={id}>{label}</Label>
      {children}
      {hint && !error && <p className="text-xs text-muted-foreground">{hint}</p>}
      {error && <p role="alert" className="text-sm text-destructive">{error}</p>}
    </div>
  )
}

/** Isian Instansi untuk modal Tambah dan Ubah di Instansi/Index. */
export default function FormInstansi({ instansi, urutanBerikutnya, onSelesai, batal }) {
  const { data, setData, post, put, processing, errors } = useForm({
    nama: instansi?.nama ?? '',
    urutan: instansi?.urutan ?? urutanBerikutnya ?? '',
  })

  const submit = (e) => {
    e.preventDefault()
    const opsi = { preserveScroll: true, onSuccess: () => onSelesai?.() }
    if (instansi) put(`/pelaporan/instansi/${instansi.id}`, opsi)
    else post('/pelaporan/instansi', opsi)
  }

  return (
    <form onSubmit={submit} className="grid gap-4">
      <Field id="nama" label="Nama" error={errors.nama}>
        <Input id="nama" value={data.nama} onChange={(e) => setData('nama', e.target.value)} aria-invalid={!!errors.nama || undefined} />
      </Field>
      <Field id="urutan" label="Urutan tampil" hint="Angka kecil tampil lebih dulu." error={errors.urutan}>
        <Input id="urutan" type="number" min="0" inputMode="numeric" value={data.urutan} onChange={(e) => setData('urutan', e.target.value)} aria-invalid={!!errors.urutan || undefined} />
      </Field>
      <div className="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        {batal}
        <Button type="submit" disabled={processing}>Simpan</Button>
      </div>
    </form>
  )
}
