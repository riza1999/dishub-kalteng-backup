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

export default function Form({ simpul, modaOptions, wilayahOptions }) {
  const { data, setData, post, put, processing, errors } = useForm({
    nama: simpul?.nama ?? '',
    moda: simpul?.moda ?? '',
    kabupaten_kota_id: simpul?.kabupaten_kota_id ?? '',
  })

  const submit = (e) => {
    e.preventDefault()
    if (simpul) put(`/pelaporan/simpul/${simpul.id}`)
    else post('/pelaporan/simpul')
  }

  const input = 'w-full rounded-md border bg-background px-3 py-2'
  const judul = simpul ? 'Ubah Simpul' : 'Tambah Simpul'

  return (
    <PengelolaanLayout title={judul}>
      <Head title={judul} />
      <form onSubmit={submit} className="max-w-lg space-y-4 rounded-lg border bg-card p-6">
        <Field id="nama" label="Nama" error={errors.nama}>
          <input id="nama" className={input} value={data.nama} onChange={(e) => setData('nama', e.target.value)} />
        </Field>
        <Field id="moda" label="Moda" error={errors.moda}>
          <select id="moda" className={input} value={data.moda} onChange={(e) => setData('moda', e.target.value)}>
            <option value="">Pilih Moda</option>
            {modaOptions.map((o) => <option key={o.value} value={o.value}>{o.label}</option>)}
          </select>
        </Field>
        <Field id="kabupaten_kota_id" label="Kabupaten/Kota" error={errors.kabupaten_kota_id}>
          <select id="kabupaten_kota_id" className={input} value={data.kabupaten_kota_id} onChange={(e) => setData('kabupaten_kota_id', e.target.value)}>
            <option value="">Pilih Kabupaten/Kota</option>
            {wilayahOptions.map((p) => (
              <optgroup key={p.id} label={p.nama}>
                {p.kabupaten_kotas.map((k) => <option key={k.id} value={k.id}>{k.nama}</option>)}
              </optgroup>
            ))}
          </select>
        </Field>
        <div className="flex gap-2">
          <button type="submit" disabled={processing} className="rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground disabled:opacity-60">
            Simpan
          </button>
          <Link href="/pelaporan/simpul" className="rounded-md border px-3 py-2 text-sm hover:bg-accent">Batal</Link>
        </div>
      </form>
    </PengelolaanLayout>
  )
}
