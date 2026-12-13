<img width="250" height="550" alt="Halaman Bendahara" src="https://github.com/user-attachments/assets/74736007-a049-483f-b136-484328087156" /> <img width="250" height="550" alt="Halaman Anggota" src="https://github.com/user-attachments/assets/900cfee5-d1c3-4e7b-97d1-b5407eccef03" />

# 🌿 KomuniKas — Sistem Kas Organisasi Modern

![KomuniKas Banner](https://img.shields.io/badge/Status-Siap%20Produksi-success?style=for-the-badge) ![PHP](https://img.shields.io/badge/PHP-8.2-blue?style=for-the-badge&logo=php) ![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.7-red?style=for-the-badge) ![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple?style=for-the-badge&logo=bootstrap)

**KomuniKas** adalah aplikasi manajemen keuangan (kas) berbasis web yang dirancang untuk memodernisasi cara komunitas mengelola uang. Tidak perlu lagi buku kas fisik atau _spreadsheet_ yang berantakan. Semua pencatatan, penagihan, hingga pembayaran dilakukan secara otomatis dan transparan.

---

## 👥 Untuk Pengguna (Pengurus & Anggota Komunitas)

_Apakah Anda pengurus RT/RW, Karang Taruna, Koperasi, atau Organisasi Sosial? KomuniKas adalah solusi tepat untuk Anda._

### Mengapa Harus Pakai KomuniKas?

Bayangkan memiliki seorang **asisten keuangan digital**. Anda tidak perlu lagi menagih uang kas secara manual atau mencatat transferan satu per satu.

- 💳 **Pembayaran Praktis (QRIS, VA, dll):** Anggota dapat membayar iuran langsung dari HP (GoPay, OVO, DANA, BCA, dll) melalui _Pop-up_ Midtrans tanpa perlu keluar dari aplikasi.
- 📱 **Login Cepat Tanpa Email:** Baik Anggota maupun Bendahara cukup login menggunakan **ID Anggota** dan **PIN (6 Angka)**. Bendahara dan Anggota bisa mengganti PIN-nya kapan saja secara mandiri.
- 💬 **Notifikasi WhatsApp Otomatis:**
  - Anggota akan dapat pesan WA _"Pembayaran Berhasil"_ setelah bayar.
  - Bendahara akan dapat _"Alert"_ di WA setiap kali ada uang masuk. Uang masuk langsung ketahuan tanpa harus buka aplikasi!
- 📊 **Laporan Otomatis & Rapi:** Tidak perlu hitung manual. Laporan bulanan dan per-anggota sudah tersedia otomatis dan siap di-_download_ ke PDF atau Excel.
- 🕵️ **Transparan:** Bendahara bisa memantau semua tagihan dan pembayaran. Anggota bisa cek status tunggakannya sendiri kapan saja.

---

## 💻 Untuk Pengguna Teknis (Developer & IT)

_Bagian ini ditujukan untuk Anda yang ingin melakukan instalasi, kustomisasi, atau deploy ke server._

### Arsitektur & Tech Stack

- **Framework:** CodeIgniter 4.7 (PHP 8.2+)
- **Database:** MySQL / MariaDB
- **Frontend:** Bootstrap 5.3, Chart.js, Bootstrap Icons
- **Integrasi Payment Gateway:** Midtrans Snap (Pop-up Checkout)
- **Integrasi WA:** Fonnte API
- **Library Tambahan:** DomPDF (Export PDF), PhpSpreadsheet (Export Excel)

### Fitur Teknis Unggulan

1.  **Unified Login System:** Satu pintu login (`/login`). Sistem mendeteksi secara otomatis apakah ID yang dimasukkan terdaftar sebagai Bendahara (di tabel `users`) atau Anggota biasa.
2.  **Hybrid Payment Status (Fallback):** Menggunakan **Webhook** (real-time) + **AJAX Polling** (cadangan) ke Midtrans. Jika webhook gagal masuk (misal saat testing di localhost/ngrok), sistem tetap akan memaksa update status setelah pop-up ditutup.
3.  **Idempotency:** Mencegah duplikasi data pembayaran jika notifikasi/webhook terkirim lebih dari sekali.
4.  **Dynamic Theme & PWA:** Nama aplikasi, logo, dan warna tema diambil dari database. Mendukung PWA (bisa di-install ke _Home Screen_ HP).

### 🚀 Cara Instalasi (Local Development)

1.  **Clone Repositori**

    ```bash
    git clone https://github.com/username/komunikas.git
    cd komunikas
    ```

2.  **Install Dependensi**

    ```bash
    composer install
    ```

3.  **Konfigurasi Environment**
    Salin `.env.example` ke `.env`, lalu sesuaikan koneksi database & `app.baseURL`:

    ```ini
    database.default.database = komunikas
    database.default.username = root
    database.default.password =
    app.baseURL = 'http://localhost:8080/'
    ```

4.  **Setup Database**
    - Buat database baru bernama `komunikas`.
    - Import file `dummy-data.sql` (ada di dalam repositori) ke database tersebut untuk membuat tabel sekaligus mengisi data dummy.

5.  **Jalankan Server**
    ```bash
    php spark serve
    ```
    Akses di browser: `http://localhost:8080`

### 🔐 Kredensial Default (Testing)

| Role          | ID Anggota   | PIN      | Keterangan          |
| :------------ | :----------- | :------- | :------------------ |
| **Bendahara** | `3922550047` | `123456` | Akses Penuh (Admin) |
| **Anggota**   | `3922550010` | `123456` | Akses Biasa         |

---

## ⚙️ Kustomisasi (Untuk Bendahara)

Setelah login sebagai Bendahara, masuk ke menu **Pengaturan**. Di sana Anda bisa:

- Mengubah Nama Organisasi & Logo.
- Mengubah Tema Warna.
- Memasukkan **Midtrans Server Key & Client Key** (dari dashboard Midtrans).
- Memasukkan **Token Fonnte** (dari dashboard Fonnte).
- Mengatur Nomor WhatsApp Penerima Notifikasi.

---

## 🤝 Kontribusi & Lisensi

Proyek ini dibuat untuk tujuan sosial dan membantu komunitas. Jika Anda ingin berkontribusi, silakan fork repositori ini dan buat Pull Request.
Dirilis di bawah lisensi **MIT** — bebas digunakan dan dimodifikasi.

**Dibuat dengan ❤️ untuk tata kelola kas yang lebih transparan.**
