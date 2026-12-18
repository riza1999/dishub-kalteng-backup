/**
 * Mengambil screenshot untuk halaman Panduan Operator Simpul dan Operator Posko.
 *
 *   npm run panduan:screenshot             semua langkah
 *   npm run panduan:screenshot -- simpul   hanya satu peran (simpul atau posko)
 *
 * Skrip membuat database SQLite sendiri (storage/app/panduan/panduan.sqlite) yang diisi PanduanDemoSeeder,
 * menjalankan server PHP di port lain, login sebagai akun demo, memotret tiap langkah di viewport HP,
 * lalu menyimpan hasilnya sebagai WebP di public/images/panduan/{peran}/. Database dan server dev biasa tidak tersentuh.
 *
 * Syarat: Google Chrome terpasang. Aset frontend diambil dari `npm run dev` bila sedang berjalan (public/hot),
 * bila tidak skrip menjalankan `vite build` dulu. Lihat docs/adr/0004-screenshot-panduan-dibuat-otomatis.md.
 */
import { spawn, execFileSync } from 'node:child_process'
import { existsSync, mkdirSync, readFileSync, rmSync, writeFileSync } from 'node:fs'
import path from 'node:path'
import { fileURLToPath } from 'node:url'
import { chromium } from 'playwright-core'
import sharp from 'sharp'

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..')
const PORT = 8765
const BASE = `http://127.0.0.1:${PORT}`
const DB_FILE = path.join(ROOT, 'storage/app/panduan/panduan.sqlite')
const OUT = path.join(ROOT, 'public/images/panduan')
const PASSWORD = 'panduan-demo'
const WARNA_TANDA = '#ea580c'

const hanya = process.argv[2]
if (hanya && !['simpul', 'posko'].includes(hanya)) {
  console.error('Pilihan peran: simpul atau posko.')
  process.exit(1)
}

const env = {
  ...process.env,
  APP_ENV: 'local',
  APP_DEBUG: 'false',
  APP_URL: BASE,
  DB_CONNECTION: 'sqlite',
  DB_DATABASE: DB_FILE,
  SESSION_DRIVER: 'file',
  CACHE_STORE: 'file',
  QUEUE_CONNECTION: 'sync',
  PHP_CLI_SERVER_WORKERS: '4',
}

const artisan = (...args) => execFileSync('php', ['artisan', ...args], { cwd: ROOT, env, encoding: 'utf8' })

async function pastikanAset() {
  const hot = path.join(ROOT, 'public/hot')
  if (existsSync(hot)) {
    const url = readFileSync(hot, 'utf8').trim()
    const ok = await fetch(`${url}/@vite/client`).then((r) => r.ok, () => false)
    if (!ok) {
      throw new Error(`public/hot menunjuk ${url} tetapi server Vite tidak menjawab. Jalankan npm run dev, atau hapus public/hot.`)
    }
    console.log(`Aset dari server Vite di ${url}`)
    return
  }
  console.log('Membangun aset (vite build)...')
  execFileSync('npx', ['vite', 'build'], { cwd: ROOT, stdio: 'inherit' })
}

function siapkanDatabase() {
  mkdirSync(path.dirname(DB_FILE), { recursive: true })
  rmSync(DB_FILE, { force: true })
  writeFileSync(DB_FILE, '')
  console.log('Mengisi database demo...')
  artisan('migrate:fresh', '--force', '--seed', '--seeder=PanduanDemoSeeder')
  const keluaran = artisan(
    'tinker',
    '--execute',
    "echo json_encode(['simpul' => App\\Models\\User::where('username', 'demo-simpul')->value('simpul_id'), 'posko' => App\\Models\\Posko::where('nama', 'Posko Rest Area Km 20')->value('id')]);",
  )
  return JSON.parse(keluaran.match(/\{.*\}/s)[0])
}

const matikanServer = (server) => {
  try {
    process.kill(-server.pid)
  } catch {
    // sudah mati
  }
}

async function nyalakanServer() {
  // Router bawaan Laravel mencari index.php di direktori kerja, jadi server harus berjalan dari public/ (seperti artisan serve).
  const router = path.join(ROOT, 'vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php')
  if (await fetch(BASE).then(() => true, () => false)) {
    throw new Error(`Port ${PORT} sudah dipakai proses lain. Hentikan dulu proses itu, lalu jalankan ulang.`)
  }
  // Grup proses sendiri (detached): php -S dengan beberapa worker harus dimatikan sekaligus agar tidak ada yang yatim.
  const server = spawn('php', ['-S', `127.0.0.1:${PORT}`, router], { cwd: path.join(ROOT, 'public'), env, stdio: 'ignore', detached: true })
  for (let i = 0; i < 50; i++) {
    const ok = await fetch(`${BASE}/login-pelaporan`).then((r) => r.ok, () => false)
    if (ok) return server
    await new Promise((r) => setTimeout(r, 200))
  }
  matikanServer(server)
  throw new Error('Server PHP tidak mau menyala.')
}

const tanggalWib = (selisihHari = 0) => {
  const d = new Date(Date.now() + selisihHari * 86400000)
  return d.toLocaleDateString('sv-SE', { timeZone: 'Asia/Jakarta' })
}

const CSS_TANDA = `
  *, *::before, *::after { animation-duration: 0s !important; animation-delay: 0s !important; transition-duration: 0s !important; transition-delay: 0s !important; caret-color: transparent !important; }
  [data-panduan-tanda] { outline: 3px solid ${WARNA_TANDA} !important; outline-offset: 3px !important; box-shadow: 0 0 0 8px ${WARNA_TANDA}40 !important; border-radius: 6px; }
`

/** Tandai elemen target, gulirkan ke layar, potret viewport, simpan sebagai WebP. */
async function potret(page, peran, berkas, ...target) {
  await page.addStyleTag({ content: CSS_TANDA })
  for (const t of target) {
    await t.first().waitFor({ state: 'visible', timeout: 15000 })
    await t.first().scrollIntoViewIfNeeded()
    await t.first().evaluate((el) => el.setAttribute('data-panduan-tanda', ''))
  }
  // Lepas fokus supaya cincin fokus tab atau tombol yang baru diklik tidak menyaingi tanda oranye.
  await page.evaluate(() => document.activeElement?.blur())
  await page.waitForTimeout(250)
  const png = await page.screenshot({ type: 'png' })
  const tujuan = path.join(OUT, peran, berkas)
  mkdirSync(path.dirname(tujuan), { recursive: true })
  await sharp(png).webp({ quality: 80 }).toFile(tujuan)
  await page.evaluate(() => document.querySelectorAll('[data-panduan-tanda]').forEach((el) => el.removeAttribute('data-panduan-tanda')))
  console.log(`  ${peran}/${berkas}`)
}

/** Foto polos untuk mengaktifkan tombol Unggah. Tidak pernah diunggah. */
const fotoContoh = async () => ({
  name: 'foto-kegiatan.jpg',
  mimeType: 'image/jpeg',
  buffer: await sharp({ create: { width: 640, height: 480, channels: 3, background: '#94a3b8' } }).jpeg().toBuffer(),
})

async function buka(page, url, tungguTeks) {
  await page.goto(`${BASE}${url}`)
  await page.waitForLoadState('networkidle')
  if (tungguTeks) await page.getByText(tungguTeks).first().waitFor({ state: 'visible', timeout: 15000 })
}

async function masuk(browser, username) {
  const context = await browser.newContext({
    viewport: { width: 390, height: 844 },
    deviceScaleFactor: 2,
    isMobile: true,
    hasTouch: true,
    locale: 'id-ID',
    timezoneId: 'Asia/Jakarta',
  })
  const page = await context.newPage()
  await page.goto(`${BASE}/login-pelaporan`)
  await page.locator('#username').fill(username)
  await page.locator('#password').fill(PASSWORD)
  await page.locator('button[type="submit"]').click()
  await page.waitForURL(/\/pelaporan\//, { timeout: 15000 })
  await page.waitForLoadState('networkidle')
  return { context, page }
}

async function panduanSimpul(browser, id) {
  console.log('Operator Simpul')
  const { context, page } = await masuk(browser, 'demo-simpul')
  const P = (berkas, ...t) => potret(page, 'simpul', berkas, ...t)
  const dialog = () => page.getByRole('dialog')
  const tab = (nama) => page.getByRole('tab', { name: nama })

  await buka(page, '/pelaporan/beranda', 'Belum ada Perjalanan')
  await P('01-beranda.webp', page.getByRole('tablist'))

  await buka(page, '/pelaporan/jadwal-rutin')
  await page.getByRole('button', { name: /Tambah Jadwal/ }).first().click()
  await P('02-jadwal-rutin.webp', dialog().locator('#arah'))

  await buka(page, '/pelaporan/beranda', 'Belum ada Perjalanan')
  await P('03-isi-jadwal.webp', page.getByRole('button', { name: 'Isi dari Jadwal Rutin' }))

  await page.getByRole('button', { name: 'Tambah Perjalanan' }).click()
  await P('04-tambah-perjalanan.webp', dialog().locator('#arah'), dialog().locator('#status'))

  await buka(page, `/pelaporan/laporan/${id.simpul}/${tanggalWib(-1)}`)
  await P('05-ubah-perjalanan.webp', page.getByRole('button', { name: 'Ubah', exact: true }))

  await buka(page, '/pelaporan/beranda', 'Belum ada Perjalanan')
  await P('06-salin.webp', page.getByRole('button', { name: 'Salin dari tanggal sebelumnya' }))

  await page.getByRole('button', { name: 'Selesaikan tanpa keberangkatan/kedatangan' }).click()
  await P('07-tanpa-perjalanan.webp', page.getByRole('alertdialog').getByRole('button', { name: 'Selesaikan', exact: true }))

  await buka(page, '/pelaporan/beranda', 'Belum ada Perjalanan')
  await tab(/Dokumentasi/).click()
  await P('08-catatan.webp', page.getByLabel('Catatan hari ini'))

  await buka(page, '/pelaporan/beranda', 'Belum ada Perjalanan')
  await tab(/Kejadian/).click()
  await page.getByRole('button', { name: 'Tambah Kejadian' }).click()
  await P('09-kejadian.webp', dialog().getByLabel('Judul'))

  await buka(page, '/pelaporan/beranda', 'Belum ada Perjalanan')
  await tab(/Dokumentasi/).click()
  await page.locator('input[type="file"]').setInputFiles(await fotoContoh())
  await P('10-dokumentasi.webp', page.getByRole('button', { name: 'Unggah' }))

  await buka(page, '/pelaporan/password')
  await P('11-ganti-password.webp', page.getByLabel('Password baru', { exact: true }))

  await context.close()
}

async function panduanPosko(browser, id) {
  console.log('Operator Posko')
  const { context, page } = await masuk(browser, 'demo-posko')
  const P = (berkas, ...t) => potret(page, 'posko', berkas, ...t)
  const dialog = () => page.getByRole('dialog')
  const laporan = `/pelaporan/laporan-posko/${id.posko}/${tanggalWib(0)}`

  await buka(page, '/pelaporan/posko', 'Posko Rest Area Km 20')
  await P('01-beranda.webp', page.locator('a[href*="/pelaporan/laporan-posko/"]'))

  await buka(page, '/pelaporan/kelola-posko', 'Posko Rest Area Km 20')
  await page.getByRole('button', { name: 'Tambah Posko' }).click()
  await P('02-tambah-posko.webp', dialog().getByLabel('Nama'))

  await buka(page, `/pelaporan/kelola-posko/${id.posko}/masa-operasional`)
  await page.getByRole('button', { name: 'Tambah Masa Operasional' }).click()
  await P('03-masa-operasional.webp', dialog().getByLabel('Tanggal mulai'), dialog().getByLabel('Tanggal selesai'))

  await buka(page, laporan, 'Kondisi Lalu Lintas')
  await page.getByRole('button', { name: /Ubah/ }).first().click()
  // Satu target saja: menandai dua target menggulir lembar sampai target pertama keluar layar.
  await P('04-isi-laporan.webp', dialog().getByText('Kondisi Lalu Lintas', { exact: true }))

  await buka(page, laporan, 'Kondisi Lalu Lintas')
  await page.getByRole('button', { name: 'Tambah Kejadian' }).click()
  await P('05-kejadian.webp', dialog().getByLabel('Judul'))

  await buka(page, laporan, 'Kondisi Lalu Lintas')
  await page.locator('input[type="file"]').setInputFiles(await fotoContoh())
  await P('06-dokumentasi.webp', page.getByRole('button', { name: 'Unggah' }))

  await buka(page, '/pelaporan/posko', 'Posko Rest Area Km 20')
  await P('07-laporan-lampau.webp', page.getByLabel('Tanggal laporan'), page.getByRole('button', { name: 'Laporan', exact: true }))

  await buka(page, '/pelaporan/password')
  await P('08-ganti-password.webp', page.getByLabel('Password baru', { exact: true }))

  await context.close()
}

let server
let browser
try {
  await pastikanAset()
  const id = siapkanDatabase()
  server = await nyalakanServer()
  browser = await chromium.launch({ channel: 'chrome' })
  if (hanya !== 'posko') await panduanSimpul(browser, id)
  if (hanya !== 'simpul') await panduanPosko(browser, id)
  console.log('Selesai.')
} finally {
  await browser?.close()
  if (server) matikanServer(server)
}
