# IMAMA MAGETAN - Website Organisasi Modern

Website resmi IMAMA MAGETAN dibangun dengan Laravel 11, Tailwind CSS, dan Alpine.js. Didesain untuk memberikan tampilan yang profesional, islami modern, dan responsif.

## 🚀 Teknologi Utama

- **Backend:** Laravel 11 (PHP 8.2+)
- **Frontend:** Tailwind CSS, Vite, Alpine.js
- **Database:** MySQL / PostgreSQL (Railway compatible)
- **Otentikasi:** Laravel Breeze
- **Deployment:** Railway Ready (Nixpacks)

## 🛠️ Instalasi Lokal

### 1. Persyaratan Sistem
Pastikan perangkat Anda sudah menginstal:
- PHP >= 8.2
- Composer
- Node.js & NPM
- Database (MySQL atau PostgreSQL)

### 2. Persiapan Project
```bash
git clone <repository-url>
cd pembuatan-web-imama
```

### 3. Instalasi Dependensi
```bash
composer install
npm install
```

### 4. Konfigurasi Lingkungan
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Sesuaikan konfigurasi database di file `.env`. Contoh untuk MySQL:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=imama_magetan
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Setup Database & Storage
Generate key, jalankan migrasi, seeder, dan buat symbolic link untuk folder storage:
```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

### 6. Menjalankan Aplikasi
Buka dua terminal berbeda:
- **Terminal 1:** `php artisan serve`
- **Terminal 2:** `npm run dev`

Akses website di browser melalui alamat `http://localhost:8000`.

## 🔐 Akses Admin

Akses panel admin melalui `/login`. Kredensial default:
- **Email:** `admin@imama.com`
- **Password:** `password`

## ☁️ Deployment ke Railway

Proyek ini sudah dilengkapi dengan `Procfile` dan konfigurasi environment yang kompatibel dengan Railway.

1. **GitHub:** Push kode Anda ke repositori GitHub.
2. **Railway:** Login ke Railway.app.
3. **New Project:** Pilih **Deploy from GitHub repo** dan pilih repositori Anda.
4. **Database:** Tambahkan plugin MySQL atau PostgreSQL di dashboard Railway.
5. **Variables:** Pastikan variabel environment seperti `APP_KEY` dan kredensial database sudah terisi. Railway biasanya mendeteksi kredensial database secara otomatis.
6. **Deployment:** Railway akan membangun aplikasi menggunakan Nixpacks. Perintah migrasi otomatis dijalankan melalui `release` command di `Procfile`.

## 📂 Struktur Folder

- `app/Http/Controllers/Admin`: Controller untuk fungsionalitas Dashboard Admin.
- `app/Http/Controllers/Web`: Controller untuk halaman publik.
- `resources/views/web`: Template Blade untuk tampilan website utama.
- `resources/views/admin`: Template Blade untuk tampilan dashboard admin.
- `database/migrations`: Definisi skema database.

## 🛡️ Keamanan & Performa

- **Security Headers:** Dilengkapi dengan middleware `SecurityHeaders` untuk proteksi XSS dan Clickjacking.
- **SEO:** Mendukung Meta Tags dinamis untuk Title, Description, dan Open Graph.
- **Asset Optimization:** Menggunakan Vite untuk bundling aset CSS dan JS yang efisien.

## 💾 Backup & Maintenance

**Backup Database:**
```bash
mysqldump -u [user] -p [database_name] > backup_imama.sql
```

**Clear Cache:**
Jika terjadi kendala pada konfigurasi, jalankan:
```bash
php artisan optimize:clear
```

---
**IMAMA MAGETAN** - *Membangun Generasi Islami dan Berprestasi*# imama-done
# imama-done
