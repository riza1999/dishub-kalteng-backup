import { useForm } from '@inertiajs/react'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import TempatCombobox from '@/components/TempatCombobox'
import Persinggahan from '@/components/Persinggahan'
import { Field, SelectField } from '@/components/FormField'

/** Isian Perjalanan, dipakai di modal Tambah/Ubah (Laporan/Show). `perjalanan` ada = Ubah (put), kosong = Tambah (post). */
export default function FormPerjalanan({ perjalanan, dasar, arahOptions, statusOptions, tempatOptions, simpulTempatId, onSelesai, batal }) {
  const { data, setData, post, put, processing, errors } = useForm({
    arah: perjalanan?.arah ?? 'berangkat',
    tempat_lawan_id: perjalanan?.tempat_lawan_id ?? '',
    persinggahan: perjalanan?.persinggahan ?? [],
    kendaraan: perjalanan?.kendaraan ?? '',
    waktu: perjalanan?.waktu ?? '',
    penumpang: perjalanan?.penumpang ?? '0',
    kargo_kg: perjalanan?.kargo_kg ?? '',
    status: perjalanan?.status ?? 'normal',
    menit_delay: perjalanan?.menit_delay ?? '',
    tujuan_divert_id: perjalanan?.tujuan_divert_id ?? '',
  })
  const f = (k) => ({ id: k, value: data[k] ?? '', onChange: (e) => setData(k, e.target.value), 'aria-invalid': !!errors[k] || undefined })

  const submit = (e) => {
    e.preventDefault()
    const opsi = { preserveScroll: true, onSuccess: () => onSelesai?.() }
    if (perjalanan) put(`/pelaporan/perjalanan/${perjalanan.id}`, opsi)
    else post(`${dasar}/perjalanan`, opsi)
  }

  return (
    <form onSubmit={submit} className="grid gap-3 sm:grid-cols-2">
      <Field id="arah" label="Arah" error={errors.arah}>
        <SelectField id="arah" value={data.arah} onChange={(v) => setData('arah', v)} options={arahOptions} invalid={!!errors.arah} />
      </Field>
      <Field id="status" label="Status Operasional" error={errors.status}>
        <SelectField id="status" value={data.status} onChange={(v) => setData('status', v)} options={statusOptions} invalid={!!errors.status} />
      </Field>
      <Field id="tempat_lawan_id" label={data.arah === 'datang' ? 'Tempat asal (Tempat Lawan)' : 'Tempat tujuan (Tempat Lawan)'} error={errors.tempat_lawan_id}>
        <TempatCombobox
          id="tempat_lawan_id"
          value={data.tempat_lawan_id}
          onChange={(id) => setData('tempat_lawan_id', id)}
          options={tempatOptions.filter((t) => t.id !== simpulTempatId && (t.aktif || t.id === data.tempat_lawan_id))}
          invalid={!!errors.tempat_lawan_id}
        />
      </Field>
      <Field id="kendaraan" label="Kendaraan (opsional)" error={errors.kendaraan}><Input {...f('kendaraan')} /></Field>
      <Persinggahan nilai={data.persinggahan} onChange={(v) => setData('persinggahan', v)} options={tempatOptions} errors={errors} />
      <Field id="waktu" label="Jam terjadwal (opsional)" error={errors.waktu}><Input type="time" {...f('waktu')} /></Field>
      <Field id="penumpang" label="Penumpang" error={errors.penumpang}><Input type="number" inputMode="numeric" min="0" {...f('penumpang')} /></Field>
      <Field id="kargo_kg" label="Kargo (kg, opsional)" error={errors.kargo_kg}><Input type="number" inputMode="numeric" min="0" {...f('kargo_kg')} /></Field>
      {data.status === 'delay' && (
        <Field id="menit_delay" label="Lama delay (menit)" error={errors.menit_delay}><Input type="number" inputMode="numeric" min="1" {...f('menit_delay')} /></Field>
      )}
      {data.status === 'divert' && (
        <Field id="tujuan_divert_id" label="Tujuan divert (opsional)" error={errors.tujuan_divert_id}>
          <TempatCombobox
            id="tujuan_divert_id"
            value={data.tujuan_divert_id}
            onChange={(id) => setData('tujuan_divert_id', id)}
            options={tempatOptions.filter((t) => t.aktif || t.id === data.tujuan_divert_id)}
            invalid={!!errors.tujuan_divert_id}
            placeholder="Pilih Tempat tujuan divert"
          />
        </Field>
      )}
      <div className="flex flex-col-reverse gap-2 sm:col-span-2 sm:flex-row sm:justify-end">
        {batal}
        <Button type="submit" disabled={processing}>Simpan</Button>
      </div>
    </form>
  )
}
