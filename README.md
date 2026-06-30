# SIAKAD Sederhana Laravel

Aplikasi Sistem Informasi Akademik sederhana berbasis Laravel untuk tugas besar Web II IF53413.

## Fitur

### Admin
- Login dan logout
- Dashboard statistik
- CRUD data dosen
- CRUD data mahasiswa
- CRUD data mata kuliah
- CRUD data jadwal perkuliahan
- Melihat seluruh data KRS mahasiswa
- Pencarian/filter data

### Mahasiswa
- Login dan logout
- Melihat jadwal kuliah
- Mengambil KRS
- Drop/hapus KRS
- Export KRS ke CSV

## Teknologi
- Laravel
- MySQL
- Blade Template
- Eloquent ORM
- Eloquent Relationship
- Middleware Role
- Laravel Validation

## Akun Login

Admin:
- Email: admin@gmail.com
- Password: password

Mahasiswa:
- Email: mahasiswa@gmail.com
- Password: password

## Cara Menjalankan

```bash
composer install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Buka browser:

```text
http://127.0.0.1:8000
```

## Screenshot
Masukkan screenshot halaman aplikasi ke folder `screenshots`.

## Link Hosting
Isi link hosting jika sudah dideploy.
