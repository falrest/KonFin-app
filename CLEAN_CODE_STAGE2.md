# Tahap 2 — Refactoring Backend

**Proyek:** KonFin-App (sebelumnya example-app)  
**Kompetisi:** Informind Fest Vol. 2 — Clean Code Web

## Perubahan nama folder
`example-app` → **`KonFin-App`**

## Ringkasan perubahan

| File | Masalah | Perbaikan | Alasan / Prinsip |
|------|---------|-----------|------------------|
| `app/Enums/ProductionStatus.php` | Magic string status | Backed enum | Type safety, SRP, Open-Closed |
| `app/Enums/TransactionType.php` | Magic string jenis | Backed enum | Type safety |
| `app/Http/Requests/**` | Validasi di controller | Form Request terpisah | SRP, DRY |
| `app/Models/*.php` | Dead `toFrontend()` | Dihapus | YAGNI |
| `app/Models/Production.php` | Tanpa scope / route key | Scopes + `getRouteKeyName` | Clarity, Laravel best practice |
| `app/Models/Transaction.php` | Idem | Scopes income/expense + route key | DRY query |
| `app/Models/User.php` | — | `scopeEmployees`, `isEmployee()` | Readability |
| `app/Services/KonveksiService.php` | `nextCode` pluck semua; N+1 payroll; `Transaction::all()` | Optimasi query + enum | Performance, KISS |
| `AuthController` | Auto-logout saat buka login | Redirect jika sudah login | UX / session integrity |
| Controllers Admin/User | Validasi inline + string status | Form Request + Enum | SRP, type safety |
| Views status/jenis | Bandingkan string vs enum | Bandingkan via `->value` / enum | Compatibility |
| `tests/Feature/KonveksiFinPhpTest.php` | Assert string vs enum | Assert `->value` | Test correctness |
| `composer.json` | Nama package generik | `konfin/app` | Identitas proyek |

## Form Request yang ditambahkan
- Auth: `LoginRequest`
- Admin: `StoreTransactionRequest`, `StoreBudgetRequest`, `UpdateBudgetRequest`, `VerifyProductionRequest`, `RejectProductionRequest`, `PaySalaryRequest`, `StoreEmployeeRequest`, `UpdateSettingsRequest`
- User: `StoreProductionRequest`, `UpdatePasswordRequest`

## Yang tidak diubah (sengaja)
- Skema database
- Alur bisnis (kas, verifikasi, gaji, dll.)
- Desain UI / CSS
- Tidak menambah package baru
- Tidak memecah service menjadi banyak class (hindari over-engineering)

## Cara verifikasi
```bash
cd KonFin-App
composer install
php artisan test
./vendor/bin/pint --test
./vendor/bin/phpstan analyse  # jika larastan dikonfigurasi
php artisan serve
```

## Tahap berikutnya (Tahap 3)
- Audit Blade components & sisa inline style
- Rapikan CSS mati
- Pastikan tidak ada logika bisnis di JS
