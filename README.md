# SIMAS Sekolah — Sistem Informasi Manajemen Aset & Sarana Prasarana

Aplikasi manajemen aset, pemetaan kondisi ruangan, pemeliharaan, dan perencanaan anggaran sarana prasarana untuk **SMK Negeri 1 Purwokerto**, dibangun menggunakan **Laravel 13** dan **Tailwind CSS v4**.

---

## Tech Stack

- **Backend:** PHP `^8.3`, Laravel Framework `^13.17`
- **Frontend:** Blade Templates, Tailwind CSS `^4.0`, Vite `^8.0`
- **RBAC & Audit:** `spatie/laravel-permission` (`^8.5`), `spatie/laravel-activitylog` (`^4.12`)
- **QR Code & Media:** `simplesoftwareio/simple-qrcode` (`^4.2`), `html5-qrcode` (`^2.3.8`), `intervention/image-laravel` (`^4.1`)
- **Laporan PDF & Excel:** `barryvdh/laravel-dompdf` (`^3.1`), `maatwebsite/excel` (`^4.0`)

---

## Modul Utama

1. **Dashboard Sarpras (`/dashboard`):** Ringkasan total nilai aset, KPI kondisi (`Baik`, `Rusak Ringan`, `Rusak Berat`), grafik tren perbaikan bulanan, serapan anggaran, kartu QR prioritas, dan aktivitas tiket terbaru.
2. **Master Data Lokasi (`/lokasi` & `/denah`):** Manajemen gedung, lantai, ruangan, penanggung jawab, cetak QR ruangan, serta **Denah Ruang Interaktif** SMKN 1 Purwokerto.
3. **Inventarisasi Aset (`/aset`, `/aset/{asset}`, `/aset/cetak-qr`):** Pendataan aset per unit (kode inventaris, sumber dana, tahun, nilai perolehan, kondisi), mutasi antar ruangan, dan cetak stiker QR massal PDF.
4. **Monitoring Kondisi & Pemetaan Ruang (`/monitoring`):** Periode pemeriksaan berkala, checklist perubahan kondisi aset, dan skor kelayakan fisik ruangan.
5. **Laporan Kerusakan & Perbaikan (`/perbaikan`, `/perbaikan/buat`, `/pelaporan`):** Pengaduan kerusakan bertahap (*Ruangan -> Aset*), multi-foto bukti (maks. 3 foto), tingkat urgensi, penugasan teknisi/vendor, dan rincian biaya servis.
6. **Perencanaan Kebutuhan & Anggaran (`/anggaran`):** Pengajuan usulan pengadaan/rehabilitasi beserta persetujuan Kepala Sekolah / Waka Sarpras.
7. **Laporan & Analisis (`/laporan`):** Ekspor resmi **KIB** & **DIR** dalam format PDF dan Excel (`.xlsx`), serta analisis nilai aset per sumber dana.
8. **Pengaturan Sistem & Audit Log (`/pengaturan`, `/audit-log`, `/profil`):** Profil sekolah, manajemen pengguna & 5 role, serta jejak audit aktivitas sistem.
9. **Scan QR Kamera (`/scan`):** Pemindai QR Code via kamera browser untuk akses cepat detail aset, cek kondisi, atau lapor kerusakan.

---

## Role & Akun Seeder Default

Setelah menjalankan `php artisan db:seed`, akun berikut siap digunakan (kata sandi default semua akun: **`password`**):

| Role | Nama | Email | Portal Utama |
| :--- | :--- | :--- | :--- |
| `waka_sarpras` | Arfan Pratama | `waka.sarpras@smk.sch.id` | `/dashboard` |
| `operator_sarpras` | Rina Kusuma | `operator.tu@smk.sch.id` | `/dashboard` |
| `teknisi` | Hendra Teknisi | `teknisi@smk.sch.id` | `/teknisi/dashboard` |
| `kepala_sekolah` | Drs. Hanif Saeful | `kepsek@smk.sch.id` | `/pimpinan/dashboard` |
| `pelapor` | Budi Santoso, S.Kom | `budi.rpl@smk.sch.id` | `/pelaporan` |

---

## Persyaratan & Instalasi Lokal

### Prasyarat
- **PHP >= 8.3** (Laravel 13 tidak mendukung PHP 8.2 ke bawah)
- **Composer**
- **Node.js & NPM**
- **MySQL / MariaDB**

### Langkah Setup

```bash
# 1. Clone repository
git clone https://github.com/fanajalh/sarpras-smkn1puwokerto.git
cd sarpras-smkn1puwokerto

# 2. Install dependensi PHP & Frontend
composer install
npm install

# 3. Salin konfigurasi environment & buat App Key
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sarprassemcone
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `db_sarprassemcone` di MySQL, lalu jalankan migrasi, seeder, dan build asset:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
```

### Menjalankan Aplikasi

```bash
# Server pengembangan Laravel
php artisan serve

# Atau mode development lengkap (Vite HMR + Laravel)
composer run dev
```

Akses di browser melalui `http://127.0.0.1:8000`.

---

## Pengujian & Linting

```bash
# Menjalankan test suite (pastikan database test di phpunit.xml tersedia)
php artisan test

# Format kode PHP menggunakan Laravel Pint
./vendor/bin/pint
```

---

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
