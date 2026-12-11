<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'komunikas';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Buat hash yang benar untuk 123456
$hash_benar = password_hash('123456', PASSWORD_BCRYPT);

// Update semua anggota
$conn->query("UPDATE anggota SET pin = '$hash_benar'");

echo "<h2>Berhasil!</h2>";
echo "<p>Seluruh PIN anggota telah di-reset menjadi: <b>123456</b></p>";
echo "<p>Hash yang digunakan: <code>{$hash_benar}</code></p>";
echo "<p style='color:red;'><b>PENTING: Hapus file fix_pin.php ini setelah selesai!</b></p>";
echo "<a href='/anggota/login'>Ke Halaman Login Anggota</a>";

$conn->close();
?>