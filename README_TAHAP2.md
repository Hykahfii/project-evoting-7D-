# E-Voting OSIS (Mini-SaaS + QRIS + Token 1x Pakai) — Tahap 2 (Panel Admin & Panitia Drezoc)

Paket ini berisi seluruh file **Tahap 2** untuk Panel Dashboard **Panitia** & **Super Admin** (template Drezoc) tanpa menimpa file CSS, foto paslon, `.env`, atau `vendor/` lokalmu.

## Cara Install di macOS (Laravel Herd)

```bash
cd ~/Herd/evoting7D
cp -Rf ~/Downloads/evoting7D_saas_tahap2/* ./
php artisan optimize:clear
php artisan serve
```

> Catatan: Tidak perlu menjalankan `migrate:fresh` lagi jika Tahap 1 sudah dimigrasikan, karena Tahap 2 menggunakan skema database yang sama.

## Fitur Utama Tahap 2
1. **Dashboard Role-Aware (`/admin-dashboard`):**
   - **Panitia (`panitia@osis.sch.id`):** Banner kuota Paket A/B, tombol Upgrade ke Paket B saat kuota penuh, salin **Token Panitia**, 4 KPI suara, dan rekapitulasi real-time.
   - **Super Admin (`superadmin@evoting.id`):** Total pendapatan QRIS, transaksi pending + tombol 1-klik **Verifikasi Lunas**, dan ringkasan seluruh sekolah aktif.
2. **Kelola Paslon (`/admin/paslon`):** CRUD lengkap + upload/pilih foto + **penguncian kuota otomatis** (Paket A maks 4 Paslon, Paket B maks 6 Paslon).
3. **Kelola Token Peserta (`/admin/tokens`):** Generate token massal & satuan (1x pakai) dengan **penguncian kuota otomatis** (Paket A maks 10, Paket B maks 20), kelola **Token Panitia** (berkali-kali pakai), serta **Export CSV**.
4. **Verifikasi QRIS & Kelola Paket (`/admin/transaksi`):** Super Admin bisa verifikasi/batalkan transaksi QRIS dan ubah harga/kuota paket; Panitia bisa melihat riwayat invoice & upgrade paket.
5. **Pengaturan Jadwal (`/admin/pengaturan`):** Ubah judul pemilihan, sekolah, periode, jadwal buka/tutup, dan status aktif.
