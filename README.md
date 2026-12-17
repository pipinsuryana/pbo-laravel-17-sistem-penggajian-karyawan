# PayRoll Pro — Sistem Penggajian Karyawan

![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-%5E13.17-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-%5E3.1-06B6D4?logo=tailwindcss&logoColor=white)

**PayRoll Pro** adalah aplikasi web berbasis Laravel untuk mengelola data kepegawaian dan proses penggajian karyawan: master data jabatan, karyawan, tunjangan, dan potongan; pembangkitan gaji per periode dengan kelas Domain berorientasi objek; pembayaran dari status *draft* menjadi *paid*; serta laporan gaji dengan filter dan fitur cetak.

---

## Identitas Penulis

| Keterangan | Isi |
|------------|-----|
| **Nama** | Pipin Suryana |
| **NIM** | 2025606601019 |
| **Kelas** | A |
| **Program Studi** | Sistem dan Teknologi Informasi |
| **Fakultas** | Ilmu Komputer |
| **Universitas** | Universitas Muhammadiyah Pringsewu |

---

## Daftar Fitur

### Autentikasi & Hak Akses
- Registrasi, login, logout, lupa password, dan verifikasi email (Laravel Breeze).
- Dua peran pengguna berbasis kolom `users.role`: **admin** dan **user/karyawan**.
- Middleware admin (`AdminMiddleware`) — user biasa menerima HTTP 403 pada seluruh route admin.
- Dashboard user menampilkan informasi karyawan yang tertaut dengan akun login.

### Dashboard Admin
- Statistik total karyawan aktif, jumlah jabatan, tunjangan/potongan aktif.
- Jumlah penggajian *draft* dan *paid*, total gaji bersih periode terbaru.
- Tabel penggajian terbaru dan ringkasan jabatan.

### Master Data (khusus admin)
- **Jabatan** — CRUD dengan pencarian; penghapusan ditolak bila jabatan masih dipakai karyawan.
- **Karyawan** — CRUD dengan pencarian dan filter; penautan akun user bersifat unik (satu user hanya dapat tertaut ke satu karyawan, akun admin tidak dapat ditautkan).
- **Tunjangan & Potongan** — CRUD dengan filter; nominal persentase maksimal 100%.

### Proses Penggajian
- Pembangkitan gaji per karyawan per periode (`YYYY-MM`) melalui `PayrollService` + `SalaryCalculator`.
- Gaji pokok diambil dari jabatan; tunjangan dan potongan aktif dihitung otomatis (nominal tetap atau persentase dari gaji pokok).
- Rincian komponen tersimpan sebagai snapshot pada `payroll_details`.
- Perlindungan duplikasi: satu karyawan dalam satu periode hanya boleh memiliki satu penggajian (unique constraint + pemeriksaan terkunci dalam transaksi database).
- Penandaan pembayaran *draft* → *paid* dengan tanggal pembayaran; pembayaran kedua kali ditolak.
- Validasi gaji bersih tidak boleh negatif.

### Laporan Gaji
- Tabel laporan: nama, NIP, jabatan, periode, gaji pokok, total tunjangan, total potongan, gaji bersih, status, dan tanggal pembayaran.
- Filter berdasarkan **periode**, **tahun**, **karyawan**, dan **status pembayaran**.
- Kartu ringkasan mengikuti filter: jumlah karyawan unik yang digaji, total gaji pokok, tunjangan, potongan, gaji bersih, serta jumlah *paid*/*draft*.
- Tombol detail menuju rincian penggajian setiap karyawan.
- Fitur **cetak laporan** dengan tampilan print-friendly (landscape A4, tanpa sidebar/filter).

### Profil Pengguna
- Pembaruan nama/email dan penghapusan akun (bawaan Breeze).

---

## Teknologi & Versi

Versi diambil dari `composer.json` dan `package.json` pada proyek ini:

| Komponen | Versi |
|----------|-------|
| PHP | `^8.3` |
| Laravel Framework | `^13.17` |
| Database (pengembangan) | MySQL |
| Autentikasi | Laravel Breeze `^2.4` |
| Frontend | Vite `^8`, Tailwind CSS, Alpine.js |
| Pengujian | PHPUnit `^12.5` (SQLite in-memory) |

---

## Arsitektur Singkat

Aplikasi mengikuti pola **MVC + Service Layer** dengan **Domain Object** terpisah dari model Eloquent:

- **Model** (`app/Models`) — representasi tabel database dan relasinya.
- **View** (`resources/views/admin`) — antarmuka admin berbasis Blade + Tailwind.
- **Controller** (`app/Http/Controllers/Admin`) — menerima request, memvalidasi melalui **Form Request**, dan mendelegasikan logika bisnis ke Service.
- **Service** (`app/Services`) — `PayrollService` (transaksi bisnis) dan `SalaryCalculator` (perhitungan).
- **Domain** (`app/Domain`) — objek perhitungan murni (karyawan tetap/kontrak, komponen gaji) yang tidak bergantung pada database.

Alur pembangkitan gaji:

```
Controller (StorePayrollRequest)
  → PayrollService::generatePayroll()          [DB::transaction + lockForUpdate]
      → buat objek PermanentEmployee / ContractEmployee
      → SalaryCalculator::calculateBreakdown() [menghitung komponen Allowance/DeductionComponent]
      → simpan Payroll + PayrollDetail (snapshot)
  → redirect ke detail penggajian
```

---

## Pemetaan Konsep PBO (Praktikum)

Seluruh class berikut benar-benar ada pada kode sumber proyek:

| No | Materi | Bukti Penerapan (Class) | Lokasi File |
|----|--------|-------------------------|-------------|
| 1 | Class & Object (≥5 custom class) | `Employee`, `PermanentEmployee`, `ContractEmployee`, `SalaryComponent`, `AllowanceComponent`, `DeductionComponent`, `PositionInfo`, `PayrollService`, `SalaryCalculator` | `app/Domain/`, `app/Services/` |
| 2 | Property & Method | Typed properties (`private string $name`, dll.) dan method pada semua class Domain | `app/Domain/Employees/`, `app/Domain/Payroll/` |
| 3 | Constructor & Destructor | Constructor tervalidasi pada `SalaryComponent` & `PositionInfo`. **Destructor sengaja tidak digunakan** — ketiga class Domain adalah value object murni tanpa resource eksternal yang perlu dibersihkan (lihat catatan di bawah) | `app/Domain/Payroll/SalaryComponent.php`, `app/Domain/Positions/PositionInfo.php` |
| 4 | Encapsulation | Property `private`/`protected`, getter, dan **setter tervalidasi** (`setName`, `setRawAmount`, `setCalculationType`, `setBaseSalary`, `setBasicSalary`, dll.) | `app/Domain/` |
| 5 | Inheritance | `PermanentEmployee extends Employee`, `ContractEmployee extends Employee`, `AllowanceComponent extends SalaryComponent`, `DeductionComponent extends SalaryComponent` | `app/Domain/Employees/`, `app/Domain/Payroll/` |
| 6 | Polymorphism | `calculateSalary()` berperilaku berbeda pada employee tetap (+tunjangan) vs kontrak (+bonus); `getSignedAmount()` bernilai positif pada tunjangan dan negatif pada potongan | `app/Domain/Employees/`, `app/Domain/Payroll/` |
| 7 | Abstraction | `abstract class Employee` (`calculateSalary()` abstrak), `abstract class SalaryComponent` (`getComponentType()`, `getSignedAmount()` abstrak) | `app/Domain/Employees/Employee.php`, `app/Domain/Payroll/SalaryComponent.php` |
| 8 | Interface | `SalaryCalculatorInterface` diimplementasikan `SalaryCalculator`; `SalaryComponentInterface` diimplementasikan `SalaryComponent` | `app/Interfaces/`, `app/Services/SalaryCalculator.php` |
| 9 | Static, Final & Trait | Trait `FormatsCurrency` (`formatRupiah()` instance + `formatRupiahStatic()` **static**) dipakai `SalaryCalculator`; `final class` pada `PermanentEmployee`, `ContractEmployee`, `AllowanceComponent`, `DeductionComponent`, `PositionInfo`, `SalaryCalculator` | `app/Traits/FormatsCurrency.php`, `app/Services/` |
| 10 | Exception Handling | `try-catch` pada `PayrollController` (`store`, `markAsPaid`) + custom exception `PayrollAlreadyExistsException` dan `NegativeNetSalaryException` (keduanya `extends RuntimeException`) | `app/Exceptions/`, `app/Services/PayrollService.php` |
| 11 | Relasi Eloquent | `Employee ↔ Position/User/Payroll`, `Payroll ↔ Employee/PayrollDetail`, `Position ↔ Employee` (detail pada bagian Relasi Database) | `app/Models/` |
| 12 | MVC & Service Layer | Model–View–Controller + `PayrollService`/`SalaryCalculator` + Form Request validation | `app/Models/`, `resources/views/`, `app/Http/Controllers/`, `app/Services/` |
| 13 | Testing | 100 test (unit Domain + feature workflow/laporan) dengan SQLite in-memory — jalankan `php artisan test` | `tests/Unit/`, `tests/Feature/` |
| 14 | Dokumentasi | README ini. **Publikasi:** Repository GitHub tersedia di [pipinsuryana/pbo-laravel-17-sistem-penggajian-karyawan](https://github.com/pipinsuryana/pbo-laravel-17-sistem-penggajian-karyawan) (branch `main`) | `README.md` |

> **Catatan Destructor:** Keputusan tidak menggunakan `__destruct()` diambil secara sadar. Class Domain pada proyek ini adalah value object berisi nilai skalar dengan umur pendek (dibuat dan dibuang dalam satu operasi perhitungan) — tidak memegang file handle, koneksi, lock, atau referensi siklik yang membutuhkan pembersihan. Memaksakan destructor hanya akan menghasilkan kode kosong tanpa fungsi nyata.

---

## Relasi Database

| Tabel | Relasi | Keterangan |
|-------|--------|------------|
| `positions` | 1 — N `employees` | Setiap jabatan memegang banyak karyawan; gaji pokok (`base_salary`) berada di jabatan. |
| `users` | 1 — 1 `employees` (`employees.user_id`, nullable) | Akun login dapat tertaut ke satu data karyawan; karyawan tanpa akun diperbolehkan. |
| `employees` | 1 — N `payrolls` | Setiap karyawan memiliki banyak riwayat penggajian. |
| `payrolls` | N — 1 `employees` | Unique `(employee_id, period)` mencegah dua gaji untuk periode yang sama. |
| `payrolls` | 1 — N `payroll_details` | Rincian snapshot tunjangan/potongan saat gaji dibangkitkan. |
| `payroll_details` | N — 1 `payrolls` | Setiap baris rincian milik satu penggajian. |
| `allowances` / `deductions` | Master komponen | Berdiri sendiri sebagai data referensi; nilainya disalin (snapshot) ke `payroll_details` agar perubahan master tidak mengubah histori gaji yang sudah tersimpan. |
| `users.role` | — | Kolom tambahan (`admin`/`user`) untuk otorisasi admin. |

```mermaid
erDiagram
    positions ||--o{ employees : "memiliki"
    users ||--o| employees : "tertaut (nullable)"
    employees ||--o{ payrolls : "menerima"
    payrolls ||--o{ payroll_details : "berisi"
    allowances ||--o{ payroll_details : "snapshot tunjangan"
    deductions ||--o{ payroll_details : "snapshot potongan"
```

---

## Struktur Proyek (Ringkasan)

```
app/
├── Domain/            Objek perhitungan murni (Employees, Payroll, Positions)
├── Exceptions/        Custom exception (PayrollAlreadyExistsException, NegativeNetSalaryException)
├── Http/
│   ├── Controllers/Admin/   Dashboard, Employee, Allowance, Deduction, Payroll, PayrollReport
│   ├── Requests/Admin/      Validasi form (Store/Update/MarkPayrollAsPaid, ...)
│   └── Middleware/          AdminMiddleware (proteksi route admin)
├── Interfaces/        SalaryCalculatorInterface, SalaryComponentInterface
├── Models/            User, Employee, Position, Allowance, Deduction, Payroll, PayrollDetail
├── Services/          PayrollService, SalaryCalculator
└── Traits/            FormatsCurrency
database/
├── migrations/        Skema tabel (positions, employees, allowances, deductions, payrolls, payroll_details, role user)
└── seeders/           PositionSeeder, EmployeeSeeder, AllowanceSeeder, DeductionSeeder, PayrollSeeder, DatabaseSeeder
resources/views/admin/ Dashboard, positions, employees, allowances, deductions, payrolls, payroll-reports
routes/web.php         Seluruh route (grup admin berproteksi middleware auth + admin)
tests/                 Unit (Domain) dan Feature (workflow, laporan, master data, autentikasi)
```

---

## Persyaratan Sistem

- PHP `^8.3` dengan ekstensi bawaan Laravel (PDO MySQL/SQLite, mbstring, dsb.)
- Composer 2
- MySQL 8 (untuk database pengembangan) — atau SQLite untuk percobaan cepat
- Node.js 18+ dan npm (untuk build aset frontend)

---

## Instalasi & Konfigurasi Database MySQL

1. **Salin proyek & install dependensi backend**

   ```bash
   cd payroll-management
   composer install
   ```

2. **Siapkan file lingkungan**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Buat database MySQL**

   ```sql
   CREATE DATABASE payroll_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. **Atur koneksi database pada `.env`** (nilai bawaan `.env.example` adalah SQLite — aktifkan blok MySQL berikut):

   ```dotenv
   APP_NAME="PayRoll Pro"

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=payroll_management
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   ```

   > Alternatif tanpa MySQL: pertahankan `DB_CONNECTION=sqlite`, buat file `database/database.sqlite`, lalu lanjut ke langkah berikutnya. Aplikasi dan seluruh test tetap berjalan.

5. **Jalankan migrasi & seeder**

   ```bash
   php artisan migrate

   # Data demo (jalankan berurutan — EmployeeSeeder bergantung pada jabatan)
   php artisan db:seed --class=PositionSeeder
   php artisan db:seed --class=EmployeeSeeder
   php artisan db:seed --class=AllowanceSeeder
   php artisan db:seed --class=DeductionSeeder
   php artisan db:seed --class=PayrollSeeder

   # Membuat satu user bawaan (test@example.com)
   php artisan db:seed
   ```

6. **Buat akun administrator** (belum ada seeder admin bawaan pada proyek ini):

   ```bash
   php artisan tinker
   ```

   ```php
   \App\Models\User::factory()->admin()->create([
       'name' => 'Administrator',
       'email' => 'admin@payroll.test',
       'password' => bcrypt('password'),
   ]);
   ```

7. **Install & build aset frontend**

   ```bash
   npm install
   npm run build
   ```

---

## Akun Demo

| Peran | Email | Password | Keterangan |
|-------|-------|----------|------------|
| Admin | `admin@payroll.test` | `password` | Dibuat manual mengikuti langkah instalasi di atas. |
| User | `test@example.com` | `password` | Dibuat oleh `DatabaseSeeder` (role `user`, password bawaan factory). |

---

## Menjalankan Aplikasi

```bash
php artisan serve
```

Lalu buka **http://127.0.0.1:8000** dan login:

- **Admin** akan diarahkan ke `http://127.0.0.1:8000/admin/dashboard`.
- **User biasa** akan diarahkan ke dashboard pengguna yang menampilkan data karyawan tertaut.

> Pengguna [Laravel Herd](https://herd.laravel.com) dapat membuka aplikasi pada domain lokal `http://payroll-management.test` (sesuaikan dengan nama folder proyek di mesin Anda).

Navigasi utama admin: **Dashboard Admin → Data Jabatan → Data Karyawan → Tunjangan → Potongan → Proses Penggajian → Laporan Gaji**.

---

## Menjalankan Pengujian

Seluruh test berjalan pada **SQLite in-memory** (diatur di `phpunit.xml`) sehingga tidak menyentuh database MySQL pengembangan:

```bash
php artisan test
```

Hasil terakhir saat dokumentasi ini ditulis: **100 tests passed** (unit test Domain + feature test master data, workflow penggajian, laporan, dan autentikasi).

---

## Screenshot

Letakkan berkas gambar tangkapan layar pada folder `docs/screenshots/` di root proyek, lalu perbarui tautan berikut. *(Bagian ini sengaja dibiarkan sebagai templat untuk diisi kemudian.)*

| Halaman | Tangkapan Layar |
|---------|-----------------|
| Login | ![Halaman Login](docs/screenshots/login.png) |
| Dashboard Admin | ![Dashboard Admin](docs/screenshots/dashboard-admin.png) |
| Data Jabatan | ![Data Jabatan](docs/screenshots/data-jabatan.png) |
| Data Karyawan | ![Data Karyawan](docs/screenshots/data-karyawan.png) |
| Data Tunjangan | ![Data Tunjangan](docs/screenshots/data-tunjangan.png) |
| Data Potongan | ![Data Potongan](docs/screenshots/data-potongan.png) |
| Proses Penggajian | ![Proses Penggajian](docs/screenshots/proses-penggajian.png) |
| Detail Penggajian | ![Detail Penggajian](docs/screenshots/detail-penggajian.png) |
| Laporan Gaji | ![Laporan Gaji](docs/screenshots/laporan-gaji.png) |

---


<!-- TODO: unggah video demonstrasi aplikasi ke YouTube, lalu ganti tautan di bawah ini. -->

## 🎥 Video Presentasi dan Demonstrasi

**Video YouTube:**  
https://github.com/pipinsuryana/pbo-laravel-17-sistem-penggajian-karyawan.git

Video berisi presentasi proyek PayRoll Pro, demonstrasi fitur aplikasi, penjelasan penerapan konsep Pemrograman Berorientasi Objek, serta hasil pengujian aplikasi.

## 🔗 Repository dan Akses Aplikasi

**GitHub Repository:**  
https://github.com/pipinsuryana/pbo-laravel-17-sistem-penggajian-karyawan.git

**Alamat Aplikasi Lokal:**  
http://payroll-management.test

**Status Deployment:** Belum di-hosting secara publik. Aplikasi dijalankan secara lokal menggunakan Laravel Herd.
---

## Lisensi

Proyek ini dikerjakan untuk keperluan praktikum. Framework Laravel berlisensi MIT (lihat dokumentasi resmi Laravel).
