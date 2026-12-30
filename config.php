<?php
// Pengaturan koneksi database MySQL
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_absensi";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Gunakan charset utf8mb4 agar sesuai dengan tabel database
mysqli_set_charset($conn, "utf8mb4");
