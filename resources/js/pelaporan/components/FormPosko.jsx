import { useForm } from '@inertiajs/react'
import { Field } from '@/components/FormField'
import WilayahCombobox from '@/components/WilayahCombobox'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'

// Google Maps menyalin koordinat sebagai "-2.224195, 113.945254".
const PASANGAN_KOORDINAT = /^\s*(-?\d+(?:\.\d+)?)\s*[,;\s]\s*(-?\d+(?:\.\d+)?)\s*$/

/**
 * Isian Posko, dipakai di modal Tambah dan Ubah (Posko/Index).
 * Admin memilih kabupaten/kota; Operator Posko tidak, daerahnya dari akun.
 */
export default function FormPosko({ posko, bisaPilihDaerah, wilayahOptions, onSelesai, batal }) {
  const { data, setData, post, put, processing, errors } = useForm({
    nama: posko?.nama ?? '',
    kabupaten_kota_id: posko?.kabupaten_kota_id ?? '',
    keterangan_lokasi: posko?.keterangan_lokasi ?? '',
    latitude: posko?.latitude ?? '',
    longitude: posko?.longitude ?? '',
  })

  const tempelKoordinat = (e) => {
    const cocok = e.clipboardData.getData('text').match(PASANGAN_KOORDINAT)
    if (!cocok) return
    e.preventDefault()
    setData((d) => ({ ...d, latitude: cocok[1], longitude: cocok[2] }))
  }

  const submit = (e) => {
    e.preventDefault()
    const opsi = { preserveScroll: true, onSuccess: () => onSelesai?.() }
    if (posko) put(`/pelaporan/kelola-posko/${posko.id}`, opsi)
    else post('/pelaporan/kelola-posko', opsi)
  }

  return (
    <form onSubmit={submit} className="grid gap-4">
      <Field id="nama" label="Nama" error={errors.nama}>
        <Input id="nama" value={data.nama} onChange={(e) => setData('nama', e.target.value)} aria-invalid={!!errors.nama || undefined} />
      </Field>
      {bisaPilihDaerah && (
        <Field id="kabupaten_kota_id" label="Kabupaten/Kota" error={errors.kabupaten_kota_id}>
          <WilayahCombobox id="kabupaten_kota_id" value={data.kabupaten_kota_id} onChange={(v) => setData('kabupaten_kota_id', v)} options={wilayahOptions} invalid={!!errors.kabupaten_kota_id} />
        </Field>
      )}
      <Field id="keterangan_lokasi" label="Keterangan lokasi" error={errors.keterangan_lokasi}>
        <Input id="keterangan_lokasi" value={data.keterangan_lokasi} onChange={(e) => setData('keterangan_lokasi', e.target.value)} placeholder="Rest area Km 20 jalan Trans Kalimantan" aria-invalid={!!errors.keterangan_lokasi || undefined} />
      </Field>
      <fieldset className="grid gap-3">
        <legend className="mb-1.5 text-sm font-medium">Titik Lokasi <span className="font-normal text-muted-foreground">(boleh kosong)</span></legend>
        <p id="titik-bantuan" className="-mt-1 text-sm text-muted-foreground">
          Di Google Maps, klik kanan lokasinya lalu klik baris angka paling atas untuk menyalin. Tempel di Lintang, Bujur ikut terisi.
        </p>
        <div className="grid gap-3 sm:grid-cols-2">
          <Field id="latitude" label="Lintang" error={errors.latitude}>
            <Input id="latitude" value={data.latitude} onChange={(e) => setData('latitude', e.target.value)} onPaste={tempelKoordinat} placeholder="-2.224195" autoComplete="off" aria-describedby="titik-bantuan" aria-invalid={!!errors.latitude || undefined} />
          </Field>
          <Field id="longitude" label="Bujur" error={errors.longitude}>
            <Input id="longitude" value={data.longitude} onChange={(e) => setData('longitude', e.target.value)} onPaste={tempelKoordinat} placeholder="113.945254" autoComplete="off" aria-describedby="titik-bantuan" aria-invalid={!!errors.longitude || undefined} />
          </Field>
        </div>
      </fieldset>
      <div className="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        {batal}
        <Button type="submit" disabled={processing}>Simpan</Button>
      </div>
    </form>
  )
}
