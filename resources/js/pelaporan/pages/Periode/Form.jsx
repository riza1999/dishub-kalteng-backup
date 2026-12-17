import { Head, Link, useForm } from '@inertiajs/react'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

function Field({ id, label, error, children }) {
  return (
    <div>
      <label htmlFor={id} className="mb-1 block text-sm font-medium">{label}</label>
      {children}
      {error && <p role="alert" className="mt-1 text-sm text-destructive">{error}</p>}
    </div>
  )
}

export default function Form({ periode }) {
  const { data, setData, post, put, processing, errors } = useForm({
    nama: periode?.nama ?? '',
    tanggal_mulai: periode?.dari ?? '',
    tanggal_selesai: periode?.sampai ?? '',
    hari_h: periode?.hari_h ?? '',
  })

  const submit = (e) => {
    e.preventDefault()
    if (periode) put(`/pelaporan/periode/${periode.id}`)
    else post('/pelaporan/periode')
  }

  const input = 'min-h-9 w-full rounded-md border border-input bg-transparent px-3 py-1.5 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30'
  const judul = periode ? 'Ubah Periode Pemantauan' : 'Tambah Periode Pemantauan'

  return (
    <PengelolaanLayout title={judul}>
      <Head title={judul} />
      <form onSubmit={submit} className="max-w-lg space-y-4 rounded-lg border bg-card p-6">
        <Field id="nama" label="Nama" error={errors.nama}>
          <input id="nama" className={input} value={data.nama} onChange={(e) => setData('nama', e.target.value)} />
        </Field>
        <Field id="tanggal_mulai" label="Tanggal mulai" error={errors.tanggal_mulai}>
          <input id="tanggal_mulai" type="date" className={input} value={data.tanggal_mulai} onChange={(e) => setData('tanggal_mulai', e.target.value)} />
        </Field>
        <Field id="tanggal_selesai" label="Tanggal selesai" error={errors.tanggal_selesai}>
          <input id="tanggal_selesai" type="date" className={input} value={data.tanggal_selesai} min={data.tanggal_mulai} onChange={(e) => setData('tanggal_selesai', e.target.value)} />
        </Field>
        <Field id="hari_h" label="Hari-H" error={errors.hari_h}>
          <input id="hari_h" type="date" className={input} value={data.hari_h} min={data.tanggal_mulai} max={data.tanggal_selesai} onChange={(e) => setData('hari_h', e.target.value)} />
        </Field>
        <div className="flex gap-2">
          <button type="submit" disabled={processing} className="rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground disabled:opacity-60">
            Simpan
          </button>
          <Link href="/pelaporan/periode" className="rounded-md border px-3 py-2 text-sm hover:bg-accent">Batal</Link>
        </div>
      </form>
    </PengelolaanLayout>
  )
}
