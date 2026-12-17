import { useState } from 'react'
import { Check, ChevronsUpDown } from 'lucide-react'
import { cn } from '@/lib/utils'
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover'
import { Command, CommandEmpty, CommandGroup, CommandInput, CommandItem, CommandList } from '@/components/ui/command'

/** Combobox kabupaten/kota dengan pencarian (nama kabupaten/kota maupun provinsi). */
export default function WilayahCombobox({ id, value, onChange, options, invalid }) {
  const [open, setOpen] = useState(false)
  const terpilih = options.flatMap((p) => p.kabupaten_kotas).find((k) => String(k.id) === String(value))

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
          <span className={cn(!terpilih && 'text-muted-foreground')}>{terpilih ? terpilih.nama : 'Pilih Kabupaten/Kota'}</span>
          <ChevronsUpDown className="ml-2 size-4 shrink-0 opacity-50" aria-hidden="true" />
        </button>
      </PopoverTrigger>
      <PopoverContent className="w-(--radix-popover-trigger-width) p-0" align="start">
        <Command>
          <CommandInput placeholder="Cari kabupaten/kota atau provinsi…" />
          <CommandList>
            <CommandEmpty>Kabupaten/kota tidak ditemukan.</CommandEmpty>
            {options.map((p) => (
              <CommandGroup key={p.id} heading={p.nama}>
                {p.kabupaten_kotas.map((k) => (
                  <CommandItem
                    key={k.id}
                    value={`${k.nama} ${p.nama}`}
                    onSelect={() => {
                      onChange(String(k.id))
                      setOpen(false)
                    }}
                  >
                    {k.nama}
                    <Check className={cn('ml-auto size-4', String(k.id) === String(value) ? 'opacity-100' : 'opacity-0')} aria-hidden="true" />
                  </CommandItem>
                ))}
              </CommandGroup>
            ))}
          </CommandList>
        </Command>
      </PopoverContent>
    </Popover>
  )
}
