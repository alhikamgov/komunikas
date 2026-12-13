# 📋 PROJECT CONTEXT: KomuniKas (Final Version)

Dokumen ini adalah "Single Source of Truth" untuk proyek **KomuniKas**. Jika Anda (AI) membaca dokumen ini, pahami arsitektur, aturan bisnis, dan status terkini dari proyek ini. Jangan menyarankan fitur yang sudah dihapus atau mengubah alur yang sudah stabil.

## 1. 🎯 Ringkasan Proyek

- **Nama Aplikasi:** KomuniKas
- **Tujuan:** Aplikasi manajemen kas (keuangan) untuk komunitas/organisasi.
- **Lingkungan:** XAMPP (Localhost) - PHP 8.2.12, MySQL/MariaDB.
- **Direktori Proyek:** `C:\xampp\htdocs\komunikas`
- **Database Name:** `komunikas`
- **Timezone:** `Asia/Jakarta` (di-set di `app/Config/App.php`).

## 2. 🛠️ Tech Stack & Dependensi

- **Framework:** CodeIgniter 4.7.7
- **Frontend:** Bootstrap 5.3, Bootstrap Icons, Chart.js, Poppins Font.
- **Library Composer:** `dompdf/dompdf`, `phpoffice/phpspreadsheet`, `midtrans/midtrans-php`.
- **Payment Gateway:** Midtrans Snap (Pop-up Checkout).
- **WhatsApp Gateway:** Fonnte API.
- **Pagination:** Custom Bootstrap 5 view (`app/Views/Pager/bootstrap5.php`), default per halaman: 10.

## 3. 👥 Role & Hak Akses

Hanya ada **2 Role** (Role Ketua sudah dihapus total):

1.  **Bendahara (Admin):** Full akses (CRUD Anggota, Tagihan, Laporan, Pengaturan). Terhubung dengan data Anggota (bisa bayar tagihan sendiri).
2.  **Anggota:** Hanya bisa melihat tagihan pribadi dan melakukan pembayaran.

### A. Login System (Unifikasi)

- **Satu Halaman Login:** `/login`.
- **Input:** ID Anggota (Angka) + PIN (6 Angka).
- **Logika Auth:** Sistem mencari `id_anggota` ke tabel `anggota`. Jika PIN cocok (`password_verify`), sistem mengecek apakah ID tersebut ada di tabel `users` (sebagai Bendahara) atau tidak. Jika ada, set session `bendahara_id`. Jika tidak, set session `anggota_id` biasa.
- **Tidak ada login pakai Email/Password lagi.**

## 4. 🗄️ Skema Database (Tabel Utama)

- `users`: Hanya menyimpan `id`, `anggota_id`, `role` (enum: 'bendahara'), `timestamps`. (Data nama, email, password DIHAPUS).
- `anggota`: Data anggota (id_anggota, nama, tgl_lahir, `pin` (hash), no_wa, email, status).
- `tagihan`: Data tagihan (order_id, nominal, nominal_terbayar, status: unpaid/partial/paid/overdue).
- `pembayaran`: Transaksi Midtrans (order_id, nominal, `snap_token`, status: pending/success/failed/expired).
- `pengaturan`: Key-value (nama_organisasi, tema, `midtrans_server_key`, `midtrans_client_key`, `fonnte_token`).
- `notifikasi_log`: Log pengiriman WA.
- `login_attempts`: Keamanan rate-limit login (maks 5x salah).

## 5. ⚙️ Alur Bisnis Krusial

### A. Pembayaran Midtrans (Hybrid Approach)

Karena webhook Midtrans sering gagal masuk di localhost/ngrok, sistem menggunakan **Hybrid**:

1.  Anggota klik "Bayar" -> Sistem memanggil `PembayaranAjax` -> Mendapatkan `snap_token` -> Frontend memunculkan Pop-up Midtrans (`snap.pay`).
2.  Jika berhasil, event `onClose` memicu fungsi JavaScript untuk **Polling** (mengecek status berulang kali) ke endpoint `/anggota/pembayaran/check/{order_id}`.
3.  Endpoint `check` akan menanyakan langsung ke API Midtrans (`Transaction::status()`). Jika status `settlement`, panggil `PembayaranModel::markSuccess()`.
4.  `markSuccess()` bersifat **Idempotent** (aman dari duplikasi data) dan menambahkan nominal terbayar ke tagihan.

### B. Aturan Pembayaran

- **Wajib Lunas:** Tidak ada sistem cicilan. Anggota harus membayar sebesar sisa tagihan (nilai nominal di form terkunci/readonly).
- **Status Tagihan:** Setelah pembayaran sukses, status tagihan otomatis berubah menjadi `paid` (Lunas).

### C. Notifikasi WhatsApp (Fonnte)

Dipicu **HANYA** setelah pembayaran sukses (`markSuccess`):

1.  WA dikirim ke Anggota (konfirmasi lunas).
2.  WA dikirim ke Bendahara (alert uang masuk).

## 6. 🗑️ Fitur yang SUDAH DIHAPUS (Jangan Disarankan Lagi!)

1.  **Role Ketua:** Dihapus total.
2.  **Halaman Publik / Landing Page:** Rute `/` langsung redirect ke `/login`.
3.  **Log Aktivitas:** Tabel, Model, dan View dihapus.
4.  **Kas Besar:** Fitur dibatalkan.
5.  **DOKU Payment Gateway:** Diganti total dengan Midtrans. File `DokuService.php` dan `Webhook/Doku.php` dihapus.
6.  **Cicilan / Partial Payment:** Dihapus. Pembayaran harus lunas.
7.  **Login via Email:** Dihapus. Login hanya pakai ID Anggota + PIN.
8.  **Library Jokul Checkout (DOKU):** Dihapus.

## 7. 🔐 Kredensial Testing (Dummy Data)

- **Bendahara:** ID `3922550047` / PIN `123456`
- **Anggota:** ID `3922550010`, `3922550011`, dll / PIN `123456`

## 8. 📂 Struktur Folder Penting

- `app/Controllers/Auth.php` (Login terpadu ID + PIN).
- `app/Controllers/Anggota/PembayaranAjax.php` (Generate Snap Token Midtrans).
- `app/Controllers/Anggota/Pembayaran.php` (Polling Fallback & Finish Redirect).
- `app/Controllers/Webhook/Midtrans.php` (Penerima webhook Midtrans).
- `app/Libraries/MidtransService.php` (API wrapper Midtrans).
- `app/Libraries/WaService.php` (API wrapper Fonnte).
- `app/Models/PembayaranModel.php` (Logika `markSuccess` & trigger WA).
- `app/Views/Pager/bootstrap5.php` (Custom tombol pagination).

## 9. ⚠️ Aturan Koding untuk AI

1.  **Jangan pakai `$this->db->table()` langsung di Controller.** Selalu gunakan Model.
2.  **Gunakan `status_badge($status)`** untuk menampilkan status tagihan.
3.  **Gunakan `rupiah($nominal)`** untuk format mata uang.
4.  **Desain UI:** Gunakan tema warna CSS variables (`var(--primary)`).
5.  **Tabel Responsif:** Bungkus tabel dengan `<div class="table-responsive">` dan gunakan `text-nowrap`.
6.  **Jangan pernah** menyarankan penggunaan DOKU atau sistem cicilan lagi.
