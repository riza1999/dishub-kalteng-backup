import { useState } from 'react'
import { ChevronDown } from 'lucide-react'
import { useIsMobile } from '@/hooks/use-mobile'

/** Teks langkah menandai label tombol dengan **tebal**. Hanya itu yang diurai. */
function Teks({ children }) {
  return children.split(/\*\*(.+?)\*\*/g).map((bagian, i) => (i % 2 === 1 ? <strong key={i} className="font-semibold">{bagian}</strong> : bagian))
}

/** Gambar dimuat malas dan menyediakan ruangnya dulu lewat width/height supaya halaman tidak bergeser. */
function Gambar({ src, alt }) {
  const [gagal, setGagal] = useState(false)

  if (gagal) {
    return (
      <p role="status" className="flex aspect-[390/844] w-full max-w-[280px] items-center justify-center rounded-lg border border-dashed p-4 text-center text-sm text-muted-foreground md:max-w-[320px]">
        Gambar langkah ini tidak dapat dimuat. Muat ulang halaman, atau ikuti teks di sampingnya.
      </p>
    )
  }

  return (
    <img
      src={src}
      alt={alt}
      width={390}
      height={844}
      loading="lazy"
      decoding="async"
      onError={() => setGagal(true)}
      className="h-auto w-full max-w-[280px] rounded-lg border md:max-w-[320px]"
    />
  )
}

/**
 * Daftar isi bernomor (dilipat di HP) lalu langkah demi langkah. Teks di atas gambar di HP, teks di kiri dan gambar di kanan mulai md.
 * `peran` menentukan folder gambar: /images/panduan/{peran}/{gambar}.
 */
export default function PanduanLangkah({ peran, pengantar, langkah }) {
  // Daftar isi 11 baris menghabiskan satu layar HP, jadi di HP dilipat dulu. Pilihan pembaca menang atas ukuran layar.
  const mobile = useIsMobile()
  const [pilihan, setPilihan] = useState(null)
  const terbuka = pilihan ?? !mobile

  return (
    <div className="mx-auto w-full max-w-4xl">
      <p className="max-w-prose text-sm">{pengantar}</p>

      <nav aria-label="Daftar langkah" className="mt-4">
        <details open={terbuka} onToggle={(e) => setPilihan(e.currentTarget.open)} className="group">
          <summary className="flex min-h-11 cursor-pointer items-center gap-1.5 text-sm font-medium">
            Isi panduan ({langkah.length} langkah)
            <ChevronDown aria-hidden="true" className="size-4 text-muted-foreground group-open:rotate-180" />
          </summary>
          <ol className="grid gap-x-6 sm:grid-cols-2">
            {langkah.map((l, i) => (
              <li key={l.id}>
                <a href={`#${l.id}`} className="flex min-h-11 items-center gap-2 text-sm underline-offset-4 hover:underline focus-visible:underline">
                  <span className="w-6 shrink-0 tabular-nums text-muted-foreground">{i + 1}.</span>
                  <span>{l.judul}</span>
                </a>
              </li>
            ))}
          </ol>
        </details>
      </nav>

      <ol className="mt-6">
        {langkah.map((l, i) => (
          <li key={l.id} id={l.id} className="grid scroll-mt-16 gap-4 border-t py-6 md:grid-cols-[minmax(0,1fr)_320px] md:gap-8">
            <div className="grid content-start gap-3">
              <h2 className="text-base font-semibold">
                <span className="mr-1.5 tabular-nums text-muted-foreground">{i + 1}.</span>
                {l.judul}
              </h2>
              {l.isi.map((paragraf, n) => (
                <p key={n} className="max-w-prose text-sm leading-relaxed"><Teks>{paragraf}</Teks></p>
              ))}
              {l.catatan && <p className="max-w-prose rounded-md bg-muted p-3 text-sm"><Teks>{l.catatan}</Teks></p>}
            </div>
            {l.gambar && <Gambar src={`/images/panduan/${peran}/${l.gambar}`} alt={l.alt} />}
          </li>
        ))}
      </ol>
    </div>
  )
}
