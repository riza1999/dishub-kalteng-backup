import { Head, useForm } from '@inertiajs/react'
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

const input = 'min-h-9 w-full rounded-md border border-input bg-transparent px-3 py-1.5 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30'

export default function Password() {
  const { data, setData, put, processing, errors, reset } = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
  })

  const submit = (e) => {
    e.preventDefault()
    put('/pelaporan/password', { onSuccess: () => reset() })
  }

  return (
    <PengelolaanLayout title="Ganti Password">
      <Head title="Ganti Password" />
      <form onSubmit={submit} className="max-w-lg space-y-4 rounded-lg border bg-card p-6">
        <Field id="current_password" label="Password saat ini" error={errors.current_password}>
          <input id="current_password" type="password" autoComplete="current-password" className={input} value={data.current_password} onChange={(e) => setData('current_password', e.target.value)} />
        </Field>
        <Field id="password" label="Password baru" error={errors.password}>
          <input id="password" type="password" autoComplete="new-password" className={input} value={data.password} onChange={(e) => setData('password', e.target.value)} />
        </Field>
        <Field id="password_confirmation" label="Ulangi password baru" error={errors.password_confirmation}>
          <input id="password_confirmation" type="password" autoComplete="new-password" className={input} value={data.password_confirmation} onChange={(e) => setData('password_confirmation', e.target.value)} />
        </Field>
        <button type="submit" disabled={processing} className="rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground disabled:opacity-60">
          Simpan
        </button>
      </form>
    </PengelolaanLayout>
  )
}
