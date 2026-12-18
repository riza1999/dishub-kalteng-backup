import { useForm } from '@inertiajs/react'
import { Field } from '@/components/FormField'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Textarea } from '@/components/ui/textarea'
import { cn } from '@/lib/utils'

const PELAYANAN = [
  ['pengunjung_posko', 'Pengunjung Posko'],
  ['pelayanan_kesehatan', 'Pelayanan Kesehatan'],
  ['pelayanan_informasi', 'Pelayanan Informasi'],
  ['penggunaan_rest_area', 'Penggunaan Rest Area'],
]

function Pilihan({ legend, name, options, value, onChange, error }) {
  return (
    <fieldset className="grid gap-2">
      <legend className="mb-1.5 text-sm font-medium">{legend}</legend>
      {options.map((o) => (
        <label
          key={o.value}
          className={cn(
            'flex cursor-pointer items-start gap-3 rounded-md border p-3 text-sm has-[:focus-visible]:ring-[3px] has-[:focus-visible]:ring-ring/50',
            value === o.value && 'border-primary bg-primary/5',
          )}
        >
          <input type="radio" name={name} value={o.value} checked={value === o.value} onChange={() => onChange(o.value)} className="mt-0.5 size-4 shrink-0" />
          <span className="grid gap-0.5">
            <span className="font-medium">{o.label}</span>
            {o.uraian && <span className="text-muted-foreground">{o.uraian}</span>}
          </span>
        </label>
      ))}
      {error && <p role="alert" className="text-sm text-destructive">{error}</p>}
    </fieldset>
  )
}

/** Isian rutin Laporan Posko: Kondisi Lalu Lintas, Kondisi Cuaca, Pelayanan Masyarakat, Catatan Petugas. */
export default function FormLaporanPosko({ posko, tanggal, laporan, personil = [], lalulintasOptions, cuacaOptions, onSelesai, batal }) {
  const { data, setData, put, processing, errors } = useForm({
    kondisi_lalu_lintas: laporan.kondisi_lalu_lintas ?? '',
    kondisi_cuaca: laporan.kondisi_cuaca ?? '',
    pengunjung_posko: laporan.pengunjung_posko ?? 0,
    pelayanan_kesehatan: laporan.pelayanan_kesehatan ?? 0,
    pelayanan_informasi: laporan.pelayanan_informasi ?? 0,
    penggunaan_rest_area: laporan.penggunaan_rest_area ?? 0,
    catatan_petugas: laporan.catatan_petugas ?? '',
    personil: Object.fromEntries(personil.map((p) => [p.instansi_id, p.jumlah])),
  })

  const submit = (e) => {
    e.preventDefault()
    put(`/pelaporan/laporan-posko/${posko.id}/${tanggal}`, { preserveScroll: true, onSuccess: () => onSelesai?.() })
  }

  return (
    <form onSubmit={submit} className="grid gap-5">
      <p className="rounded-md bg-muted p-3 text-sm">
        Catat kondisi terpadat dan cuaca terburuk yang terjadi sepanjang hari ini, bukan kondisi saat mengisi.
      </p>
      <Pilihan legend="Kondisi Lalu Lintas" name="kondisi_lalu_lintas" options={lalulintasOptions} value={data.kondisi_lalu_lintas} onChange={(v) => setData('kondisi_lalu_lintas', v)} error={errors.kondisi_lalu_lintas} />
      <Pilihan legend="Kondisi Cuaca" name="kondisi_cuaca" options={cuacaOptions} value={data.kondisi_cuaca} onChange={(v) => setData('kondisi_cuaca', v)} error={errors.kondisi_cuaca} />
      <fieldset className="grid gap-3 sm:grid-cols-2">
        <legend className="mb-1.5 text-sm font-medium sm:col-span-2">Pelayanan Masyarakat</legend>
        {PELAYANAN.map(([k, label]) => (
          <Field key={k} id={k} label={label} error={errors[k]}>
            <Input id={k} type="number" inputMode="numeric" min={0} step={1} value={data[k]} onChange={(e) => setData(k, e.target.value)} aria-invalid={!!errors[k] || undefined} />
          </Field>
        ))}
      </fieldset>
      {personil.length > 0 && (
        <fieldset className="grid gap-3 sm:grid-cols-2">
          <legend className="mb-1.5 text-sm font-medium sm:col-span-2">Personil</legend>
          {personil.map((p) => {
            const id = `personil_${p.instansi_id}`
            const galat = errors[`personil.${p.instansi_id}`]
            return (
              <Field key={p.instansi_id} id={id} label={p.aktif ? p.nama : `${p.nama} (nonaktif)`} error={galat}>
                <Input id={id} type="number" inputMode="numeric" min={0} step={1} value={data.personil[p.instansi_id]} onChange={(e) => setData('personil', { ...data.personil, [p.instansi_id]: e.target.value })} aria-invalid={!!galat || undefined} />
              </Field>
            )
          })}
        </fieldset>
      )}
      <Field id="catatan_petugas" label="Catatan Petugas" error={errors.catatan_petugas}>
        <Textarea id="catatan_petugas" rows={3} value={data.catatan_petugas} onChange={(e) => setData('catatan_petugas', e.target.value)} />
        <p className="mt-1 text-sm text-muted-foreground">Hanya terlihat oleh Operator Posko daerah ini dan Admin Pelaporan.</p>
      </Field>
      {errors.tanggal && <p role="alert" className="text-sm text-destructive">{errors.tanggal}</p>}
      <div className="flex justify-end gap-2">
        {batal}
        <Button type="submit" disabled={processing}>{processing ? 'Menyimpan…' : 'Simpan'}</Button>
      </div>
    </form>
  )
}
