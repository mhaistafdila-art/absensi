<?php
// Proses tambah data siswa baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
    $nis    = trim($_POST['nis'] ?? '');
    $nama   = trim($_POST['nama'] ?? '');
    $jk     = $_POST['jk'] ?? 'L';
    $telp   = trim($_POST['telp'] ?? '');
    $kls    = trim($_POST['kls'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    // Validasi nilai jenis kelamin sesuai ENUM('L', 'P') di database
    if ($jk !== 'L' && $jk !== 'P') {
        $jk = 'L';
    }

    if ($nis === '' || $nama === '' || $telp === '') {
        $pesan = "NIS, Nama, dan No Telepon wajib diisi.";
        $tipe_pesan = "error";
    } else {
        $sql  = "INSERT INTO absensi (nis, nama, jk, telp, kls, alamat) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssss", $nis, $nama, $jk, $telp, $kls, $alamat);

        try {
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header("Location: index.php?status=ditambah");
            exit;
        } catch (mysqli_sql_exception $e) {
            mysqli_stmt_close($stmt);
            $pesan = "Gagal menambah data: " . $e->getMessage();
            $tipe_pesan = "error";
        }
    }
}
