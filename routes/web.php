<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProdukHukumController;
use App\Http\Controllers\KinerjaPrestasi;
use App\Http\Controllers\StandarMaklumatPelayananController;
use App\Livewire\Auth\Login;
use App\Livewire\Dashboard\Admin\AdminPanel;
use App\Livewire\Dashboard\Admin\Blog\All as AdminBlogAll;
// Bagian Admin Blog
use App\Livewire\Dashboard\Admin\Blog\Create as AdminBlogCreate;
use App\Livewire\Dashboard\Admin\Blog\Edit as AdminBlogEdit;
use App\Livewire\Dashboard\Admin\Blog\Index as AdminBlogIndex;
use App\Livewire\Dashboard\Blog\Create as BlogCreate;
use App\Livewire\Dashboard\Blog\Edit as BlogEdit;
// Bagian SuperAdmin Blog
use App\Livewire\Dashboard\Blog\Index as BlogIndex;
use App\Livewire\Dashboard\Galery\Create as GaleryCreate;
use App\Livewire\Dashboard\Galery\Edit as GaleryEdit;
use App\Livewire\Dashboard\Galery\Index as GaleryIndex;
// Bagian SuperAdmin Galery
use App\Livewire\Dashboard\SuperAdmin\RateLimit\Index as RateLimitIndex;
use App\Livewire\Dashboard\SuperAdmin\SuperadminPanel;
use App\Livewire\Dashboard\SuperAdmin\Users\Create;
use App\Livewire\Dashboard\SuperAdmin\Users\Edit;
use App\Livewire\Dashboard\SuperAdmin\Users\Index;
// Website
use App\Livewire\Dashboard\SuperAdmin\Website\Contact\Edit as ContactEdit;
use App\Livewire\Dashboard\SuperAdmin\Website\Logo\Index as LogoIndex;
// Profile Organization visi misi
use App\Livewire\Dashboard\SuperAdmin\Website\ProfileOrganization\Create as ProfileOrganizationCreate;
use App\Livewire\Dashboard\SuperAdmin\Website\ProfileOrganization\Edit as ProfileOrganizationEdit;
use App\Livewire\Dashboard\SuperAdmin\Website\ProfileOrganization\Index as ProfileOrganizationIndex;
// Struktur Pejabat (Organisasi)
use App\Livewire\Dashboard\SuperAdmin\Website\StrukturPejabat\Index as StrukturPejabatIndex;
use App\Livewire\Dashboard\SuperAdmin\Website\StrukturPejabat\Edit as StrukturPejabatEdit;

// Produk Hukum
use App\Livewire\Dashboard\SuperAdmin\Website\ProdukHukum\Index as ProdukHukumIndex;
use App\Livewire\Dashboard\SuperAdmin\Website\ProdukHukum\Create as ProdukHukumCreate;
use App\Livewire\Dashboard\SuperAdmin\Website\ProdukHukum\Edit as ProdukHukumEdit;
use App\Livewire\Dashboard\SuperAdmin\Website\ProdukHukum\StatusPerubahan as ProdukHukumStatus;
use App\Livewire\Dashboard\SuperAdmin\Website\ProdukHukum\Detail as ProdukHukumDetail;
// Profile DInas
use App\Livewire\Dashboard\SuperAdmin\Website\ProfileDinas\Index as ProfileDinasIndex;
use App\Livewire\Dashboard\SuperAdmin\Website\ProfileDinas\Create as ProfileDinasCreate;
use App\Livewire\Dashboard\SuperAdmin\Website\ProfileDinas\Edit as ProfileDinasEdit;

// Dokumen Kinerja
use App\Livewire\Dashboard\SuperAdmin\Website\DokumenKinerja\Index as DokumenKinerjaIndex;
use App\Livewire\Dashboard\SuperAdmin\Website\DokumenKinerja\Edit as DokumenKinerjaEdit;

// Dokumen Prestasi
use App\Livewire\Dashboard\SuperAdmin\Website\DokumenPrestasi\Index as DokumenPrestasiIndex;
use App\Livewire\Dashboard\SuperAdmin\Website\DokumenPrestasi\Edit as DokumenPrestasiEdit;

// Maklumat Pelayanan
use App\Livewire\Dashboard\SuperAdmin\Website\MaklumatPelayanan\Index as MaklumatPelayanIndex;

// Standar Pelayanan
use App\Livewire\Dashboard\SuperAdmin\Website\StandarPelayanan\Index as StandarPelayanIndex;


// media sosial
use App\Livewire\Dashboard\SuperAdmin\Website\SocialLink\Create as SocialLinkCreate;
use App\Livewire\Dashboard\SuperAdmin\Website\SocialLink\Edit as SocialLinkEdit;
use App\Livewire\Dashboard\SuperAdmin\Website\SocialLink\Index as SocialLinkIndex;
use App\Http\Controllers\Pelaporan\CctvController;
use App\Http\Controllers\Pelaporan\OtorisasiRelayController;
use App\Http\Controllers\Pelaporan\DashboardTransportasiController;
use App\Http\Controllers\Pelaporan\AdminPelaporanController;
use App\Http\Controllers\Pelaporan\DokumentasiController;
use App\Http\Controllers\Pelaporan\InstansiController;
use App\Http\Controllers\Pelaporan\JadwalRutinController;
use App\Http\Controllers\Pelaporan\KejadianMenonjolController;
use App\Http\Controllers\Pelaporan\LaporanHarianController;
use App\Http\Controllers\Pelaporan\LaporanPoskoController;
use App\Http\Controllers\Pelaporan\LoginController as PelaporanLoginController;
use App\Http\Controllers\Pelaporan\OperatorController;
use App\Http\Controllers\Pelaporan\OperatorPoskoController;
use App\Http\Controllers\Pelaporan\MasaOperasionalController;
use App\Http\Controllers\Pelaporan\PoskoBerandaController;
use App\Http\Controllers\Pelaporan\PoskoController;
use App\Http\Controllers\Pelaporan\PanduanController;
use App\Http\Controllers\Pelaporan\PasswordController;
use App\Http\Controllers\Pelaporan\PeriodePemantauanController;
use App\Http\Controllers\Pelaporan\SimpulController;
use App\Http\Controllers\Pelaporan\TempatController;
use App\Http\Middleware\HandlePelaporanInertia;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 🌍 ROUTE UNTUK PUBLIC LANDING & UMUM
|--------------------------------------------------------------------------
|
| Semua route publik diproteksi throttle:public (maks 20 request per menit)
|
*/
Route::middleware(['block.ip', 'throttle:public'])->group(function () {
    // Landing
    Route::get('/', [LandingController::class, 'index'])->name('landing');

    // Blog Publik
    Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

    // Galeri Publik
    Route::get('/galery/foto', [GalleryController::class, 'photos'])->name('gallery.foto');
    Route::get('/galery/video', [GalleryController::class, 'videos'])->name('gallery.video');
    Route::get('/galery/{slug}', [GalleryController::class, 'show'])->name('gallery.photos.show');

    // produk Hukum
    Route::get('/produk-hukum', [ProdukHukumController::class, 'index'])
    ->name('produk.hukum.index');
    Route::get('/produk-hukum/ajax', [ProdukHukumController::class, 'ajax'])
    ->name('produk.hukum.ajax');
    Route::get('/produk-hukum/{slug}' , [ProdukHukumController::class, 'show'])->name('produk.hukum.detail');

    // kinerja dan prestasi
    Route::get('/kinerja', [KinerjaPrestasi::class, 'index'])
    ->name('kinerja.prestasi.index');

    // Malumat dan standar Pelayanan
    Route::get('/maklumatdanstandarpelayanan', [StandarMaklumatPelayananController::class, 'index'])
    ->name('standar.maklumat.pelayanan.index');

    // Pelaporan Transportasi (Inertia + React, lihat docs/adr/0001)
    Route::get('/dashboard-transportasi', [DashboardTransportasiController::class, 'index'])
    ->middleware(HandlePelaporanInertia::class)
    ->name('dashboard.transportasi');
});

// Callback otorisasi MediaMTX (ADR 0005); server ke server dari 127.0.0.1 untuk setiap permintaan
// pengunjung, jadi di luar throttle dan block.ip publik (yang menghitung per IP) dan tanpa CSRF.
Route::post('/internal/relay/otorisasi', OtorisasiRelayController::class)
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->name('relay.otorisasi');

/*
|--------------------------------------------------------------------------
| 🔐 ROUTE UNTUK LOGIN (tidak bisa diakses kalau sudah login)
|--------------------------------------------------------------------------
|
| Proteksi throttle:login (maks 5 request per menit)
|
*/
Route::middleware(['block.ip', 'redirect.authenticated', 'throttle:login'])->group(function () {
    Route::get('/akses-internal', Login::class)->name('login');
});

/*
|--------------------------------------------------------------------------
| 🧱 SUPERADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['block.ip', 'auth', 'redirect.wrongrole', 'role:superadmin'])->group(function () {

    // Dashboard
    Route::get('superadmin/dashboard', SuperadminPanel::class)->name('superadmin.dashboard');

    // Users
    Route::prefix('superadmin/users')->name('superadmin.users.')->group(function () {
        Route::get('index', Index::class)->name('index');
        Route::get('create', Create::class)->name('create');
        Route::get('{encrypted_id}/edit', Edit::class)->name('edit');
    });

    // Blog
    Route::prefix('superadmin/blog')->name('superadmin.blog.')->group(function () {
        Route::get('index', BlogIndex::class)->name('index');
        Route::get('create', BlogCreate::class)->name('create');
        Route::get('{encrypted_id}/edit', BlogEdit::class)->name('edit');
    });

    // Logo
    Route::get('superadmin/logo/index', LogoIndex::class)->name('superadmin.logo.index');

    // Profile Organization & Visi Misi
    Route::prefix('superadmin/profileorganization')->name('superadmin.profileorganization.')->group(function () {
        Route::get('index', ProfileOrganizationIndex::class)->name('index');
        Route::get('create', ProfileOrganizationCreate::class)->name('create');
        Route::get('{encrypted_id}/edit', ProfileOrganizationEdit::class)->name('edit');
    });

    // Struktur Pejabat (Organisasi)
    Route::prefix('superadmin/strukturorganisasi')->name('superadmin.strukturorganisasi.')->group(function () {
        Route::get('index', StrukturPejabatIndex::class)->name('index');
        Route::get('{encrypted_id}/edit', StrukturPejabatEdit::class)->name('edit');
    });

    // Pejabat Profile
    Route::prefix('superadmin/profiledinas')->name('superadmin.profiledinas.')->group(function () {
        Route::get('index', ProfileDinasIndex::class)->name('index');
        Route::get('create', ProfileDinasCreate::class)->name('create');
        Route::get('{encrypted_id}/edit', ProfileDinasEdit::class)->name('edit');
    });

    // Pejabat Profile
    Route::prefix('superadmin/produkhukum')->name('superadmin.produkhukum.')->group(function () {
        Route::get('index', ProdukHukumIndex::class)->name('index');
        Route::get('create', ProdukHukumCreate::class)->name('create');
        Route::get('{encrypted_id}/edit', ProdukHukumEdit::class)->name('edit');
        Route::get('{produk}/status', ProdukHukumStatus::class)->name('status');
        Route::get('{produk_hukum:slug}/detail', ProdukHukumDetail::class)->name('detail');
    });

    // Gallery
    Route::prefix('superadmin/gallery')->name('superadmin.gallery.')->group(function () {
        Route::get('index', GaleryIndex::class)->name('index');
        Route::get('create', GaleryCreate::class)->name('create');
        Route::get('{encrypted_id}/edit', GaleryEdit::class)->name('edit');
    });

    // Contact
    Route::get('superadmin/contact/edit', ContactEdit::class)->name('superadmin.contact.edit');

    // Social Link
    Route::prefix('superadmin/sociallink')->name('superadmin.sociallink.')->group(function () {
        Route::get('index', SocialLinkIndex::class)->name('index');
        Route::get('create', SocialLinkCreate::class)->name('create');
        Route::get('{encrypted_id}/edit', SocialLinkEdit::class)->name('edit');
    });

    // Dokumen Kinerja
    Route::prefix('superadmin/dokumenkinerja')->name('superadmin.dokumenkinerja.')->group(function () {
        Route::get('index', DokumenKinerjaIndex::class)->name('index');
        Route::get('{encrypted_id}/edit', DokumenKinerjaEdit::class)->name('edit');
    });

     // Dokumen prestasi
    Route::prefix('superadmin/dokumenprestasi')->name('superadmin.dokumenprestasi.')->group(function () {
        Route::get('index', DokumenPrestasiIndex::class)->name('index');
        Route::get('{encrypted_id}/edit', DokumenPrestasiEdit::class)->name('edit');
    });

    // Maklumat Pelayanan
    Route::prefix('superadmin/maklumat')->name('superadmin.maklumat.')->group(function () {
        Route::get('index', MaklumatPelayanIndex::class)->name('index');
    });

    // Standar Pelayanan
    Route::prefix('superadmin/standarpelayanan')->name('superadmin.standarpelayanan.')->group(function () {
        Route::get('index', StandarPelayanIndex::class)->name('index');
    });



    // route limit

    Route::get('superadmin/ratelimit/index', RateLimitIndex::class)->name('superadmin.rate-limit.index');
});

/*
|--------------------------------------------------------------------------
| 🧭 ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['block.ip', 'auth', 'redirect.wrongrole', 'role:admin'])->group(function () {

    // Dashboard
    Route::get('admin/dashboard', AdminPanel::class)->name('admin.dashboard');

    // Blog
    Route::prefix('admin/blog')->name('admin.blog.')->group(function () {
        Route::get('index', AdminBlogIndex::class)->name('index');
        Route::get('create', AdminBlogCreate::class)->name('create');
        Route::get('{encrypted_id}/edit', AdminBlogEdit::class)->name('edit');
        Route::get('all', AdminBlogAll::class)->name('all');
    });
});

/*
|--------------------------------------------------------------------------
| 🚦 PELAPORAN TRANSPORTASI (Inertia + React, lihat docs/adr/0001)
|--------------------------------------------------------------------------
|
| Semua route pengelolaan memakai prefix `pelaporan/`, karena RedirectIfWrongRole
| menganggap path berawalan `admin` atau `superadmin` sebagai panel Livewire.
|
*/
Route::middleware(['block.ip', 'throttle:login', HandlePelaporanInertia::class])->group(function () {
    Route::get('/login-pelaporan', [PelaporanLoginController::class, 'create'])->name('pelaporan.login');
    Route::post('/login-pelaporan', [PelaporanLoginController::class, 'store'])->name('pelaporan.login.store');
});

Route::middleware(['block.ip', HandlePelaporanInertia::class, 'auth', 'account.active'])
    ->prefix('pelaporan')->name('pelaporan.')->group(function () {
        Route::post('logout', [PelaporanLoginController::class, 'destroy'])->name('logout');

        Route::middleware('role:admin-pelaporan|superadmin')->prefix('simpul')->name('simpul.')->group(function () {
            Route::get('/', [SimpulController::class, 'index'])->name('index');
            Route::get('create', [SimpulController::class, 'create'])->name('create');
            Route::post('/', [SimpulController::class, 'store'])->name('store');
            Route::get('{simpul}/edit', [SimpulController::class, 'edit'])->name('edit');
            Route::put('{simpul}', [SimpulController::class, 'update'])->name('update');
            Route::patch('{simpul}/nonaktifkan', [SimpulController::class, 'nonaktifkan'])->name('nonaktifkan');
            Route::patch('{simpul}/aktifkan', [SimpulController::class, 'aktifkan'])->name('aktifkan');

            Route::get('{simpul}/operator', [OperatorController::class, 'index'])->name('operator.index');
            Route::get('{simpul}/operator/create', [OperatorController::class, 'create'])->name('operator.create');
            Route::post('{simpul}/operator', [OperatorController::class, 'store'])->name('operator.store');
        });

        Route::middleware('role:admin-pelaporan|superadmin')->prefix('tempat')->name('tempat.')->group(function () {
            Route::get('/', [TempatController::class, 'index'])->name('index');
            Route::get('create', [TempatController::class, 'create'])->name('create');
            Route::post('/', [TempatController::class, 'store'])->name('store');
            Route::get('{tempat}/edit', [TempatController::class, 'edit'])->name('edit');
            Route::put('{tempat}', [TempatController::class, 'update'])->name('update');
            Route::patch('{tempat}/nonaktifkan', [TempatController::class, 'nonaktifkan'])->name('nonaktifkan');
            Route::patch('{tempat}/aktifkan', [TempatController::class, 'aktifkan'])->name('aktifkan');
        });

        Route::middleware('role:admin-pelaporan|superadmin')->prefix('instansi')->name('instansi.')->group(function () {
            Route::get('/', [InstansiController::class, 'index'])->name('index');
            Route::post('/', [InstansiController::class, 'store'])->name('store');
            Route::put('{instansi}', [InstansiController::class, 'update'])->name('update');
            Route::patch('{instansi}/nonaktifkan', [InstansiController::class, 'nonaktifkan'])->name('nonaktifkan');
            Route::patch('{instansi}/aktifkan', [InstansiController::class, 'aktifkan'])->name('aktifkan');
        });

        Route::middleware('role:admin-pelaporan|superadmin')->prefix('cctv')->name('cctv.')->group(function () {
            Route::get('/', [CctvController::class, 'index'])->name('index');
            Route::post('/', [CctvController::class, 'store'])->name('store');
            Route::put('{cctv}', [CctvController::class, 'update'])->name('update');
            Route::patch('{cctv}/nonaktifkan', [CctvController::class, 'nonaktifkan'])->name('nonaktifkan');
            Route::patch('{cctv}/aktifkan', [CctvController::class, 'aktifkan'])->name('aktifkan');
        });

        Route::middleware('role:admin-pelaporan|superadmin')->prefix('periode')->name('periode.')->group(function () {
            Route::get('/', [PeriodePemantauanController::class, 'index'])->name('index');
            Route::get('create', [PeriodePemantauanController::class, 'create'])->name('create');
            Route::post('/', [PeriodePemantauanController::class, 'store'])->name('store');
            Route::get('{periode}/edit', [PeriodePemantauanController::class, 'edit'])->name('edit');
            Route::put('{periode}', [PeriodePemantauanController::class, 'update'])->name('update');
            Route::delete('{periode}', [PeriodePemantauanController::class, 'destroy'])->name('destroy');
        });

        Route::middleware('role:admin-pelaporan|superadmin')->prefix('operator')->name('operator.')->group(function () {
            Route::patch('{operator}/reset-password', [OperatorController::class, 'resetPassword'])->name('reset-password');
            Route::patch('{operator}/nonaktifkan', [OperatorController::class, 'nonaktifkan'])->name('nonaktifkan');
            Route::patch('{operator}/aktifkan', [OperatorController::class, 'aktifkan'])->name('aktifkan');
        });

        Route::middleware('role:admin-pelaporan|superadmin')->prefix('operator-posko')->name('operator-posko.')->group(function () {
            Route::get('/', [OperatorPoskoController::class, 'index'])->name('index');
            Route::post('/', [OperatorPoskoController::class, 'store'])->name('store');
            Route::put('{operator}', [OperatorPoskoController::class, 'update'])->name('update');
        });

        Route::middleware('role:operator-simpul|operator-posko|admin-pelaporan|superadmin')->group(function () {
            Route::get('password', [PasswordController::class, 'edit'])->name('password.edit');
            Route::put('password', [PasswordController::class, 'update'])->name('password.update');
        });

        Route::middleware('role:operator-simpul|operator-posko|admin-pelaporan|superadmin')->prefix('panduan')->name('panduan.')->group(function () {
            Route::get('/', [PanduanController::class, 'index'])->name('index');
            Route::get('simpul', [PanduanController::class, 'simpul'])->middleware('role:operator-simpul|admin-pelaporan|superadmin')->name('simpul');
            Route::get('posko', [PanduanController::class, 'posko'])->middleware('role:operator-posko|admin-pelaporan|superadmin')->name('posko');
        });

        Route::middleware('role:operator-posko|admin-pelaporan|superadmin')->prefix('kelola-posko')->name('kelola-posko.')->scopeBindings()->group(function () {
            Route::get('/', [PoskoController::class, 'index'])->name('index');
            Route::post('/', [PoskoController::class, 'store'])->name('store');
            Route::put('{posko}', [PoskoController::class, 'update'])->name('update');
            Route::patch('{posko}/nonaktifkan', [PoskoController::class, 'nonaktifkan'])->name('nonaktifkan');
            Route::patch('{posko}/aktifkan', [PoskoController::class, 'aktifkan'])->name('aktifkan');

            Route::get('{posko}/masa-operasional', [MasaOperasionalController::class, 'index'])->name('masa.index');
            Route::post('{posko}/masa-operasional', [MasaOperasionalController::class, 'store'])->name('masa.store');
            Route::put('{posko}/masa-operasional/{masaOperasional}', [MasaOperasionalController::class, 'update'])->name('masa.update');
            Route::delete('{posko}/masa-operasional/{masaOperasional}', [MasaOperasionalController::class, 'destroy'])->name('masa.destroy');
        });

        Route::get('laporan-posko', [LaporanPoskoController::class, 'pilih'])->middleware('role:admin-pelaporan|superadmin')->name('laporan-posko.pilih');

        Route::middleware('role:operator-posko|admin-pelaporan|superadmin')->scopeBindings()->group(function () {
            Route::get('laporan-posko/{posko}/{tanggal}', [LaporanPoskoController::class, 'show'])->name('laporan-posko.show');
            Route::put('laporan-posko/{posko}/{tanggal}', [LaporanPoskoController::class, 'update'])->name('laporan-posko.update');
            Route::delete('laporan-posko/{posko}/{tanggal}', [LaporanPoskoController::class, 'destroy'])->middleware('role:admin-pelaporan|superadmin')->name('laporan-posko.destroy');
            Route::post('laporan-posko/{posko}/{tanggal}/kejadian', [KejadianMenonjolController::class, 'storePosko'])->name('kejadian.store-posko');
            Route::post('laporan-posko/{posko}/{tanggal}/dokumentasi', [DokumentasiController::class, 'storeLaporanPosko'])->name('dokumentasi.laporan-posko');
        });

        // Kejadian Menonjol dan Dokumentasi yang sudah ada: pemiliknya Simpul atau Posko, izinnya dicek di controller.
        Route::middleware('role:operator-simpul|operator-posko|admin-pelaporan|superadmin')->group(function () {
            Route::put('kejadian/{kejadian}', [KejadianMenonjolController::class, 'update'])->name('kejadian.update');
            Route::delete('kejadian/{kejadian}', [KejadianMenonjolController::class, 'destroy'])->name('kejadian.destroy');
            Route::post('kejadian/{kejadian}/dokumentasi', [DokumentasiController::class, 'storeKejadian'])->name('dokumentasi.kejadian');
            Route::delete('dokumentasi/{dokumentasi}', [DokumentasiController::class, 'destroy'])->name('dokumentasi.destroy');
        });

        Route::middleware('role:admin-pelaporan|superadmin')->group(function () {
            Route::patch('kejadian/{kejadian}/sembunyikan', [KejadianMenonjolController::class, 'sembunyikan'])->name('kejadian.sembunyikan');
            Route::patch('kejadian/{kejadian}/tampilkan', [KejadianMenonjolController::class, 'tampilkan'])->name('kejadian.tampilkan');
        });

        Route::get('posko', PoskoBerandaController::class)->middleware('role:operator-posko')->name('posko.beranda');

        Route::middleware('role:superadmin')->prefix('admin-pelaporan')->name('admin-pelaporan.')->group(function () {
            Route::get('/', [AdminPelaporanController::class, 'index'])->name('index');
            Route::get('create', [AdminPelaporanController::class, 'create'])->name('create');
            Route::post('/', [AdminPelaporanController::class, 'store'])->name('store');
        });

        Route::get('beranda', [LaporanHarianController::class, 'beranda'])->middleware('role:operator-simpul')->name('beranda');

        Route::get('laporan', [LaporanHarianController::class, 'pilih'])->middleware('role:admin-pelaporan|superadmin')->name('laporan.pilih');

        Route::middleware('role:operator-simpul|admin-pelaporan|superadmin')->group(function () {
            Route::get('jadwal-rutin', [JadwalRutinController::class, 'arahkan'])->name('jadwal-rutin.arahkan');
            Route::get('jadwal-rutin/{simpul}', [JadwalRutinController::class, 'index'])->name('jadwal-rutin.index');
            Route::post('jadwal-rutin/{simpul}', [JadwalRutinController::class, 'store'])->name('jadwal-rutin.store');
            Route::put('jadwal-rutin/{simpul}/{jadwal}', [JadwalRutinController::class, 'update'])->name('jadwal-rutin.update');
            Route::delete('jadwal-rutin/{simpul}/{jadwal}', [JadwalRutinController::class, 'destroy'])->name('jadwal-rutin.destroy');

            Route::get('laporan/{simpul}/{tanggal}', [LaporanHarianController::class, 'show'])->name('laporan.show');
            Route::put('laporan/{simpul}/{tanggal}', [LaporanHarianController::class, 'updateCatatan'])->name('laporan.catatan');
            Route::post('laporan/{simpul}/{tanggal}/salin', [LaporanHarianController::class, 'salin'])->name('laporan.salin');
            Route::post('laporan/{simpul}/{tanggal}/tanpa-perjalanan', [LaporanHarianController::class, 'selesaikanTanpaPerjalanan'])->name('laporan.tanpa-perjalanan');
            Route::delete('laporan/{simpul}/{tanggal}/tanpa-perjalanan', [LaporanHarianController::class, 'batalkanTanpaPerjalanan'])->name('laporan.batal-tanpa-perjalanan');
            Route::post('laporan/{simpul}/{tanggal}/isi-jadwal', [LaporanHarianController::class, 'isiJadwal'])->name('laporan.isi-jadwal');
            Route::post('laporan/{simpul}/{tanggal}/perjalanan', [LaporanHarianController::class, 'storePerjalanan'])->name('perjalanan.store');
            Route::put('perjalanan/{perjalanan}', [LaporanHarianController::class, 'updatePerjalanan'])->name('perjalanan.update');
            Route::delete('perjalanan/{perjalanan}', [LaporanHarianController::class, 'destroyPerjalanan'])->name('perjalanan.destroy');

            Route::post('laporan/{simpul}/{tanggal}/kejadian', [KejadianMenonjolController::class, 'store'])->name('kejadian.store');
            Route::post('laporan/{simpul}/{tanggal}/dokumentasi', [DokumentasiController::class, 'storeLaporan'])->name('dokumentasi.laporan');
        });
    });
