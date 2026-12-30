<?php
// Pengaturan pencarian dan jumlah data per halaman (pagination)
$allowed_per_page = [5, 10, 25, 50];

$per_page = 10;
if (isset($_GET['per_page']) && in_array((int) $_GET['per_page'], $allowed_per_page, true)) {
    $per_page = (int) $_GET['per_page'];
}

$search = trim($_GET['search'] ?? '');

$page = 1;
if (isset($_GET['page']) && (int) $_GET['page'] > 0) {
    $page = (int) $_GET['page'];
}

// Menyiapkan kondisi WHERE jika user mengisi kata kunci pencarian
$where_sql = "";
$params = [];
$types = "";

if ($search !== "") {
    $where_sql = " WHERE nis LIKE ?
                   OR nama LIKE ?
                   OR jk LIKE ?
                   OR (CASE WHEN jk = 'L' THEN 'Laki - Laki' WHEN jk = 'P' THEN 'Perempuan' ELSE '' END) LIKE ?
                   OR telp LIKE ?
                   OR kls LIKE ?";
    $kata_kunci = "%" . $search . "%";
    $params = [$kata_kunci, $kata_kunci, $kata_kunci, $kata_kunci, $kata_kunci, $kata_kunci];
    $types = "ssssss";
}
