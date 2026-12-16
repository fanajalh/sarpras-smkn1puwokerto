# E-Sarpras (`sarpras-smkn1puwokerto`) — Project Context & AI Engineering Skill

## 1. Identitas & Tech Stack
- **Nama Aplikasi:** E-Sarpras (Sistem Manajemen Sarana & Prasarana SMKN 1 Purwokerto)
- **Repository:** `https://github.com/fanajalh/sarpras-smkn1puwokerto` (branch utama: `main`)
- **Production URL:** `https://esarpras.allfanajalh.web.id` (`/var/www/esarpras`)
- **Stack:** Laravel 13 (`^13.17`), PHP `^8.3` (server: PHP 8.5.4 FPM), MySQL 8.4, Vite 8 + Tailwind CSS 4, `html5-qrcode`
- **Packages:** `spatie/laravel-permission`, `spatie/laravel-activitylog`, `barryvdh/laravel-dompdf`, `maatwebsite/excel`, `simplesoftwareio/simple-qrcode`, `intervention/image-laravel`

---

## 2. Role & Akses (`database/seeders/RolePermissionSeeder.php`)
Terdapat 4 role terautentikasi + akses publik tanpa login:
- **Publik (tanpa login):** `/pelaporan` (kirim laporan kerusakan), `/scan` & `/scan/lookup` (scan QR aset), `/aset/{asset}` (detail QR role-aware).
- **`waka_sarpras`:** Akses penuh seluruh modul termasuk Pengaturan, Manajemen User, Audit Log, Approval Anggaran.
- **`operator_sarpras`:** Dashboard, Master Lokasi, Inventaris Aset (CRUD, Split, Mutasi, Cetak QR), Monitoring, Perbaikan, Usulan Anggaran, Laporan.
- **`teknisi`:** Dashboard Teknisi, Monitoring, Manajemen Tiket Perbaikan & Update Tugas Teknisi.
- **`kepala_sekolah`:** Dashboard Overview, Dashboard Pimpinan, Approval Anggaran (`/anggaran/{proposal}/decide`), Laporan & Export.

---

## 3. Peta Fungsi Kode (Controllers, Models, Support)

### Controllers (`app/Http/Controllers/`)
- `AuthController.php`: Login, logout, redirect home sesuai role (`homeRouteFor`). Reset password dikelola terpusat oleh Waka Sarpras melalui `SettingController`.
- `DashboardController.php`: Dashboard Waka/Operator (`index`), Dashboard Pimpinan (`pimpinan`), Dashboard Teknisi & update progres tugas (`teknisi`, `updateTeknisiTask`).
- `LocationController.php`: Master gedung & ruangan (`index`, `storeBuilding`, `storeRoom`) serta **Denah Sekolah** interaktif (`denah`).
- `AssetController.php`: Daftar aset terkelompok batch/set & satuan (`index`), tambah/edit/hapus (`create`, `store`, `edit`, `update`, `destroy`), pecah unit set (`split`), mutasi lokasi/kondisi (`mutate`), detail & scan QR (`show`, `scan`, `scanLookup`), cetak label QR (`printQr`).
- `MonitoringController.php`: Monitoring berkala ruangan & aset (`index`, `store`).
- `MaintenanceController.php`: Portal pelaporan publik (`pelaporan`, `store`), antrean laporan masuk (`laporanMasuk`), manajemen perbaikan & penugasan teknisi (`index`, `create`, `show`, `manage`).
- `BudgetProposalController.php`: Usulan anggaran pengadaan/perbaikan & keputusan pimpinan (`index`, `store`, `decide`).
- `ReportController.php`: Laporan rekap sarpras & export PDF/Excel (`index`, `exportPdf`, `exportExcel`).
- `NotificationController.php`: Pusat notifikasi & hitung unread (`index`, `markAllRead`, `unreadCountFor`).
- `ProfileController.php`: Profil user & ubah password (`show`, `update`, `updatePassword`).
- `SettingController.php`: Pengaturan aplikasi, CRUD akun user, & audit log aktivitas (`index`, `updateSettings`, `storeUser`, `updateUser`, `destroyUser`, `auditLog`).

### Models (`app/Models/`)
- Master & Lokasi: `Building`, `Room`, `Department`, `Category`, `Setting`, `User`
- Inventaris Aset: `Asset`, `AssetMutation`
- Monitoring: `MonitoringPeriod`, `RoomCheck`, `AssetCheck`
- Pemeliharaan & Laporan: `DamageTicket`, `DamageTicketPhoto`, `DamageTicketLog`, `MaintenanceTask`, `MaintenanceCost`
- Anggaran: `BudgetProposal`

### Support & Keamanan (`app/Support/`, `app/Providers/`, `app/Http/Middleware/`)
- `app/Support/SimasLookup.php`: Query lookup ringan untuk dropdown (`activeRooms`, `activeCategories`, `activeDepartments`, `activeUsers`, `activeTechnicians`, `assetOptions`, `damagedAssetOptions`).
  - **Penting:** Cache wajib menyimpan **plain `array`** (`->toBase()->get()->map(...)`) lalu di-hydrate via `$modelClass::hydrate($rows)` karena `config/cache.php` mengaktifkan `'serializable_classes' => false`. Jangan pernah cache `Eloquent\Collection` langsung agar tidak kena `__PHP_Incomplete_Class`.
- `app/Models/Setting.php`: Cache pengaturan aplikasi berbentuk `array` (`Setting::flushCache()` saat update).
- `app/Providers/AppServiceProvider.php`: Rate limiter (`login`, `password-update`, `public-report`, `public-read`, `scan-lookup`, `heavy-export`, `admin-mutation`).
- `routes/web.php`: Semua parameter numerik wajib dijaga `->whereNumber(...)` dan endpoint sensitif wajib di dalam middleware `role:...` & `throttle:...`.

---

## 4. Lingkungan Produksi & Aturan Deploy Server
- **Server:** AWS EC2 Ubuntu 26.04 LTS (~1.9 GB RAM + 4 GB Swap), Nginx + PHP 8.5-FPM (`/run/php/php8.5-fpm.sock`), MySQL 8.4 (`esarpras`).
- **Tuning `.env`:** `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`.
- **OPcache & Nginx:** `opcache.validate_timestamps=0` dan `Cache-Control: immutable` untuk `/build/`.
- **Prosedur update di server setelah `git pull origin main`:**
  1. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
  2. Jika ada migration baru: `php artisan migrate --force` (jangan pakai `--seed` di server yang sudah live)
  3. Jika ada ubahan CSS/JS: `npm install && npm run build`
  4. Jika ada ubahan `composer.json`: `composer install --no-dev --optimize-autoloader`
  5. **Wajib:** `sudo systemctl reload php8.5-fpm` (agar OPcache membaca file PHP baru).

---

## 5. Skill / Aturan Kerja untuk AI Assistant
Setiap kali membantu mengerjakan repo ini, patuhi aturan berikut:
1. **Baca dulu sebelum mengubah:** Cek file terkait langsung di repo (`routes/web.php`, Controller, Model, migration, Blade view). Jangan mengarang nama route, kolom DB, atau method yang tidak dicek di kode.
2. **Ringan untuk server 1–2 GB RAM:** Hindari N+1 query (`with(...)`), gunakan `select([...])` kolom seperlunya, pertahankan cache `array` + `Model::hydrate()` di `SimasLookup`, dan hindari dependensi berat yang tidak perlu.
3. **Keamanan ketat:** Pertahankan proteksi role (`spatie/laravel-permission`), rate limiter, validasi `FormRequest`/input, `whereNumber()` pada route, dan `'serializable_classes' => false`.
4. **Anti-bloat & Anti-lazy code:** Buat perubahan minimal yang tepat sasaran tanpa duplikasi logika, tanpa `// TODO` atau kode setengah jadi.
5. **Verifikasi wajib:** Setelah mengubah kode, jalankan `php artisan test` (dan `npm run build` jika menyentuh CSS/JS) serta uji perilaku cache jika menyentuh `SimasLookup` atau `Setting`.
