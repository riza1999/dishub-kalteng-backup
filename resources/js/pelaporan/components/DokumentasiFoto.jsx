import { router, useForm } from '@inertiajs/react'
import { ImagePlus, Trash2 } from 'lucide-react'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'

/** Galeri dan unggah foto Dokumentasi untuk satu induk (Laporan Harian, Laporan Posko, atau Kejadian Menonjol). */
export default function DokumentasiFoto({ url, daftar, maks, label, onHapus }) {
  const { data, setData, post, processing, errors, reset, clearErrors } = useForm({ foto: [] })
  const penuh = daftar.length >= maks
  const kunci = `foto-${url}`
  const galat = errors.foto ?? Object.entries(errors).find(([k]) => k.startsWith('foto.'))?.[1]

  const kirim = (e) => {
    e.preventDefault()
    if (data.foto.length === 0) return
    post(url, { preserveScroll: true, forceFormData: true, onSuccess: () => reset() })
  }

  return (
    <div className="space-y-2" aria-label={`Dokumentasi ${label}`}>
      <div className="flex items-center gap-2 text-sm font-medium">
        Dokumentasi <Badge variant="secondary">{daftar.length}/{maks} foto</Badge>
      </div>
      {daftar.length > 0 && (
        <ul className="grid grid-cols-4 gap-2 sm:grid-cols-6 lg:grid-cols-8">
          {daftar.map((d) => (
            <li key={d.id} className="group relative overflow-hidden rounded-md border bg-card">
              <a href={d.url} target="_blank" rel="noreferrer"><img src={d.url} alt={`Foto Dokumentasi ${label}`} loading="lazy" className="aspect-square w-full object-cover" /></a>
              {d.bisa_hapus && (
                <Button type="button" variant="secondary" size="icon-xs" aria-label="Hapus foto" className="absolute right-1 top-1" onClick={() => onHapus({ judul: 'Hapus foto?', deskripsi: 'Foto akan dihapus dan tidak tampil lagi di dashboard publik.', aksi: () => router.delete(`/pelaporan/dokumentasi/${d.id}`, { preserveScroll: true }) })}>
                  <Trash2 />
                </Button>
              )}
            </li>
          ))}
        </ul>
      )}
      {penuh ? (
        <p className="text-xs text-muted-foreground">Batas {maks} foto tercapai. Hapus foto untuk menambah yang baru.</p>
      ) : (
        <form onSubmit={kirim} className="flex flex-wrap items-center gap-2">
          <label htmlFor={kunci} className="sr-only">Pilih foto {label}</label>
          <Input
            key={data.foto.length === 0 ? 'kosong' : 'isi'}
            id={kunci}
            type="file"
            accept="image/jpeg,image/png,image/webp"
            multiple
            onChange={(e) => { clearErrors(); setData('foto', Array.from(e.target.files ?? [])) }}
            className="h-8 w-full min-w-0 py-0.5 text-sm sm:max-w-xs"
          />
          <Button type="submit" size="sm" variant="outline" disabled={processing || data.foto.length === 0}><ImagePlus />Unggah</Button>
          <p className="w-full text-xs text-muted-foreground">Maks. {maks} foto per {label}, JPG/PNG/WebP, 2 MB per foto. Foto langsung tampil di dashboard publik.</p>
        </form>
      )}
      {galat && <p role="alert" className="text-sm text-destructive">{galat}</p>}
    </div>
  )
}
