<div align="center">
  <img width="250" height="550" alt="Dashboard Anggota" src="https://github.com/user-attachments/assets/25ef0458-e83f-400c-8204-308fbd7800c1" />
  <img width="250" height="550" alt="Dashboard Bendahara" src="https://github.com/user-attachments/assets/e81847d1-460d-494a-a6ba-4693e6cae260" />
</div>

<h1 align="center">🌿 KomuniKas — Sistem Kas Organisasi Modern</h1>

<p align="center">
  <img src="https://img.shields.io/badge/Status-Siap%20Produksi-success?style=for-the-badge" alt="Status">
  <img src="https://img.shields.io/badge/PHP-8.2-blue?style=for-the-badge&logo=php" alt="PHP">
  <img src="https://img.shields.io/badge/CodeIgniter-4.7-red?style=for-the-badge" alt="CodeIgniter">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-purple?style=for-the-badge&logo=bootstrap" alt="Bootstrap">
</p>

**KomuniKas** adalah aplikasi manajemen keuangan (kas) berbasis web yang dirancang untuk memodernisasi cara komunitas mengelola uang. Tidak perlu lagi buku kas fisik atau _spreadsheet_ yang berantakan. Semua pencatatan, penagihan, hingga pembayaran dilakukan secara otomatis dan transparan.

---

## ⚠️ PENTING: Informasi File Database

Demi alasan keamanan dan privasi, **file database (`komunikas.sql`)** serta file konfigurasi sensitif lainnya **TIDAK disertakan** di dalam repositori publik ini. jika Anda ingin mencoba aplikasi ini, membutuhkan struktur database, atau ingin menggunakan jasa pembuatan/pemasangan, silakan hubungi pengembang:

📱 **WhatsApp:** [Al Hikam Abdul Madjid](https://wa.me/6285117427423)

---

## 👥 Panduan Pengguna: Untuk Anggota Komunitas

Sebagai anggota, Anda tidak perlu lagi bertanya "Saya sudah bayar belum ya?". Semua transparan dan bisa dicek langsung dari HP Anda.

### 🚀 Cara Pakai (Anggota)
1. **Login:** Buka aplikasi, masukkan **ID Anggota** dan **PIN 6 Angka**.
2. **Cek Tagihan:** Di halaman Dashboard, Anda langsung bisa melihat berapa yang harus dibayar dan sudah dibayar.
3. **Bayar Praktis:** Klik tombol **Bayar** pada tagihan. Akan muncul _pop-up_ pembayaran resmi.
4. **Pilih Metode:** Anda bisa bayar pakai **QRIS** (GoPay, OVO, Dana, dll) atau **Virtual Account** (BCA, Mandiri, dll).
5. **Selesai:** Setelah bayar, status tagihan otomatis berubah jadi **LUNAS** dan Anda akan menerima notifikasi WhatsApp sebagai bukti pembayaran sah.

### ✨ Keunggulan untuk Anggota
- 💳 **Bebas Pilih Metode:** Mau pakai e-wallet atau m-banking? Semua bisa.
- 📱 **Bisa dari Mana Saja:** Tidak perlu install aplikasi tambahan, cukup buka browser HP.
- 🔔 **Notifikasi WA:** Dapat pesan WhatsApp otomatis setiap kali pembayaran sukses.
- 🕵️ **Transparan:** Anda bisa melihat riwayat pembayaran Anda sendiri kapan saja.
- 🔐 **Aman:** Anda bisa mengganti PIN Anda sendiri secara mandiri melalui menu "Ubah PIN".

---

## 💼 Panduan Pengguna: Untuk Bendahara (Pengurus)

Sebagai Bendahara, Anda adalah pusat kendali. Aplikasi ini memangkas pekerjaan administratif Anda dari berjam-jam menjadi hitungan detik.

### 🚀 Cara Pakai (Bendahara)
1. **Login Anggota:** Gunakan **ID Anggota** Anda sendiri dan **PIN** Anda.
2. **Akses Cepat:** Di Dashboard, Anda akan melihat tombol pintas: *Kelola Anggota, Kelola Tagihan, Riwayat Bayar, dan Rekap Laporan*.
3. **Buat Tagihan (Massal/Satuan):** 
   - Klik *Kelola Tagihan* > *Buat Tagihan*.
   - Masukkan nama tagihan (misal: "Iuran Kas Desember"), nominal, dan tanggal jatuh tempo.
   - Pilih **Massal** jika ingin menagih semua anggota sekaligus dalam satu klik!
4. **Pantau Uang Masuk:** Klik *Riwayat Bayar* untuk melihat siapa saja yang sudah membayar secara *real-time*.
5. **Cetak Laporan:** Klik *Rekap Laporan*, pilih bulan/tahun, lalu unduh laporan dalam format **PDF** atau **Excel** untuk dilaporkan ke Ketua.
6. **Atur Aplikasi:** Buka menu *Pengaturan* untuk mengganti Logo Organisasi, Nama Organisasi, Warna Tema, serta memasukkan kredensial Midtrans & Fonnte.

### ✨ Keunggulan untuk Bendahara
- ⚡ **Otomatisasi Penagihan:** Tidak perlu tagih manual. Sistem otomatis mencatat siapa yang lunas dan belum.
- 📊 **Laporan 1 Klik:** Tidak perlu hitung manual di Excel. Ekspor laporan keuangan rapi dalam sekejap.
- 💬 **Alert WhatsApp:** Setiap ada anggota yang membayar, HP Anda akan langsung berbunyi notifikasi "Uang Masuk".
- 🎨 **Tampilan Dinamis:** Anda bisa mengganti logo dan warna aplikasi sesuai identitas organisasi Anda langsung dari HP.
- 🔒 **Keamanan Data:** Hanya Anda (Bendahara) yang bisa menambah, mengedit, atau menghapus data. Anggota hanya bisa melihat.
- 👥 **Manajemen Anggota:** Import data anggota dari Excel/CSV dengan mudah. Nonaktifkan anggota jika sudah tidak aktif.

---

## 💻 Untuk Pengguna Teknis (Developer & IT)

_Bagian ini ditujukan untuk developer yang ingin melakukan instalasi atau kustomisasi._

### Arsitektur & Tech Stack
- **Framework:** CodeIgniter 4.7 (PHP 8.2+)
- **Database:** MySQL / MariaDB
- **Frontend:** Bootstrap 5.3, Chart.js, Bootstrap Icons
- **Integrasi Payment Gateway:** Midtrans Snap (Pop-up Checkout)
- **Integrasi WA:** Fonnte API
- **Library Tambahan:** DomPDF, PhpSpreadsheet, Midtrans-PHP.

### Fitur Teknis Unggulan
1.  **Unified Login System:** Satu pintu login (`/login`). Sistem mendeteksi secara otomatis apakah ID yang dimasukkan terdaftar sebagai Bendahara atau Anggota biasa.
2.  **Hybrid Payment Status (Fallback):** Menggunakan **Webhook** (real-time) + **AJAX Polling** (cadangan) ke Midtrans. Jika webhook gagal masuk di localhost/ngrok, sistem memaksa update status setelah pop-up ditutup.
3.  **Idempotency:** Mencegah duplikasi data pembayaran jika notifikasi/webhook terkirim lebih dari sekali.
4.  **Dynamic Theme & PWA:** Nama aplikasi, logo, dan warna tema diambil dari database. Mendukung PWA.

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
    - **Hubungi pengembang via WhatsApp (tertera di atas)** untuk mendapatkan file `database.sql` dan import ke phpMyAdmin.

5.  **Jalankan Server**
    ```bash
    php spark serve
    ```
    Akses di browser: `http://localhost:8080`

### 🔐 Kredensial Default (Testing)
| Role | ID Anggota | PIN | Keterangan |
| :--- | :--- | :--- | :--- |
| **Bendahara** | `3922550047` | `123456` | Akses Penuh (Bendahara) |
| **Anggota** | `3922550010` | `123456` | Akses Biasa |

---

## 🤝 Kontribusi & Lisensi
Proyek ini dibuat untuk tujuan sosial dan membantu komunitas. Jika Anda ingin berkontribusi, silakan fork repositori ini dan buat Pull Request.
Dirilis di bawah lisensi **MIT** — bebas digunakan dan dimodifikasi.

**Dibuat dengan ❤️ untuk tata kelola kas yang lebih transparan.**
