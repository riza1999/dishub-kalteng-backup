import { Head } from '@inertiajs/react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import FormAkun from '@/components/FormAkun'

export default function Form() {
  return (
    <PengelolaanLayout title="Tambah Admin Pelaporan">
      <Head title="Tambah Admin Pelaporan" />
      <FormAkun action="/pelaporan/admin-pelaporan" batalHref="/pelaporan/admin-pelaporan" />
    </PengelolaanLayout>
  )
}
