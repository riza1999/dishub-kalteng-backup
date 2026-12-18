import { Head, Link } from '@inertiajs/react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import simpul from '@/panduan/simpul.json'
import posko from '@/panduan/posko.json'

const DAFTAR = [
  { href: '/pelaporan/panduan/simpul', judul: 'Panduan Operator Simpul', jumlah: simpul.length, uraian: 'Mengisi Laporan Harian Simpul: Jadwal Rutin, Perjalanan, Kejadian Menonjol, dan foto.' },
  { href: '/pelaporan/panduan/posko', judul: 'Panduan Operator Posko', jumlah: posko.length, uraian: 'Mengelola Posko dan Masa Operasional, lalu mengisi Laporan Posko.' },
]

/** Hanya Admin Pelaporan dan superadmin yang sampai di sini; operator langsung diarahkan ke panduan perannya. */
export default function Index() {
  return (
    <PengelolaanLayout title="Panduan">
      <Head title="Panduan" />
      <p className="max-w-prose text-sm">Pilih panduan yang ingin Anda baca, misalnya saat membantu operator lewat telepon.</p>
      <ul className="max-w-2xl divide-y border-y">
        {DAFTAR.map((d) => (
          <li key={d.href}>
            <Link href={d.href} className="grid min-h-11 gap-0.5 py-3 hover:bg-muted/50 focus-visible:bg-muted/50">
              <span className="text-sm font-medium underline-offset-4 hover:underline">{d.judul}</span>
              <span className="text-sm text-muted-foreground">{d.uraian} {d.jumlah} langkah.</span>
            </Link>
          </li>
        ))}
      </ul>
    </PengelolaanLayout>
  )
}
