<?php
// Menghitung total seluruh data (sesuai hasil pencarian jika ada)
$count_sql = "SELECT COUNT(*) AS total FROM absensi" . $where_sql;
$stmt_count = mysqli_prepare($conn, $count_sql);

if ($types !== "") {
    mysqli_stmt_bind_param($stmt_count, $types, ...$params);
}

mysqli_stmt_execute($stmt_count);
$result_count = mysqli_stmt_get_result($stmt_count);
$row_count = mysqli_fetch_assoc($result_count);
$total_entries = (int) $row_count['total'];
mysqli_stmt_close($stmt_count);

// Menghitung jumlah halaman dan posisi offset data
$total_pages = (int) ceil($total_entries / $per_page);
if ($total_pages < 1) {
    $total_pages = 1;
}

if ($page > $total_pages) {
    $page = $total_pages;
}

$offset = ($page - 1) * $per_page;
