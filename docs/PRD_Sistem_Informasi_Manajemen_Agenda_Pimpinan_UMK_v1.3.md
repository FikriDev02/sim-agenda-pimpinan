# PRODUCT REQUIREMENTS DOCUMENT (PRD)

# Sistem Informasi Manajemen Agenda Pimpinan Universitas Muhammadiyah Kendari

| Informasi | Keterangan |
|---|---|
| Versi dokumen | 1.3 |
| Platform | Web Application |
| Backend | Laravel 12 |
| Frontend | Blade + Tailwind CSS v4 |
| Database | MySQL |
| Status | Rancangan pengembangan |

---

## 1. Pendahuluan

### 1.1 Latar Belakang

Sistem Informasi Manajemen Agenda Pimpinan UMK merupakan aplikasi berbasis web yang dikembangkan untuk membantu pengelolaan permohonan dan penjadwalan agenda pimpinan Universitas Muhammadiyah Kendari.

Sistem ini bertujuan mempermudah proses pengajuan agenda oleh pemohon, verifikasi oleh staf pimpinan, persetujuan oleh pimpinan, serta pengelolaan dan pemantauan agenda yang telah disetujui.

### 1.2 Tujuan Sistem

1. Mempermudah pemohon dalam mengajukan permohonan agenda kepada pimpinan.
2. Mempermudah staf pimpinan dalam melakukan verifikasi permohonan.
3. Memfasilitasi pimpinan untuk memberikan persetujuan atau penolakan.
4. Mengelola jadwal agenda pimpinan secara terpusat.
5. Mencegah benturan jadwal berdasarkan waktu, lokasi, dan pimpinan yang dituju.
6. Menyediakan riwayat perubahan status permohonan dan agenda.
7. Menyediakan laporan agenda yang dapat dicetak dan diekspor ke Excel.

### 1.3 Ruang Lingkup

- Manajemen pengguna dan hak akses.
- Manajemen data pimpinan.
- Manajemen jenis pertemuan.
- Pengajuan permohonan agenda.
- Verifikasi permohonan oleh staf pimpinan.
- Persetujuan permohonan oleh pimpinan.
- Pengelolaan agenda pimpinan.
- Riwayat aktivitas dan status.
- Notifikasi dalam aplikasi.
- Laporan dan ekspor data.

---

## 2. Pengguna dan Hak Akses

Sistem memiliki empat jenis role pengguna.

### 2.1 Pemohon

Pemohon merupakan pengguna yang mengajukan permohonan agenda kepada pimpinan.

**Hak akses:**

- Melihat dashboard.
- Mengajukan permohonan agenda.
- Melihat daftar permohonan yang telah diajukan.
- Melihat status permohonan.
- Melihat alasan penolakan apabila permohonan ditolak.
- Mengubah permohonan selama belum diputuskan oleh pimpinan.
- Menghapus permohonan selama masih memenuhi ketentuan perubahan.
- Melihat notifikasi.

**Ketentuan:**

- Pemohon hanya dapat mengajukan agenda.
- Satu permohonan ditujukan kepada satu pimpinan.
- Pemohon tidak dapat mengubah jadwal dan lokasi agenda setelah disetujui.
- Permohonan yang telah diputuskan tidak dapat diedit atau dihapus oleh pemohon.

### 2.2 Staff Pimpinan

Staff Pimpinan bertanggung jawab terhadap proses verifikasi dan pengelolaan agenda.

**Hak akses:**

- Melihat dashboard.
- Melihat permohonan agenda masuk.
- Melihat detail permohonan.
- Memeriksa benturan jadwal.
- Meneruskan permohonan kepada pimpinan.
- Menolak permohonan dengan memberikan alasan.
- Melihat agenda pimpinan.
- Menambah, mengubah, dan menghapus agenda sesuai kewenangan.
- Membatalkan agenda.
- Menandai agenda sebagai selesai.
- Melihat riwayat agenda.
- Melihat laporan agenda.
- Mencetak dan mengekspor laporan ke Excel.
- Mengelola Master Pimpinan.
- Mengelola Jenis Pertemuan.
- Melihat notifikasi.

### 2.3 Pimpinan

Pimpinan merupakan pihak yang memberikan keputusan akhir terhadap permohonan agenda.

**Hak akses:**

- Melihat dashboard.
- Melihat permohonan yang diteruskan oleh staf.
- Melihat detail permohonan.
- Menyetujui permohonan.
- Menolak permohonan dengan memberikan alasan.
- Melihat agenda yang telah disetujui.
- Memantau jadwal agenda.
- Melihat riwayat agenda.
- Melihat laporan agenda.
- Melihat notifikasi.

Pimpinan hanya dapat memberikan keputusan terhadap permohonan yang ditujukan kepadanya.

### 2.4 Superadmin

Superadmin bertanggung jawab terhadap pengelolaan keseluruhan sistem.

**Hak akses:**

- Seluruh akses yang tersedia pada sistem.
- Mengelola akun pengguna.
- Menambahkan akun pengguna.
- Mengubah data pengguna.
- Mengaktifkan dan menonaktifkan akun.
- Mengatur role pengguna.
- Mengelola Master Pimpinan.
- Mengelola Jenis Pertemuan.
- Melihat seluruh agenda.
- Melihat laporan.
- Melihat riwayat aktivitas.

---

## 3. Alur Bisnis Sistem

### 3.1 Alur Pengajuan Agenda

1. Pemohon melakukan login.
2. Pemohon mengisi formulir permohonan agenda.
3. Sistem menyimpan permohonan dengan status menunggu verifikasi staf.
4. Staf pimpinan memeriksa permohonan.
5. Staf memeriksa kemungkinan benturan jadwal.
6. Jika ditolak, staf memberikan alasan penolakan.
7. Jika lolos verifikasi, staf meneruskan permohonan kepada pimpinan yang dituju.
8. Pimpinan memeriksa permohonan.
9. Pimpinan menyetujui atau menolak permohonan.
10. Jika disetujui, sistem membuat data agenda secara otomatis.
11. Agenda masuk ke daftar agenda pimpinan.
12. Pemohon dan pihak terkait menerima notifikasi.

### 3.2 Alur Keputusan

| Aktor | Tindakan | Hasil |
|---|---|---|
| Pemohon | Mengajukan agenda | Menunggu verifikasi staf |
| Staf | Menolak permohonan | Ditolak staf |
| Staf | Meneruskan permohonan | Menunggu persetujuan pimpinan |
| Pimpinan | Menolak permohonan | Ditolak pimpinan |
| Pimpinan | Menyetujui permohonan | Agenda dibuat |

### 3.3 Ketentuan Benturan Jadwal

Pemeriksaan benturan jadwal dilakukan berdasarkan pimpinan yang dituju, tanggal, waktu mulai dan selesai, serta lokasi agenda.

Benturan terjadi apabila pimpinan yang sama memiliki agenda pada waktu yang bertumpang tindih atau lokasi yang sama digunakan oleh agenda lain pada waktu yang bertumpang tindih.

Pemeriksaan dilakukan saat staf meneruskan permohonan dan diperiksa kembali saat pimpinan menyetujui permohonan.

Rumus pemeriksaan interval waktu:

```sql
existing_start < requested_end
AND existing_end > requested_start
```

---

## 4. Modul dan Fitur Sistem

### 4.1 Dashboard

Dashboard menampilkan informasi yang relevan berdasarkan role pengguna, antara lain:

- Ringkasan jumlah permohonan.
- Jumlah permohonan menunggu verifikasi.
- Jumlah permohonan menunggu persetujuan.
- Jumlah agenda disetujui.
- Jumlah agenda selesai.
- Jumlah agenda dibatalkan.
- Agenda terdekat.
- Notifikasi terbaru.

### 4.2 Manajemen Pengguna

**Hak akses:** Superadmin.

**Fitur:**

- Menampilkan daftar pengguna.
- Menambahkan pengguna.
- Mengubah data pengguna.
- Mengatur role pengguna.
- Mengaktifkan dan menonaktifkan akun.
- Menghapus akun sesuai ketentuan relasi data.

**Role yang tersedia:** Pemohon, Staff Pimpinan, Pimpinan, dan Superadmin.

**Ketentuan:**

- Pengguna yang mendaftar secara mandiri mendapatkan role Pemohon.
- Role ditentukan oleh sistem, bukan melalui input registrasi.
- Akun Pimpinan dibuat melalui Manajemen Pengguna terlebih dahulu.

### 4.3 Master Pimpinan

**Hak akses:** Staff Pimpinan dan Superadmin.

Master Pimpinan digunakan untuk mengelola daftar pimpinan yang dapat dipilih sebagai tujuan permohonan agenda.

**Fitur:**

- Melihat daftar pimpinan.
- Menambahkan data pimpinan.
- Mengubah data pimpinan.
- Menghapus data pimpinan sesuai ketentuan relasi.
- Mencari data pimpinan.
- Melihat jabatan dan status akun.

**Alur pengelolaan:**

1. Superadmin membuat akun pengguna melalui Manajemen Pengguna.
2. Akun tersebut diberikan role `pimpinan`.
3. Staff Pimpinan atau Superadmin membuka Master Pimpinan.
4. Sistem menampilkan akun aktif yang memiliki role Pimpinan dan belum terdaftar di Master Pimpinan.
5. Pengguna memilih akun yang akan didaftarkan.
6. Pengguna mengisi jabatan pimpinan.
7. Sistem menyimpan data ke tabel `pimpinans`.

Data akun dan data pimpinan dipisahkan. Akun berada di tabel `users`, sedangkan jabatan dan relasi pimpinan berada di tabel `pimpinans`.

### 4.4 Jenis Pertemuan

**Hak akses:** Staff Pimpinan dan Superadmin.

**Fitur:**

- Melihat jenis pertemuan.
- Menambahkan jenis pertemuan.
- Mengubah jenis pertemuan.
- Menghapus jenis pertemuan sesuai ketentuan relasi.
- Mengaktifkan atau menonaktifkan jenis pertemuan.

Jenis pertemuan digunakan sebagai pilihan dalam formulir pengajuan agenda.

### 4.5 Pengajuan Agenda

**Hak akses:** Pemohon.

Formulir pengajuan agenda mencakup:

| Field | Keterangan |
|---|---|
| Judul agenda | Nama atau topik agenda |
| Jenis pertemuan | Kategori pertemuan |
| Pimpinan tujuan | Pimpinan yang dituju |
| Deskripsi | Penjelasan kegiatan |
| Tujuan | Maksud pelaksanaan agenda |
| Lokasi | Tempat pelaksanaan |
| Tanggal | Tanggal pelaksanaan |
| Waktu mulai | Jam mulai |
| Waktu selesai | Jam selesai |

**Fitur:**

- Mengajukan agenda.
- Melihat daftar permohonan.
- Melihat detail permohonan.
- Mengubah permohonan.
- Menghapus permohonan.
- Melihat status dan alasan penolakan.

**Ketentuan:**

- Pengajuan hanya dapat dilakukan oleh Pemohon.
- Tanggal dan waktu wajib valid.
- Waktu selesai harus lebih besar dari waktu mulai.
- Pemohon hanya dapat mengubah atau menghapus permohonan yang belum diputuskan.
- Perubahan pada permohonan yang telah diteruskan kepada pimpinan akan mengembalikan statusnya ke tahap verifikasi staf apabila perubahan tersebut masih diperbolehkan.

### 4.6 Agenda Masuk

**Hak akses:** Staff Pimpinan dan Superadmin.

Modul ini digunakan untuk mengelola permohonan yang menunggu verifikasi staf.

**Fitur:**

- Melihat daftar permohonan masuk.
- Mencari permohonan.
- Melihat detail permohonan.
- Memeriksa benturan jadwal.
- Meneruskan permohonan.
- Menolak permohonan.
- Memberikan alasan penolakan.

**Ketentuan:**

- Hanya Staff Pimpinan yang dapat meneruskan atau menolak permohonan.
- Superadmin dapat melihat daftar dan detail, tetapi tidak mengambil keputusan verifikasi melalui modul ini.

### 4.7 Persetujuan Pimpinan

**Hak akses:** Pimpinan.

**Fitur:**

- Melihat permohonan yang telah diteruskan oleh staf.
- Melihat detail permohonan.
- Menyetujui permohonan.
- Menolak permohonan.
- Mengisi alasan penolakan.

**Ketentuan:**

- Pimpinan hanya melihat permohonan yang ditujukan kepadanya.
- Persetujuan harus memeriksa ulang benturan jadwal.
- Jika disetujui, sistem membuat agenda secara otomatis.
- Perubahan status dan pembuatan agenda dilakukan dalam satu transaksi database.
- Sistem mencegah pembuatan agenda ganda dari satu permohonan.

### 4.8 Agenda Pimpinan

**Hak akses:** Staff Pimpinan, Pimpinan, dan Superadmin.

Modul ini menampilkan agenda yang telah disetujui.

**Fitur:**

- Melihat daftar dan detail agenda.
- Mencari dan memfilter agenda.
- Mengubah data agenda oleh pihak yang berwenang.
- Membatalkan agenda.
- Menghapus agenda sesuai ketentuan.
- Menandai agenda sebagai selesai.

**Data yang ditampilkan:**

- Judul agenda.
- Pimpinan.
- Pemohon.
- Jenis pertemuan.
- Lokasi.
- Tanggal.
- Waktu mulai dan selesai.
- Status pelaksanaan.

**Ketentuan:**

- Pimpinan dapat melihat agenda miliknya.
- Staff Pimpinan dapat mengelola agenda sesuai kewenangannya.
- Superadmin memiliki akses pengelolaan keseluruhan.
- Agenda yang selesai tidak dapat kembali menjadi agenda terjadwal tanpa proses perubahan yang ditentukan sistem.

### 4.9 Riwayat Aktivitas dan Status

**Hak akses:** Superadmin.

Informasi yang disimpan:

- Pengguna yang melakukan tindakan.
- Aktivitas yang dilakukan.
- Data yang mengalami perubahan.
- Status sebelum perubahan.
- Status sesudah perubahan.
- Waktu aktivitas.

Riwayat status agenda juga menyimpan perubahan tahapan permohonan dan pelaksanaan agenda.

### 4.10 Notifikasi

Notifikasi ditampilkan di dalam aplikasi melalui navbar atau header.

**Fitur:**

- Menampilkan notifikasi terbaru.
- Menampilkan jumlah notifikasi belum dibaca.
- Menandai notifikasi sebagai sudah dibaca.
- Melihat seluruh notifikasi.

**Peristiwa yang menghasilkan notifikasi:**

- Permohonan agenda baru.
- Permohonan diteruskan oleh staf.
- Permohonan ditolak staf.
- Permohonan disetujui pimpinan.
- Permohonan ditolak pimpinan.
- Agenda dibatalkan.
- Agenda mengalami perubahan yang relevan.

Notifikasi hanya menggunakan mekanisme in-app, tanpa email, WhatsApp, atau SMS.

### 4.11 Laporan

**Hak akses:** Staff Pimpinan, Pimpinan, dan Superadmin.

**Fitur:**

- Melihat laporan agenda.
- Memfilter berdasarkan tanggal.
- Memfilter berdasarkan pimpinan.
- Memfilter berdasarkan status.
- Mencetak laporan.
- Mengekspor laporan ke Excel (`.xlsx`).

Laporan mencakup data agenda yang telah selesai, dengan informasi nomor, judul agenda, pimpinan, pemohon, jenis pertemuan, lokasi, tanggal, waktu, dan status pelaksanaan.

---

## 5. Status Permohonan dan Agenda

### 5.1 Status Permohonan

| Status | Keterangan |
|---|---|
| `menunggu_verifikasi_staff` | Menunggu pemeriksaan staf |
| `ditolak_staff` | Ditolak oleh staf |
| `menunggu_persetujuan_pimpinan` | Menunggu keputusan pimpinan |
| `ditolak_pimpinan` | Ditolak oleh pimpinan |
| `disetujui` | Telah disetujui pimpinan |

### 5.2 Status Pelaksanaan Agenda

| Status | Keterangan |
|---|---|
| `terjadwal` | Agenda sudah disetujui dan belum selesai |
| `selesai` | Agenda telah dilaksanakan |
| `dibatalkan` | Agenda dibatalkan |

Status permohonan dan status pelaksanaan agenda merupakan dua hal berbeda. Permohonan berakhir pada keputusan disetujui atau ditolak, sedangkan agenda memiliki status pelaksanaannya sendiri.

---

## 6. Rancangan Database

### 6.1 Daftar Tabel

| Tabel | Fungsi |
|---|---|
| `users` | Data akun pengguna |
| `pimpinans` | Data pimpinan dan jabatan |
| `meeting_types` | Data jenis pertemuan |
| `agenda_requests` | Data permohonan agenda |
| `agendas` | Data agenda yang telah disetujui |
| `agenda_status_histories` | Riwayat perubahan status |
| `notifications` | Notifikasi pengguna |
| `activity_logs` | Riwayat aktivitas pengguna |
| `roles` | Data role |
| `permissions` | Data permission |
| `model_has_roles` | Relasi pengguna dan role |
| `model_has_permissions` | Relasi pengguna dan permission |
| `role_has_permissions` | Relasi role dan permission |

Tabel Spatie lainnya mengikuti kebutuhan instalasi dan konfigurasi package.

### 6.2 Relasi Antar Tabel

```mermaid
erDiagram
    USERS ||--o| PIMPINANS : "memiliki"
    USERS ||--o{ AGENDA_REQUESTS : "mengajukan"
    USERS ||--o{ AGENDA_REQUESTS : "menolak"
    PIMPINANS ||--o{ AGENDA_REQUESTS : "dituju"
    MEETING_TYPES ||--o{ AGENDA_REQUESTS : "mengategorikan"
    AGENDA_REQUESTS ||--o| AGENDAS : "menghasilkan"
    PIMPINANS ||--o{ AGENDAS : "memiliki"
    USERS ||--o{ AGENDA_STATUS_HISTORIES : "melakukan"
    AGENDA_REQUESTS ||--o{ AGENDA_STATUS_HISTORIES : "memiliki"
    AGENDAS ||--o{ AGENDA_STATUS_HISTORIES : "memiliki"
    USERS ||--o{ NOTIFICATIONS : "menerima"
    USERS ||--o{ ACTIVITY_LOGS : "melakukan"

    USERS {
        bigint id PK
        string name
        string email
        string password
        boolean is_active
    }

    PIMPINANS {
        bigint id PK
        bigint user_id FK
        string position
    }

    MEETING_TYPES {
        bigint id PK
        string name
        boolean is_active
    }

    AGENDA_REQUESTS {
        bigint id PK
        bigint user_id FK
        bigint leader_id FK
        bigint meeting_type_id FK
        string title
        text description
        text purpose
        string location
        date agenda_date
        time start_time
        time end_time
        string status
        text rejection_reason
        bigint rejected_by FK
        timestamp staff_reviewed_at
        timestamp leader_decided_at
    }

    AGENDAS {
        bigint id PK
        bigint agenda_request_id FK
        bigint leader_id FK
        string title
        string location
        date agenda_date
        time start_time
        time end_time
        string execution_status
        timestamp completed_at
        bigint managed_by FK
    }

    AGENDA_STATUS_HISTORIES {
        bigint id PK
        bigint agenda_request_id FK
        bigint agenda_id FK
        bigint user_id FK
        string old_status
        string new_status
        text notes
    }
```

### 6.3 Ketentuan Database

- `pimpinans.user_id` memiliki unique constraint.
- `pimpinans.user_id` merupakan foreign key ke `users.id`.
- `agenda_requests.leader_id` mengacu ke `users.id` milik Pimpinan.
- `agenda_requests.user_id` mengacu ke `users.id` milik Pemohon.
- `agendas.agenda_request_id` memiliki unique constraint.
- Satu permohonan hanya menghasilkan satu agenda.
- Gunakan foreign key untuk menjaga integritas relasi.
- Gunakan soft delete pada tabel yang membutuhkan pengarsipan data, terutama agenda.
- Penghapusan akun harus mempertimbangkan relasi terhadap data historis.

---

## 7. Arsitektur dan Teknologi

### 7.1 Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 12 |
| Bahasa pemrograman | PHP |
| Frontend | Blade |
| CSS Framework | Tailwind CSS v4 |
| Database | MySQL |
| Build tool | Vite |
| Authentication | Laravel Session Authentication |
| Authorization | Spatie Laravel Permission |
| Export Excel | Laravel Excel / PhpSpreadsheet |
| Icon | Lucide atau icon library sejenis |

Autentikasi menggunakan Laravel Session secara manual tanpa Breeze.

### 7.2 Arsitektur Aplikasi

Aplikasi menggunakan pola **Service Repository Pattern** dengan alur satu arah:

```text
Controller
    |
    v
Service
    |
    v
Repository
    |
    v
Model
    |
    v
Database
```

**Controller**

- Menerima HTTP request.
- Melakukan validasi menggunakan `$request->validate()`.
- Memanggil Service.
- Mengembalikan view atau redirect.
- Tidak memanggil Repository secara langsung.
- Tidak menggunakan Form Request.

**Service**

- Menangani business logic.
- Menangani transaksi database.
- Menjalankan validasi aturan bisnis.
- Memanggil Repository.
- Mengatur proses antaroperasi database.

**Repository**

- Menangani query database.
- Mengambil, menyimpan, mengubah, dan menghapus data.
- Tidak memanggil Service.

**Model**

- Mengatur relasi antar tabel.
- Menentukan fillable dan casts.
- Menjadi representasi data database.

### 7.3 Struktur Folder

```text
app/
├── Http/
│   └── Controllers/
│       ├── Auth/
│       │   └── AuthController.php
│       ├── DashboardController.php
│       ├── UserController.php
│       ├── PimpinanController.php
│       ├── MeetingTypeController.php
│       ├── AgendaRequestController.php
│       ├── AgendaController.php
│       ├── ReportController.php
│       └── NotificationController.php
│
├── Models/
│   ├── User.php
│   ├── Pimpinan.php
│   ├── MeetingType.php
│   ├── AgendaRequest.php
│   ├── Agenda.php
│   └── AgendaStatusHistory.php
│
├── Services/
│   ├── UserService.php
│   ├── PimpinanService.php
│   ├── MeetingTypeService.php
│   ├── AgendaRequestService.php
│   ├── AgendaService.php
│   ├── ReportService.php
│   └── NotificationService.php
│
└── Repositories/
    ├── UserRepository.php
    ├── PimpinanRepository.php
    ├── MeetingTypeRepository.php
    ├── AgendaRequestRepository.php
    ├── AgendaRepository.php
    ├── ReportRepository.php
    └── NotificationRepository.php
```

Struktur view:

```text
resources/views/
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
├── layouts/
│   └── app.blade.php
├── superadmin/
│   └── user/
│       ├── index.blade.php
│       ├── create.blade.php
│       └── edit.blade.php
├── staff/
│   ├── pimpinan/
│   ├── meeting-type/
│   ├── agenda-request/
│   └── agenda/
├── pemohon/
│   └── agenda-request/
├── pimpinan/
│   ├── agenda-request/
│   └── agenda/
├── reports/
└── dashboard/
```

Struktur dapat disesuaikan dengan kebutuhan implementasi, tetapi pola pemisahan layer harus tetap konsisten.

---

## 8. Aturan Keamanan dan Validasi

1. Semua halaman dashboard harus memerlukan autentikasi.
2. Hak akses menggunakan middleware Spatie Permission.
3. Pengguna hanya dapat mengakses data sesuai role dan kepemilikannya.
4. Pemohon tidak dapat mengubah data permohonan milik pengguna lain.
5. Pimpinan hanya dapat mengambil keputusan terhadap permohonan yang ditujukan kepadanya.
6. Hanya Staff Pimpinan yang dapat melakukan verifikasi.
7. Hanya Superadmin yang dapat mengelola akun dan role pengguna.
8. Role registrasi ditentukan server-side.
9. Validasi input dilakukan pada Controller.
10. Aturan bisnis diperiksa kembali pada Service.
11. Proses persetujuan dan pembuatan agenda dilakukan dengan transaksi database.
12. Pemeriksaan benturan jadwal dilakukan di sisi server, bukan hanya frontend.
13. Gunakan CSRF protection pada form.
14. Gunakan password hashing Laravel.
15. Lindungi akun Superadmin terakhir agar tidak dapat dihapus atau diturunkan rolenya.
16. Pengguna tidak boleh menghapus akun miliknya sendiri melalui Manajemen Pengguna.

---

## 9. Kebutuhan Nonfungsional

| Aspek | Kebutuhan |
|---|---|
| Usability | Antarmuka mudah dipahami |
| Responsive | Dapat digunakan pada desktop, tablet, dan mobile |
| Security | Autentikasi, otorisasi, validasi, dan proteksi CSRF |
| Performance | Query efisien dan penggunaan pagination |
| Maintainability | Struktur Repository → Service → Controller |
| Reliability | Transaksi database untuk proses kritis |
| Data Integrity | Foreign key dan unique constraint |
| Compatibility | Browser modern |
| Reporting | Mendukung cetak dan ekspor `.xlsx` |

---

## 10. Acceptance Criteria

Sistem dianggap memenuhi kebutuhan apabila:

| No. | Kriteria penerimaan |
|---:|---|
| 1 | Pengguna dapat login dan logout |
| 2 | Pemohon dapat melakukan registrasi |
| 3 | Registrasi otomatis memberikan role Pemohon |
| 4 | Superadmin dapat mengelola pengguna dan role |
| 5 | Master Pimpinan dapat memilih akun yang sudah memiliki role Pimpinan |
| 6 | Pemohon dapat mengajukan agenda |
| 7 | Staf dapat melihat dan memverifikasi permohonan |
| 8 | Staf dapat menolak atau meneruskan permohonan |
| 9 | Pimpinan dapat menyetujui atau menolak permohonan |
| 10 | Sistem membuat agenda otomatis setelah persetujuan |
| 11 | Sistem mencegah benturan waktu, lokasi, dan pimpinan |
| 12 | Pemohon dapat melihat status permohonan |
| 13 | Staf dapat menandai agenda sebagai selesai |
| 14 | Pengguna dapat melihat notifikasi sesuai kewenangannya |
| 15 | Laporan dapat dicetak dan diekspor ke Excel |
| 16 | Sistem menyimpan riwayat perubahan status |
| 17 | Hak akses setiap role berjalan sesuai ketentuan |

---

## 11. Pengujian Sistem

Pengujian yang diperlukan:

- **Black Box Testing:** Memeriksa fungsi berdasarkan input dan output.
- **Role Authorization Testing:** Memastikan setiap role hanya dapat mengakses fitur yang diperbolehkan.
- **Validation Testing:** Memastikan input tidak valid ditolak.
- **Schedule Conflict Testing:** Menguji benturan jadwal berdasarkan pimpinan, waktu, dan lokasi.
- **Transaction Testing:** Memastikan persetujuan dan pembuatan agenda berjalan secara atomik.
- **CRUD Testing:** Menguji tambah, lihat, ubah, dan hapus data.
- **Export Testing:** Memastikan hasil ekspor Excel sesuai data yang dipilih.

---

## 12. Batasan Sistem

1. Sistem berbasis web.
2. Sistem tidak menyediakan notifikasi email, WhatsApp, maupun SMS.
3. Sistem tidak menyediakan integrasi kalender eksternal pada ruang lingkup awal.
4. Satu permohonan hanya ditujukan kepada satu pimpinan.
5. Sistem menggunakan persetujuan bertahap, yaitu verifikasi staf dan keputusan pimpinan.
6. Sistem menggunakan format ekspor Excel `.xlsx`.
7. Sistem tidak mengizinkan Pemohon mengambil keputusan atas permohonannya sendiri.

---

## 13. Keputusan Arsitektur yang Dikunci

| Komponen | Keputusan |
|---|---|
| Framework | Laravel 12 |
| Frontend | Blade + Tailwind CSS v4 |
| Database | MySQL |
| Authentication | Laravel Session manual |
| Authorization | Spatie Permission |
| Arsitektur | Repository → Service → Controller |
| Controller | Hanya memanggil Service |
| Service | Memanggil Repository |
| Repository | Berinteraksi dengan Model/Database |
| Validasi HTTP | `$request->validate()` di Controller |
| Form Request | Tidak digunakan |
| Repository Contracts | Tidak digunakan |
| Policies | Tidak digunakan |
| Transaksi | Diatur oleh Service |
| Registrasi | Role Pemohon secara otomatis |
| Master Pimpinan | Menggunakan akun existing dengan role Pimpinan |
| Notifikasi | In-app |
| Laporan | Print dan Excel `.xlsx` |

**Catatan:** Detail seperti pengelolaan kalender visual, lampiran dokumen, pengingat otomatis, dan integrasi kalender eksternal belum dimasukkan sebagai fitur wajib karena belum menjadi keputusan ruang lingkup.
