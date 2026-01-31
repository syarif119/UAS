<?php
include "../config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Petugas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>
    
    <div class="category">Master Data</div>
    <a href="master_anggota.php">Data Anggota</a>
    <a href="master_buku.php">Data Buku</a>
    <a href="master_kategori.php">Data Kategori</a>
    <a href="master_rak.php">Data Rak</a>
    <a href="master_penerbit.php">Data Penerbit</a>
    <a href="master_pengarang.php">Data Pengarang</a>
    <a href="master_petugas.php" class="active">Data Petugas</a>
    <a href="master_cabang.php">Data Cabang</a>
</div>

<div class="content">
    <div class="header">
        <h1>Kelola Data Petugas</h1>
    </div>

    <button class="btn btn-add"
        onclick="location.href='../proses_master/tambah_petugas.php'">
        + Tambah Petugas
    </button>

    <table>
        <thead>
            <tr>
                <th>ID Petugas</th>
                <th>Nama Petugas</th>
                <th>Cabang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>

        <?php
        $query = mysqli_query(
            $koneksi,
            "SELECT p.id_petugas, p.nama_petugas, c.nama_cabang
             FROM petugas p
             LEFT JOIN cabang c ON p.id_cabang = c.id_cabang"
        );

        while ($data = mysqli_fetch_array($query)) {
        ?>
            <tr>
                <td><?= $data['id_petugas']; ?></td>
                <td><?= $data['nama_petugas']; ?></td>
                <td><?= $data['nama_cabang']; ?></td>
                <td>
                    <a href="../proses_master/edit_petugas.php?id=<?= $data['id_petugas']; ?>">Edit</a> |
                    <a href="../hapus.php?aksi=petugas&id=<?= $data['id_petugas']; ?>"
                       onclick="return confirm('Yakin ingin menghapus data petugas ini?')">
                       Hapus
                    </a>
                </td>
            </tr>
        <?php } ?>

        </tbody>
    </table>
</div>

</body>
</html>
