<?php
require_once 'config.php';

$pesan = "";
$tipe_pesan = "";

// Memanggil file proses dan logika halaman sesuai urutan
require_once 'proses_tambah_data.php';
require_once 'proses_edit_data.php';
require_once 'proses_hapus_data.php';
require_once 'notifikasi_status.php';
require_once 'pencarian_&pagination.php';
require_once 'hitung_total_data.php';
require_once 'ambil_data_halaman_aktif.php';
require_once 'tambah_edit.php';
require_once 'details.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Real Time - Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>    
    <div class="header">
        <div class="header-title">SISTEM ABSENSI REAL TIME</div>
        <div class="header-info">
            <span>User : <strong>admin</strong></span>
            <span>Sekolah : -</span>
            <span><a href="#" onclick="alert('Logout berhasil'); return false;">Logout</a></span>
            <span>Tanggal : <strong><?php echo date('d-m-Y'); ?></strong></span>
        </div>
    </div>

    <div class="wrapper">
        <!-- Sidebar menu -->
        <aside class="sidebar">
            <ul>
                <li><a href="index.php" class="active">Data Siswa</a></li>
                <li><a href="#" onclick="alert('Modul Data Guru belum dibuat'); return false;">Data Guru</a></li>
                <li><a href="#" onclick="alert('Modul Data Kelas belum dibuat'); return false;">Data Kelas</a></li>
                <li><a href="#" onclick="alert('Modul Data Sekolah belum dibuat'); return false;">Data Sekolah</a></li>
            </ul>
        </aside>

        <!-- Konten utama -->
        <main class="main-content">
            <h1 class="page-title">Data Siswa</h1>

            <?php if ($pesan !== ""): ?>
                <?php
                if ($tipe_pesan === 'success') {
                    $alert_class = 'alert-success';
                } else {
                    $alert_class = 'alert-error';
                }
                ?>
                <div class="alert <?php echo $alert_class; ?>">
                    <?php echo htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <div class="panel">
                <div class="panel-heading">
                    <span>Data Siswa</span>
                    <button type="button" class="btn btn-primary" onclick="openAddModal()">+ Tambah Siswa</button>
                </div>

                <div class="panel-body">
                    <!-- Filter jumlah baris dan pencarian -->
                    <form method="GET" action="index.php" class="table-controls" id="filterForm">
                        <div>
                            <select name="per_page" onchange="document.getElementById('filterForm').submit()">
                                <?php foreach ($allowed_per_page as $opt): ?>
                                    <option value="<?php echo $opt; ?>" <?php if ($per_page === $opt) { echo 'selected'; } ?>>
                                        <?php echo $opt; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            records per page
                        </div>

                        <div>
                            Search:
                            <input type="text" name="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Cari NIS, nama...">
                            <button type="submit" class="btn btn-default">Cari</button>
                        </div>
                    </form>

                    <!-- Tabel data siswa -->
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>JK</th>
                                    <th>No Telepon</th>
                                    <th class="aksi-col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($rows)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">Tidak ada data ditemukan</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($rows as $siswa): ?>
                                        <?php
                                        if ($siswa['jk'] === 'L') {
                                            $label_jk = 'Laki - Laki';
                                        } elseif ($siswa['jk'] === 'P') {
                                            $label_jk = 'Perempuan';
                                        } else {
                                            $label_jk = $siswa['jk'];
                                        }

                                        $attr_nis    = htmlspecialchars($siswa['nis'], ENT_QUOTES, 'UTF-8');
                                        $attr_nama   = htmlspecialchars($siswa['nama'], ENT_QUOTES, 'UTF-8');
                                        $attr_jk     = htmlspecialchars($siswa['jk'], ENT_QUOTES, 'UTF-8');
                                        $attr_telp   = htmlspecialchars($siswa['telp'], ENT_QUOTES, 'UTF-8');
                                        $attr_kls    = htmlspecialchars($siswa['kls'], ENT_QUOTES, 'UTF-8');
                                        $attr_alamat = htmlspecialchars($siswa['alamat'], ENT_QUOTES, 'UTF-8');
                                        ?>
                                        <tr>
                                            <td><?php echo $attr_nis; ?></td>
                                            <td><?php echo $attr_nama; ?></td>
                                            <td><?php echo htmlspecialchars($label_jk, ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo $attr_telp; ?></td>
                                            <td class="aksi-col">
                                                <button type="button" class="btn btn-details"
                                                    data-id="<?php echo (int) $siswa['id']; ?>"
                                                    data-nis="<?php echo $attr_nis; ?>"
                                                    data-nama="<?php echo $attr_nama; ?>"
                                                    data-jk="<?php echo $attr_jk; ?>"
                                                    data-telp="<?php echo $attr_telp; ?>"
                                                    data-kls="<?php echo $attr_kls; ?>"
                                                    data-alamat="<?php echo $attr_alamat; ?>"
                                                    onclick="openDetailModal(this)">Details</button>

                                                <button type="button" class="btn btn-edit"
                                                    data-id="<?php echo (int) $siswa['id']; ?>"
                                                    data-nis="<?php echo $attr_nis; ?>"
                                                    data-nama="<?php echo $attr_nama; ?>"
                                                    data-jk="<?php echo $attr_jk; ?>"
                                                    data-telp="<?php echo $attr_telp; ?>"
                                                    data-kls="<?php echo $attr_kls; ?>"
                                                    data-alamat="<?php echo $attr_alamat; ?>"
                                                    onclick="openEditModal(this)">Edit</button>

                                                <a class="btn btn-delete"
                                                    href="index.php?hapus=<?php echo (int) $siswa['id']; ?>"
                                                    data-nama="<?php echo $attr_nama; ?>"
                                                    onclick="return confirmDelete(this)">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Informasi jumlah data dan pagination -->
                    <div class="table-footer">
                        <div>
                            Showing <?php echo $start_entry; ?> to <?php echo $end_entry; ?> of <?php echo $total_entries; ?> entries
                        </div>

                        <div class="pagination">
                            <?php
                            $query_base = "index.php?per_page=" . $per_page . "&search=" . urlencode($search);
                            $prev_page = max(1, $page - 1);
                            $next_page = min($total_pages, $page + 1);
                            ?>
                            <a href="<?php echo $query_base . '&page=' . $prev_page; ?>" class="<?php if ($page <= 1) { echo 'disabled'; } ?>">Previous</a>

                            <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                                <a href="<?php echo $query_base . '&page=' . $p; ?>" class="<?php if ($p === $page) { echo 'active'; } ?>">
                                    <?php echo $p; ?>
                                </a>
                            <?php endfor; ?>

                            <a href="<?php echo $query_base . '&page=' . $next_page; ?>" class="<?php if ($page >= $total_pages) { echo 'disabled'; } ?>">Next</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="script.js"></script>
</body>
</html>
