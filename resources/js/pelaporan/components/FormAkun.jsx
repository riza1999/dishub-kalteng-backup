import { Link, useForm } from '@inertiajs/react'

function Field({ id, label, error, hint, children }) {
  return (
    <div>
      <label htmlFor={id} className="mb-1 block text-sm font-medium">{label}</label>
      {children}
      {hint && <p className="mt-1 text-xs text-muted-foreground">{hint}</p>}
      {error && <p role="alert" className="mt-1 text-sm text-destructive">{error}</p>}
    </div>
  )
}

const input = 'min-h-9 w-full rounded-md border border-input bg-transparent px-3 py-1.5 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30'

/** Form akun baru (nama, username, password awal), dipakai Operator Simpul dan Admin Pelaporan. */
export default function FormAkun({ action, batalHref }) {
  const { data, setData, post, processing, errors } = useForm({ name: '', username: '', password: '' })

  const submit = (e) => {
    e.preventDefault()
    post(action)
  }

  return (
    <form onSubmit={submit} className="max-w-lg space-y-4 rounded-lg border bg-card p-6">
      <Field id="name" label="Nama" error={errors.name}>
        <input id="name" className={input} value={data.name} onChange={(e) => setData('name', e.target.value)} />
      </Field>
      <Field id="username" label="Username" error={errors.username} hint="Huruf, angka, titik, strip, atau garis bawah. Dipakai untuk masuk.">
        <input id="username" autoComplete="off" className={input} value={data.username} onChange={(e) => setData('username', e.target.value)} />
      </Field>
      <Field id="password" label="Password awal" error={errors.password} hint="Minimal 8 karakter. Sampaikan ke pemilik akun.">
        <input id="password" type="password" autoComplete="new-password" className={input} value={data.password} onChange={(e) => setData('password', e.target.value)} />
      </Field>
      <div className="flex gap-2">
        <button type="submit" disabled={processing} className="rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground disabled:opacity-60">
          Simpan
        </button>
        <Link href={batalHref} className="rounded-md border px-3 py-2 text-sm hover:bg-accent">Batal</Link>
      </div>
    </form>
  )
}
