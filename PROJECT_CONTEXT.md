# 📋 PROJECT CONTEXT: KomuniKas

Dokumen ini adalah "Single Source of Truth" untuk proyek **KomuniKas**. Jika Anda (AI) membaca dokumen ini, pahami arsitektur, aturan bisnis, dan status terkini dari proyek ini. Jangan menyarankan fitur yang sudah dihapus atau mengubah alur yang sudah stabil.

## 1. 🎯 Ringkasan Proyek

- **Nama Aplikasi:** KomuniKas
- **Tujuan:** Aplikasi manajemen kas (keuangan) untuk komunitas/organisasi (RT/RW, Karang Taruna, Koperasi, dll).
- **Lingkungan:** XAMPP (Localhost) - PHP 8.2.12, MySQL/MariaDB.
- **Direktori Proyek:** `C:\xampp\htdocs\komunikas`
- **Database Name:** `komunikas`
- **Timezone:** `Asia/Jakarta` (di-set di `app/Config/App.php`).

## 2. 🛠️ Tech Stack & Dependensi

- **Framework:** CodeIgniter 4.7.7
- **Frontend:** Bootstrap 5.3, Bootstrap Icons, Chart.js, Poppins Font.
- **Library Composer:** `dompdf/dompdf`, `phpoffice/phpspreadsheet`.
- **Payment Gateway:** DOKU Checkout API (QRIS).
- **WhatsApp Gateway:** Fonnte API.
- **Pagination:** Custom Bootstrap 5 view (`app/Views/Pager/bootstrap5.php`), default per halaman: 10 (Dashboard Ketua: 5).

## 3. 👥 Role & Hak Akses

1.  **Bendahara (Admin):** Full akses (CRUD Anggota, Tagihan, Laporan, Pengaturan).
2.  **Ketua (Pengawas):** Read-Only (Hanya bisa melihat Dashboard, Anggota, Tagihan, Laporan). Tidak bisa mengubah/menghapus data.
3.  **Anggota:** Login menggunakan `id_anggota` (8-16 digit) + `PIN` (6 angka). Bisa melihat tagihan pribadi dan melakukan pembayaran QRIS, Anggota dapat mengganti PIN-nya sendiri melalui menu "Ubah PIN".
    - _Login Pengurus (Bendahara & Ketua) digabung dalam satu halaman `/login`._

## 4. 🗄️ Skema Database (Tabel Utama)

- `users`: Data Bendahara & Ketua (password di-hash).
- `anggota`: Data anggota (id_anggota, nama, tgl_lahir, pin, no_wa, dll).
- `tagihan`: Data tagihan (order_id, nominal, nominal_terbayar, status: unpaid/partial/paid/overdue).
- `pembayaran`: Transaksi DOKU (order_id, nominal, status: pending/success/failed/expired, payment_url, qr_string).
- `pengaturan`: Key-value store (nama_organisasi, tema warna, doku_client_id, fonnte_token, wa_bendahara, wa_ketua).
- `notifikasi_log`: Log pengiriman WA (tipe: pembayaran_sukses_anggota, pembayaran_sukses_admin).
- `webhook_log`: Log mentah payload dari DOKU.
- `login_attempts`: Keamanan rate-limit (maks 5x salah login).

## 5. ⚙️ Alur Bisnis Krusial

### A. Pembayaran DOKU (Hybrid Approach)

Karena webhook DOKU sering gagal masuk di lingkungan Sandbox/local, sistem menggunakan pendekatan **Hybrid**:

1.  Anggota klik "Bayar" -> Sistem buat transaksi DOKU -> Redirect ke `payment_url`.
2.  Jika Anggota membayar, DOKU mengirim **Webhook** ke `/webhook/doku`. Sistem memverifikasi signature HMAC-SHA256, lalu memanggil `PembayaranModel::markSuccess()`.
3.  **Polling Fallback:** Jika webhook gagal, halaman status Anggota melakukan _polling_ AJAX setiap 5 detik ke endpoint `check`. Endpoint ini akan menanyakan status langsung ke DOKU API, dan jika `SUCCESS`, akan memanggil `markSuccess()`.
4.  `markSuccess()` bersifat **Idempotent** (aman dari duplikasi data).

### B. Notifikasi WhatsApp (Fonnte)

Dipicu **HANYA** setelah pembayaran sukses (`markSuccess`):

1.  WA dikirim ke Anggota (konfirmasi lunas/sebagian).
2.  WA dikirim ke Bendahara & Ketua (alert uang masuk).
3.  Semua log dicatat di tabel `notifikasi_log`.

## 6. 🗑️ Fitur yang SUDAH DIHAPUS (Jangan Disarankan Lagi!)

1.  **Halaman Publik / Landing Page:** Rute `/` sekarang langsung redirect ke `/login`. File `Home.php` dan `Views/home/` sudah dihapus.
2.  **Log Aktivitas:** Tabel `activity_log`, `ActivityLogModel`, dan menu Log di sidebar sudah dihapus total.
3.  **Kas Besar:** Fitur pencatatan uang masuk/keluar manual sudah dibatalkan.
4.  **Menu Pembayaran Khusus Admin:** Bendahara/Ketua tidak punya menu "Pembayaran" terpisah. Data pembayaran hanya muncul di Riwayat Dashboard dan Detail Tagihan.
5.  **Grafik Pemasukan 6 Bulan:** Dihapus dari dashboard agar lebih ringkas. Dashboard hanya berisi 4 Stat Cards + Riwayat Pembayaran.

## 7. 🔐 Kredensial Testing (Dummy Data)

- **Bendahara:** `bendahara@kas.local` / `bendahara123`
- **Ketua:** `ketua@kas.local` / `ketua123`
- **Anggota:** ID `3922550047` / PIN `123456`

## 8. 📂 Struktur Folder Penting

- `app/Controllers/Auth.php` (Login terpadu Bendahara/Ketua).
- `app/Controllers/Anggota/Pembayaran.php` (Logika checkout & polling DOKU).
- `app/Controllers/Webhook/Doku.php` (Penerima webhook DOKU).
- `app/Libraries/DokuService.php` (API wrapper DOKU + HMAC Signature).
- `app/Libraries/WaService.php` (API wrapper Fonnte).
- `app/Models/PembayaranModel.php` (Berisi logika `markSuccess` & trigger WA).
- `app/Views/Pager/bootstrap5.php` (Custom tombol pagination).

## 9. ⚠️ Aturan Koding untuk AI

1.  **Jangan pakai `$this->db->table()` langsung di Controller.** Selalu gunakan Model (CodeIgniter 4 standar).
2.  **Selalu gunakan `status_badge($status)`** (dari `rupiah_helper.php`) untuk menampilkan status tagihan (Lunas, Sebagian, Jatuh Tempo, Belum Bayar).
3.  **Gunakan format Rupiah:** `rupiah($nominal)`.
4.  **Desain UI:** Gunakan tema warna CSS variables (`var(--primary)`, `var(--primary-dark)`, dll) agar mendukung fitur ganti tema dari menu Pengaturan.
5.  **Tabel Responsif:** Bungkus tabel dengan `<div class="table-responsive">` dan gunakan `text-nowrap` pada `<table>`.
