# PRD — E-Voting Kantor

> **Versi:** 1.1  
> **Tanggal:** 12 Desember 2026  
> **Status:** Siap Produksi  
> **Stack:** Laravel 12 · PHP 8.3 · MySQL 8.0 · Redis 7 · Tailwind CSS · Vite · Docker

---

## 1. Latar Belakang

Organisasi/perusahaan membutuhkan sistem pemungutan suara internal yang:
- **Aman** — satu orang satu suara, tidak bisa memilih dua kali.
- **Rahasia** — pilihan pemilih tidak boleh diketahui siapapun, termasuk administrator.
- **Transparan** — proses dan hasil bisa dipantau secara real-time.
- **Mudah** — pemilih cukup memasukkan token 8 karakter tanpa registrasi.
- **Dapat diaudit** — semua tindakan administratif tercatat.

E-Voting Kantor dibangun sebagai aplikasi web server-rendered berbasis Laravel yang di-deploy via Docker Compose, cocok untuk jaringan internal (intranet) maupun publik via tunneling (ngrok).

---

## 2. Tujuan Produk

| # | Tujuan | Metrik Keberhasilan |
|---|---|---|
| 1 | Menyelenggarakan pemilihan daring dari mana saja | Pemilih dapat memilih dari browser HP/laptop tanpa instal apapun |
| 2 | Menjamin kerahasiaan suara | Tabel `votes` tidak menyimpan `user_id`; audit log tidak mencatat pilihan |
| 3 | Mencegah kecurangan double-vote | DB transaction + `lockForUpdate` + unique constraint `(election_id, user_id)` |
| 4 | Mendukung banyak pemilihan berurutan | Arsitektur multi-election dengan aktivasi satu per satu |
| 5 | Menyediakan monitoring real-time | Dasbor admin dan layar publik auto-refresh setiap 10 detik |

---

## 3. Pengguna & Peran

### 3.1 Superadmin
- Login via email + password di `/admin/login`
- Mengelola akun admin (CRUD)
- Membuat, mengaktifkan, dan menghapus pemilihan
- Mengatur judul, jadwal, dan opsi (aktif, tampilkan hasil live)
- Melihat audit log seluruh tindakan administratif
- Mencetak laporan hasil (PDF via browser print / CSV)
- Mereset data pemilihan (menghapus seluruh suara + status partisipasi)

### 3.2 Admin
- Login via email + password di `/admin/login`
- Mengelola kandidat (CRUD) beserta foto, visi, dan misi
- Mengelola pemilih (tambah manual, impor CSV, ekspor CSV)
- Memantau perolehan suara real-time di dasbor monitoring
- Mereset status pemilih individu (untuk kasus darurat)

### 3.3 Pemilih (Voter)
- Login via token 8 karakter di halaman utama `/`
- Melihat daftar kandidat beserta visi & misi
- Memilih satu pasangan calon (dengan dialog konfirmasi)
- Melihat bukti telah memilih (timestamp)
- Melihat hasil sementara (jika diaktifkan superadmin)

### 3.4 Publik (Tanpa Login)
- Melihat layar hasil publik di `/dashboard` (jika hasil dipublikasikan)
- Auto-refresh setiap 10 detik
- Cocok ditampilkan di layar proyektor/TV

---

## 4. Arsitektur Sistem

### 4.1 Komponen Deployment

| Service | Image | Port | Fungsi |
|---|---|---|---|
| `app` | PHP 8.3-FPM + `phpredis` | 9000 (internal) | Aplikasi Laravel |
| `caddy` | caddy:2-alpine | 80, 443 (prod) | Terminasi TLS / HTTPS otomatis (Let's Encrypt) & HTTP/3 |
| `nginx` | nginx:1.27-alpine | internal (prod) / 8000 (dev) | Web server FastCGI & static cache |
| `db` | mysql:8.0 | 3306 (internal) | Database transaksi & data utama |
| `redis` | redis:7-alpine | 6379 (internal) | Session, cache, dan rate limiter |
| `phpmyadmin` | phpmyadmin:5 | 127.0.0.1:8080 (dev) | DB management (nonaktif di prod) |

### 4.2 Struktur Aplikasi

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   ├── VoterLoginController     # Login pemilih via token
│   │   │   └── StaffLoginController      # Login admin/superadmin via email+password
│   │   ├── Admin/
│   │   │   ├── DashboardController       # Dasbor monitoring real-time
│   │   │   ├── CandidateController       # CRUD kandidat
│   │   │   └── VoterController           # CRUD pemilih + impor/ekspor CSV
│   │   ├── Superadmin/
│   │   │   ├── AdminController           # CRUD akun admin
│   │   │   ├── ElectionSettingController # Pengaturan & manajemen pemilihan
│   │   │   ├── AuditLogController        # Riwayat audit
│   │   │   └── ReportController          # Laporan & ekspor CSV
│   │   ├── VoteController                # Proses voting (bilik suara)
│   │   ├── ResultsController             # Hasil untuk pemilih login
│   │   └── PublicResultsController       # Hasil untuk layar publik
│   └── Middleware/
│       └── RoleMiddleware                # Otorisasi berdasarkan peran
├── Models/
│   ├── User                              # Superadmin, Admin, dan Voter
│   ├── ElectionSetting                   # Konfigurasi pemilihan
│   ├── Candidate                         # Pasangan calon
│   ├── Vote                              # Suara anonim
│   └── AuditLog                          # Jejak audit
└── Support/
    └── ElectionResult                    # Kalkulasi agregat hasil
```

---

## 5. Model Data

### 5.1 Tabel `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint PK | Auto-increment |
| `name` | string | Nama lengkap |
| `identifier` | string, nullable, unique | NIP/ID Karyawan (voter) |
| `email` | string, nullable, unique | Email (admin/superadmin) |
| `password` | string, nullable | Hash password (admin/superadmin) |
| `token` | char(8), nullable, unique | Token login (voter) |
| `role` | enum | `superadmin` / `admin` / `user` |

### 5.2 Tabel `election_settings`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint PK | Auto-increment |
| `election_title` | string | Judul pemilihan |
| `description` | text, nullable | Deskripsi pemilihan |
| `start_time` | datetime | Waktu mulai |
| `end_time` | datetime | Waktu selesai |
| `is_active` | boolean | Hanya satu yang aktif |
| `show_live_results` | boolean | Tampilkan hasil ke publik |

### 5.3 Tabel `candidates`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint PK | Auto-increment |
| `election_id` | FK → election_settings | Pemilihan terkait |
| `candidate_number` | uint | Nomor urut (unique per election) |
| `name` | string | Nama ketua |
| `vice_name` | string, nullable | Nama wakil |
| `photo` | string, nullable | Path foto (storage/public) |
| `vision` | text | Visi |
| `mission` | text | Misi |

### 5.4 Tabel `votes`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint PK | Auto-increment |
| `election_id` | FK → election_settings | Pemilihan terkait |
| `candidate_id` | FK → candidates | Kandidat yang dipilih |
| `created_at` | timestamp | Waktu suara masuk |

> ⚠️ **BALLOT SECRECY:** Tabel ini sengaja **tidak** menyimpan `user_id`. Hubungan antara pemilih dan kandidat yang dipilih tidak pernah ada di database.

### 5.5 Tabel `election_user` (Pivot)

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint PK | Auto-increment |
| `election_id` | FK → election_settings | Pemilihan |
| `user_id` | FK → users | Pemilih |
| `voted_at` | datetime | Waktu memilih |

> Constraint: `UNIQUE(election_id, user_id)` — mencegah double-vote di level database.

### 5.6 Tabel `audit_logs`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint PK | Auto-increment |
| `actor_id` | FK → users, nullable | Siapa yang melakukan |
| `action` | string | Kode aksi (mis. `voter.create`) |
| `description` | text | Deskripsi tindakan |
| `ip_address` | string(45), nullable | IP address aktor |

---

## 6. Fitur Utama

### 6.1 Autentikasi

| Fitur | Detail |
|---|---|
| Login Pemilih | Token 8 karakter (alfanumerik, tanpa karakter ambigu 0/O/1/I) |
| Login Admin/Superadmin | Email + password |
| Rate Limiting | Login pemilih: 10 percobaan/menit per kombinasi IP+token (batas 1000/menit per IP agar NAT kantor aman); login admin: 5/menit per IP |
| Session | Redis-backed (`SESSION_DRIVER=redis`), lifetime 120 menit |
| Logout | Invalidasi session + regenerasi CSRF token |

### 6.2 Manajemen Pemilihan (Superadmin)

| Fitur | Detail |
|---|---|
| Buat Pemilihan | Judul, deskripsi, waktu mulai & selesai |
| Aktifkan/Nonaktifkan | Hanya satu pemilihan aktif pada satu waktu |
| Hapus Pemilihan | Hanya jika belum ada suara dan tidak aktif |
| Tampilkan Hasil Live | Toggle untuk menampilkan hasil ke pemilih dan publik |
| Reset Data | Menghapus semua suara + status partisipasi (memerlukan password) |

### 6.3 Manajemen Kandidat (Admin)

| Fitur | Detail |
|---|---|
| Tambah/Ubah/Hapus | Nomor urut, nama ketua, nama wakil, foto, visi, misi |
| Validasi Foto | JPG, PNG, WEBP; maks 2 MB |
| Nomor Urut Unik | Per pemilihan, bukan global |
| Proteksi Hapus | Kandidat yang sudah punya suara tidak bisa dihapus |

### 6.4 Manajemen Pemilih (Admin)

| Fitur | Detail |
|---|---|
| Tambah Manual | Nama + identifier (NIP/ID); token dibuat otomatis |
| Impor CSV | Header `name,identifier`; duplikat otomatis dilewati |
| Ekspor CSV | Seluruh pemilih + token + status voting |
| Reset Status | Reset partisipasi individu (darurat); suara anonim tetap tersimpan |

### 6.5 Proses Voting

**Alur teknis:**

1. Pemilih GET `/vote` → sistem cek `hasVotedIn(election)`
2. Jika sudah memilih → redirect ke `/vote/selesai`
3. Jika belum → cek `state()` election
4. Jika tidak terbuka → tampilkan halaman status
5. Jika terbuka → tampilkan daftar kandidat
6. Pemilih klik "Pilih Kandidat" → dialog konfirmasi native `<dialog>`
7. Pemilih konfirmasi → POST `/vote` dengan `candidate_id`
8. Server: BEGIN TRANSACTION
9. Server: `SELECT ... FOR UPDATE` pada user row
10. Server: Cek ulang `hasVotedIn` + `isOpen`
11. Server: `INSERT INTO votes` (anonim, tanpa `user_id`)
12. Server: `INSERT INTO election_user` (mencatat partisipasi)
13. Server: COMMIT → redirect ke halaman bukti

**Proteksi Double-Vote:** `lockForUpdate()` + unique constraint `(election_id, user_id)`. Request bersamaan tetap hanya menghasilkan satu suara.

### 6.6 Monitoring Real-Time

| Komponen | Detail |
|---|---|
| Dasbor Admin (`/admin`) | Total pemilih, suara masuk, persentase partisipasi, bar chart per kandidat |
| Layar Publik (`/dashboard`) | Tanpa login; mode gelap permanen; cocok untuk proyektor |
| Auto-Refresh | Polling JSON endpoint setiap 10 detik; skip jika tab tersembunyi (`document.hidden`) |
| Leading Indicator | Kandidat dengan suara tertinggi di-highlight hijau otomatis |

### 6.7 Laporan & Audit

| Fitur | Detail |
|---|---|
| Laporan Cetak | Print-friendly layout dengan kolom tanda tangan panitia |
| Ekspor CSV Hasil | Nomor urut, nama, suara, persentase |
| Audit Log | Riwayat semua tindakan admin; bisa dicari; tersimpan permanen |
| Pemilihan Arsip | Laporan bisa dilihat per pemilihan (dropdown selector) |

---

## 7. Antarmuka Pengguna

### 7.1 Layout

| Layout | Dipakai Oleh | Karakteristik |
|---|---|---|
| `guest` | Login voter, login admin, error 403/429 | Centered card, background blur decorative |
| `voter` | Bilik suara, bukti voting, hasil, status | Header indigo gradient, max-width 3xl |
| `app` | Semua halaman admin/superadmin | Sidebar + header, responsive collapse |
| Standalone | Layar publik `/dashboard` | Dark theme permanen, full-width |

### 7.2 Design System

| Komponen | Kelas CSS | Spesifikasi |
|---|---|---|
| Tombol Utama | `.btn-primary` | Indigo-600, min-height 44px (accessible tap target) |
| Tombol Sekunder | `.btn-secondary` | Bordered white, hover state |
| Tombol Bahaya | `.btn-danger` | Rose-600 |
| Input | `.input` | Min-height 48px, font-size ≥ 16px (mencegah zoom iOS) |
| Card | `.card` | Rounded-2xl, border, shadow-sm |
| Badge | `.badge` | Pill rounded-full |
| Bar Progress | `.bar` + `.bar-fill` | Transisi width 700ms ease-out |
| Tabel | `.table-th` + `.table-td` | Padding konsisten, uppercase header |
| Navigation | `.nav-link` + `.nav-link-active` | Indigo highlight, rounded-xl |

### 7.3 Fitur UI

- ✅ **Dark mode** — toggle + localStorage + `prefers-color-scheme` fallback; script dijalankan sebelum paint (tanpa flash)
- ✅ **Responsif** — mobile-first, sidebar collapse di bawah `lg:`
- ✅ **Flash message** — auto-hide 7 detik dengan fade-out
- ✅ **Dialog konfirmasi** — `<dialog>` native untuk voting, `window.confirm` untuk hapus
- ✅ **Anti double-submit** — tombol disabled + teks berubah setelah klik
- ✅ **Focus visible** — outline indigo 2px untuk navigasi keyboard
- ✅ **Reduced motion** — animasi dimatikan untuk `prefers-reduced-motion`
- ✅ **Aksesibilitas** — ARIA labels, `aria-current`, `sr-only`, `role=status`, `aria-live="polite"`

---

## 8. Keamanan

### 8.1 Proteksi Aplikasi

| Ancaman | Mitigasi |
|---|---|
| Double-vote | DB transaction `lockForUpdate` + unique constraint |
| Brute-force token | Rate limit 5/menit + token space ~1 triliun (32⁸) |
| CSRF | Token CSRF Laravel pada semua form POST |
| XSS | Blade auto-escaping + header `X-Content-Type-Options: nosniff` |
| Clickjacking | Header `X-Frame-Options: SAMEORIGIN` |
| Information Leak | `expose_php = Off` + `fastcgi_hide_header X-Powered-By` |
| Session Hijack | Session regenerasi saat login/logout |
| SQL Injection | Eloquent ORM (parameterized queries) |
| Unauthorized Access | Role middleware + `abort_unless()` |

### 8.2 Kerahasiaan Suara

| Komponen | Apa yang Dicatat | Apa yang TIDAK Dicatat |
|---|---|---|
| `election_user` | User ID + Election ID + Waktu memilih | Kandidat yang dipilih |
| `votes` | Election ID + Candidate ID + Waktu | User ID / identitas pemilih |
| `audit_logs` | Tindakan admin + deskripsi + IP | Pilihan suara pemilih |

Prinsip: **Tidak ada relasi langsung antara `user_id` dan `candidate_id` di manapun di database.**

---

## 9. Alur Pengguna

### 9.1 Alur Pemilih

```
Buka halaman utama (/)
  → Masukkan token 8 karakter
    → Token tidak valid? → Error, coba lagi
    → Token valid?
      → Sudah memilih? → Halaman bukti voting
      → Belum memilih?
        → Pemilihan tidak terbuka? → Halaman status (belum mulai / selesai / ditutup)
        → Pemilihan terbuka?
          → Lihat daftar kandidat + visi misi
          → Klik "Pilih Kandidat"
          → Dialog konfirmasi
            → Batal → Kembali ke daftar
            → Ya, Kirim Suara → Suara tercatat ✓
          → Halaman bukti voting
            → Lihat hasil sementara (jika diizinkan)
            → Keluar
```

### 9.2 Alur Admin — Persiapan Pemilihan

```
Login admin (/admin/login)
  → Buat pemilihan baru (judul, jadwal)
  → Tambah kandidat (nama, wakil, visi, misi, foto)
  → Tambah pemilih (manual atau impor CSV)
  → Distribusikan token (ekspor CSV → cetak/kirim)
  → Aktifkan pemilihan
  → Pantau di dasbor (auto-refresh 10 detik)
  → Selesai → cetak laporan / unduh CSV
```

---

## 10. Halaman & Route

### 10.1 Publik (Tanpa Login)

| Route | Method | Deskripsi |
|---|---|---|
| `/` | GET | Halaman login pemilih (input token) |
| `/login` | POST | Proses login voter (throttle 5/menit) |
| `/admin/login` | GET/POST | Halaman & proses login admin (throttle 5/menit) |
| `/dashboard` | GET | Layar publik hasil real-time (tanpa login) |
| `/dashboard/statistik` | GET | JSON API polling layar publik |

### 10.2 Pemilih (role: user)

| Route | Method | Deskripsi |
|---|---|---|
| `/vote` | GET | Bilik suara — daftar kandidat + tombol pilih |
| `/vote` | POST | Submit suara (atomic transaction) |
| `/vote/selesai` | GET | Bukti telah memilih + timestamp |
| `/hasil` | GET | Hasil perolehan suara (jika diizinkan) |

### 10.3 Admin (role: admin, superadmin)

| Route | Method | Deskripsi |
|---|---|---|
| `/admin` | GET | Dasbor monitoring real-time |
| `/admin/statistik` | GET | JSON API polling dasbor |
| `/admin/profil` | GET/PUT | Profil akun staf & ubah kata sandi |
| `/admin/profil/kata-sandi` | PUT | Perbarui kata sandi staf (admin & superadmin) |
| `/admin/candidates` | CRUD | Manajemen pasangan calon |
| `/admin/voters` | GET | Daftar pemilih + filter + search |
| `/admin/voters/create` | GET/POST | Tambah pemilih manual |
| `/admin/voters/import` | GET/POST | Impor pemilih dari CSV |
| `/admin/voters/export` | GET | Ekspor CSV daftar pemilih + token |
| `/admin/voters/{voter}/reset` | PATCH | Reset status partisipasi individu |

### 10.4 Superadmin (role: superadmin)

| Route | Method | Deskripsi |
|---|---|---|
| `/superadmin/admins` | CRUD | Manajemen akun admin |
| `/superadmin/admins/{id}/reset-password` | PATCH | Reset kata sandi admin menjadi `123456` |
| `/superadmin/pengaturan` | GET/PUT | Konfigurasi pemilihan aktif |
| `/superadmin/pemilihan` | POST | Buat pemilihan baru |
| `/superadmin/pemilihan/{id}/aktifkan` | PATCH | Aktifkan satu pemilihan |
| `/superadmin/pemilihan/{id}` | DELETE | Hapus pemilihan kosong |
| `/superadmin/reset-data` | POST | Hapus semua suara (perlu password) |
| `/superadmin/audit` | GET | Riwayat audit log |
| `/superadmin/laporan` | GET | Laporan hasil (print-ready) |
| `/superadmin/laporan/csv` | GET | Unduh CSV hasil |

---

## 11. Batasan & Trade-off

| # | Batasan | Alasan | Dampak |
|---|---|---|---|
| 1 | Reset status pemilih individu **tidak menghapus** suara sebelumnya | Votes anonim (tanpa `user_id`), tidak bisa diidentifikasi milik siapa | Jumlah suara bisa > jumlah partisipan jika fitur ini digunakan |
| 2 | Polling setiap 10 detik, bukan WebSocket | Kesederhanaan; tidak butuh infra tambahan | Hasil tertunda maks 10 detik |
| 3 | Token 8 karakter tanpa masa berlaku | Simpel untuk pemilih; satu kali pakai secara fungsional | Token tetap tersimpan di DB selamanya |
| 4 | Semua voter terdaftar di semua pemilihan (DPT tunggal) | Desain untuk organisasi kecil-menengah | Perlu fitur DPT per-pemilihan jika ada pemilihan tertutup |
| 5 | Single-server Docker Compose | Sederhana untuk deploy internal | Tidak cocok untuk >10.000 voter simultan tanpa horizontal scaling |

---

## 12. Infrastruktur & Deployment

### 12.1 Docker Compose

Aplikasi terdiri dari 4 container:

- **app** — PHP 8.3-FPM dengan ekstensi `pdo_mysql`, `gd`, `zip`, `bcmath`, `opcache` + Node.js 22 untuk build Vite
- **nginx** — Reverse proxy dengan security headers
- **db** — MySQL 8.0 dengan healthcheck
- **phpmyadmin** — Hanya untuk development

### 12.2 Entrypoint Automation

Script `docker/entrypoint.sh` otomatis:
1. Buat direktori storage
2. Copy `.env.example` → `.env` (jika belum ada)
3. `composer install` (jika vendor belum ada)
4. Generate `APP_KEY` (jika belum ada)
5. `php artisan storage:link`
6. `npm install` + `npm run build` (jika manifest belum ada)
7. `php artisan migrate --force` (dengan retry maks 10×)

### 12.3 Panduan Memulai

**Prasyarat:** Docker ≥ 20.10 + Docker Compose ≥ 2.0

```bash
# 1. Clone dan jalankan
git clone <repo-url> && cd Web_Voting
docker compose up -d

# 2. Seed data contoh (opsional)
docker compose exec app php artisan db:seed

# 3. Akses
#    Voting   → http://localhost:8000
#    Admin    → http://localhost:8000/admin/login
#    DB Admin → http://localhost:8080
```

**Akun default setelah seed:**

| Peran | Email | Password |
|---|---|---|
| Superadmin | `superadmin@pemilu.tech` | `password` |
| Admin | `admin@pemilu.tech` | `password` |

> ⚠️ **Ganti password default sebelum digunakan di lingkungan produksi.**

---

## 13. Roadmap (Saran Pengembangan)

| Prioritas | Fitur | Deskripsi |
|---|---|---|
| 🟢 Tinggi | HTTPS di production | Tambah Certbot/Let's Encrypt di nginx |
| 🟢 Tinggi | Password policy admin | Minimum complexity requirement |
| 🟡 Sedang | QR Code Token | Generate QR code per pemilih untuk scan via HP |
| 🟡 Sedang | Notifikasi email | Kirim token via email otomatis setelah impor |
| 🟡 Sedang | DPT per pemilihan | Izinkan subset pemilih per pemilihan |
| 🔵 Rendah | WebSocket real-time | Ganti polling 10 detik dengan push notification |
| 🔵 Rendah | Multi-bahasa | Tambah dukungan bahasa Inggris |
| 🔵 Rendah | 2FA untuk admin | TOTP/authenticator untuk akun admin |

---

## 14. Status Review Kode

### Perbaikan yang Diterapkan

| # | Masalah | File | Status |
|---|---|---|---|
| 1 | Double query `ElectionSetting::current()` | `DashboardController.php` | ✅ Diperbaiki |
| 2 | N+1 query pada impor CSV | `VoterController.php` | ✅ Diperbaiki |
| 3 | Tombol "Muat Ulang" mengarah ke halaman login | `vote/status.blade.php` | ✅ Diperbaiki |
| 4 | Dark mode tidak aktif di halaman publik | `public/dashboard.blade.php` | ✅ Diperbaiki |
| 5 | Error 403 crash (layout butuh variabel `$settings`) | `errors/403.blade.php` | ✅ Diperbaiki |
| 6 | File input style tidak konsisten | `admin/voters/import.blade.php` | ✅ Diperbaiki |
| 7 | Flash message hilang terlalu cepat (5s → 7s) | `app.js` | ✅ Diperbaiki |
| 8 | Warning reset voter kurang informatif | `admin/voters/index.blade.php` | ✅ Diperbaiki |

### Validasi Kebenaran

| Aspek | Status | Catatan |
|---|---|---|
| Routing & middleware | ✅ Benar | Semua route ter-protect sesuai peran |
| Model & relationship | ✅ Benar | Eloquent relations konsisten dengan migration |
| Voting flow | ✅ Benar | Transaction + lock + unique constraint |
| Anonimitas suara | ✅ Benar | Votes tanpa `user_id`; audit tanpa pilihan |
| Multi-election | ✅ Benar | Scope per `election_id`, aktivasi satu per satu |
| Migration flow | ✅ Benar | Migrasi bertahap dari single → multi election |
| Validation | ✅ Benar | Semua input ter-validasi dengan pesan Bahasa Indonesia |
| Docker setup | ✅ Benar | Healthcheck, entrypoint, auto-setup |
| Security headers | ✅ Benar | X-Frame-Options, X-Content-Type, Referrer-Policy |
| Accessibility | ✅ Baik | ARIA, focus-visible, reduced-motion, semantic HTML |
| Responsive design | ✅ Baik | Mobile-first, sidebar collapse, touch targets ≥ 44px |
| Dark mode | ✅ Baik | Full coverage setelah fix halaman publik |
| Print layout | ✅ Baik | Laporan print-ready dengan CSS `@media print` |
