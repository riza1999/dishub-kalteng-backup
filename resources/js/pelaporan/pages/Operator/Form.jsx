import { Head } from '@inertiajs/react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import FormAkun from '@/components/FormAkun'

export default function Form({ simpul }) {
  const judul = `Tambah Operator Simpul: ${simpul.nama}`
  return (
    <PengelolaanLayout title={judul}>
      <Head title="Tambah Operator Simpul" />
      <FormAkun action={`/pelaporan/simpul/${simpul.id}/operator`} batalHref={`/pelaporan/simpul/${simpul.id}/operator`} />
    </PengelolaanLayout>
  )
}
