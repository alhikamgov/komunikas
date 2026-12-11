<div align="center">

# 🌿 KomuniKas

**Sistem Kas Organisasi yang Modern & Transparan**

![Status](https://img.shields.io/badge/Status-Siap%20Produksi-success?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-8.2-blue?style=for-the-badge&logo=php)
![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.7-red?style=for-the-badge)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple?style=for-the-badge&logo=bootstrap)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

</div>

KomuniKas adalah aplikasi manajemen keuangan (kas) berbasis web yang dirancang untuk memodernisasi cara komunitas mengelola uang. Tidak perlu lagi buku kas fisik atau spreadsheet yang berantakan. Pencatatan, penagihan, hingga pembayaran dilakukan secara otomatis dan transparan.

## 📑 Daftar Isi

- [Untuk Pengguna](#-untuk-pengguna-pengurus--anggota-komunitas)
- [Untuk Developer](#-untuk-developer--it)
- [Cara Instalasi](#-cara-instalasi-local-development)
- [Kredensial Default](#-kredensial-default-testing)
- [Kustomisasi](#️-kustomisasi-untuk-admin)
- [Kontribusi & Lisensi](#-kontribusi--lisensi)

---

## 👥 Untuk Pengguna (Pengurus & Anggota Komunitas)

Apakah Anda pengurus RT/RW, Karang Taruna, Koperasi, atau organisasi sosial? KomuniKas adalah solusi yang tepat untuk Anda.

### Mengapa Harus Pakai KomuniKas?

Bayangkan memiliki seorang asisten keuangan digital. Anda tidak perlu lagi menagih uang kas secara manual atau mencatat transferan satu per satu.

| Fitur                               | Penjelasan                                                                                                                                                   |
| ----------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| 📱 **Pembayaran Praktis (QRIS)**    | Anggota cukup scan QRIS dari HP (GoPay, OVO, DANA, m-Banking) untuk membayar iuran. Tidak perlu kirim bukti transfer manual!                                 |
| 💸 **Bisa Dicicil**                 | Anggota yang belum sanggup bayar lunas bisa mencicil. Status tagihan otomatis berubah: `Belum Bayar` → `Sebagian` → `Lunas`.                                 |
| 💬 **Notifikasi WhatsApp Otomatis** | Anggota mendapat pesan WA "Pembayaran Berhasil" setelah membayar. Bendahara & Ketua mendapat _alert_ WA setiap ada uang masuk, tanpa harus membuka aplikasi. |
| 📊 **Laporan Otomatis & Rapi**      | Laporan bulanan dan per-anggota tersedia otomatis, siap diunduh dalam format PDF atau Excel.                                                                 |
| 🕵️ **Transparan**                   | Ketua dapat memantau semua arus kas (hanya lihat, tidak bisa mengubah). Anggota dapat mengecek status tunggakannya sendiri kapan saja.                       |

---

## 💻 Untuk Developer & IT

Bagian ini ditujukan bagi Anda yang ingin melakukan instalasi, kustomisasi, atau deploy ke server.

### Arsitektur & Tech Stack

| Komponen             | Teknologi                                          |
| -------------------- | -------------------------------------------------- |
| **Framework**        | CodeIgniter 4.7 (PHP 8.2+)                         |
| **Database**         | MySQL / MariaDB                                    |
| **Frontend**         | Bootstrap 5.3, Chart.js, Bootstrap Icons           |
| **Payment Gateway**  | DOKU (QRIS Checkout & Webhook)                     |
| **WhatsApp API**     | Fonnte                                             |
| **Library Tambahan** | DomPDF (export PDF), PhpSpreadsheet (export Excel) |

### Fitur Teknis Unggulan

- **Multi-Role Auth**: pemisahan session dan hak akses yang ketat untuk Bendahara, Ketua, dan Anggota.
- **Hybrid Payment Status**: menggunakan Webhook (real-time) + Polling Fallback (via AJAX) agar status pembayaran DOKU tetap akurat meski webhook gagal masuk di lingkungan lokal/sandbox.
- **Secure API Integration**: verifikasi _HMAC-SHA256 Signature_ pada webhook DOKU untuk mencegah manipulasi data.
- **Idempotency**: mencegah duplikasi data pembayaran/penambahan saldo jika notifikasi DOKU terkirim lebih dari sekali.
- **Dynamic Theme**: warna aplikasi dan logo dapat diubah langsung via database tanpa mengubah source code CSS.

---

## 🚀 Cara Instalasi (Local Development)

### Prasyarat

- PHP 8.2 atau lebih baru
- Composer
- MySQL / MariaDB

### Langkah-langkah

**1. Clone repositori**

```bash
git clone https://github.com/username/komunikas.git
cd komunikas
```

**2. Install dependensi**

```bash
composer install
```

**3. Konfigurasi environment**

Salin `.env.example` ke `.env`, lalu sesuaikan koneksi database dan `app.baseURL`:

```bash
cp .env.example .env
```

```ini
database.default.database = komunikas
database.default.username = root
database.default.password =
app.baseURL = 'http://localhost:8080/'
```

**4. Setup database**

1. Buat database baru bernama `komunikas`.
2. Import file `dummy-data.sql` (ada di dalam repositori) ke database tersebut.

> [!NOTE]
> Jika tabel `login_attempts` atau `webhook_log` error/tidak ada, pastikan file SQL sudah dijalankan hingga tuntas.

**5. Jalankan server**

```bash
php spark serve
```

Akses di browser: <http://localhost:8080>

---

## 🔐 Kredensial Default (Testing)

| Role      | Email / ID            | Password / Tgl Lahir |
| --------- | --------------------- | -------------------- |
| Bendahara | `bendahara@kas.local` | `bendahara123`       |
| Ketua     | `ketua@kas.local`     | `ketua123`           |
| Anggota   | `3922550047`          | `2002-09-16`         |

> [!WARNING]
> Kredensial di atas hanya untuk **testing lokal**. Jangan gunakan data ini di server produksi. Hapus atau ganti semua akun dummy dan password sebelum deploy.

---

## ⚙️ Kustomisasi (Untuk Admin)

Setelah login sebagai **Bendahara**, buka menu **Pengaturan**. Di sana Anda dapat:

- Mengubah Nama Organisasi & Logo.
- Mengubah Tema Warna (Primary, Dark, Secondary).
- Memasukkan **DOKU Client ID & Secret Key** (dari dashboard DOKU).
- Memasukkan **Token Fonnte** (dari dashboard Fonnte).
- Mengatur Nomor WhatsApp Penerima Notifikasi.

---

## 🤝 Kontribusi & Lisensi

Proyek ini dibuat untuk tujuan sosial dan membantu komunitas. Jika Anda ingin berkontribusi:

1. Fork repositori ini.
2. Buat branch fitur (`git checkout -b fitur/nama-fitur`).
3. Commit perubahan Anda (`git commit -m "Tambah fitur ..."`).
4. Push ke branch (`git push origin fitur/nama-fitur`).
5. Buat Pull Request.

Dirilis di bawah lisensi **MIT**, bebas digunakan dan dimodifikasi.

---

<div align="center">

Dibuat dengan ❤️ untuk tata kelola kas yang lebih transparan.

</div>
