import { Head } from '@inertiajs/react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import PanduanLangkah from '@/components/PanduanLangkah'
import langkah from '@/panduan/posko.json'

const PENGANTAR = (
  <>
    Panduan ini untuk Operator Posko yang mengelola Posko di kabupaten/kotanya dan mengisi Laporan Posko pada hari Posko buka. Akun dan password awal diberikan oleh Admin Pelaporan.
    Segera <a href="#ganti-password" className="underline underline-offset-4">ganti password</a> setelah pertama kali masuk.
  </>
)

export default function Posko() {
  return (
    <PengelolaanLayout title="Panduan Operator Posko">
      <Head title="Panduan Operator Posko" />
      <PanduanLangkah peran="posko" pengantar={PENGANTAR} langkah={langkah} />
    </PengelolaanLayout>
  )
}
