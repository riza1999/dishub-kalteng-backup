import { Head, Link, useForm } from '@inertiajs/react'
import { Field, SelectField } from '@/components/FormField'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

const TANPA = 'none'

export default function Form({ periode, kandidatPembanding = [] }) {
  const { data, setData, post, put, processing, errors } = useForm({
    nama: periode?.nama ?? '',
    tanggal_mulai: periode?.dari ?? '',
    tanggal_selesai: periode?.sampai ?? '',
    hari_h: periode?.hari_h ?? '',
    periode_pembanding_id: periode?.periode_pembanding_id ?? '',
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
        <Field id="periode_pembanding_id" label="Periode Pembanding (opsional)" error={errors.periode_pembanding_id}>
          <SelectField
            id="periode_pembanding_id"
            value={data.periode_pembanding_id === '' ? TANPA : String(data.periode_pembanding_id)}
            onChange={(v) => setData('periode_pembanding_id', v === TANPA ? '' : v)}
            invalid={!!errors.periode_pembanding_id}
            options={[
              { value: TANPA, label: 'Tanpa Periode Pembanding' },
              ...kandidatPembanding.map((k) => ({ value: String(k.id), label: `${k.nama} (${k.dari} s.d. ${k.sampai})` })),
            ]}
          />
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
