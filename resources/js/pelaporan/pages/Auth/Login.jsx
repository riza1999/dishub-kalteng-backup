import { Head, useForm } from '@inertiajs/react'

export default function Login() {
  const { data, setData, post, processing, errors } = useForm({ username: '', password: '' })

  const submit = (e) => {
    e.preventDefault()
    post('/login-pelaporan')
  }

  return (
    <>
      <Head title="Masuk Pelaporan" />
      <main className="mx-auto flex min-h-screen max-w-sm flex-col justify-center px-4">
        <img src="/assets/images/logo-dishub.png" alt="Logo Dishub Kalteng" className="mx-auto mb-4 h-16 w-auto" />
        <h1 className="mb-6 text-center text-xl font-semibold">Masuk Pelaporan Transportasi</h1>
        <form onSubmit={submit} className="space-y-4 rounded-lg border bg-card p-6">
          <div>
            <label htmlFor="username" className="mb-1 block text-sm font-medium">Username</label>
            <input
              id="username"
              type="text"
              autoComplete="username"
              autoFocus
              value={data.username}
              onChange={(e) => setData('username', e.target.value)}
              aria-invalid={!!errors.username}
              className="min-h-9 w-full rounded-md border border-input bg-transparent px-3 py-1.5 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30"
            />
            {errors.username && <p role="alert" className="mt-1 text-sm text-destructive">{errors.username}</p>}
          </div>
          <div>
            <label htmlFor="password" className="mb-1 block text-sm font-medium">Password</label>
            <input
              id="password"
              type="password"
              autoComplete="current-password"
              value={data.password}
              onChange={(e) => setData('password', e.target.value)}
              aria-invalid={!!errors.password}
              className="min-h-9 w-full rounded-md border border-input bg-transparent px-3 py-1.5 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30"
            />
            {errors.password && <p role="alert" className="mt-1 text-sm text-destructive">{errors.password}</p>}
          </div>
          <button
            type="submit"
            disabled={processing}
            className="w-full rounded-md bg-primary px-3 py-2 font-medium text-primary-foreground disabled:opacity-60"
          >
            {processing ? 'Memproses…' : 'Masuk'}
          </button>
        </form>
      </main>
    </>
  )
}
