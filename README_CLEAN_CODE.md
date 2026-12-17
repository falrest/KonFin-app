# KonFin-App — Clean Code Submission

**Informind Fest Vol. 2 · Clean Code Web**

## Stack
Laravel 13 · PHP 8.3+ · Blade · SQLite · Eloquent

## Quality gate
```bash
composer install
php artisan test
./vendor/bin/pint --test
./vendor/bin/phpstan analyse
```

## Run
```bash
php artisan key:generate
touch database/database.sqlite   # if needed
php artisan migrate --force
php artisan db:seed --force
php artisan serve
```
Login: http://127.0.0.1:8000/login  
Admin: `admin` / `admin123` · Karyawan: `karyawan` / `user123`

## Dokumentasi clean code
- `CLEAN_CODE_FINAL.md` — review akhir (Tahap 5)
- `CLEAN_CODE_STAGE2.md` — backend
- `CLEAN_CODE_STAGE3.md` — frontend
- `CLEAN_CODE_STAGE4.md` — testing

## Fokus penilaian
| Kriteria | Bukti di kode |
|----------|----------------|
| Frontend Clean Code | Layouts, 8 components, CSS/JS terpusat, tanpa logika bisnis di JS |
| Web Functionality | Fitur admin + karyawan lengkap; feature test hijau |
| Code Elegance | Enum, Form Request, Service, middleware role, Pint + Larastan |
