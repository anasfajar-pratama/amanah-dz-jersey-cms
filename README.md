# Amanah DZ Jersey Pro — CMS

CMS dinamis berbasis **Laravel 12**, **PHP 8.2**, **MySQL**, dan **Filament v3** untuk mengelola landing page perusahaan produksi jersey, textile printing, dan hijab printing.

---

## Daftar Isi

1. [Persyaratan Server](#persyaratan-server)
2. [Instalasi Lokal (Development)](#instalasi-lokal)
3. [Deploy ke Hostinger (Shared Hosting)](#deploy-ke-hostinger)
4. [Deploy ke VPS Ubuntu](#deploy-ke-vps-ubuntu)
5. [Konfigurasi .env](#konfigurasi-env)
6. [Akun Admin Default](#akun-admin-default)
7. [Struktur Proyek](#struktur-proyek)
8. [Panduan Penggunaan Admin](#panduan-penggunaan-admin)
9. [Troubleshooting](#troubleshooting)

---

## Persyaratan Server

| Komponen | Versi Minimum |
|----------|---------------|
| PHP      | 8.2           |
| MySQL    | 8.0+          |
| Composer | 2.x           |
| Node.js  | 18+ (build only) |

**PHP Extensions yang harus aktif:**
- `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `gd` atau `imagick`

---

## Instalasi Lokal

```bash
# 1. Clone / extract project
cd /var/www/html
# extract zip ke folder ini

# 2. Install dependensi PHP
composer install --optimize-autoloader --no-dev

# 3. Copy .env
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Edit .env — isi DB_DATABASE, DB_USERNAME, DB_PASSWORD, APP_URL

# 6. Jalankan migrasi + seeder
php artisan migrate --seed

# 7. Buat symlink storage
php artisan storage:link

# 8. Optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:optimize

# 9. Jalankan server (development)
php artisan serve
```

Akses frontend: `http://localhost:8000`
Akses admin: `http://localhost:8000/admin`

---

## Deploy ke Hostinger (Shared Hosting)

### Langkah 1 — Upload File

1. Build proyek di lokal terlebih dahulu:
   ```bash
   composer install --optimize-autoloader --no-dev
   ```

2. Upload seluruh isi folder proyek ke **File Manager** Hostinger.
   - Sebaiknya upload ke folder di luar `public_html`, misalnya: `~/amanah-dz/`
   - Kemudian upload isi folder `public/` ke `public_html/`

3. Di `public_html/index.php`, ubah path:
   ```php
   // Sebelum:
   require __DIR__.'/../vendor/autoload.php';
   $app = require_once __DIR__.'/../bootstrap/app.php';

   // Sesudah (sesuaikan path):
   require __DIR__.'/../amanah-dz/vendor/autoload.php';
   $app = require_once __DIR__.'/../amanah-dz/bootstrap/app.php';
   ```

4. Di `public_html/.htaccess` (sudah ada dari Laravel), pastikan isinya benar.

### Langkah 2 — Buat Database MySQL di Hostinger

1. Masuk ke **hPanel → Databases → MySQL Databases**
2. Buat database baru, misalnya: `u123456789_dzjersey`
3. Buat user dan assign ke database
4. Catat: hostname, database name, username, password

### Langkah 3 — Konfigurasi .env

Upload file `.env` ke folder proyek (bukan `public_html`) dengan isi:

```env
APP_NAME="Amanah DZ Jersey Pro"
APP_ENV=production
APP_KEY=             # akan di-generate
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=localhost    # biasanya localhost di shared hosting
DB_PORT=3306
DB_DATABASE=u123456789_dzjersey
DB_USERNAME=u123456789_dzjersey_user
DB_PASSWORD=YourPassword

CACHE_DRIVER=file
QUEUE_CONNECTION=database
SESSION_DRIVER=file
FILESYSTEM_DISK=public
```

### Langkah 4 — Jalankan via SSH atau Terminal Hostinger

Hostinger menyediakan **SSH Access** (paket Business ke atas) atau **Terminal** di hPanel:

```bash
# Generate app key
php artisan key:generate

# Migrasi database
php artisan migrate --seed --force

# Buat symlink storage
php artisan storage:link

# Cache config untuk production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Set permission
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### Langkah 5 — Verifikasi

- Buka `https://yourdomain.com` — halaman landing page harus muncul
- Buka `https://yourdomain.com/admin` — login dengan akun admin

---

## Deploy ke VPS Ubuntu

```bash
# 1. Update sistem
sudo apt update && sudo apt upgrade -y

# 2. Install LEMP Stack
sudo apt install -y nginx php8.2-fpm php8.2-mysql php8.2-mbstring \
  php8.2-xml php8.2-bcmath php8.2-gd php8.2-curl php8.2-zip \
  php8.2-fileinfo mysql-server unzip curl

# 3. Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# 4. Upload dan extract project
sudo mkdir /var/www/amanah-dz
sudo chown $USER:$USER /var/www/amanah-dz
# unzip project di sini

# 5. Install dependencies
cd /var/www/amanah-dz
composer install --optimize-autoloader --no-dev

# 6. Setup .env
cp .env.example .env
nano .env   # isi konfigurasi

# 7. Generate key
php artisan key:generate

# 8. MySQL — buat database
sudo mysql
CREATE DATABASE dz_jersey_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'dzjersey'@'localhost' IDENTIFIED BY 'SecurePassword123!';
GRANT ALL ON dz_jersey_cms.* TO 'dzjersey'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# 9. Migrate + seed
php artisan migrate --seed --force

# 10. Storage link
php artisan storage:link

# 11. Permissions
sudo chown -R www-data:www-data /var/www/amanah-dz
sudo chmod -R 775 /var/www/amanah-dz/storage
sudo chmod -R 775 /var/www/amanah-dz/bootstrap/cache

# 12. Cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# 13. Nginx config
sudo nano /etc/nginx/sites-available/amanah-dz
```

Isi konfigurasi Nginx:
```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/amanah-dz/public;
    index index.php;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

```bash
sudo ln -s /etc/nginx/sites-available/amanah-dz /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx

# 14. SSL dengan Let's Encrypt (opsional tapi direkomendasikan)
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

---

## Deploy ke cPanel

1. Masuk ke **cPanel → File Manager**
2. Upload semua file ke `/home/username/laravel/` (di luar `public_html`)
3. Upload isi folder `public/` ke `/home/username/public_html/`
4. Edit `/home/username/public_html/index.php`:
   ```php
   require __DIR__.'/../laravel/vendor/autoload.php';
   $app = require_once __DIR__.'/../laravel/bootstrap/app.php';
   ```
5. Edit `/home/username/public_html/.htaccess` agar sudah ada RewriteBase yang benar
6. Buat database via **cPanel → MySQL Databases**
7. Setup `.env` via **File Manager**
8. Akses **Terminal** di cPanel (jika tersedia):
   ```bash
   cd ~/laravel
   php artisan key:generate
   php artisan migrate --seed --force
   php artisan storage:link
   php artisan optimize
   ```

---

## Konfigurasi .env

```env
# Wajib diisi:
APP_KEY=          # php artisan key:generate akan mengisi ini
APP_URL=https://yourdomain.com
DB_DATABASE=nama_database
DB_USERNAME=user_database
DB_PASSWORD=password_database

# Opsional (untuk email notifikasi):
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@gmail.com
MAIL_PASSWORD=app_password_gmail
MAIL_FROM_ADDRESS=noreply@yourdomain.com
```

---

## Akun Admin Default

Setelah menjalankan `php artisan migrate --seed`:

| Email | Password |
|-------|----------|
| `admin@amanahdz.com` | `Admin@12345` |

**PENTING: Ganti password segera setelah login pertama!**

Panel admin dapat diakses di: `https://yourdomain.com/admin`

---

## Struktur Proyek

```
app/
├── Filament/
│   ├── Pages/           # Dashboard page
│   ├── Resources/       # Semua CRUD resources
│   └── Widgets/         # Widget statistik dashboard
├── Http/
│   └── Controllers/     # HomeController, CalculatorController
├── Models/              # Semua model Eloquent
├── Providers/           # AppServiceProvider, ViewServiceProvider
│   └── Filament/        # AdminPanelProvider
├── Services/            # PriceCalculatorService
└── ViewComposers/       # GlobalComposer (inject $settings ke semua view)

database/
├── migrations/          # 15+ migration files
└── seeders/             # Demo data lengkap

resources/views/
├── layouts/app.blade.php    # Layout utama
├── pages/home.blade.php     # Halaman utama (semua section)
└── partials/                # navbar.blade.php, footer.blade.php

routes/
└── web.php              # Route frontend
```

---

## Panduan Penggunaan Admin

Akses admin panel di `/admin`, kemudian:

### Menu Konten Halaman
| Menu | Fungsi |
|------|--------|
| Hero Section | Ubah judul, deskripsi, tombol, dan background hero |
| Sertifikasi | Kelola badge sertifikasi di bawah hero |
| Statistik | Angka-angka di section About (10.000+ jersey, dll) |
| Layanan | Tambah/edit layanan beserta fitur-fiturnya |
| Bahan | Kelola pilihan bahan/material |
| Portofolio | Upload karya produksi, multi-gambar |
| Testimoni | Kelola ulasan pelanggan |
| Area Layanan | Daftar kota yang dilayani |
| Keunggulan | Trust points "Kenapa Kami" |
| Kontak Sales | Nomor WA per divisi |

### Menu Kalkulator Harga
| Menu | Fungsi |
|------|--------|
| Harga Dasar | Set harga per kombinasi layanan + bahan |
| Diskon Quantity | Atur tier diskon (24pcs=5%, 50pcs=10%, dst) |

### Menu Pengaturan
| Menu | Fungsi |
|------|--------|
| Pengaturan Website | Nama brand, logo, meta SEO, kontak, sosmed |

---

## Troubleshooting

**Error: "No application encryption key has been specified"**
```bash
php artisan key:generate
```

**Error: "SQLSTATE[HY000] [2002] No such file or directory"**
- Cek `DB_HOST` di `.env`, gunakan `127.0.0.1` bukan `localhost` jika perlu

**Error: "file_put_contents(…/storage/logs/laravel.log): failed to open stream"**
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

**Gambar tidak muncul setelah upload**
```bash
php artisan storage:link
```

**Perubahan di admin tidak langsung muncul di frontend**
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

**Setelah update .env, harus clear cache:**
```bash
php artisan config:clear
php artisan config:cache
```

---

## Catatan Penting untuk Hostinger

1. **PHP Version**: Pastikan PHP 8.2 aktif di hPanel → PHP Configuration
2. **PHP Extensions**: Aktifkan `pdo_mysql`, `gd`, `fileinfo`, `mbstring` di PHP Extensions
3. **Folder Permission**: `storage/` dan `bootstrap/cache/` harus writable (755 atau 775)
4. **Storage Link**: Di Hostinger shared hosting, symlink biasanya berfungsi. Jika tidak, copy manual isi `storage/app/public/` ke `public/storage/`
5. **Queue**: Untuk shared hosting, queue sudah dikonfigurasi ke `database` driver. Anda bisa jalankan via **Cron Job** di hPanel:
   ```
   * * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
   ```

---

## Pengembangan Lanjutan

Proyek ini dirancang scalable untuk fitur masa depan:
- **Blog** → tambah model `Post`, resource Filament, dan route `/blog`
- **FAQ** → tambah model `Faq`, resource Filament
- **Gallery** → sudah ada pola di Portfolio, duplikat dan sesuaikan
- **Multi Brand** → tambah kolom `brand_id` pada model-model yang diperlukan
- **Multi Landing Page** → tambah model `LandingPage` dengan hasMany relationship

---

*Generated by Replit AI Agent — June 2026*
