<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Perpustakaan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="sidebar">
        <h2>Perpustakaan</h2>
        <a href="index.php" class="active">Dashboard</a>
        
        <div class="category">Master Data (8 Tabel)</div>
        <a href="masterdata/master_anggota.php">Data Anggota</a>
        <a href="masterdata/master_buku.php">Data Buku</a>
        <a href="masterdata/master_kategori.php">Data Kategori</a>
        <a href="masterdata/master_rak.php">Data Rak</a>
        <a href="masterdata/master_penerbit.php">Data Penerbit</a>
        <a href="masterdata/master_pengarang.php">Data Pengarang</a>
        <a href="masterdata/master_petugas.php">Data Petugas</a>
        <a href="masterdata/master_cabang.php">Data Cabang</a>


        <div class="category">Transaksi (5 Tabel)</div>
        <a href="Transaksi/trans_peminjaman.php">Peminjaman</a>
        <a href="Transaksi/trans_detail_peminjaman.php">Detail Peminjaman</a>
        <a href="Transaksi/trans_pengembalian.php">Pengembalian</a>
        <a href="Transaksi/trans_detail_Pengembalian.php">Detail Pengembalian</a>
        <a href="Transaksi/trans_denda.php">Data Denda</a>
        <a href="Transaksi/trans_buku_pengarang.php">Buku & Pengarang</a>
    </div>

    <div class="content">
        <div class="header">
            <h1>Selamat Datang</h1>
            <span>UNIVERSITAS MUHAMMADIYAH BANJARMASIN</span>
        </div>
        <p>Silakan pilih menu di sebelah kiri untuk mengelola data Master atau Transaksi.</p>
    </div>
</body>
</html>