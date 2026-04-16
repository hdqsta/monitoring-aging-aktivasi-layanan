---

## 🗂️ MVP FITUR WEBSITE — REVISI
### *Sistem Monitoring & Aging Proyek Aktivasi Layanan — PT PLN ICON PLUS SBU Regional Sumbagsel*
> **Prinsip utama: Data masuk hanya via import Excel. Web hanya untuk memantau, update status, dan mencatat kendala.**

---

## 1. 🔐 Autentikasi & Manajemen Pengguna

**Login & Session**

- Login dengan email dan password
- Logout & session timeout otomatis

**Role & Permission (3 Level)**

| Role                | Akses                                                                            |
| ------------------- | -------------------------------------------------------------------------------- |
| **Admin**           | Full access — kelola user, import Excel, konfigurasi sistem, lihat semua wilayah |
| **Staff Aktivasi**  | Akses terbatas per wilayah — pantau & update proyek wilayahnya saja              |
| **General Manager** | Read-only — dashboard & laporan semua wilayah                                    |

**Manajemen User (Admin only)**

- CRUD user (tambah, edit, nonaktifkan)
- Assign role dan wilayah ke tiap user
- Reset password

---

## 2. 📥 Import Data dari Excel

Satu-satunya pintu masuk data proyek ke dalam sistem.

- Upload file `.xlsx` / `.xls`
- Preview data sebelum diproses (validasi header & isi kolom)
- Deteksi duplikat berdasarkan nomor proyek — pilih: **update** atau **skip**
- Log hasil import: jumlah berhasil, gagal, duplikat
- Riwayat import (siapa upload, kapan, berapa baris masuk)

---

## 3. 👁️ Pemantauan Proyek

Bukan manajemen — hanya pantau dan update hal yang berubah di lapangan.

**Daftar Proyek**

- Tabel semua proyek dengan kolom: nomor proyek, nama pelanggan, wilayah, jenis layanan, PIC, target selesai, aging, status
- Filter: wilayah, status, level aging, rentang tanggal
- Search: nomor proyek / nama pelanggan
- Sorting per kolom

**Detail Proyek**

- Lihat semua informasi proyek dari hasil import Excel
- Riwayat perubahan status
- Daftar kendala yang pernah dicatat

**Yang Bisa Diupdate oleh Staff (terbatas)**

- Status proyek: `On Progress` → `Terkendala` → `Selesai`
- Tanggal selesai aktual (diisi saat proyek rampung)
- Catatan progress (field teks bebas)

---

## 4. ⚠️ Pencatatan Kendala Operasional

Setiap proyek bisa dicatat kendala-nya oleh Staff Aktivasi.

- Tambah kendala baru pada proyek (kategori + deskripsi)
- Kategori kendala: Keterlambatan Material, Koordinasi Tim, Masalah Teknis, Perizinan, Lainnya
- Tandai kendala sebagai **Resolved** + isi catatan resolusinya
- Riwayat kendala tampil di halaman detail proyek

---

## 5. ⏳ Modul Aging Proyek

**Kalkulasi Otomatis**

- Sistem hitung aging = hari ini − target penyelesaian (untuk proyek belum selesai)
- Dijalankan otomatis setiap hari via Laravel Scheduler

**Klasifikasi Aging**

| Level        | Kriteria              | Indikator |
| ------------ | --------------------- | --------- |
| **On Track** | Belum melewati target | 🟢 Hijau  |
| **Warning**  | Lewat 1–7 hari        | 🟡 Kuning |
| **Critical** | Lewat 8–14 hari       | 🟠 Oranye |
| **Overdue**  | Lewat > 14 hari       | 🔴 Merah  |

> Threshold angka bisa dikonfigurasi oleh Admin di pengaturan sistem.

**Halaman Aging**

- Tabel khusus proyek yang aging (warning ke atas)
- Sort by aging terlama
- Filter per level dan wilayah

---

## 6. 📊 Dashboard & Visualisasi

**Dashboard Admin & GM (Semua Wilayah)**

- Card summary: total proyek aktif, selesai, terkendala, overdue
- Grafik batang: jumlah proyek per wilayah
- Grafik donut: komposisi status proyek
- Grafik line: tren penyelesaian proyek per bulan
- Tabel top 10 proyek aging paling kritis
- Persentase realisasi vs target penyelesaian

**Dashboard Staff Aktivasi (Per Wilayah)**

- Card: proyek aktif saya, warning, critical
- Tabel proyek prioritas (aging tertinggi di wilayahnya)
- Notifikasi terbaru

---

## 7. 🔔 Notifikasi Otomatis

**Trigger**

- Proyek masuk level Warning
- Proyek masuk level Critical / Overdue
- Proyek tidak diupdate selama X hari
- Import Excel baru berhasil dilakukan

**Channel**

- Notifikasi in-app (bell icon di navbar)
- Email ke PIC / Staff terkait

**Manajemen Notifikasi**

- Tandai sudah dibaca / tandai semua dibaca
- Riwayat notifikasi

---

## 8. 📁 Laporan & Export

- Export daftar proyek ke Excel (.xlsx)
- Export laporan aging per wilayah ke Excel / PDF
- Filter laporan: rentang tanggal, wilayah, status, level aging
- Laporan ringkasan bulanan (siap print / download)

---

## 9. ⚙️ Pengaturan Sistem (Admin Only)

- Manajemen referensi: daftar wilayah, jenis layanan, kategori kendala
- Konfigurasi threshold aging (berapa hari = warning / critical / overdue)
- Konfigurasi SMTP email
- Log aktivitas (audit trail: siapa ubah apa, kapan)

---

## 🗺️ Alur Sistem (Ringkas)

```
Admin upload Excel
       ↓
Data proyek masuk ke database → aging dikalkulasi otomatis
       ↓
GM & Admin pantau dashboard semua wilayah
Staff Aktivasi pantau dashboard wilayahnya masing-masing
       ↓
Staff update status & catat kendala jika ada masalah
       ↓
Sistem kirim notifikasi otomatis jika aging melewati threshold
       ↓
Admin / GM export laporan bulanan
```

---

## 🛠️ Tech Stack

| Layer        | Teknologi                          |
| ------------ | ---------------------------------- |
| Backend      | Laravel 11                         |
| Frontend     | Blade + Bootstrap 5 / Tailwind     |
| Database     | MySQL                              |
| Import Excel | `maatwebsite/excel`                |
| Chart        | ApexCharts / Chart.js              |
| Notifikasi   | Laravel Notifications + Queue      |
| Scheduler    | Laravel Task Scheduling            |
| Auth & Role  | Laravel Breeze + Spatie Permission |

---
