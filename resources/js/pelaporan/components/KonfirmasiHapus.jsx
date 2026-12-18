import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/components/ui/alert-dialog'
import { buttonVariants } from '@/components/ui/button'

/** Dialog konfirmasi hapus; `target` berisi { judul, deskripsi, aksi } atau null. */
export default function KonfirmasiHapus({ target, onTutup }) {
  return (
    <AlertDialog open={!!target} onOpenChange={(o) => !o && onTutup()}>
      <AlertDialogContent>
        <AlertDialogHeader>
          <AlertDialogTitle>{target?.judul}</AlertDialogTitle>
          <AlertDialogDescription>{target?.deskripsi}</AlertDialogDescription>
        </AlertDialogHeader>
        <AlertDialogFooter>
          <AlertDialogCancel>Batal</AlertDialogCancel>
          <AlertDialogAction className={buttonVariants({ variant: "destructive" })} onClick={() => { target.aksi(); onTutup() }}>Hapus</AlertDialogAction>
        </AlertDialogFooter>
      </AlertDialogContent>
    </AlertDialog>
  )
}
