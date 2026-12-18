import { Head, Link } from '@inertiajs/react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import FormAkun from '@/components/FormAkun'
import { Button } from '@/components/ui/button'

export default function Form() {
  return (
    <PengelolaanLayout title="Tambah Admin Pelaporan">
      <Head title="Tambah Admin Pelaporan" />
      <div className="max-w-lg rounded-lg border bg-card p-4 md:p-6">
        <FormAkun action="/pelaporan/admin-pelaporan" batal={<Button asChild variant="outline"><Link href="/pelaporan/admin-pelaporan">Batal</Link></Button>} />
      </div>
    </PengelolaanLayout>
  )
}
