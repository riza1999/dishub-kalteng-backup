# Inertia + React + shadcn untuk Pelaporan Transportasi, berdampingan dengan Livewire

Admin yang sudah ada (blog, galeri, website, manajemen user) dibangun dengan Livewire 3. Untuk seluruh modul Pelaporan Transportasi, yaitu dashboard publik, halaman input Operator Simpul, halaman login baru `/login-pelaporan`, dan pengelolaan Simpul, akun Operator Simpul, serta Periode Pemantauan, kami memakai Inertia + React + shadcn/ui. Alasannya, dashboard butuh grafik dan interaksi filter yang kaya, dan ekosistem React/shadcn menyediakannya. Modul Livewire lama tidak dipindahkan. Kedua stack memakai aplikasi Laravel, sesi, dan peran spatie/laravel-permission yang sama.

## Considered Options

- Memindahkan seluruh admin ke Inertia: ditolak karena biayanya besar tanpa manfaat langsung.
- Tetap memakai Livewire demi konsistensi: ditolak karena kebutuhan visualisasi dashboard.

## Consequences

Ada dua halaman login. `/akses-internal` (Livewire) untuk modul website lama. `/login-pelaporan` (Inertia) untuk semua pengguna Pelaporan: Operator Simpul, Admin Pelaporan, dan superadmin. Ada juga dua root view dan dua entri Vite.
