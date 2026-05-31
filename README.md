# Sistem Pakar Diagnosis Tingkat Gangguan Kecemasan (Anxiety) dan Stres

Aplikasi web sistem pakar untuk membantu diagnosis awal tingkat kecemasan dan stres menggunakan metode **Certainty Factor (CF)** dengan acuan pertanyaan dari **DASS-42 (Depression Anxiety Stress Scales)**.

## Fitur

- Landing page informasi
- Konsultasi / diagnosis interaktif
- Perhitungan metode Certainty Factor
- Hasil diagnosis dengan persentase
- Riwayat hasil diagnosis
- Login admin
- CRUD Gejala
- CRUD Gangguan (Kategori)
- CRUD Basis Pengetahuan (Rules)
- Dashboard admin dengan Chart.js
- Export hasil diagnosa ke PDF (DomPDF)
- Responsive design (Bootstrap 5)
- Flash message notifikasi
- Pagination

## Teknologi

- Laravel 10
- PHP 8.1+
- MySQL
- Bootstrap 5
- Blade Template
- Laravel Breeze (Authentication)
- DomPDF
- Chart.js

## Persyaratan Sistem

- PHP >= 8.1
- Composer
- MySQL
- Node.js & NPM (untuk build asset)

## Instalasi

1. Clone atau download project ini

2. Buka terminal di folder project dan jalankan:

```bash
composer install
```

3. Copy file .env:

```bash
cp .env.example .env
```

4. Generate key application:

```bash
php artisan key:generate
```

5. Setup database MySQL:
   - Buat database baru dengan nama `sistem_pakar_anxiety`
   - Atau ubah konfigurasi database di file `.env`:
   ```
   DB_DATABASE=sistem_pakar_anxiety
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

7. (Opsional) Build asset:

```bash
npm install
npm run build
```

8. Jalankan server:

```bash
php artisan serve
```

9. Buka browser dan akses:

```
http://localhost:8000
```

## Akun Default

### Admin
- Email: admin@sistem.com
- Password: password

### User
- Email: user@test.com
- Password: password

## Struktur Folder

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── GejalaController.php
│   │   │   ├── GangguanController.php
│   │   │   ├── BasisPengetahuanController.php
│   │   │   ├── DiagnosaController.php
│   │   │   └── LaporanController.php
│   │   ├── HomepageController.php
│   │   ├── KonsultasiController.php
│   │   └── RiwayatController.php
│   ├── Middleware/
│   │   └── AdminMiddleware.php
│   └── Requests/
│       ├── StoreGejalaRequest.php
│       ├── UpdateGejalaRequest.php
│       ├── StoreGangguanRequest.php
│       ├── UpdateGangguanRequest.php
│       ├── StoreBasisPengetahuanRequest.php
│       ├── UpdateBasisPengetahuanRequest.php
│       └── StoreDiagnosaRequest.php
├── Models/
│   ├── User.php
│   ├── Gejala.php
│   ├── Gangguan.php
│   ├── BasisPengetahuan.php
│   ├── Diagnosa.php
│   └── DetailDiagnosa.php
└── Services/
    └── CertaintyFactorService.php

database/
├── migrations/
├── factories/
└── seeders/

resources/views/
├── layouts/
├── home/
├── informasi/
├── konsultasi/
├── riwayat/
├── admin/
│   ├── layouts/
│   ├── dashboard/
│   ├── gejala/
│   ├── gangguan/
│   ├── basis_pengetahuan/
│   ├── diagnosa/
│   └── laporan/
└── pdf/
```

## Metode Certainty Factor

Rumus yang digunakan:

```
CF(H,E) = CF(user) × CF(pakar)

Kombinasi:
CFcombine = CFold + CFnew × (1 - CFold)
```

### Skala Jawaban User
- Tidak Pernah = 0
- Kadang-kadang = 0.4
- Sering = 0.7
- Sangat Sering = 1

### Tingkat Hasil
- Ringan (< 40%)
- Sedang (40% - 69%)
- Berat (>= 70%)

## Lisensi

Project ini dikembangkan untuk tujuan edukasi.
# sistem-pakar-anxiety
