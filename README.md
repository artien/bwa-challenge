# Teduh Properti Rental Report

Aplikasi web untuk mencatat dan memantau laporan sewa bulanan Griya Bintaro, Kos Margonda, dan Apartemen BSD. Dibuat dengan Laravel 13 untuk Teduh Properti Challenge dari BuildWithAngga. Klien dan semua datanya fiktif.

**Aplikasi:** https://teduh-properti.vercel.app

![Dashboard ringkasan Desember 2026](docs/dashboard.png)

## Akun demo

Password semua akun: `teduh-demo`

| Email | Peran | Yang bisa dilakukan |
| --- | --- | --- |
| `admin@teduh.test` | Admin properti | Melihat, menambah, mengubah, dan menghapus laporan |
| `manajer@teduh.test` | Manajer operasional | Melihat semua laporan dan dashboard, mengunduh PDF |
| `pemilik@teduh.test` | Pemilik Griya Bintaro | Melihat laporan final Griya Bintaro saja |

## Fitur

- Login wajib untuk semua halaman, dengan batas 5 percobaan gagal per menit
- Dashboard per bulan: sewa diterima, tunggakan, tingkat hunian, jumlah draft, dan ringkasan per properti
- Tambah, lihat, ubah, dan hapus laporan, dengan konfirmasi sebelum menghapus
- Filter menurut properti, bulan, dan status
- Unduh laporan bulanan sebagai PDF
- Hak akses per peran yang diperiksa di backend

Aturan bisnis dan asumsinya ada di [PRD](docs/prd-teduh-properti.pdf). Versi ringkas bergambar: [PRD visual](docs/prd-visual.pdf). Struktur tabel: [ERD](docs/erd.png).

## Install di komputer sendiri

Butuh PHP 8.3 atau lebih baru (dengan ekstensi `pdo_sqlite`), Composer, dan Node.js 22.

```bash
git clone https://github.com/artien/bwa-challenge.git
cd bwa-challenge
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Buka <http://localhost:8000>, lalu masuk dengan akun demo. Database lokal memakai SQLite. Kalau `migrate` bertanya apakah file database mau dibuat, jawab `yes`.

Untuk mengulang data dari awal: `php artisan migrate:fresh --seed`.

## Tes

```bash
php artisan test
```

Nama tes diberi komentar kode acceptance criteria dari PRD, misalnya `AC-02.3`.

## Struktur kode

| Lokasi | Isi |
| --- | --- |
| `routes/web.php` | Semua URL. Selain login, semuanya memakai middleware `auth` |
| `app/Http/Requests/RentReportRequest.php` | Validasi laporan, dipakai saat menambah dan mengubah |
| `app/Policies/RentReportPolicy.php` | Siapa boleh melihat dan mengubah laporan |
| `app/Models/RentReport.php` | Laporan. `visibleTo()` membatasi data untuk akun pemilik |
| `app/Http/Controllers/DashboardController.php` | Perhitungan ringkasan |
| `database/seeders/DatabaseSeeder.php` | Akun demo, 3 properti, dan contoh laporan |

## Deploy ke Vercel

Vercel membangun aplikasi dari `Dockerfile.vercel`. Database memakai PostgreSQL dari Neon.

1. Di Vercel, pilih **Add New > Project**, lalu import repository ini.
2. Tambahkan environment variable berikut, lalu deploy.

   | Nama | Nilai |
   | --- | --- |
   | `APP_KEY` | Hasil perintah `php artisan key:generate --show` |
   | `APP_URL` | Alamat aplikasi, misalnya `https://nama-projek.vercel.app` |
   | `DB_CONNECTION` | `pgsql` |
   | `AUTO_MIGRATE` | `true` |

3. Buka tab **Storage** di projek, buat database **Neon** di region Singapore, lalu hubungkan ke projek. Alamat database terisi otomatis sebagai `DATABASE_URL_UNPOOLED`.
4. Lakukan **Redeploy**. Saat pertama menyala, aplikasi membuat tabel dan mengisi data demo sendiri.

`AUTO_MIGRATE` menjalankan migration setiap container menyala. Data demo hanya diisi saat database masih kosong.
