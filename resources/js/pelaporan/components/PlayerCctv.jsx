import { useCallback, useEffect, useMemo, useRef, useState } from 'react'
import { Loader2 } from 'lucide-react'
import { Button } from '@/components/ui/button'
import { cn } from '@/lib/utils'

const BATAS_WAKTU_MS = 8000

// WebRTC lewat WHEP ke MediaMTX. Mengembalikan fungsi pemutus.
async function putarWebrtc(video, url, batal, query) {
  const pc = new RTCPeerConnection()
  const putus = () => pc.close()
  batal.addEventListener('abort', putus)
  pc.addTransceiver('video', { direction: 'recvonly' })
  pc.ontrack = (e) => { video.srcObject = e.streams[0] }

  const tunggu = new Promise((ya, tidak) => {
    pc.onconnectionstatechange = () => {
      if (pc.connectionState === 'connected') ya()
      if (['failed', 'closed', 'disconnected'].includes(pc.connectionState)) tidak(new Error('webrtc'))
    }
  })

  try {
    await pc.setLocalDescription(await pc.createOffer())
    const res = await fetch(`${url}/whep${query}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/sdp' },
      body: pc.localDescription.sdp,
      signal: batal,
    })
    if (!res.ok) throw new Error('whep')
    await pc.setRemoteDescription({ type: 'answer', sdp: await res.text() })
    await Promise.race([
      tunggu,
      new Promise((_, tidak) => setTimeout(() => tidak(new Error('waktu habis')), BATAS_WAKTU_MS)),
    ])
  } catch (e) {
    putus()
    throw e
  }
  return putus
}

// HLS cadangan. hls.js baru diunduh bila WebRTC gagal.
async function putarHls(video, url, batal, query) {
  const m3u8 = `${url}/index.m3u8${query}`
  if (video.canPlayType('application/vnd.apple.mpegurl')) {
    video.src = m3u8
    await video.play()
    return () => { video.removeAttribute('src'); video.load() }
  }
  const { default: Hls } = await import('hls.js')
  if (!Hls.isSupported()) throw new Error('hls tidak didukung')
  // Relay memeriksa token di setiap permintaan, termasuk segmen yang alamatnya tidak membawa query.
  const hls = new Hls({
    lowLatencyMode: true,
    xhrSetup: query ? (xhr, alamat) => {
      xhr.open('GET', alamat.includes('token=') ? alamat : `${alamat}${alamat.includes('?') ? '&' : '?'}${query.slice(1)}`, true)
    } : undefined,
  })
  const putus = () => hls.destroy()
  batal.addEventListener('abort', putus)
  // Manifest hanya ada bila relay berhasil menarik dari DVR. Gagal sesudahnya berarti siaran ada
  // tetapi browser tidak bisa memutarnya (format), bukan CCTV mati.
  let siaranAda = false
  try {
    await new Promise((ya, tidak) => {
      const gagalDenganSebab = (pesan) => { const e = new Error(pesan); e.siaranAda = siaranAda; tidak(e) }
      hls.on(Hls.Events.MANIFEST_PARSED, () => { siaranAda = true })
      hls.on(Hls.Events.ERROR, (_, d) => { if (d.fatal) gagalDenganSebab('hls') })
      video.addEventListener('playing', ya, { once: true })
      hls.loadSource(m3u8)
      hls.attachMedia(video)
      video.play().catch(() => {})
      setTimeout(() => gagalDenganSebab('waktu habis'), BATAS_WAKTU_MS)
    })
  } catch (e) {
    putus()
    throw e
  }
  return putus
}

const PESAN_TANPA_H265 = 'Browser Anda belum mendukung format video CCTV ini. Coba buka di Chrome atau Safari terbaru.'
const PESAN_TANPA_H265_HD = 'Browser Anda belum mendukung format video HD. Kembali ke Sub Stream, atau buka di Chrome atau Safari terbaru.'

// Bisa WebRTC bila penerima WebRTC mengenal H265; bisa HLS bila MediaSource menerima hvc1.
function dukungH265() {
  const webrtc = typeof RTCRtpReceiver !== 'undefined'
    && !!RTCRtpReceiver.getCapabilities?.('video')?.codecs.some((c) => /h265|hevc/i.test(c.mimeType))
  const hls = typeof MediaSource !== 'undefined'
    && MediaSource.isTypeSupported('video/mp4; codecs="hvc1.1.6.L93.B0"')
  // Safari tanpa MediaSource memutar HLS secara native; syaratnya HLS dan hvc1 sama-sama dikenali.
  const uji = typeof document !== 'undefined' ? document.createElement('video') : null
  const hlsNative = !!uji
    && uji.canPlayType('application/vnd.apple.mpegurl') !== ''
    && uji.canPlayType('video/mp4; codecs="hvc1.1.6.L93.B0"') !== ''
  return { webrtc, hls: hls || hlsNative }
}

/**
 * Memutar satu CCTV tanpa suara. Tersambung hanya selama komponen terpasang dan `cctv` ada;
 * pemanggil melepas komponen saat tab ditinggalkan supaya relay berhenti menarik dari DVR.
 */
export default function PlayerCctv({ cctv, relayUrl }) {
  const videoRef = useRef(null)
  // false, 'mati' (CCTV tidak tersambung), atau 'format' (siaran ada tetapi browser tidak bisa memutarnya)
  const [gagal, setGagal] = useState(false)
  const [percobaan, setPercobaan] = useState(0)
  const [memuat, setMemuat] = useState(true)
  const [hd, setHd] = useState(false)
  // Tombol HD hanya ada untuk akun login (token ada) pada CCTV yang punya Main Stream.
  const bisaHd = !!cctv.punya_main_stream && !!cctv.token_main
  const modeHd = hd && bisaHd
  const transcode = cctv.transcode_h264 && !modeHd
  // CCTV yang di-transcode sudah H.264, jadi selalu bisa diputar. Main Stream selalu diteruskan (H.265).
  const [deteksi] = useState(dukungH265)
  const dukung = useMemo(() => (transcode ? { webrtc: true, hls: true } : deteksi), [transcode, deteksi])
  const bisaDiputar = dukung.webrtc || dukung.hls

  useEffect(() => {
    if (!bisaDiputar) return undefined
    const video = videoRef.current
    const batal = new AbortController()
    const url = `${relayUrl}/cctv-${cctv.id}${modeHd ? '-main' : ''}`
    const query = modeHd ? `?token=${encodeURIComponent(cctv.token_main)}` : ''
    let putus = null
    setGagal(false)
    setMemuat(true)
    const siapTayang = () => setMemuat(false)
    video.addEventListener('playing', siapTayang)

    ;(async () => {
      try {
        if (!dukung.webrtc) throw new Error('webrtc tidak mendukung H.265')
        putus = await putarWebrtc(video, url, batal.signal, query)
        await video.play()
      } catch {
        if (batal.signal.aborted) return
        video.srcObject = null
        if (!dukung.hls) { setGagal('mati'); return }
        try {
          putus = await putarHls(video, url, batal.signal, query)
        } catch (e) {
          // Firefox mengaku bisa hvc1 lewat MediaSource tetapi gagal memutarnya.
          if (!batal.signal.aborted) setGagal(e.siaranAda && !transcode ? 'format' : 'mati')
        }
      }
    })()

    return () => {
      batal.abort()
      video.removeEventListener('playing', siapTayang)
      putus?.()
      video.srcObject = null
      video.removeAttribute('src')
    }
  }, [cctv.id, cctv.token_main, relayUrl, percobaan, bisaDiputar, dukung, transcode, modeHd])

  const cobaLagi = useCallback(() => setPercobaan((n) => n + 1), [])

  return (
    <div className="relative aspect-video w-full overflow-hidden rounded-lg bg-black">
      <video ref={videoRef} className="size-full object-contain" muted autoPlay playsInline aria-label={`Siaran ${cctv.nama}`} />
      {bisaHd && (
        <Button
          type="button"
          size="sm"
          variant="secondary"
          aria-pressed={modeHd}
          aria-label={modeHd ? 'Kembali ke Sub Stream' : 'Tonton Main Stream (HD)'}
          onClick={() => setHd((v) => !v)}
          className={cn(
            'absolute right-2 top-2 z-10 h-7 px-2 text-xs font-semibold',
            // Aktif: kuning aksen (design.md). Tidak aktif: abu-abu.
            modeHd
              ? 'bg-[oklch(0.7858_0.1598_85.31)] text-[oklch(0.27_0.11_265.82)] hover:bg-[oklch(0.7858_0.1598_85.31)]/90'
              : 'bg-zinc-600/80 text-white hover:bg-zinc-600',
          )}
        >
          HD
        </Button>
      )}
      {!bisaDiputar && (
        <div role="alert" className="absolute inset-0 flex items-center justify-center bg-black/80 p-4 text-center text-sm text-white">
          {modeHd ? PESAN_TANPA_H265_HD : PESAN_TANPA_H265}
        </div>
      )}
      {bisaDiputar && memuat && !gagal && (
        <div role="status" className="absolute inset-0 flex flex-col items-center justify-center gap-2 text-sm text-white/80">
          <Loader2 className="size-6 animate-spin" aria-hidden />
          Memuat siaran…
        </div>
      )}
      {bisaDiputar && gagal === 'format' && (
        <div role="alert" className="absolute inset-0 flex items-center justify-center bg-black/80 p-4 text-center text-sm text-white">
          {modeHd ? PESAN_TANPA_H265_HD : PESAN_TANPA_H265}
        </div>
      )}
      {bisaDiputar && gagal === 'mati' && (
        <div role="alert" className="absolute inset-0 flex flex-col items-center justify-center gap-3 bg-black/80 p-4 text-center text-white">
          <p className="text-sm">CCTV sedang tidak dapat diputar</p>
          <Button size="sm" variant="secondary" onClick={cobaLagi}>Coba lagi</Button>
        </div>
      )}
    </div>
  )
}
