# Sistem Informasi Manajemen Agenda Pimpinan

**Universitas Muhammadiyah Kendari**

Sistem Informasi Manajemen Agenda Pimpinan merupakan aplikasi berbasis web yang mendukung proses pengajuan, verifikasi, persetujuan, penjadwalan, dan pengarsipan agenda pimpinan secara terpusat. Sistem ini dikembangkan untuk membantu pengelolaan agenda di lingkungan Universitas Muhammadiyah Kendari.

## Fitur dan hak akses

| Hak akses | Fitur utama |
| --- | --- |
| Super Admin | Pengelolaan akun pengguna, pencarian dan filter pengguna, perubahan data akun, serta pengaktifan dan penonaktifan akun. |
| Staf Pimpinan | Verifikasi agenda masuk, pengelolaan jadwal dan riwayat agenda, serta data master pimpinan, jenis pertemuan, dan lokasi. |
| Pimpinan | Persetujuan agenda, peninjauan jadwal pimpinan, serta riwayat agenda. |
| Pemohon | Pendaftaran akun, pengajuan agenda, pemantauan status permohonan, serta riwayat agenda. |

Sistem juga menyediakan dashboard dan tampilan jadwal pimpinan.

## Teknologi

| Komponen | Teknologi |
| --- | --- |
| Backend | Laravel 12, PHP (^8.2) |
| Database | MySQL |
| Antarmuka | Blade, Tailwind CSS 4, Lucide |
| Build tool | Vite 7 |
| Pengelolaan hak akses | Spatie Laravel Permission 6 |
| Paket autentikasi | Laravel Sanctum 4 |
| Pengelola dependensi | Composer dan NPM |

## Instalasi lokal (Windows/Laragon)

Panduan berikut ditujukan untuk instalasi baru di lingkungan lokal atau pengujian. Gunakan database terpisah dari database operasional universitas.

### 1. Persyaratan

- Git.
- PHP 8.2 atau versi PHP 8.x yang kompatibel dengan dependensi proyek, beserta ekstensi yang diperlukan Laravel dan driver `pdo_mysql`.
- Composer 2.
- Node.js versi kompatibel dengan Vite 7 (disarankan Node.js 22.12+ yang masih didukung) dan NPM.
- MySQL serta Laragon atau lingkungan server lokal yang setara.
- Akses yang diberikan pemilik repository GitHub.

### 2. Clone repository

Buka terminal di direktori penyimpanan proyek (misalnya `C:\laragon\www`) dan jalankan:

```powershell
git clone --branch development https://github.com/FikriDev02/sim-agenda-pimpinan.git
cd sim-agenda-pimpinan
```

Jika folder proyek telah tersedia, gunakan folder tersebut. Jangan melakukan clone ke dalam folder proyek yang sudah ada.

### 3. Instal dependensi PHP

```powershell
composer install
```

### 4. Konfigurasi lingkungan dan database

Untuk instalasi baru, buat file `.env` dari `.env.example`. Perintah berikut tidak menimpa `.env` jika file tersebut sudah ada.

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

Pastikan layanan MySQL aktif. Buat database baru yang kosong, misalnya `sim_agenda_pimpinan`, kemudian sesuaikan konfigurasi database pada file `.env` lokal:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sim_agenda_pimpinan
DB_USERNAME=nama_pengguna_database
DB_PASSWORD=password_database
```

Ganti nilai contoh dengan konfigurasi MySQL pada lingkungan masing-masing. Jangan gunakan akun database dengan hak akses berlebihan. Jangan mengirimkan atau menyimpan nilai kredensial aktual di repository.

Untuk instalasi baru saja, buat kunci aplikasi apabila `APP_KEY` belum diatur:

```powershell
php artisan key:generate
```

Jangan membuat ulang `APP_KEY` pada instalasi yang sudah berjalan karena dapat memengaruhi data yang telah dienkripsi.

### 5. Migrasi database

Periksa terlebih dahulu apakah konfigurasi `.env` mengarah ke database baru yang sesuai. Kemudian jalankan:

```powershell
php artisan migrate
```

### 6. Inisialisasi data awal

`DatabaseSeeder.php` mengatur pemanggilan seeder dengan urutan berikut:

1. `RoleSeeder`
2. `PermissionSeeder`
3. `UserSeeder`
4. `SuperadminSeeder`

Sebelum menjalankan seeder, periksa isi `UserSeeder` dan `SuperadminSeeder` untuk memastikan akun dan data awal sesuai kebutuhan instalasi. Pada database baru untuk pengujian, setelah pemeriksaan tersebut, jalankan:

```powershell
php artisan db:seed
```

Kredensial administrator awal harus disediakan melalui saluran yang aman, bukan dicantumkan di README. Jika terdapat kredensial bawaan atau akun demonstrasi, ganti atau nonaktifkan sebelum penggunaan operasional. Jangan menjalankan ulang seeder akun pada database operasional tanpa pemeriksaan dampaknya.

### 7. Instal dan build aset frontend

```powershell
npm ci
npm run build
```

### 8. Jalankan aplikasi

Untuk pengujian lokal:

```powershell
php artisan serve
```

Buka `http://127.0.0.1:8000` melalui browser, atau gunakan alamat yang ditampilkan terminal.

## Struktur direktori utama

| Direktori/file | Keterangan |
| --- | --- |
| `app/` | Logika aplikasi, controller, service, repository, dan model. |
| `config/` | Konfigurasi aplikasi. |
| `database/migrations/` | Definisi perubahan struktur database. |
| `database/seeders/` | Inisialisasi role, permission, dan data pengguna. |
| `resources/views/` | Template antarmuka Blade. |
| `routes/` | Definisi rute aplikasi. |
| `public/` | Titik masuk aplikasi dan aset publik. |
| `tests/` | Berkas pengujian otomatis. |
| `.env.example` | Contoh konfigurasi lingkungan tanpa kredensial aktual. |

## Catatan pemasangan di server rektorat

Pemasangan server operasional perlu disesuaikan oleh pengelola teknis dengan konfigurasi infrastruktur universitas. Sebelum digunakan:

- Tetapkan document root web server ke direktori `public/`, bukan ke root repository.
- Gunakan HTTPS, `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` yang sesuai dengan domain resmi.
- Konfigurasi MySQL dengan akun terbatas dan password yang kuat; simpan kredensial di lingkungan server yang aman.
- Pastikan proses web server dapat menulis ke direktori `storage/` dan `bootstrap/cache/` sesuai kebutuhan, tanpa memberikan izin tulis berlebihan.
- Periksa akun awal serta isi dan riwayat repository agar tidak ada kredensial, data pribadi, atau berkas internal yang tidak semestinya dibagikan.
- Lakukan uji instalasi dan fungsi terlebih dahulu pada lingkungan pengujian. Cadangkan database sebelum menjalankan migration pada instalasi yang sudah berisi data.
- Konfigurasi proses queue dan tugas terjadwal jika digunakan oleh sistem; konfirmasikan kebutuhannya pada konfigurasi aplikasi.
- Jangan gunakan `php artisan serve` sebagai web server produksi.

Repository berisi source code dan definisi struktur database, bukan salinan database operasional. Pemindahan data yang sudah ada harus dilakukan secara terpisah oleh pihak yang berwenang melalui prosedur pencadangan dan pemulihan database.

## Pengelolaan repository

- Repository: [FikriDev02/sim-agenda-pimpinan](https://github.com/FikriDev02/sim-agenda-pimpinan)
- Branch pengembangan: `development`
- Akses repository diberikan kepada pihak yang berwenang.
- Riwayat commit mencatat perubahan dan kontribusi pengembangan proyek.

## Dokumentasi teknis

- [Laravel 12 — Instalasi](https://laravel.com/docs/12.x/installation)
- [Laravel 12 — Database seeding](https://laravel.com/docs/12.x/seeding)
- [Laravel 12 — Deployment](https://laravel.com/docs/12.x/deployment)
- [Vite 7 — Persyaratan Node.js](https://vite.dev/blog/announcing-vite7)
