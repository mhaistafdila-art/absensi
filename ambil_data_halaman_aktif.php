<?php
// Mengambil data siswa sesuai halaman aktif dan pencarian
$data_sql = "SELECT * FROM absensi" . $where_sql . " ORDER BY id ASC LIMIT ? OFFSET ?";
$stmt_data = mysqli_prepare($conn, $data_sql);

if ($types !== "") {
    $all_params = array_merge($params, [$per_page, $offset]);
    $all_types = $types . "ii";
    mysqli_stmt_bind_param($stmt_data, $all_types, ...$all_params);
} else {
    mysqli_stmt_bind_param($stmt_data, "ii", $per_page, $offset);
}

mysqli_stmt_execute($stmt_data);
$result_siswa = mysqli_stmt_get_result($stmt_data);

$rows = [];
while ($data = mysqli_fetch_assoc($result_siswa)) {
    $rows[] = $data;
}
mysqli_stmt_close($stmt_data);

// Menghitung keterangan rentang data yang tampil (contoh: Showing 1 to 10 of 25 entries)
if ($total_entries === 0) {
    $start_entry = 0;
} else {
    $start_entry = $offset + 1;
}
$end_entry = min($offset + $per_page, $total_entries);
