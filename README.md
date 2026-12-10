# KursusKu

Project praktikum Pemrograman Web III (Bahasa Pemrograman III: PHP & MySQL).
Platform pendaftaran kursus yang dikembangkan bertahap dari prototype PHP biasa menjadi aplikasi Laravel dengan database MySQL relasional.

## Requirement

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- Laravel 13
- Laragon (Apache dan MySQL) atau web server lokal setara

## Cara Menjalankan

1. Buka Laragon, klik **Start All** (Apache dan MySQL harus aktif).
2. Buat database kosong bernama `kursusku` di HeidiSQL atau phpMyAdmin (collation `utf8mb4_unicode_ci`).
3. Buka terminal pada folder project, lalu jalankan:
   ```
   composer install
   npm install
   copy .env.example .env
   php artisan key:generate
   ```
4. Buka file `.env`, atur koneksi database:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kursusku
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   (isi `DB_PASSWORD` sesuai password MySQL lokal)
5. Buat tabel dan (opsional) isi data contoh:
   ```
   php artisan config:clear
   php artisan migrate
   php artisan db:seed --class=CourseSeeder
   php artisan db:seed --class=ParticipantSeeder
   php artisan db:seed --class=CourseDummySeeder   (opsional, data uji pagination)
   ```
6. Build aset frontend (Bootstrap dan jQuery):
   ```
   npm run build
   ```
7. Jalankan server:
   ```
   php artisan serve
   ```
8. Buka alamat yang ditampilkan terminal, biasanya `http://127.0.0.1:8000`.

## Fitur

### Milestone 7 - Route, Controller, Blade
- Named route `home`, `HomeController@index`, landing page Blade dengan data dari controller

### Milestone 9 - Layout, Bootstrap, Form, Ajax
- Master layout Blade dan navbar reusable
- Bootstrap, Popper, dan jQuery melalui Vite
- Cek sisa kursi dengan jQuery Ajax (JSON dummy)

### Milestone 10-11 - Database dan CRUD Course
- Database MySQL, migration `courses`, model `Course`
- CRUD lengkap: index, create, store, show, edit, update, destroy
- Validasi dengan Form Request (`StoreCourseRequest`, `UpdateCourseRequest`)

### Milestone 12 - Relational Database
- Tabel `participants` dan `enrollments` (foreign key `participant_id` dan `course_id`, `cascadeOnDelete`)
- Composite unique `(participant_id, course_id)` agar tidak ada pendaftaran ganda
- Relasi Eloquent: `Course hasMany Enrollment`, `Participant hasMany Enrollment`, `Enrollment belongsTo Participant/Course`
- Form enrollment dengan dua dropdown relasional dan pesan duplicate
- Laporan relasional `/enrollments`: participant, course, start date, status
- Pengujian cascade delete dengan data dummy

### Milestone 13 - Data Discovery
- Search `q` (kode atau nama), filter status open/closed/draft, pagination 10 item per halaman dengan `withQueryString()`
- Empty state untuk 0 hasil dan fallback tanpa JavaScript (form GET)
- Opsional: partial view `courses/_results`, live search jQuery Ajax dengan debounce 300 ms, Ajax pagination
- Dashboard ringkasan: total course, course open, participant, enrollment

### Milestone 14-15 - Authentication, Role Admin/Operator & Pendaftaran Publik
- Login, logout, remember me, lupa password & reset password (`AuthController`)
- Middleware role `admin` dan `operator` (`RoleMiddleware`)
- Form pendaftaran publik tanpa login (`/daftar`) beserta upload foto participant

### Milestone 16 (UAS Project Akhir) - Audit Log, Media & Detail Kursus, Export CSV/PDF & Advanced Analytics
- **Audit Log Aktivitas Admin**: tabel `audit_logs`, model `AuditLog`, trait `Auditable` (`Course`, `Participant`, `Enrollment`), pencatatan otomatis aktivitas (`login`, `logout`, `reset_password`, `create`, `update`, `delete`, `export`) dan halaman `/audit-logs` khusus Admin dengan filter Action, Module, User, kata kunci, rentang tanggal, serta ringkasan log
- **Upload Foto & Detail Setiap Kursus**: upload Cover, Icon, dan Video Singkat materi kursus (`CourseMedia`), edit deskripsi dan media pada `/courses/{course}/edit`, serta tampilan halaman detail lengkap di `/courses/{course}`
- **Export CSV dan PDF**: `ExportController` dengan helper `CsvExporter` (UTF-8 BOM + delimiter `;`) dan `barryvdh/laravel-dompdf` untuk export Laporan Enrollment, Daftar Kursus, dan Audit Log sesuai filter aktif
- **Advanced Analytics Dashboard + Grafik**: KPI utama dan analitik tambahan (Enrollment Bulan Ini, Course Paling Diminati, Rata-rata Enrollment/Course, Pemakaian Total Kuota, Estimasi Pendapatan), grafik interaktif Chart.js (`Enrollment per Course`, `Trend Enrollment`, `Okupansi Kursus`, `Status Kursus`, `Estimasi Pendapatan`), daftar `Course Hampir Penuh`, serta aktivitas admin terbaru

## Struktur Singkat

```
app/Http/Controllers/   HomeController, AuthController, CourseController, ParticipantController, EnrollmentController, DashboardController, AuditLogController, ExportController, StaffController, ProfileController
app/Http/Requests/      StoreCourseRequest, UpdateCourseRequest
app/Models/             User, Course, Participant, Enrollment, AuditLog, Auditable
app/Support/            CsvExporter, CourseMedia, ParticipantPhoto
database/migrations/    users, courses, participants, enrollments, audit_logs
database/seeders/       CourseSeeder, ParticipantSeeder, CourseDummySeeder, UserSeeder
resources/views/        layouts, partials, auth, home, dashboard, courses, enrollments, audit-logs, exports
routes/web.php          daftar route
evidence/               bukti praktikum (week-07 sampai week-16)
tests/Feature/          pengujian fitur PHPUnit (termasuk UasProjectFeaturesTest)
```

## Catatan

- File `.env` berisi konfigurasi lokal dan tidak ikut di-upload ke repository.
- Prototype PHP biasa (pertemuan 2-6) disimpan terpisah di folder `kursusku-prototype`.
