import { Link, router, usePage } from '@inertiajs/react'

export default function PengelolaanLayout({ title, children }) {
  const { flash, auth } = usePage().props
  const success = flash?.success
  const roles = auth?.roles ?? []
  const pengelola = roles.includes('admin-pelaporan') || roles.includes('superadmin')

  return (
    <>
      <header className="border-b bg-card">
        <div className="mx-auto flex max-w-5xl items-center gap-3 px-4 py-3">
          <img src="/assets/images/logo-dishub.png" alt="Logo Dishub Kalteng" className="h-10 w-auto" />
          <span className="font-semibold">Pengelolaan Pelaporan</span>
          <nav className="ml-6 flex gap-4 text-sm">
            {roles.includes('operator-simpul') && <Link href="/pelaporan/beranda" className="hover:underline">Beranda</Link>}
            {pengelola && <Link href="/pelaporan/laporan" className="hover:underline">Laporan</Link>}
            {(pengelola || roles.includes('operator-simpul')) && <Link href="/pelaporan/jadwal-rutin" className="hover:underline">Jadwal Rutin</Link>}
            {pengelola && <Link href="/pelaporan/simpul" className="hover:underline">Simpul</Link>}
            {pengelola && <Link href="/pelaporan/tempat" className="hover:underline">Tempat</Link>}
            {pengelola && <Link href="/pelaporan/periode" className="hover:underline">Periode</Link>}
            {roles.includes('superadmin') && <Link href="/pelaporan/admin-pelaporan" className="hover:underline">Admin Pelaporan</Link>}
            <Link href="/pelaporan/password" className="hover:underline">Ganti Password</Link>
          </nav>
          <button
            type="button"
            onClick={() => router.post('/pelaporan/logout')}
            className="ml-auto rounded-md border px-3 py-1.5 text-sm hover:bg-accent"
          >
            Keluar
          </button>
        </div>
      </header>
      <main className="mx-auto max-w-5xl px-4 py-6">
        <h1 className="mb-4 text-xl font-semibold">{title}</h1>
        {success && (
          <p role="status" className="mb-4 rounded-md border bg-secondary px-3 py-2 text-sm">{success}</p>
        )}
        {children}
      </main>
    </>
  )
}
