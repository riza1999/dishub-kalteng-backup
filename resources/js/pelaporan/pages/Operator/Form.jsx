import { Head, Link } from '@inertiajs/react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'
import FormAkun from '@/components/FormAkun'
import { Button } from '@/components/ui/button'

export default function Form({ simpul }) {
  const judul = `Tambah Operator Simpul: ${simpul.nama}`
  return (
    <PengelolaanLayout title={judul}>
      <Head title="Tambah Operator Simpul" />
      <div className="max-w-lg rounded-lg border bg-card p-4 md:p-6">
        <FormAkun
          action={`/pelaporan/simpul/${simpul.id}/operator`}
          batal={<Button asChild variant="outline"><Link href={`/pelaporan/simpul/${simpul.id}/operator`}>Batal</Link></Button>}
        />
      </div>
    </PengelolaanLayout>
  )
}
