# KonveksiFin – Migrasi Penuh ke Database Laravel

## Status: MIGRASI PENUH

Semua data bisnis sekarang disimpan di database SQLite (Laravel):

| Modul            | Status                          |
|------------------|---------------------------------|
| Login & session  | ✅ API + password hashed        |
| Karyawan         | ✅ users table                  |
| Produksi         | ✅ productions                  |
| Verifikasi       | ✅ API verify / reject          |
| Buku Kas         | ✅ transactions                 |
| Anggaran         | ✅ budgets                      |
| Gaji / Payroll   | ✅ salary_payments + hitung API |
| Aktivitas        | ✅ activities                   |
| Pengaturan       | ✅ settings (rates, nama)       |

Frontend (`store.js`) memakai cache memori yang diisi dari API. Mutasi (tambah/hapus/verifikasi) memanggil API lalu refresh cache.

## Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --force
php artisan db:seed --force
php artisan serve
```

Buka: http://127.0.0.1:8000/

## Akun demo

| Role     | Username  | Password |
|----------|-----------|----------|
| Admin    | admin     | admin123 |
| Karyawan | karyawan  | user123  |
| Karyawan | siti      | user123  |
| Karyawan | joko      | user123  |
| Karyawan | rina      | user123  |

## API (semua kecuali login butuh session auth)

- POST /api/login, /api/logout, GET /api/me
- GET/PUT /api/settings
- GET /api/employees
- GET/POST /api/transactions, DELETE /api/transactions/{code}
- GET/POST /api/budgets, DELETE /api/budgets/{code}
- GET/POST /api/production, POST .../verify, .../reject
- GET /api/payroll?period=, POST /api/payroll/pay
- GET /api/activities

## Catatan teknis

- Laravel 13: ideal PHP ≥ 8.4 (platform_check di-bypass untuk 8.3).
- CSRF dikecualikan untuk /api/* (session cookie same-origin).
- ID frontend memakai `code` string (t1, p3, …) agar kompatibel dengan UI lama.

## Perbaikan CSS/JS (path absolut)

Semua halaman HTML memakai path absolut:
- `/konveksifin/css/style.css`
- `/konveksifin/js/*.js`

Sehingga CSS dan JS selalu ter-load saat aplikasi dijalankan lewat:
```bash
php artisan serve
```
lalu buka **http://127.0.0.1:8000/** atau **http://127.0.0.1:8000/konveksifin/**

Jangan buka file HTML langsung (double-click / file://) — CSS & API tidak akan jalan.

## Troubleshooting 404 saat login

1. **Pastikan server jalan**
   ```bash
   php artisan serve
   ```
   Buka hanya: http://127.0.0.1:8000/konveksifin/login.html

2. **Jangan buka file HTML langsung** (file://) — API `/api/login` tidak ada di file lokal → 404.

3. **Jangan ketik GET di address bar** untuk `/api/login` — endpoint hanya menerima **POST** (status 405 jika GET).

4. **Cek Network (F12)**  
   - Request ke `/api/login` harus status **200**  
   - Request ke `/konveksifin/js/app.js` dan `store.js` harus **200**  
   Kalau JS 404, form submit tanpa JavaScript → 404.

5. **Setelah login** browser harus ke:
   - Admin: `/konveksifin/admin/dashboard.html`
   - Karyawan: `/konveksifin/user/dashboard.html`

6. Jalankan migrate + seed jika belum:
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   ```
