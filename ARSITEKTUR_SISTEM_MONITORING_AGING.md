# Arsitektur Sistem Monitoring dan Aging Proyek Aktivasi Layanan
## Catatan Keputusan Teknis & Argumentasi Sidang
**PT PLN ICON PLUS SBU Regional Sumbagsel — Laporan Akhir D3 MI Polsri**

---

## 1. Posisi Sistem: Definisi yang Tidak Bisa Diserang

Sistem ini bukan kalkulator aging. Sistem ini adalah **infrastruktur eliminasi asimetri informasi dengan akuntabilitas terverifikasi.**

Pemisahan yang harus dipegang di sidang:

- **Kegagalan sistematis** — sistem tidak merekam masalah. Ini adalah kegagalan desain.
- **Kegagalan manajerial** — manajemen mengabaikan masalah yang sudah terekam. Ini di luar lingkup komputasi sistem.

Klausul eksplisit untuk **Bab IV — Keterbatasan Sistem:**

> *"Sistem ini membatasi fungsinya pada resolusi asimetri informasi dan pembentukan audit trail absolut. Eksekusi manajerial atas anomali operasional berada di luar lingkup komputasi sistem."*

---

## 2. Mengapa Input Manual Tidak Merusak Esensi Monitoring

Sistem beroperasi dalam dua lapisan data yang berbeda sifatnya:

| Lapisan | Sumber | Sifat |
|---|---|---|
| Data ICRM+ (via import Excel) | Sistem pusat | Objektif, tidak bergantung kedisiplinan individu |
| Data input manual di website | PTL / Staff Aktivasi | Bergantung pada kepatuhan pengguna |

**Yang tetap berjalan meski input manual tidak diisi:**
- Kalkulasi aging otomatis dari `CREATEDON`
- Dashboard status PA (AKTIVASI / READY TO BILL / CANCEL)
- Sorting proyek paling kritis berdasarkan aging
- Distribusi `statusInstalasiKorporat` per wilayah

**Yang hilang jika input manual kosong:**
- Identifikasi *mengapa* proyek aging tinggi (Kendala PA kosong = data tidak actionable)
- Perbandingan realisasi vs target (Target RFS kosong = notifikasi keterlambatan tidak berjalan)
- Rekam jejak progres mingguan (Note Weekly kosong = audit trail hilang)

**Kesimpulan:** Aging tanpa Kendala PA adalah informasi yang tidak dapat ditindaklanjuti. Sistem hanya berfungsi sebagai kalkulator waktu jika lapisan manual dibiarkan kosong.

---

## 3. Arsitektur Tiga Lapis (Jaring Anomali Progresif)

```
Lapis 1 — Otomasi (Aging)
    ↓ anomali waktu terdeteksi
Lapis 2 — Workflow Lock (FormRequest)
    ↓ anomali kepatuhan diblokir
Lapis 3 — Eskalasi Audit (Dashboard GM)
    ↓ anomali terekspos dengan atribusi identitas
```

Setiap lapisan memiliki tanggung jawab tunggal dan tidak saling menduplikasi logika.

---

## 4. Desain Integritas Data: Eliminasi Null

### Prinsip Utama
Field `Kendala PA` **wajib terisi sejak input pertama**, tanpa pengecualian berbasis threshold waktu.

### Alasan Penolakan Threshold Waktu
Membiarkan field kosong di bawah threshold menciptakan kebutaan data selama masa tunggu. Dalam proyek aktivasi layanan, ketiadaan update eksplisit selama puluhan hari adalah inefisiensi operasional, bukan kewajaran.

### Enumerasi Nilai Valid
| Nilai | Makna Semantik |
|---|---|
| `NULL` | PTL belum melaporkan apapun — **tidak valid, diblokir sistem** |
| `"Tidak Ada Kendala"` | PTL melaporkan kondisi normal secara eksplisit |
| `"Sesuai SLA"` | Progres sesuai rencana |
| `"Menunggu Investigasi Lapangan"` | Masalah terdeteksi, akar masalah belum diketahui |
| Nilai deskriptif lainnya | Kendala spesifik yang diidentifikasi PTL |

**Null dan "Tidak Ada Kendala" adalah dua kondisi yang berbeda secara semantik.** Ini yang membuat arsitektur ini defensible: sistem tidak mengasumsikan kondisi dari kekosongan data.

### Mengapa Validasi Frontend Tidak Cukup
Dropdown atau minimal karakter tidak mencegah input manipulatif — pengguna selalu bisa memilih "Lain-lain" atau mengetik string acak. Tugas arsitektur data bukan mencegah manipulasi, melainkan **menciptakan jejak audit**. Biarkan input manipulatif masuk, eskalasikan ke dashboard GM dengan User ID, Nama PTL, dan Timestamp. Eksekusi terhadap data manipulatif diselesaikan melalui disiplin manajemen, bukan filter validasi frontend.

---

## 5. Implementasi Teknis: Separasi Tanggung Jawab

### Stack Aktual (wajib konsisten dengan codebase)
- **Backend:** Laravel (PHP), arsitektur MVC
- **Auth Scaffolding:** Laravel Breeze
- **Frontend:** Blade, Tailwind CSS, Alpine.js
- **Database:** MySQL
- **ORM:** Eloquent

> ⚠️ Dokumen spesifikasi lama menyebut Bootstrap dan Vanilla JS. Ini **tidak akurat**. Seluruh referensi di Bab III dan Bab IV laporan harus mencerminkan stack aktual di atas.

---

### 5.1 Lapis Otorisasi: `ProyekPolicy` (Isolator Geografis KPNODE)

**Tanggung jawab:** Menjawab pertanyaan *"Apakah user ini boleh mengakses resource ini?"*

Policy memblokir akses Staff Aktivasi ke proyek di luar KPNODE-nya. Pelanggaran dikembalikan sebagai **HTTP 403 Forbidden** sebelum FormRequest atau controller dipanggil.

```php
// app/Policies/ProyekPolicy.php

public function update(User $user, Proyek $proyek)
{
    if ($user->role === 'admin') {
        return true;
    }

    return $user->kpnode === $proyek->kpnode;
}
```

**Pendaftaran Policy** di `AuthServiceProvider`:
```php
protected $policies = [
    Proyek::class => ProyekPolicy::class,
];
```

**Eksekusi di controller:**
```php
$this->authorize('update', $proyek);
```

**Atau via route middleware:**
```php
Route::put('/proyek/{proyek}/progress', [ProyekController::class, 'updateProgress'])
    ->middleware('can:update,proyek');
```

---

### 5.2 Lapis Workflow Lock: `UpdateProgressRequest` (Validator Integritas Operasional)

**Tanggung jawab:** Menjawab pertanyaan *"Apakah data yang dikirim valid untuk operasi ini?"*

FormRequest memblokir pengisian Note Weekly Progress jika `kendala_pa` masih null. Menggunakan **Route Model Binding** — model sudah terinjeksi ke route, tidak perlu query database tambahan.

```php
// app/Http/Requests/UpdateProgressRequest.php

public function withValidator($validator)
{
    $validator->after(function ($validator) {
        $proyek = $this->route('proyek'); // Route Model Binding, tanpa Proyek::find()
        if (is_null($proyek->kendala_pa)) {
            $validator->errors()->add(
                'note_weekly_progress',
                'Kendala PA wajib terisi sebelum progress dapat diperbarui.'
            );
        }
    });
}
```

Pelanggaran dikembalikan sebagai **HTTP 422 Unprocessable Entity**.

---

### 5.3 Lapis Presentasi: Client-Side Lock (Alpine.js + Blade)

**Tanggung jawab:** Mencegah pengguna bahkan berinteraksi dengan field yang terkunci — tanpa page reload.

```blade
{{-- resources/views/proyek/progress.blade.php --}}

<textarea
    name="note_weekly_progress"
    x-data
    @disabled(is_null($proyek->kendala_pa))
    {{ is_null($proyek->kendala_pa) ? 'disabled' : '' }}
    placeholder="{{ is_null($proyek->kendala_pa) ? 'Isi Kendala PA terlebih dahulu.' : 'Tulis progress mingguan...' }}"
></textarea>
```

**Catatan penting:** Atribut `disabled` di HTML dapat dihapus melalui browser DevTools. Ini bukan celah keamanan karena FormRequest di backend tetap memblokir POST/PUT dengan HTTP 422. Client-side lock berfungsi sebagai **UX guidance**, bukan security barrier.

---

### 5.4 Mengapa Middleware Tidak Digunakan untuk Workflow Lock

Memindahkan logika null-check yang identik ke Middleware adalah duplikasi yang melanggar **Single Responsibility Principle**:

| Komponen | Tanggung Jawab Tunggal |
|---|---|
| `Policy` | Otorisasi akses berbasis identitas dan KPNODE |
| `FormRequest` | Validasi integritas data operasional |
| `Middleware` | Manipulasi header, sesi, dan filter global HTTP |

Pengecekan `kendala_pa` adalah validasi data — tempatnya di FormRequest, bukan Middleware. Membangun Middleware untuk hal yang sama adalah repetisi logika, bukan defense berlapis.

---

### 5.5 Lapis Audit Trail: Dashboard General Manager

**Tanggung jawab:** Mengekspos anomali dengan atribusi identitas — menghancurkan *plausible deniability*.

Setiap modifikasi proyek harus terikat ke tabel `users` dengan timestamp absolut:

```php
// Contoh Eloquent query untuk dashboard GM
$anomali = Proyek::with(['user', 'progressLogs'])
    ->where('kendala_pa', null)
    ->orWhere('target_rfs', null)
    ->select('idpa', 'kpnode', 'createdon', 'kendala_pa', 'target_rfs',
             'updated_by', 'updated_at')
    ->orderByDesc('aging') // aging dikalkulasi atau via raw SQL
    ->get();
```

Data anomali **tanpa atribusi identitas tidak memiliki validitas audit.** Setiap baris di dashboard GM harus menampilkan: IDPA, KPNODE, Nama PTL, User ID yang terakhir modifikasi, dan Timestamp.

---

## 6. Urutan Eksekusi Request (Ringkasan)

```
HTTP Request masuk
    ↓
Middleware (autentikasi sesi, verifikasi role global)
    ↓
Route Model Binding (resolusi instance Proyek)
    ↓
Policy::update() → HTTP 403 jika KPNODE tidak cocok
    ↓
FormRequest::withValidator() → HTTP 422 jika kendala_pa null
    ↓
Controller logic dieksekusi
    ↓
Response dikembalikan
```

---

## 7. Implikasi untuk Dokumen Laporan

### Bab III — Perancangan Sistem
- Deskripsikan RBAC dengan dua mekanisme terpisah: **Policy sebagai isolator geografis**, **FormRequest sebagai validator integritas operasional**
- Cantumkan stack aktual: Laravel Breeze, Blade, Tailwind CSS, Alpine.js
- Hapus semua referensi ke Bootstrap dan Vanilla JS

### Bab IV — Implementasi dan Pengujian
- Tampilkan potongan kode `ProyekPolicy`, `UpdateProgressRequest`, dan Blade directive sebagai bukti implementasi konkret
- Cantumkan klausul keterbatasan sistem secara eksplisit
- Black Box Testing harus mencakup skenario: akses lintas KPNODE (ekspektasi: 403), submit progress tanpa kendala PA (ekspektasi: 422), input "Tidak Ada Kendala" lalu submit progress (ekspektasi: 200)

### Sistem Prompt / Dokumen Referensi
- Perbarui field **Tech Stack** dari `Bootstrap + JavaScript` menjadi `Laravel Breeze, Blade, Tailwind CSS, Alpine.js`
- Tambahkan deskripsi `ProyekPolicy` dan `UpdateProgressRequest` ke bagian arsitektur sistem

---

## 8. Poin Pertahanan Sidang

| Kemungkinan Pertanyaan Penguji | Jawaban |
|---|---|
| "Monitoring bergantung input manual, bagaimana jika tidak diisi?" | Field wajib terisi sejak input pertama. Null diblokir secara absolut oleh workflow lock. Kondisi normal dinyatakan eksplisit, bukan diinferensi dari kekosongan. |
| "Bagaimana kalau PTL mengisi data asal-asalan?" | Sistem merekam input tersebut dengan User ID dan timestamp, lalu mengekspos ke dashboard GM. Eksekusi atas pelanggaran adalah domain disiplin manajemen, bukan filter sistem. |
| "Apakah sistem ini user-friendly untuk PTL?" | Sistem ini berorientasi kontrol enterprise. Business owner adalah manajemen, bukan operator. Metrik kesuksesan adalah visibilitas SLA dan akuntabilitas, bukan kenyamanan input. Kepatuhan didorong oleh regulasi internal perusahaan. |
| "Apa tanggung jawab sistem jika GM tidak menindaklanjuti?" | Sistem membatasi fungsinya pada eliminasi asimetri informasi. Jika data anomali sudah terekspos dan GM tidak bertindak, kegagalan terisolasi mutlak pada manajemen — bukan pada sistem. |
| "Mengapa tidak menggunakan Middleware untuk workflow lock?" | Middleware melanggar SRP jika digunakan untuk validasi data. Pengecekan null pada field operasional adalah tanggung jawab FormRequest. Middleware digunakan untuk manipulasi global HTTP, bukan logika bisnis spesifik per resource. |

---

*Dokumen ini disusun berdasarkan sesi diskusi teknis arsitektur sistem.*
*Referensi implementasi: codebase aktual dengan stack Laravel Breeze + Tailwind CSS + Alpine.js.*
*Laporan Akhir D3 Manajemen Informatika — Politeknik Negeri Sriwijaya, 2026.*
