<?php
// Konfigurasi database
$host = "localhost";   // server MySQL
$user = "root";        // default user XAMPP/Laragon
$pass = "";            // default password kosong
$db   = "auth_db";     // nama database yang tadi dibuat

// Buat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Kalau berhasil, bisa dipakai di file lain
?>