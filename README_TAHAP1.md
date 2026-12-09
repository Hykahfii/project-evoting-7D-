# E-Voting OSIS (Mini-SaaS + QRIS + Token 1x Pakai) — Tahap 1

Paket ini berisi seluruh file **Tahap 1** (Database Schema, Models, Middleware, Seeder, Controllers, Routes, dan Landing Views) tanpa menimpa `public/landing/css/style.css`, foto `paslon1.jpg`–`paslon8.jpg`, `logo.png`, `.env`, atau `vendor/` milik proyek lokalmu.

## Cara Install di macOS (Laravel Herd)

```bash
# 1. Masuk ke folder proyek Laravel kamu
cd ~/Herd/evoting7D

# 2. Salin seluruh isi folder hasil ekstrak ke proyek (tidak menimpa .env, vendor, style.css, foto paslon)
cp -Rf ~/Downloads/evoting7D_saas_tahap1/* ./

# 3. Jalankan migrasi ulang + isi data demo otomatis
php artisan migrate:fresh --seed

# 4. Bersihkan cache view & route
php artisan optimize:clear

# 5. Jalankan server (atau langsung buka lewat Herd)
php artisan serve
```

## Akun & Token Demo untuk Uji Coba

### 1. Akun Login Panitia & Super Admin (`/login-panitia`)
- **Panitia Aktif (Sudah Beli Paket A — SMA Nusantara)**
  - Email: `panitia@osis.sch.id`
  - Password: `password`
- **Panitia Baru (Belum Beli Paket — cocok untuk uji checkout QRIS)**
  - Email: `panitiabaru@osis.sch.id`
  - Password: `password`
- **Super Admin**
  - Email: `superadmin@evoting.id`
  - Password: `password`

### 2. Kode Token Ruang Pemilihan (`/masuk-peserta`)
- **Token Peserta 1x Pakai (Belum Dipakai — Siap Voting):**
  `OSIS-001`, `OSIS-002`, `OSIS-003`, `OSIS-004`, `OSIS-005`
- **Token Peserta Sudah Dipakai (Untuk Uji Penolakan Double-Vote):**
  `OSIS-006`, `OSIS-007`, `OSIS-008`, `OSIS-009`, `OSIS-010`
- **Token Panitia (Berkali-kali Pakai — Mode Pratinjau):**
  `PANITIA-OSIS2026`
