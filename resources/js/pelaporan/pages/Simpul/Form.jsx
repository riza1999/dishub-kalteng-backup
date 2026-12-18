import { Head, Link } from '@inertiajs/react'
import FormSimpul from '@/components/FormSimpul'
import { Button } from '@/components/ui/button'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

export default function Form({ simpul, modaOptions, wilayahOptions, tempatOptions }) {
  const judul = simpul ? 'Ubah Simpul' : 'Tambah Simpul'

  return (
    <PengelolaanLayout title={judul}>
      <Head title={judul} />
      <div className="max-w-lg rounded-lg border bg-card p-4 md:p-6">
        <FormSimpul
          simpul={simpul}
          modaOptions={modaOptions}
          wilayahOptions={wilayahOptions}
          tempatOptions={tempatOptions}
          batal={<Button asChild variant="outline"><Link href="/pelaporan/simpul">Batal</Link></Button>}
        />
      </div>
    </PengelolaanLayout>
  )
}
