import { Badge } from '@/components/ui/badge'
import { cn } from '@/lib/utils'

// Warna moda menggambarkan medium: darat hijau, laut & sungai biru laut, udara biru langit (--moda-* di pelaporan.css).
const WARNA = {
  darat: 'border-[var(--moda-darat)]/40 bg-[var(--moda-darat)]/15 text-[color-mix(in_oklch,var(--moda-darat)_55%,black)] dark:text-[var(--moda-darat)]',
  laut_sungai: 'border-[var(--moda-laut)]/40 bg-[var(--moda-laut)]/15 text-[color-mix(in_oklch,var(--moda-laut)_55%,black)] dark:text-[color-mix(in_oklch,var(--moda-laut)_45%,white)]',
  udara: 'border-[var(--moda-udara)]/40 bg-[var(--moda-udara)]/15 text-[color-mix(in_oklch,var(--moda-udara)_55%,black)] dark:text-[var(--moda-udara)]',
}

export default function ModaBadge({ moda, label, className }) {
  return <Badge variant="outline" className={cn(WARNA[moda], className)}>{label}</Badge>
}
