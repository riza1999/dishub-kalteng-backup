import { Head, Link } from '@inertiajs/react'
import FormTempat from '@/components/FormTempat'
import { Button } from '@/components/ui/button'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

export default function Form({ tempat, modaOptions, wilayahOptions }) {
  const judul = tempat ? 'Ubah Tempat' : 'Tambah Tempat'

  return (
    <PengelolaanLayout title={judul}>
      <Head title={judul} />
      <div className="max-w-lg rounded-lg border bg-card p-4 md:p-6">
        <FormTempat
          tempat={tempat}
          modaOptions={modaOptions}
          wilayahOptions={wilayahOptions}
          batal={<Button asChild variant="outline"><Link href="/pelaporan/tempat">Batal</Link></Button>}
        />
      </div>
    </PengelolaanLayout>
  )
}
