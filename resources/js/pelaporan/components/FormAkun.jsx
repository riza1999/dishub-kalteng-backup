import { useForm } from '@inertiajs/react'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'

function Field({ id, label, error, hint, children }) {
  return (
    <div className="grid gap-1.5">
      <Label htmlFor={id}>{label}</Label>
      {children}
      {hint && <p className="text-xs text-muted-foreground">{hint}</p>}
      {error && <p role="alert" className="text-sm text-destructive">{error}</p>}
    </div>
  )
}

/** Form akun baru (nama, username, password awal), dipakai Operator Simpul dan Admin Pelaporan. */
export default function FormAkun({ action, onSelesai, batal }) {
  const { data, setData, post, processing, errors } = useForm({ name: '', username: '', password: '' })

  const submit = (e) => {
    e.preventDefault()
    post(action, { preserveScroll: true, onSuccess: () => onSelesai?.() })
  }

  return (
    <form onSubmit={submit} className="grid gap-4">
      <Field id="name" label="Nama" error={errors.name}>
        <Input id="name" value={data.name} onChange={(e) => setData('name', e.target.value)} aria-invalid={!!errors.name || undefined} />
      </Field>
      <Field id="username" label="Username" error={errors.username} hint="Huruf, angka, titik, strip, atau garis bawah. Dipakai untuk masuk.">
        <Input id="username" autoComplete="off" value={data.username} onChange={(e) => setData('username', e.target.value)} aria-invalid={!!errors.username || undefined} />
      </Field>
      <Field id="password" label="Password awal" error={errors.password} hint="Minimal 8 karakter. Sampaikan ke pemilik akun.">
        <Input id="password" type="password" autoComplete="new-password" value={data.password} onChange={(e) => setData('password', e.target.value)} aria-invalid={!!errors.password || undefined} />
      </Field>
      <div className="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        {batal}
        <Button type="submit" disabled={processing}>Simpan</Button>
      </div>
    </form>
  )
}
