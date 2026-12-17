import { ArrowDown, ArrowUp, X } from 'lucide-react'
import { Button } from '@/components/ui/button'
import TempatCombobox, { labelTempat } from '@/components/TempatCombobox'

/** Daftar Persinggahan berurutan: tambah lewat combobox, ubah urutan, hapus. */
export default function Persinggahan({ nilai, onChange, options, errors }) {
  const nama = (id) => options.find((t) => t.id === id)
  const geser = (i, arah) => {
    const baru = [...nilai]
    ;[baru[i], baru[i + arah]] = [baru[i + arah], baru[i]]
    onChange(baru)
  }
  const galat = errors.persinggahan ?? Object.entries(errors).find(([k]) => k.startsWith('persinggahan.'))?.[1]

  return (
    <div className="space-y-2 sm:col-span-2">
      <label htmlFor="persinggahan-tambah" className="block text-sm font-medium">Persinggahan (opsional, berurutan)</label>
      {nilai.length > 0 && (
        <ol className="space-y-1">
          {nilai.map((id, i) => (
            <li key={`${id}-${i}`} className="flex items-center gap-2 rounded-md border border-input bg-transparent px-3 py-1 dark:bg-input/30 text-sm">
              <span className="w-5 text-muted-foreground">{i + 1}.</span>
              <span className="flex-1">{nama(id) ? labelTempat(nama(id)) : `Tempat #${id}`}</span>
              <Button type="button" variant="ghost" size="icon-sm" disabled={i === 0} onClick={() => geser(i, -1)} aria-label="Naikkan"><ArrowUp /></Button>
              <Button type="button" variant="ghost" size="icon-sm" disabled={i === nilai.length - 1} onClick={() => geser(i, 1)} aria-label="Turunkan"><ArrowDown /></Button>
              <Button type="button" variant="ghost" size="icon-sm" onClick={() => onChange(nilai.filter((_, j) => j !== i))} aria-label="Hapus Persinggahan"><X /></Button>
            </li>
          ))}
        </ol>
      )}
      <TempatCombobox id="persinggahan-tambah" value="" options={options.filter((t) => t.aktif)} onChange={(id) => onChange([...nilai, id])} placeholder="Tambah Persinggahan" invalid={!!galat} />
      {galat && <p role="alert" className="text-sm text-destructive">{galat}</p>}
    </div>
  )
}
