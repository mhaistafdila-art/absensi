<?php
// Menampilkan notifikasi setelah redirect (tambah, edit, atau hapus)
if ($pesan === "" && isset($_GET['status'])) {
    $status = $_GET['status'];

    if ($status === 'ditambah') {
        $pesan = "Data siswa berhasil ditambahkan.";
        $tipe_pesan = "success";
    } elseif ($status === 'diupdate') {
        $pesan = "Data siswa berhasil diperbarui.";
        $tipe_pesan = "success";
    } elseif ($status === 'dihapus') {
        $pesan = "Data siswa berhasil dihapus.";
        $tipe_pesan = "success";
    }
}
