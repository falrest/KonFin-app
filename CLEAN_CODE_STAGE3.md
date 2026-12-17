# Tahap 3 — Frontend Clean Code

**Proyek:** KonFin-App  
**Kompetisi:** Informind Fest Vol. 2 — Clean Code Web

## Ringkasan

| Area | Masalah | Perbaikan | Prinsip |
|------|---------|-----------|---------|
| Inline CSS | `style=` di kas & riwayat | Class utilitas `.field-end`, `.btn-row-start`, `.chip-link` | Separation of concerns |
| Toast | Markup toast di layout | Komponen `<x-toast />` | Reuse, SRP view |
| Layout base | Duplikasi toast markup | Memakai komponen | DRY |
| JS | Tanpa struktur jelas | Section comments; hanya UI (modal/toast/stepper) | KISS; bisnis di server |
| View composer | Magic string status | `Production::pending()` + enum | Konsisten dengan Stage 2 |
| Enum di Blade | Perbandingan panjang / rentan | `($model->status?->value ?? …) === '…'` | Readability |
| Filter produksi | Constant service di view | `ProductionStatus::*->value` | Single source of truth |
| `welcome.blade.php` | Scaffold Laravel tidak dipakai | Dihapus | YAGNI |
| Progress bar width | Inline `width:%` | **Dipertahankan** (nilai dinamis) | Praktis, tidak diganti JS |

## Komponen Blade (setelah Stage 3)

- `x-stat-card`, `x-progress-bar`, `x-bar-chart`, `x-budget-note`
- `x-empty-state`, `x-icon`, `x-status-badge`
- **`x-toast`** (baru)

## CSS

- Tidak mengubah identitas visual
- Ditambah utilitas kecil di akhir file
- Responsif & print rules tetap

## JavaScript

- Satu file: `public/js/konveksifin-ui.js`
- Tidak ada call API / logika gaji / otorisasi
- Validasi client hanya UX; validasi otoritatif di Form Request

## Yang tidak diubah

- Desain warna, tipografi, layout admin/user
- Alur modal bisnis
- Tidak menambah framework CSS/JS baru

## Verifikasi

```bash
cd KonFin-App
php artisan view:cache   # opsional
php artisan test
php artisan serve
```

Cek manual: login → dashboard admin (stat cards + chart) → kas (filter + modal) → verifikasi → user hasil kerja (stepper).
