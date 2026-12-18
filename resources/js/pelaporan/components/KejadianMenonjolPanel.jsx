import { useState } from 'react'
import { router } from '@inertiajs/react'
import { Eye, EyeOff, Pencil, Plus, Trash2 } from 'lucide-react'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import DokumentasiFoto from '@/components/DokumentasiFoto'
import FormKejadian from '@/components/FormKejadian'
import ResponsiveModal from '@/components/ResponsiveModal'

/** Daftar Kejadian Menonjol satu tanggal dengan modal Tambah/Ubah. `dasar` = URL induk untuk POST `${dasar}/kejadian`. */
export default function KejadianMenonjolPanel({ dasar, daftar, bisaSembunyikan, maksFoto, onHapus }) {
  const [form, setForm] = useState(null) // 'baru' | kejadian
  const ubahTampil = (k) => router.patch(`/pelaporan/kejadian/${k.id}/${k.is_hidden ? 'tampilkan' : 'sembunyikan'}`, {}, { preserveScroll: true })

  return (
    <section className="space-y-2" aria-label="Kejadian Menonjol">
      <div className="flex justify-end">
        <Button type="button" size="sm" onClick={() => setForm('baru')}><Plus />Tambah Kejadian</Button>
      </div>
      <ResponsiveModal open={form === 'baru'} onOpenChange={(o) => !o && setForm(null)} title="Tambah Kejadian Menonjol" description="Isi judul, jam, dan uraian kejadian.">
        <FormKejadian dasar={dasar} onSelesai={() => setForm(null)} batal={<Button type="button" variant="outline" onClick={() => setForm(null)}>Batal</Button>} />
      </ResponsiveModal>
      <ResponsiveModal open={!!form && form !== 'baru'} onOpenChange={(o) => !o && setForm(null)} title="Ubah Kejadian Menonjol" description="Ubah judul, jam, dan uraian kejadian.">
        {form && form !== 'baru' && (
          <FormKejadian key={form.id} kejadian={form} onSelesai={() => setForm(null)} batal={<Button type="button" variant="outline" onClick={() => setForm(null)}>Batal</Button>} />
        )}
      </ResponsiveModal>
      {daftar.length === 0 && <p className="py-6 text-center text-sm text-muted-foreground">Belum ada Kejadian Menonjol pada tanggal ini.</p>}
      <ul className="divide-y rounded-lg border">
        {daftar.map((k) => (
          <li key={k.id} className="space-y-1.5 p-3 text-sm">
            <div className="flex flex-wrap items-center gap-2">
              <span className="min-w-0 break-words font-medium">{k.judul}</span>
              {k.waktu && <Badge variant="outline">{k.waktu}</Badge>}
              {k.is_hidden && <Badge variant="secondary">Disembunyikan dari publik</Badge>}
              <span className="ml-auto flex shrink-0 gap-1">
                {bisaSembunyikan && (
                  <Button type="button" variant="ghost" size="icon-sm" aria-label={k.is_hidden ? 'Tampilkan ke publik' : 'Sembunyikan dari publik'} onClick={() => ubahTampil(k)}>{k.is_hidden ? <Eye /> : <EyeOff />}</Button>
                )}
                <Button type="button" variant="ghost" size="icon-sm" aria-label="Ubah kejadian" onClick={() => setForm(k)}><Pencil /></Button>
                <Button type="button" variant="ghost" size="icon-sm" aria-label="Hapus kejadian" onClick={() => onHapus({ judul: `Hapus kejadian "${k.judul}"?`, deskripsi: 'Kejadian beserta fotonya akan dihapus.', aksi: () => router.delete(`/pelaporan/kejadian/${k.id}`, { preserveScroll: true }) })}><Trash2 /></Button>
              </span>
            </div>
            <p className="whitespace-pre-line break-words text-muted-foreground">{k.uraian}</p>
            <DokumentasiFoto url={`/pelaporan/kejadian/${k.id}/dokumentasi`} daftar={k.dokumentasi} maks={maksFoto} label="Kejadian Menonjol" onHapus={onHapus} />
          </li>
        ))}
      </ul>
    </section>
  )
}
