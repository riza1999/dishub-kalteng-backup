import { useForm } from '@inertiajs/react'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'

/** Atur ulang password akun Operator Simpul. */
export default function FormResetPassword({ action, onSelesai, batal }) {
  const { data, setData, patch, processing, errors } = useForm({ password: '' })

  const submit = (e) => {
    e.preventDefault()
    patch(action, { preserveScroll: true, onSuccess: () => onSelesai?.() })
  }

  return (
    <form onSubmit={submit} className="grid gap-4">
      <div className="grid gap-1.5">
        <Label htmlFor="password_baru">Password baru</Label>
        <Input id="password_baru" type="password" autoComplete="new-password" value={data.password} onChange={(e) => setData('password', e.target.value)} aria-invalid={!!errors.password || undefined} />
        <p className="text-xs text-muted-foreground">Minimal 8 karakter. Sampaikan ke pemilik akun.</p>
        {errors.password && <p role="alert" className="text-sm text-destructive">{errors.password}</p>}
      </div>
      <div className="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        {batal}
        <Button type="submit" disabled={processing}>Simpan</Button>
      </div>
    </form>
  )
}
