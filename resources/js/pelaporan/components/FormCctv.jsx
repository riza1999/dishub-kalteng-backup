import { useForm } from '@inertiajs/react'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Switch } from '@/components/ui/switch'

function Field({ id, label, hint, error, children }) {
  return (
    <div className="grid gap-1.5">
      <Label htmlFor={id}>{label}</Label>
      {children}
      {hint && !error && <p className="text-xs text-muted-foreground">{hint}</p>}
      {error && <p role="alert" className="text-sm text-destructive">{error}</p>}
    </div>
  )
}

/** Isian CCTV untuk modal Tambah dan Ubah di Cctv/Index. URL lama tidak pernah dikirim ke sini. */
export default function FormCctv({ cctv, urutanBerikutnya, onSelesai, batal }) {
  const { data, setData, post, put, processing, errors } = useForm({
    nama: cctv?.nama ?? '',
    latitude: cctv?.latitude ?? '',
    longitude: cctv?.longitude ?? '',
    url_sub: '',
    transcode_h264: cctv?.transcode_h264 ?? false,
    urutan: cctv?.urutan ?? urutanBerikutnya ?? '',
  })

  const submit = (e) => {
    e.preventDefault()
    const opsi = { preserveScroll: true, onSuccess: () => onSelesai?.() }
    if (cctv) put(`/pelaporan/cctv/${cctv.id}`, opsi)
    else post('/pelaporan/cctv', opsi)
  }

  const invalid = (k) => !!errors[k] || undefined

  return (
    <form onSubmit={submit} className="grid gap-4">
      <Field id="nama" label="Nama" error={errors.nama}>
        <Input id="nama" value={data.nama} onChange={(e) => setData('nama', e.target.value)} aria-invalid={invalid('nama')} />
      </Field>

      <div className="grid grid-cols-2 gap-3">
        <Field id="latitude" label="Lintang" error={errors.latitude}>
          <Input id="latitude" inputMode="decimal" value={data.latitude} onChange={(e) => setData('latitude', e.target.value)} placeholder="-2.224195" autoComplete="off" aria-invalid={invalid('latitude')} />
        </Field>
        <Field id="longitude" label="Bujur" error={errors.longitude}>
          <Input id="longitude" inputMode="decimal" value={data.longitude} onChange={(e) => setData('longitude', e.target.value)} placeholder="113.945254" autoComplete="off" aria-invalid={invalid('longitude')} />
        </Field>
      </div>

      <Field
        id="url_sub"
        label="URL Sub Stream"
        hint={cctv ? `Tersimpan: ${cctv.ringkasan}. Biarkan kosong bila tidak diubah.` : 'Tempel apa adanya, diawali rtsp://.'}
        error={errors.url_sub}
      >
        <Input id="url_sub" type="text" value={data.url_sub} onChange={(e) => setData('url_sub', e.target.value)} placeholder="rtsp://" autoComplete="off" spellCheck={false} aria-invalid={invalid('url_sub')} />
      </Field>

      <Field
        id="transcode_h264"
        label="Transcode ke H.264"
        hint="Nyalakan bila video tidak bisa diputar di HP atau Firefox. Menambah beban server selama ada yang menonton."
        error={errors.transcode_h264}
      >
        <Switch id="transcode_h264" checked={data.transcode_h264} onCheckedChange={(v) => setData('transcode_h264', v)} />
      </Field>

      <Field id="urutan" label="Urutan tampil" hint="Angka kecil tampil lebih dulu." error={errors.urutan}>
        <Input id="urutan" type="number" min="0" inputMode="numeric" value={data.urutan} onChange={(e) => setData('urutan', e.target.value)} aria-invalid={invalid('urutan')} />
      </Field>

      <div className="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        {batal}
        <Button type="submit" disabled={processing}>Simpan</Button>
      </div>
    </form>
  )
}
