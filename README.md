# Aplikasi Biodata Mahasiswa (Laravel CRUD)

Aplikasi sederhana untuk pengelolaan data mahasiswa menggunakan Laravel, Bootstrap, dan MySQL.

## Fitur
- **Autentikasi**: Login dan Register (dengan validasi email & password).
- **CRUD Mahasiswa**:
    - Tambah, Lihat, Edit, dan Hapus data mahasiswa.
    - Upload Foto Profil.
    - Validasi unik untuk NIM, Email, Nama, dan No. HP.
- **UI/UX**:
    - Tampilan berbasis Bootstrap 5.

## Cara Install (Untuk Pengguna Lain)

Ikuti langkah-langkah ini untuk menjalankan project di komputer lokal Anda:

### 1. Clone Repository
```bash
git clone https://github.com/zaid-mn/Aplikasi-CRUD-Biodata-Mahasiswa.git
cd Aplikasi-CRUD-Biodata-Mahasiswa
```

### 2. Install Dependencies
```bash
composer install
npm install
npm run build
```

### 3. Konfigurasi Environment (.env)
Salin file contoh `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```

Buka file `.env` lalu atur koneksi database:
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_app
DB_USERNAME=root
DB_PASSWORD=
```
*Pastikan Anda sudah membuat database kosong bernama `student_app` di MySQL.*

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Konfigurasi Khusus (Opsional)
Agar session dan cache berjalan tanpa tabel database tambahan (sesuai konfigurasi project ini), pastikan driver diatur ke file:
```ini
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

### 6. Migrasi Database
Jalankan perintah ini untuk membuat tabel-tabel yang diperlukan (users dan students):
```bash
php artisan migrate
```

### 7. Jalankan Aplikasi
```bash
php artisan serve
```
Buka browser dan akses: `http://127.0.0.1:8000`

## Catatan
- Project ini menggunakan driver **Session** dan **Cache** berbasis `file` untuk menyederhanakan struktur database.
- Jika fitur "Lupa Password" digunakan di local, link reset akan muncul di file log (`storage/logs/laravel.log`) karena tidak menggunakan email server asli.
