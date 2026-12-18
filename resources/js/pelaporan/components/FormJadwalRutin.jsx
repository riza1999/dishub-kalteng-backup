import { useForm } from '@inertiajs/react'
import { Button } from '@/components/ui/button'
import { Checkbox } from '@/components/ui/checkbox'
import { Input } from '@/components/ui/input'
import TempatCombobox from '@/components/TempatCombobox'
import Persinggahan from '@/components/Persinggahan'
import { Field, SelectField } from '@/components/FormField'

// Nomor hari ISO: 1 = Senin … 7 = Minggu.
export const HARI = [
  { n: 1, nama: 'Senin', singkat: 'Sen' },
  { n: 2, nama: 'Selasa', singkat: 'Sel' },
  { n: 3, nama: 'Rabu', singkat: 'Rab' },
  { n: 4, nama: 'Kamis', singkat: 'Kam' },
  { n: 5, nama: 'Jumat', singkat: 'Jum' },
  { n: 6, nama: 'Sabtu', singkat: 'Sab' },
  { n: 7, nama: 'Minggu', singkat: 'Min' },
]

/** Isian Jadwal Rutin, dipakai di modal Tambah/Ubah (JadwalRutin/Index). */
export default function FormJadwalRutin({ jadwal, simpul, arahOptions, tempatOptions, onSelesai, batal }) {
  const { data, setData, post, put, processing, errors } = useForm({
    arah: jadwal?.arah ?? 'berangkat',
    tempat_lawan_id: jadwal?.tempat_lawan_id ?? '',
    persinggahan: jadwal?.persinggahan ?? [],
    kendaraan: jadwal?.kendaraan ?? '',
    waktu: jadwal?.waktu ?? '',
    hari: jadwal?.hari ?? [],
  })
  const galatHari = errors.hari ?? Object.entries(errors).find(([k]) => k.startsWith('hari.'))?.[1]

  const submit = (e) => {
    e.preventDefault()
    const opsi = { preserveScroll: true, onSuccess: () => onSelesai?.() }
    const dasar = `/pelaporan/jadwal-rutin/${simpul.id}`
    if (jadwal) put(`${dasar}/${jadwal.id}`, opsi)
    else post(dasar, opsi)
  }
  const ubahHari = (n, centang) => setData('hari', centang ? [...data.hari, n] : data.hari.filter((x) => x !== n))

  return (
    <form onSubmit={submit} className="grid gap-4">
      <Field id="arah" label="Arah" error={errors.arah}>
        <SelectField id="arah" value={data.arah} onChange={(v) => setData('arah', v)} options={arahOptions} invalid={!!errors.arah} />
      </Field>
      <Field id="tempat_lawan_id" label={data.arah === 'datang' ? 'Tempat asal (Tempat Lawan)' : 'Tempat tujuan (Tempat Lawan)'} error={errors.tempat_lawan_id}>
        <TempatCombobox
          id="tempat_lawan_id"
          value={data.tempat_lawan_id}
          onChange={(id) => setData('tempat_lawan_id', id)}
          options={tempatOptions.filter((t) => t.id !== simpul.tempat_id && (t.aktif || t.id === data.tempat_lawan_id))}
          invalid={!!errors.tempat_lawan_id}
        />
      </Field>
      <Persinggahan nilai={data.persinggahan} onChange={(v) => setData('persinggahan', v)} options={tempatOptions} errors={errors} />
        <Field id="kendaraan" label="Kendaraan (opsional)" error={errors.kendaraan}>
          <Input id="kendaraan" value={data.kendaraan ?? ''} onChange={(e) => setData('kendaraan', e.target.value)} aria-invalid={!!errors.kendaraan || undefined} />
        </Field>
        <Field id="waktu" label="Jam terjadwal (opsional)" error={errors.waktu}>
          <Input id="waktu" type="time" value={data.waktu ?? ''} onChange={(e) => setData('waktu', e.target.value)} aria-invalid={!!errors.waktu || undefined} />
        </Field>
      <fieldset className={'sm:col-span-2'}>
        <legend className="mb-1.5 text-sm font-medium">Hari berlaku</legend>
        <div className="grid grid-cols-4 gap-2">
          {HARI.map((h) => (
            <label key={h.n} htmlFor={`hari-${h.n}`} className="flex min-h-11 items-center gap-1.5 rounded-md border border-input bg-transparent px-2 text-sm sm:gap-2 sm:px-3 dark:bg-input/30">
              <Checkbox id={`hari-${h.n}`} checked={data.hari.includes(h.n)} onCheckedChange={(c) => ubahHari(h.n, c === true)} />
              <span className="sm:hidden">{h.singkat}</span>
              <span className="hidden sm:inline">{h.nama}</span>
            </label>
          ))}
        </div>
        {galatHari && <p role="alert" className="mt-1 text-sm text-destructive">{galatHari}</p>}
      </fieldset>
      <div className="flex flex-col-reverse gap-2 sm:col-span-2 sm:flex-row sm:justify-end">
        {batal}
        <Button type="submit" disabled={processing}>Simpan</Button>
      </div>
    </form>
  )
}
