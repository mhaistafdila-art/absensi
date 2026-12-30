<?php
// Proses ubah (edit) data siswa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'edit') {
    $id     = (int) ($_POST['id'] ?? 0);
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

    if ($id <= 0 || $nis === '' || $nama === '' || $telp === '') {
        $pesan = "ID, NIS, Nama, dan No Telepon wajib diisi.";
        $tipe_pesan = "error";
    } else {
        $sql  = "UPDATE absensi SET nis = ?, nama = ?, jk = ?, telp = ?, kls = ?, alamat = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssssi", $nis, $nama, $jk, $telp, $kls, $alamat, $id);

        try {
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header("Location: index.php?status=diupdate");
            exit;
        } catch (mysqli_sql_exception $e) {
            mysqli_stmt_close($stmt);
            $pesan = "Gagal memperbarui data: " . $e->getMessage();
            $tipe_pesan = "error";
        }
    }
}
