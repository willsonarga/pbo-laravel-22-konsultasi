# HealthConsult — Sistem Booking Konsultasi Dokter

HealthConsult adalah aplikasi website berbasis Laravel untuk mengelola proses booking konsultasi dokter. Aplikasi menyediakan portal untuk admin, dokter, dan pasien, mulai dari pengelolaan data spesialisasi, dokter, jadwal praktik, reservasi, hingga pencatatan hasil konsultasi.

Repository: [pbo-laravel-22-konsultasi](https://github.com/willsonarga/pbo-laravel-22-konsultasi)

## 1. Identitas Mahasiswa

| Keterangan | Identitas |
|---|---|
| Nama | Willson Arga Radita |
| NIM | 2025606601025 |
| Kelas | A |
| Semester | 3 |
| Mata Kuliah | Pemrograman Berorientasi Objek (PBO) |
| Dosen Pengampu | Baskoro, S.Kom., M.T.I. |
| Project | HealthConsult — Sistem Booking Konsultasi Dokter |

## 2. Teknologi yang Digunakan

| Teknologi | Versi |
|---|---|
| PHP | 8.5.12 (lingkungan pengembangan) |
| Laravel | 13.46.0 |
| MariaDB | 10.4.32 (XAMPP, lingkungan pengembangan) |
| Composer | 2.10.3 |
| Node.js | 26.13.0 |
| npm | 11.20.0 |
| PHPUnit | 12.5.x melalui dependensi proyek |

Versi tersebut merupakan versi pada lingkungan pengembangan. Proyek mensyaratkan PHP `^8.3` dan Laravel `^13.0`, sesuai konfigurasi `composer.json`.

## 3. Fitur Aplikasi

### Admin
- Login dan logout.
- Dashboard ringkasan data pengguna, dokter, pasien, dan reservasi.
- Mengelola data spesialisasi dokter.
- Mengelola data dokter dan akun dokter.
- Mengelola jadwal praktik dokter.
- Melihat seluruh reservasi pasien.
- Mengonfirmasi atau menolak reservasi yang masih menunggu.
- Melihat laporan reservasi berdasarkan rentang tanggal, status, dan dokter.

### Dokter
- Login ke portal dokter.
- Melihat ringkasan dan daftar reservasi miliknya.
- Melihat detail reservasi pasien yang ditangani.
- Mengisi ringkasan konsultasi, diagnosis, rekomendasi, dan tanggal tindak lanjut.
- Menyelesaikan reservasi yang telah dikonfirmasi.

### Pasien
- Registrasi, login, dan logout.
- Mencari jadwal dokter yang tersedia.
- Memfilter jadwal berdasarkan nama dokter, spesialisasi, tanggal, dan jenis konsultasi.
- Melakukan booking konsultasi online atau klinik.
- Mendapatkan kode booking.
- Melihat riwayat dan status reservasi.
- Membatalkan reservasi yang masih berstatus `pending` atau `confirmed` sesuai aturan sistem.
- Melihat ringkasan hasil konsultasi setelah konsultasi selesai.

### Fitur pembeda HealthConsult
- Booking mendukung dua jenis layanan: online dan klinik.
- Kode booking dibuat melalui custom class `BookingCodeGenerator` dan diformat menggunakan trait `FormatsBookingCode`.
- Sistem memeriksa ketersediaan jadwal, status aktif dokter dan spesialisasi, jadwal yang sudah berlalu, serta reservasi aktif.
- Sistem memeriksa bentrok waktu praktik dokter.
- Pembatalan reservasi mengubah status menjadi `cancelled`, bukan menghapus data secara permanen, sehingga riwayat tetap tersedia.
- Dokter memiliki portal khusus untuk mendokumentasikan hasil konsultasi.

## 4. Pemetaan 14 Materi PBO

Implementasi PBO menggunakan custom class di dalam folder `app/Domain`, `app/Interfaces`, `app/Traits`, `app/Exceptions`, dan `app/Services`, bukan hanya mengandalkan class bawaan Laravel.

| Materi | Implementasi di HealthConsult | Lokasi/Bukti |
|---|---|---|
| 1–2. Class & Object | Lima custom class domain/pendukung: `AppointmentData`, `BookingCodeGenerator`, `Consultation`, `OnlineConsultation`, dan `ClinicConsultation`. Objek digunakan dalam alur booking dan pengujian domain. | `app/Domain/*.php`; `tests/Unit/DomainPboTest.php` |
| 3. Property & Method | Property menyimpan state objek dan method menjalankan perilaku domain, misalnya getter, setter, `getSummary()`, `getType()`, dan `checkAvailability()`. | `app/Domain/`; `app/Services/ScheduleService.php` |
| 4. Constructor & Destructor | Constructor `__construct()` menginisialisasi dan memvalidasi data objek. Destructor khusus tidak ditambahkan karena class domain tidak mengelola resource eksternal yang memerlukan pembersihan manual. | `app/Domain/Consultation.php`; `AppointmentData.php`; `OnlineConsultation.php`; `ClinicConsultation.php` |
| 5. Encapsulation | Property `private` dan `protected`, getter, serta setter dengan validasi digunakan untuk mengontrol akses dan perubahan state. | `app/Domain/Consultation.php`; `app/Domain/AppointmentData.php`; `tests/Unit/DomainPboTest.php` |
| 6. Inheritance | `OnlineConsultation` dan `ClinicConsultation` mewarisi class induk `Consultation`. Custom exception juga mewarisi `RuntimeException`. | `app/Domain/`; `app/Exceptions/ScheduleAlreadyBookedException.php` |
| 7. Polymorphism | Kedua child class melakukan overriding method `getType()` dan `getDescription()` dengan perilaku berbeda. | `app/Domain/`; `tests/Unit/DomainPboTest.php` |
| 8. Abstraction | `Consultation` merupakan abstract class yang menetapkan kontrak perilaku untuk child class. | `app/Domain/Consultation.php` |
| 9. Interface | `ScheduleInterface` menjadi kontrak pemeriksaan ketersediaan dan konflik waktu; `ScheduleService` mengimplementasikannya. | `app/Interfaces/ScheduleInterface.php`; `app/Services/ScheduleService.php` |
| 10. Static, Final, & Trait | `BookingCodeGenerator` merupakan final class dengan static method `generate()`. Trait `FormatsBookingCode` menyediakan perilaku pemformatan kode booking. | `app/Domain/BookingCodeGenerator.php`; `app/Traits/FormatsBookingCode.php`; `app/Services/BookingService.php` |
| 11. Exception Handling | `BookingService` melempar custom exception ketika jadwal tidak tersedia. Controller menangani exception menggunakan `try-catch`. Validasi objek juga dapat melempar `InvalidArgumentException`. | `app/Exceptions/`; `app/Services/BookingService.php`; `app/Http/Controllers/Patient/AppointmentController.php` |
| 12. Relasi Objek & Database | Model Eloquent menghubungkan user, dokter, pasien, spesialisasi, jadwal, reservasi, dan catatan konsultasi. Custom domain class dan model Eloquent memiliki tanggung jawab masing-masing. | `app/Models/` |
| 13. MVC & Service Layer | Route mengarahkan request ke controller; controller mengatur alur request; service/domain menjalankan logika bisnis; model mengelola data; Blade menampilkan view. Binding interface dilakukan melalui Service Container. | `routes/web.php`; `app/Http/Controllers/`; `app/Services/`; `app/Domain/`; `app/Models/`; `resources/views/`; `app/Providers/AppServiceProvider.php` |
| 14. Testing & Publikasi | Pengujian unit dan fitur menggunakan PHPUnit/Laravel. Proyek dikembangkan melalui GitHub dengan riwayat commit bertahap. | `tests/Unit/`; `tests/Feature/`; [Repository GitHub](https://github.com/willsonarga/pbo-laravel-22-konsultasi) |

### Catatan penerapan
- `AppServiceProvider` mengikat `ScheduleInterface` ke `ScheduleService` menggunakan `$this->app->bind(...)`, sehingga Laravel Service Container dapat menyuntikkan implementasi melalui constructor.
- Pembatalan reservasi merupakan pembatalan logis melalui perubahan status, bukan penghapusan permanen row database.
- Ketentuan Constructor & Destructor dipenuhi melalui penggunaan `__construct()`. Destructor tidak dibuat secara artifisial karena tidak ada resource eksternal yang perlu dibersihkan.

## 5. Struktur Database dan Relasi

Tabel utama aplikasi:

1. `users` — akun admin, dokter, dan pasien.
2. `specialties` — kategori spesialisasi dokter.
3. `doctors` — profil profesional dokter.
4. `patients` — profil pasien.
5. `schedules` — jadwal praktik dokter.
6. `appointments` — data booking/reservasi pasien.
7. `consultation_records` — hasil dan catatan konsultasi.

Laravel juga menggunakan tabel pendukung untuk kebutuhan framework, seperti cache dan queue/jobs.

Relasi Eloquent utama:
- `User` memiliki satu `Doctor` atau satu `Patient`.
- `Specialty` memiliki banyak `Doctor`.
- `Doctor` dimiliki satu `User` dan satu `Specialty`, serta memiliki banyak `Schedule`.
- `Patient` dimiliki satu `User` dan memiliki banyak `Appointment`.
- `Schedule` dimiliki satu `Doctor` dan memiliki banyak `Appointment`.
- `Appointment` dimiliki satu `Patient` dan satu `Schedule`, serta memiliki satu `ConsultationRecord`.
- `ConsultationRecord` dimiliki satu `Appointment`.

## 6. Panduan Instalasi dan Konfigurasi

### Persyaratan
- PHP 8.3 atau lebih baru beserta ekstensi yang dibutuhkan Laravel.
- Composer.
- MariaDB/MySQL.
- Node.js dan npm untuk membangun aset frontend.
- Git.

### A. Clone repository

```bash
git clone https://github.com/willsonarga/pbo-laravel-22-konsultasi.git
cd pbo-laravel-22-konsultasi
```

### B. Instal dependensi PHP dan buat file environment

```bash
composer install
```

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Linux/macOS:

```bash
cp .env.example .env
```

### C. Buat database

Buat database baru melalui phpMyAdmin atau MariaDB. Contoh nama database:

```sql
CREATE DATABASE konsultasi_dokter
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### D. Konfigurasi `.env`

Buka file `.env`, kemudian sesuaikan konfigurasi berikut untuk XAMPP lokal:

```dotenv
APP_NAME=HealthConsult
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=konsultasi_dokter
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Sesuaikan username dan password database dengan konfigurasi komputer masing-masing. Jangan mengunggah file `.env` ke GitHub karena dapat berisi kredensial dan kunci aplikasi.

### E. Generate application key dan jalankan migration serta seeder

```bash
php artisan key:generate
php artisan migrate --seed
```

Perintah `migrate --seed` menjalankan migration sekaligus `DatabaseSeeder`. Pada konfigurasi proyek ini, `DatabaseSeeder` memanggil `AdminUserSeeder` untuk membuat akun admin demo.

Akun admin lokal bawaan:

| Keterangan | Nilai |
|---|---|
| Email | `admin@konsultasidokter.test` |
| Password | `Admin12345` |

Kredensial tersebut hanya untuk demonstrasi lokal. Jangan gunakan password bawaan pada deployment publik atau produksi.

### F. Instal dan build aset frontend

Windows PowerShell:

```powershell
npm.cmd install
npm.cmd run build
```

Terminal lain:

```bash
npm install
npm run build
```

### G. Jalankan aplikasi

```bash
php artisan optimize:clear
php artisan serve
```

Buka alamat berikut pada browser:

```text
http://127.0.0.1:8000
```

Untuk membuat akun pasien, gunakan halaman registrasi. Akun dokter dibuat melalui menu pengelolaan dokter oleh admin.

### H. Menjalankan pengujian otomatis

```bash
php artisan test
```

Pada konfigurasi PHPUnit proyek, pengujian menggunakan SQLite in-memory sehingga tidak menggunakan database MariaDB utama.

Hasil pengujian terakhir selama pengembangan:
- 32 tes berhasil.
- 94 assertions berhasil.
- 0 tes gagal.

## 7. Screenshot Aplikasi

### Dashboard Admin
![Dashboard Admin](docs/screenshots/DashboardAdmin.png)

### Laporan Admin
![Laporan Admin](docs/screenshots/LaporanAdmin.png)

### Dashboard Dokter
![Dashboard Dokter](docs/screenshots/DashboardDokter.png)

### Dashboard Pasien
![Dashboard Pasien](docs/screenshots/DashboardPasien.png)

### Daftar Jadwal Dokter
![Daftar Jadwal Dokter](docs/screenshots/DaftarJadwalDokter.png)

### Formulir Booking
![Formulir Booking](docs/screenshots/FormulirBooking.png)

## 8. Video Demonstrasi YouTube

**Status:** Tautan video ditambahkan setelah video demonstrasi selesai diunggah ke YouTube.

**Tautan:** Belum tersedia.

Video mengikuti ketentuan tugas:
- Durasi 15–20 menit.
- Perekaman layar menampilkan website dan source code.
- Wajah mahasiswa terlihat melalui kamera/Picture-in-Picture.
- Memuat demonstrasi fitur, penjelasan 14 materi PBO, bedah source code, repository dan riwayat commit, serta kesimpulan.

## 9. Repository dan Riwayat Pengembangan

Repository GitHub:

[https://github.com/willsonarga/pbo-laravel-22-konsultasi](https://github.com/willsonarga/pbo-laravel-22-konsultasi)

Proyek dikembangkan secara bertahap melalui commit yang memisahkan inisialisasi Laravel, skema database, relasi model, domain/service PBO, autentikasi, booking, portal dokter, laporan, redesign UI/UX, dan pengujian otomatis.

---

**HealthConsult — Sistem Booking Konsultasi Dokter**
Proyek Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO) × Laravel.
