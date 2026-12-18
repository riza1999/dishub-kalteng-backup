import { Head } from '@inertiajs/react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import PanduanLangkah from '@/components/PanduanLangkah'
import langkah from '@/panduan/simpul.json'

const PENGANTAR = (
  <>
    Panduan ini untuk Operator Simpul yang mengisi Laporan Harian Simpulnya setiap hari. Akun dan password awal diberikan oleh Admin Pelaporan.
    Segera <a href="#ganti-password" className="underline underline-offset-4">ganti password</a> setelah pertama kali masuk.
  </>
)

export default function Simpul() {
  return (
    <PengelolaanLayout title="Panduan Operator Simpul">
      <Head title="Panduan Operator Simpul" />
      <PanduanLangkah peran="simpul" pengantar={PENGANTAR} langkah={langkah} />
    </PengelolaanLayout>
  )
}
