# SIMONA — Monitoring Aging Aktivasi Layanan

[![Laravel Version](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-%3E%3D%208.2-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

**SIMONA** adalah sistem monitoring yang dirancang khusus untuk **mengeliminasi asimetri informasi** dan menetapkan **jejak audit absolut (*absolute audit trail*)** dalam proyek aktivasi layanan pada **PT PLN ICON PLUS SBU Regional Sumbagsel**.

---

## 📌 Fitur Utama & Arsitektur (The Triple-Layer Audit Trap)

Sistem dirancang untuk mencegah "blind spot" (titik buta) dalam pemantauan proyek melalui 4 lapisan audit:

1. **Lapis 1 — Otomasi (Aging):** Perhitungan otomatis masa penuaan (*aging*) proyek setiap hari berdasarkan tanggal `CREATEDON`.
2. **Lapis 2 — Workflow Lock (FormRequest):** Validasi integritas data yang ketat. Pembaruan progress mingguan akan dikunci (*lock*) jika `kendala_pa` bernilai `NULL`.
3. **Lapis 3 — Eskalasi Audit (Dashboard GM):** Menampilkan anomali data dengan atribusi identitas lengkap (User ID, Timestamp) untuk menjamin akuntabilitas.
4. **Lapis 4 — Proses 8.0 (Manager PDF):** Pembuatan laporan PDF secara sinkron untuk jejak audit tingkat manajer dan pendukung keputusan.

---

## 🛠️ Tech Stack

- **Framework:** Laravel 11
- **Autentikasi:** Laravel Breeze
- **Frontend:** Blade, Tailwind CSS, Alpine.js
- **Database:** MySQL (Eloquent ORM)
- **Pustaka Utama:**
  - `maatwebsite/excel` (Import/Export Excel)
  - `ApexCharts` (Visualisasi Grafik Dashboard)
  - `barryvdh/laravel-dompdf` (Reporting PDF)
- **Task Runner:** Laravel Scheduler (Kalkulasi Aging harian)

---

## 👥 Hak Akses & Peran (Roles & Permissions)

* **Admin:** Akses penuh ke seluruh sistem, manajemen pengguna, import Excel, dan konfigurasi sistem.
* **Staff Aktivasi (PTL / Staff):** Akses terbatas berdasarkan wilayah kerja (`kpnode`). Hanya dapat memperbarui status dan mencatat kendala pada proyek yang ditugaskan ke wilayah mereka.
* **General Manager (GM):** Akses baca (*read-only*) untuk semua dashboard dan laporan di seluruh wilayah, serta akses khusus ke **Panel Anomali Audit Trail**.

---

## 📐 Aturan Bisnis Utama

### 1. Klasifikasi Kategori Aging (Penuaan Proyek)
Kategori dihitung berdasarkan selisih hari antara tanggal saat ini dan tanggal proyek dibuat (`CREATEDON`):
- 🟢 **0–30 Hari:** Hijau (Normal)
- 🟡 **31–90 Hari:** Kuning (Perlu Perhatian)
- 🟠 **91–180 Hari:** Oranye (Kritis)
- 🔴 **> 180 Hari:** Merah (Sangat Kritis)

### 2. Validasi Status Kombinasi (Import Excel)
Sistem memvalidasi kombinasi antara `statusPA` dan `statusInstalasiKorporat`:
* **Kombinasi Valid:**
  - `(AKTIVASI, OPEN)`
  - `(AKTIVASI, ON PROGRESS)`
  - `(AKTIVASI, BAI)`
  - `(READY TO BILL, BAI)`
  - `(READY TO BILL, DONE)`
  - `(PA CANCEL, CANCEL)`
* **Kombinasi Tidak Valid (Akan Ditolak):**
  - `READY TO BILL` dengan `ON PROGRESS` / `OPEN`
  - `PA CANCEL` dengan status apa pun selain `CANCEL`
  - `AKTIVASI` dengan `DONE` / `CANCEL`

---

## 🚀 Panduan Instalasi Lokal

### Prasyarat
Sebelum menginstal, pastikan komputer Anda sudah memiliki:
* PHP >= 8.2 (dengan ekstensi PDO, Mbstring, XML, dan SQLite untuk testing jika diperlukan)
* Composer
* Node.js & NPM
* MySQL / MariaDB (melalui Laragon, XAMPP, atau instalasi lokal lainnya)

### Langkah-langkah Pengaturan

1. **Clone Repository**
   ```bash
   git clone https://github.com/hdqsta/monitoring-aging-aktivasi-layanan.git
   cd monitoring-aging-aktivasi-layanan
   ```

2. **Instal Dependensi PHP**
   ```bash
   composer install
   ```

3. **Instal Dependensi Node.js**
   ```bash
   npm install
   ```

4. **Konfigurasi Environment**
   Salin file `.env.example` menjadi `.env` dan sesuaikan koneksi database Anda:
   ```bash
   cp .env.example .env
   ```
   *Buka file `.env` dan atur database:*
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=monitoring_aging_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

6. **Jalankan Migrasi & Database Seeder**
   ```bash
   php artisan migrate --seed
   ```

7. **Compile Assets Frontend**
   Untuk mode pengembangan (Hot Reload):
   ```bash
   npm run dev
   ```
   Untuk mode produksi (Compile final):
   ```bash
   npm run build
   ```

8. **Jalankan Worker & Scheduler (Latar Belakang)**
   Untuk memproses antrean (Queue) seperti pembuatan PDF laporan:
   ```bash
   php artisan queue:work
   ```
   Untuk menjalankan kalkulasi aging harian secara otomatis:
   ```bash
   php artisan schedule:work
   ```

---

## 🤝 Lisensi
Proyek ini dilisensikan di bawah lisensi MIT.
