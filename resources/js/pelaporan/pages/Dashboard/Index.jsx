import { Head } from '@inertiajs/react'

export default function Index() {
  return (
    <>
      <Head title="Dashboard Pelaporan Transportasi Kalteng" />
      <header className="border-b bg-card">
        <div className="mx-auto flex max-w-7xl items-center gap-3 px-4 py-4">
          <a href="/" aria-label="Kembali ke beranda">
            <img src="/assets/images/logo-dishub.png" alt="Logo Dishub Kalteng" className="h-12 w-auto" />
          </a>
          <h1 className="text-lg font-semibold md:text-xl">Dashboard Pelaporan Transportasi Kalteng</h1>
        </div>
      </header>
      <main className="mx-auto max-w-7xl px-4 py-6" />
    </>
  )
}
