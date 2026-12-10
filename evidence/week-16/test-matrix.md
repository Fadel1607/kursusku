# Test Matrix Week 16 (UAS Project Akhir)

Isi kolom Status (`PASS` / `FAIL`) setelah melakukan pengujian di browser beserta screenshot/video demo untuk pengumpulan.

| No | Modul | Skenario | Hasil yang diharapkan | Status |
|----|-------|----------|-----------------------|--------|
| 1 | Audit Log | Admin membuat Course | Audit `CREATE` pada module `Course` tercatat otomatis | |
| 2 | Audit Log | Admin/Operator mengubah Participant (`/participants`) | Audit `UPDATE` pada module `Participant` tercatat otomatis | |
| 3 | Audit Log | Admin menghapus data (Course/Participant/Enrollment) | Audit `DELETE` tercatat otomatis | |
| 4 | Audit Log | Operator melakukan aktivitas | Nama & role `operator` tercatat di log | |
| 5 | Audit Log | Buka `/audit-logs` sebagai Admin vs Operator | Admin bisa melihat & filter (Action, Module, User, Tanggal); Operator ditolak (`403`) | |
| 6 | Kursus Media | Buka `/courses` | Minimal 10 kursus tampil beserta icon/thumbnail masing-masing | |
| 7 | Kursus Media | Edit Course (`/courses/{id}/edit`) upload Cover, Icon, Video, dan ubah Deskripsi | File tersimpan ke storage dan preview tampil | |
| 8 | Kursus Media | Buka Detail Course (`/courses/{id}`) | Deskripsi, Cover, Icon, pemutar Video, dan Detail Course tampil rapi | |
| 9 | Export CSV/PDF | Export CSV & PDF pada `/enrollments`, `/courses`, `/audit-logs` | File terunduh rapi (CSV terbuka jadi kolom tabel di Excel) & tercatat di Audit Log | |
| 10 | Analytics Dashboard | Buka `/dashboard` | KPI utama + KPI analitik tambahan (Enrollment Bulan Ini, Course Paling Diminati, Rata-rata, Pemakaian Kuota, Estimasi Pendapatan) tampil dari DB | |
| 11 | Grafik Dashboard | Cek Grafik 1 (Enrollment per Course) & Grafik 2 (Trend Enrollment) + grafik tambahan | Semua grafik tampil sesuai data database | |
| 12 | Reaktivitas Dashboard | Tambah/hapus data di database lalu refresh `/dashboard` | KPI dan grafik ikut berubah sesuai database | |
| 13 | Pengujian Otomatis | Jalankan `php artisan test` | Seluruh unit & feature test `PASS` | PASS |
