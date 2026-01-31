<?php
include_once __DIR__."/../config/koneksi.php";
include_once __DIR__."/../config/auto_id.php";

$id_peminjaman = autoID($koneksi,"peminjaman","id_peminjaman","PJM");

if(isset($_POST['simpan'])){
    mysqli_query($koneksi,"
        INSERT INTO peminjaman
        (id_peminjaman,id_anggota,tanggal_pinjam,tanggal_jatuh_tempo,id_petugas)
        VALUES
        ('$id_peminjaman','$_POST[id_anggota]','$_POST[tanggal_pinjam]','$_POST[tanggal_jatuh_tempo]','$_POST[id_petugas]')
    ");
    header("Location: ../transaksi/trans_peminjaman.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Peminjaman</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
<h2>Perpustakaan</h2>
<a href="../index.php">Dashboard</a>
<div class="category">Transaksi</div>
<a href="../transaksi/trans_peminjaman.php" class="active">Peminjaman</a>
</div>

<div class="content">
<div class="header"><h1>Tambah Transaksi Peminjaman</h1></div>

<div class="form-container">
<form method="post">

<div class="form-group">
<label>ID Peminjaman</label>
<input value="<?= $id_peminjaman ?>" readonly>
</div>

<div class="form-group">
<label>Anggota</label>
<select name="id_anggota" required>
<?php
$q=mysqli_query($koneksi,"SELECT id_anggota FROM anggota");
while($a=mysqli_fetch_assoc($q)){
 echo "<option value='$a[id_anggota]'>$a[id_anggota]</option>";
}
?>
</select>
</div>

<div class="form-group">
<label>Tanggal Pinjam</label>
<input type="date" name="tanggal_pinjam" required>
</div>

<div class="form-group">
<label>Tanggal Jatuh Tempo</label>
<input type="date" name="tanggal_jatuh_tempo" required>
</div>

<div class="form-group">
<label>Petugas</label>
<select name="id_petugas" required>
<?php
$q=mysqli_query($koneksi,"SELECT id_petugas FROM petugas");
while($p=mysqli_fetch_assoc($q)){
 echo "<option value='$p[id_petugas]'>$p[id_petugas]</option>";
}
?>
</select>
</div>

<button name="simpan" class="btn btn-add">Simpan</button>
<a href="../transaksi/trans_peminjaman.php" class="btn btn-delete">Batal</a>

</form>
</div>
</div>
</body>
</html>
