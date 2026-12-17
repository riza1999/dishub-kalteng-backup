import { useState } from 'react'
import { Check, ChevronsUpDown } from 'lucide-react'
import { cn } from '@/lib/utils'
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover'
import { Command, CommandEmpty, CommandGroup, CommandInput, CommandItem, CommandList } from '@/components/ui/command'

export const labelTempat = (t) => `${t.nama} (${t.kode})${t.aktif ? '' : ' – nonaktif'}`

/** Combobox Tempat dengan pencarian. Urutan opsi dipertahankan (yang sering dipakai Simpul di atas). */
export default function TempatCombobox({ id, value, onChange, options, invalid, placeholder = 'Pilih Tempat' }) {
  const [open, setOpen] = useState(false)
  const terpilih = options.find((t) => String(t.id) === String(value))

  return (
    <Popover open={open} onOpenChange={setOpen}>
      <PopoverTrigger asChild>
        <button
          id={id}
          type="button"
          role="combobox"
          aria-expanded={open}
          aria-invalid={invalid || undefined}
          className="flex min-h-9 w-full rounded-md border border-input bg-transparent px-3 py-1.5 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30 items-center justify-between text-left"
        >
          <span className={cn('truncate', !terpilih && 'text-muted-foreground')}>{terpilih ? labelTempat(terpilih) : placeholder}</span>
          <ChevronsUpDown className="ml-2 size-4 shrink-0 opacity-50" aria-hidden="true" />
        </button>
      </PopoverTrigger>
      <PopoverContent className="w-(--radix-popover-trigger-width) p-0" align="start">
        <Command>
          <CommandInput placeholder="Cari nama atau kode Tempat…" />
          <CommandList>
            <CommandEmpty>Tempat tidak ditemukan.</CommandEmpty>
            <CommandGroup>
              {options.map((t) => (
                <CommandItem
                  key={t.id}
                  value={`${t.nama} ${t.kode} ${t.id}`}
                  onSelect={() => {
                    onChange(t.id)
                    setOpen(false)
                  }}
                >
                  {labelTempat(t)}
                  <Check className={cn('ml-auto size-4', String(t.id) === String(value) ? 'opacity-100' : 'opacity-0')} aria-hidden="true" />
                </CommandItem>
              ))}
            </CommandGroup>
          </CommandList>
        </Command>
      </PopoverContent>
    </Popover>
  )
}
