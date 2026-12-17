# Cara Menjalankan KonveksiFin (Laravel PHP)

## Persyaratan
- PHP 8.3+ (disarankan 8.4) dengan ekstensi: **pdo_sqlite**, **mbstring**, **openssl**, **tokenizer**
- Composer

Cek PHP:
```
php -v
php -m
```

## Setup (sekali saja)

### Windows
Double-click `setup.bat`  
atau di PowerShell:

```powershell
cd example-app
composer install
php artisan key:generate
if (!(Test-Path database\database.sqlite)) { New-Item database\database.sqlite -ItemType File }
php artisan migrate --force
php artisan db:seed --force
```

### Mac/Linux
```bash
cd example-app
composer install
php artisan key:generate
touch database/database.sqlite
php artisan migrate --force
php artisan db:seed --force
```

## Setiap kali pakai
```
php artisan serve
```

Buka browser:
**http://127.0.0.1:8000/** atau **http://127.0.0.1:8000/login**

## Akun demo
| Role     | Username  | Password |
|----------|-----------|----------|
| Admin    | admin     | admin123 |
| Karyawan | karyawan  | user123  |

## Struktur penting
```
app/                  ← controller, model, service, helper PHP
resources/views/      ← template Blade (landing, login, admin, user)
routes/web.php        ← semua rute web Laravel
database/             ← migrasi + seeder + sqlite
public/css/           ← stylesheet KonveksiFin
public/js/            ← UI helper ringan (modal, stepper, menu mobile)
```
