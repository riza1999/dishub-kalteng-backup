import { useRef, useState } from 'react'
import { useIsMobile } from '@/hooks/use-mobile'
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog'
import { Sheet, SheetContent, SheetDescription, SheetHeader, SheetTitle } from '@/components/ui/sheet'

const AMBANG_JARAK = 100 // px
const AMBANG_KECEPATAN = 0.5 // px/ms

/**
 * Desktop: modal di tengah (halaman diredupkan, fokus terkunci di dalam, Escape menutup).
 * Mobile: bottom sheet dengan drag handle; geser ke bawah pada handle/judul untuk menutup.
 */
export default function ResponsiveModal({ open, onOpenChange, title, description, children }) {
  const isMobile = useIsMobile()

  if (!isMobile) {
    return (
      <Dialog open={open} onOpenChange={onOpenChange}>
        <DialogContent className="max-h-[90svh] overflow-y-auto overscroll-contain">
          <DialogHeader>
            <DialogTitle>{title}</DialogTitle>
            <DialogDescription>{description}</DialogDescription>
          </DialogHeader>
          {children}
        </DialogContent>
      </Dialog>
    )
  }

  return (
    <Sheet open={open} onOpenChange={onOpenChange}>
      <BottomSheet title={title} description={description} onClose={() => onOpenChange(false)}>{children}</BottomSheet>
    </Sheet>
  )
}

function BottomSheet({ title, description, onClose, children }) {
  const [dy, setDy] = useState(0)
  const [menggeser, setMenggeser] = useState(false)
  const awal = useRef(null)

  const mulai = (e) => {
    e.currentTarget.setPointerCapture(e.pointerId)
    awal.current = { y: e.clientY, t: e.timeStamp }
    setMenggeser(true)
  }
  const geser = (e) => {
    if (!awal.current) return
    setDy(Math.max(0, e.clientY - awal.current.y)) // hanya ke bawah
  }
  const lepas = (e) => {
    if (!awal.current) return
    const jarak = Math.max(0, e.clientY - awal.current.y)
    const kecepatan = jarak / Math.max(1, e.timeStamp - awal.current.t)
    awal.current = null
    setMenggeser(false)
    if (jarak > AMBANG_JARAK || kecepatan > AMBANG_KECEPATAN) onClose()
    else setDy(0)
  }

  return (
    <SheetContent
      side="bottom"
      className="max-h-[92svh] gap-0 rounded-t-xl p-0"
      style={{ transform: dy ? `translateY(${dy}px)` : undefined, transition: menggeser ? 'none' : undefined }}
    >
      <div
        onPointerDown={mulai}
        onPointerMove={geser}
        onPointerUp={lepas}
        onPointerCancel={lepas}
        className="shrink-0 cursor-grab touch-none select-none active:cursor-grabbing"
      >
        <div aria-hidden className="mx-auto mt-2 h-1.5 w-10 rounded-full bg-muted-foreground/30" />
        <SheetHeader className="pr-12">
          <SheetTitle>{title}</SheetTitle>
          <SheetDescription>{description}</SheetDescription>
        </SheetHeader>
      </div>
      <div className="overflow-y-auto overscroll-contain px-4 pb-[max(1rem,env(safe-area-inset-bottom))]">{children}</div>
    </SheetContent>
  )
}
