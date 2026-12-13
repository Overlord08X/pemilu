# E-Voting Kantor

Aplikasi pemilihan daring (e-voting) kantor untuk 200–400 pemilih bersamaan. Laravel 12, MySQL 8.0, Tailwind CSS 3, Docker.

Prinsip utama: **kerahasiaan suara**. Tabel `votes` hanya menyimpan `candidate_id`; identitas pemilih (`users.has_voted`) tersimpan terpisah dan tidak pernah ditautkan ke pilihan.

## Stack

| Komponen | Versi |
|---|---|
| PHP | 8.3 FPM (`pdo_mysql`, `mbstring`, `gd`, `zip`, `bcmath`, `opcache`, `redis`) |
| Laravel | 12 |
| Database | MySQL 8.0 |
| Cache & Session | Redis 7 |
| CSS/JS | Tailwind CSS 3 + Vite 5 |
| Web server | Nginx 1.27 |

## Menjalankan

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app php artisan migrate --seed
```

Entrypoint otomatis menjalankan `composer install`, `key:generate`, `storage:link`, `npm install && npm run build`, dan `migrate`. Build pertama memerlukan beberapa menit.

Bila ingin menjalankannya manual setelah container hidup:

```bash
docker compose exec app php artisan key:generate   # otomatis oleh entrypoint
docker compose exec app php artisan storage:link   # otomatis oleh entrypoint
docker compose exec app php artisan migrate --seed
```

Alternatif: seed saat start.

```bash
docker compose exec app php artisan db:seed
```

Jika UID/GID pengguna host bukan `1000`, build dengan nilai yang sesuai agar izin tulis bind mount benar:

```bash
UID=$(id -u) GID=$(id -g) docker compose up -d --build
```

### URL

| Layanan | URL |
|---|---|
| Halaman pemilih (input token) | http://localhost:8000 |
| Layar hasil publik (tanpa login) | http://localhost:8000/dashboard |
| Login admin/superadmin | http://localhost:8000/admin/login |
| phpMyAdmin | http://localhost:8080 |

Kredensial phpMyAdmin: server `db`, user `evoting`, password `secret` (root: `root`).

### Akun contoh

| Peran | Email | Kata sandi |
|---|---|---|
| Superadmin | `superadmin@pemilu.tech` | `password` |
| Admin | `admin@pemilu.tech` | `password` |

10 token pemilih contoh (`KRY001`–`KRY010`) dicetak oleh seeder:

```bash
docker compose exec app php artisan db:seed
```

Pemilih cukup membuka halaman utama dan memasukkan token 8 karakter dari seeder. Identifier tidak diminta saat login.

## Perintah harian

```bash
docker compose exec app php artisan migrate:fresh --seed   # reset total + data contoh
docker compose exec app php artisan db:seed                # seed ulang (idempoten)
docker compose exec app php artisan tinker
docker compose exec app npm run build                      # build ulang aset setelah ubah view/CSS
docker compose exec app php artisan optimize:clear
docker compose logs -f app nginx
docker compose down                                        # hentikan (data DB tetap)
docker compose down -v                                     # hapus juga volume DB
```

## Struktur fitur

- **Superadmin** (`/superadmin`): CRUD admin & reset kata sandi admin ke `123456`, konfigurasi pemilihan + tombol darurat aktif/nonaktif, publikasi hasil, audit log, laporan cetak/CSV, reset data (verifikasi kata sandi).
- **Admin** (`/admin`): CRUD kandidat + upload foto, CRUD/import/export pemilih, reset status pemilih, dashboard monitoring live (polling 10 detik), serta halaman **Profil Saya** (`/admin/profil`) untuk ubah nama, email, dan kata sandi (berlaku untuk Admin & Superadmin).
- **Multi-pemilihan**: setiap pemilihan (mis. Ketua, lalu Sekretaris) punya kandidat, suara, dan status partisipasi sendiri. Hanya satu yang aktif pada satu waktu; pemilihan lama tetap tersimpan sebagai arsip dan bisa dilihat di laporan (`?election_id=`). Halaman Kandidat menerima `?election_id=` sehingga kandidat bisa disiapkan sebelum pemilihan diaktifkan.
- **Pemilih** (`/` lalu `/vote`): login token 8 karakter (`throttle:voter-login`), bilik suara mobile-first, konfirmasi modal, bukti memilih, hasil sementara.
- **Publik** (`/dashboard`): layar hasil real-time tanpa login — suara masuk, persentase per kandidat, dan partisipasi; polling 10 detik dan mengikuti tombol publikasi hasil dari superadmin.
- **Tema**: tombol terang/gelap di header staf, halaman pemilih, dan halaman login. Pilihan disimpan di `localStorage`; tanpa pilihan, tema mengikuti `prefers-color-scheme`. Layar hasil publik selalu gelap agar cocok untuk proyektor.

## Format CSV

Impor pemilih — header wajib `name,email` (kolom `identifier` lama tetap didukung):

```csv
name,email
Annisa Luthfi Aulia,aluthfiaulia14@gmail.com
Adrian Al Zahran Siregar,adrianalzahran@gmail.com
```

Ekspor pemilih berisi `name,email,token,status`. Token memakai alfabet `ABCDEFGHJKLMNPQRSTUVWXYZ23456789` (tanpa `0`, `O`, `1`, `I`) dan dicek unik saat dibuat.

## Alur keamanan

- Login token: rate limit 5 percobaan/menit per IP, pesan error generik.
- Vote submission: `DB::transaction` + `lockForUpdate()` pada baris pemilih, cek ulang keikutsertaan (`election_user`) di dalam transaksi, baru insert ballot. Kunci unik `(election_id, user_id)` mencegah suara ganda.
- `election_user` hanya mencatat "sudah memilih" per pemilihan; tabel `votes` tetap tanpa `user_id`/token sehingga pilihan tidak dapat dilacak ke orangnya.
- Semua form memakai CSRF; role dijaga `RoleMiddleware` (`role:admin,superadmin`, `role:superadmin`, `role:user`).
- Audit log mencatat aksi administratif, bukan pilihan suara.
- Password di-hash dengan cast `hashed` (bcrypt).

## Catatan produksi

1. Ganti semua kata sandi contoh dan `MYSQL_ROOT_PASSWORD`/`DB_PASSWORD`.
2. Jalankan stack produksi dengan override `docker-compose.prod.yml` (`APP_ENV=production`, `APP_DEBUG=false`, Redis session/cache, OPcache tanpa timestamp check, Caddy HTTPS otomatis untuk `APP_DOMAIN`, MySQL tuned, phpMyAdmin dinonaktifkan):
   ```bash
   docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d --build
   ```
3. Set `APP_URL=https://domain-anda`, `APP_DOMAIN=domain-anda`, `ACME_EMAIL=email-anda`, dan `SESSION_SECURE_COOKIE=true` di `.env` — Caddy otomatis menerbitkan dan memperbarui sertifikat SSL Let's Encrypt serta mengaktifkan HTTP/2 & HTTP/3.
4. Backup volume `db_data` sebelum dan sesudah hari pemungutan.
5. Kapasitas: pool PHP-FPM 64 worker (`docker/php/www.conf`) + Redis session/cache + cache kandidat & hasil dirancang untuk 300–400+ pemilih bersamaan.
6. `throttle:voter-login` membatasi per kombinasi `IP + token` (10/menit) dengan batas tinggi per IP (1000/menit), sehingga 300–400 pemilih di balik satu NAT (WiFi kantor) tetap dapat login bersamaan tanpa terkena 429.
