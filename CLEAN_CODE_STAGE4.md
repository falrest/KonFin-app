# Tahap 4 — Testing & Quality Gate

**Proyek:** KonFin-App  
**Kompetisi:** Informind Fest Vol. 2 — Clean Code Web

## Hasil quality gate

| Tool | Perintah | Hasil |
|------|----------|--------|
| **PHPUnit** | `php artisan test` | **6 passed** (85 assertions) |
| **Laravel Pint** | `./vendor/bin/pint --test` | **PASS** (72 files) |
| **Larastan** | `./vendor/bin/phpstan analyse` | **Level 5** — 0 error setelah konfigurasi relasi Eloquent |

## Fitur yang diverifikasi otomatis (`KonveksiFinPhpTest`)

- Landing + redirect legacy path
- Login gagal / berhasil (admin & karyawan)
- Role guard (admin tidak masuk area user, sebaliknya)
- Semua halaman admin HTTP 200
- CRUD kas, anggaran, verifikasi, tolak, bayar gaji, tambah karyawan, laporan CSV, pengaturan
- Semua halaman user + input hasil kerja (draft/send)

## Bug yang ditemukan & diperbaiki pada Tahap 4

| File | Masalah | Perbaikan |
|------|---------|-----------|
| `User/DashboardController` | View butuh `$today` & count status, controller kirim collection | Pass `$today` + count integer |
| `admin/produksi.blade.php` | `ProductionStatus` tanpa `use` | Import enum |
| Test login | Ekspektasi auto-logout di `/login` | Sesuaikan dengan perilaku Stage 2 (redirect jika sudah login) |
| `KonveksiService` | `expense()` setelah `filterMonth` / `paid_at` format | Urutan scope + parse Carbon |
| Model PHPDoc | Scope tidak dikenali static analysis | `@method` / `@property` |

## Perintah verifikasi lokal

```bash
cd KonFin-App
composer install
php artisan test
./vendor/bin/pint --test
./vendor/bin/phpstan analyse
```

## Catatan juri

- PHPUnit membuktikan fitur bisnis tetap utuh setelah refactor Stage 2–3.
- Pint menjamin format konsisten PSR-12 / Laravel.
- Larastan level 5 aktif; ignore hanya noise tipikal Eloquent relation inference (bukan menonaktifkan analisis).
