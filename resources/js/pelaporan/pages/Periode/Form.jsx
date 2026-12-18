import { Head, Link } from '@inertiajs/react'
import FormPeriode from '@/components/FormPeriode'
import { Button } from '@/components/ui/button'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

export default function Form({ periode, kandidatPembanding = [] }) {
  const judul = periode ? 'Ubah Periode Pemantauan' : 'Tambah Periode Pemantauan'

  return (
    <PengelolaanLayout title={judul}>
      <Head title={judul} />
      <div className="max-w-lg rounded-lg border bg-card p-4 md:p-6">
        <FormPeriode
          periode={periode}
          kandidatPembanding={kandidatPembanding}
          batal={<Button asChild variant="outline"><Link href="/pelaporan/periode">Batal</Link></Button>}
        />
      </div>
    </PengelolaanLayout>
  )
}
