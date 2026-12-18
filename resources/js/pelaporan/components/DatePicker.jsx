import { useState } from 'react'
import { CalendarDays } from 'lucide-react'
import { id as localeId } from 'react-day-picker/locale'
import { Button } from '@/components/ui/button'
import { Calendar } from '@/components/ui/calendar'
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover'
import { cn } from '@/lib/utils'

const keDate = (t) => { const [y, m, d] = t.split('-').map(Number); return new Date(y, m - 1, d) }
const keIso = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`

/** Pemilih tanggal (Calendar + Popover). `value`/`min`/`max` berformat 'YYYY-MM-DD'; `onChange` menerima string yang sama. */
export default function DatePicker({ id, value, onChange, min, max, invalid, placeholder = 'Pilih tanggal' }) {
  const [open, setOpen] = useState(false)
  const dipilih = value ? keDate(value) : undefined

  return (
    <Popover open={open} onOpenChange={setOpen}>
      <PopoverTrigger asChild>
        <Button
          id={id}
          type="button"
          variant="outline"
          aria-invalid={invalid || undefined}
          className={cn('w-full justify-start bg-transparent font-normal aria-invalid:border-destructive dark:bg-input/30', !dipilih && 'text-muted-foreground')}
        >
          <CalendarDays className="text-muted-foreground" />
          <span className="truncate">
            {dipilih ? dipilih.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : placeholder}
          </span>
        </Button>
      </PopoverTrigger>
      <PopoverContent className="w-auto p-3" align="start">
        <Calendar
          mode="single"
          locale={localeId}
          selected={dipilih}
          defaultMonth={dipilih}
          onSelect={(d) => { if (d) { onChange(keIso(d)); setOpen(false) } }}
          disabled={{ before: min ? keDate(min) : undefined, after: max ? keDate(max) : undefined }}
        />
      </PopoverContent>
    </Popover>
  )
}
