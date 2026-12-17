import { useState } from 'react'
import { Head, router, useForm } from '@inertiajs/react'
import { Button } from '@/components/ui/button'
import { Checkbox } from '@/components/ui/checkbox'
import { Input } from '@/components/ui/input'
import TempatCombobox from '@/components/TempatCombobox'
import Persinggahan from '@/components/Persinggahan'
import { Field, SelectField } from '@/components/FormField'
import PengelolaanLayout from '@/layouts/PengelolaanLayout'

// Nomor hari ISO: 1 = Senin … 7 = Minggu.
const HARI = [
  { n: 1, nama: 'Senin', singkat: 'Sen' },
  { n: 2, nama: 'Selasa', singkat: 'Sel' },
  { n: 3, nama: 'Rabu', singkat: 'Rab' },
  { n: 4, nama: 'Kamis', singkat: 'Kam' },
  { n: 5, nama: 'Jumat', singkat: 'Jum' },
  { n: 6, nama: 'Sabtu', singkat: 'Sab' },
  { n: 7, nama: 'Minggu', singkat: 'Min' },
]

const kosong = { arah: 'berangkat', tempat_lawan_id: '', persinggahan: [], kendaraan: '', waktu: '', hari: [] }

function ringkasHari(hari) {
  return hari.length === 7 ? 'Setiap hari' : HARI.filter((h) => hari.includes(h.n)).map((h) => h.singkat).join(', ')
}

function FormJadwal({ awal, url, method, simpul, arahOptions, tempatOptions, onSelesai }) {
  const { data, setData, post, put, processing, errors, reset } = useForm(awal ?? kosong)
  const galatHari = errors.hari ?? Object.entries(errors).find(([k]) => k.startsWith('hari.'))?.[1]

  const submit = (e) => {
    e.preventDefault()
    const opsi = { preserveScroll: true, onSuccess: () => { reset(); onSelesai() } }
    if (method === 'put') put(url, opsi)
    else post(url, opsi)
  }
  const ubahHari = (n, centang) => setData('hari', centang ? [...data.hari, n] : data.hari.filter((x) => x !== n))

  return (
    <form onSubmit={submit} className="grid gap-3 rounded-lg border bg-card p-4 sm:grid-cols-2">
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
      <fieldset className="sm:col-span-2">
        <legend className="mb-1 text-sm font-medium">Hari berlaku</legend>
        <div className="grid grid-cols-2 gap-2 sm:grid-cols-4 lg:grid-cols-7">
          {HARI.map((h) => (
            <label key={h.n} htmlFor={`hari-${h.n}`} className="flex min-h-11 items-center gap-2 rounded-md border border-input bg-transparent px-3 text-sm dark:bg-input/30">
              <Checkbox id={`hari-${h.n}`} checked={data.hari.includes(h.n)} onCheckedChange={(c) => ubahHari(h.n, c === true)} />
              {h.nama}
            </label>
          ))}
        </div>
        {galatHari && <p role="alert" className="mt-1 text-sm text-destructive">{galatHari}</p>}
      </fieldset>
      <div className="flex gap-2 sm:col-span-2">
        <Button type="submit" disabled={processing}>Simpan</Button>
        <Button type="button" variant="outline" onClick={onSelesai}>Batal</Button>
      </div>
    </form>
  )
}

export default function Index({ simpul, simpuls, bisaPilihSimpul, jadwals, tempatOptions, arahOptions }) {
  const [mode, setMode] = useState(null) // null | 'baru' | id baris yang diubah
  const dasar = `/pelaporan/jadwal-rutin/${simpul.id}`
  const arahLabel = Object.fromEntries(arahOptions.map((a) => [a.value, a.label]))
  const hapus = (j) => {
    if (window.confirm(`Hapus Jadwal Rutin ${j.rute}? Laporan Harian yang sudah ada tidak berubah.`)) {
      router.delete(`${dasar}/${j.id}`, { preserveScroll: true })
    }
  }
  const props = { simpul, arahOptions, tempatOptions, onSelesai: () => setMode(null) }

  return (
    <PengelolaanLayout title={`Jadwal Rutin ${simpul.nama}`}>
      <Head title={`Jadwal Rutin ${simpul.nama}`} />
      <p className="mb-4 text-sm text-muted-foreground">
        Daftar Perjalanan baku Simpul ini beserta hari berlakunya. Mengubahnya tidak mengubah Laporan Harian yang sudah ada.
      </p>
      {bisaPilihSimpul && (
        <div className="mb-4 max-w-sm rounded-lg border bg-card p-4">
          <Field id="pilih-simpul" label="Simpul">
            <SelectField
              id="pilih-simpul"
              value={String(simpul.id)}
              onChange={(v) => router.get(`/pelaporan/jadwal-rutin/${v}`)}
              options={simpuls.map((s) => ({ value: String(s.id), label: s.nama }))}
            />
          </Field>
        </div>
      )}

      {mode === 'baru' ? (
        <FormJadwal key="baru" url={dasar} method="post" {...props} />
      ) : (
        <Button onClick={() => setMode('baru')}>Tambah Jadwal Rutin</Button>
      )}

      <ul className="mt-4 space-y-3">
        {jadwals.length === 0 && <li className="text-sm text-muted-foreground">Belum ada Jadwal Rutin.</li>}
        {jadwals.map((j) => (
          <li key={j.id}>
            {mode === j.id ? (
              <FormJadwal key={j.id} awal={{ ...j }} url={`${dasar}/${j.id}`} method="put" {...props} />
            ) : (
              <div className="rounded-lg border bg-card p-4">
                <div className="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                  <span className="text-base font-semibold">{j.rute}</span>
                  <span className="text-sm text-muted-foreground">{arahLabel[j.arah]}</span>
                </div>
                <dl className="mt-2 grid gap-x-4 gap-y-1 text-sm sm:grid-cols-3">
                  <div><dt className="inline text-muted-foreground">Jam: </dt><dd className="inline">{j.waktu ?? '–'}</dd></div>
                  <div><dt className="inline text-muted-foreground">Kendaraan: </dt><dd className="inline">{j.kendaraan ?? '–'}</dd></div>
                  <div><dt className="inline text-muted-foreground">Hari: </dt><dd className="inline">{ringkasHari(j.hari)}</dd></div>
                </dl>
                <div className="mt-3 flex gap-2">
                  <Button size="sm" variant="outline" onClick={() => setMode(j.id)}>Ubah</Button>
                  <Button size="sm" variant="outline" onClick={() => hapus(j)}>Hapus</Button>
                </div>
              </div>
            )}
          </li>
        ))}
      </ul>
    </PengelolaanLayout>
  )
}
