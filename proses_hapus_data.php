<?php
// Proses hapus data siswa berdasarkan parameter URL ?hapus=ID
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    if ($id > 0) {
        $sql  = "DELETE FROM absensi WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);

        try {
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header("Location: index.php?status=dihapus");
            exit;
        } catch (mysqli_sql_exception $e) {
            mysqli_stmt_close($stmt);
            $pesan = "Gagal menghapus data: " . $e->getMessage();
            $tipe_pesan = "error";
        }
    }
}
