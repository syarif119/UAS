<?php
require_once __DIR__ . "/config/koneksi.php";

$aksi = $_GET['aksi'] ?? '';
$id   = $_GET['id'] ?? '';

if (!$koneksi) {
    die("Koneksi database gagal");
}

/* =========================
   MASTER DATA
   ========================= */

if ($aksi == "anggota") {
    mysqli_query($koneksi,"DELETE FROM anggota WHERE id_anggota='$id'");
    header("Location: masterdata/master_anggota.php");
    exit;
}
elseif ($aksi == "kategori") {
    mysqli_query($koneksi,"DELETE FROM kategori WHERE id_kategori='$id'");
    header("Location: masterdata/master_kategori.php");
    exit;
}
elseif ($aksi == "rak") {
    mysqli_query($koneksi,"DELETE FROM rak WHERE id_rak='$id'");
    header("Location: masterdata/master_rak.php");
    exit;
}
elseif ($aksi == "penerbit") {
    mysqli_query($koneksi,"DELETE FROM penerbit WHERE id_penerbit='$id'");
    header("Location: masterdata/master_penerbit.php");
    exit;
}
elseif ($aksi == "pengarang") {
    mysqli_query($koneksi,"DELETE FROM pengarang WHERE id_pengarang='$id'");
    header("Location: masterdata/master_pengarang.php");
    exit;
}
elseif ($aksi == "petugas") {
    mysqli_query($koneksi,"DELETE FROM petugas WHERE id_petugas='$id'");
    header("Location: masterdata/master_petugas.php");
    exit;
}
elseif ($aksi == "cabang") {

    // hapus petugas yang terkait cabang
    mysqli_query($koneksi,"
        DELETE FROM petugas
        WHERE id_cabang='$id'
    ");

    // baru hapus cabang
    mysqli_query($koneksi,"
        DELETE FROM cabang
        WHERE id_cabang='$id'
    ");

    header("Location: masterdata/master_cabang.php");
    exit;
}

elseif ($aksi == "buku") {
    mysqli_query($koneksi,"DELETE FROM buku WHERE id_buku='$id'");
    header("Location: masterdata/master_buku.php");
    exit;
}

/* =========================
   TRANSAKSI
   ========================= */

elseif ($aksi == "peminjaman") {

    mysqli_query($koneksi,"
        DELETE FROM peminjaman_detail
        WHERE id_peminjaman='$id'
    ");

    mysqli_query($koneksi,"
        DELETE FROM peminjaman
        WHERE id_peminjaman='$id'
    ");

    header("Location: transaksi/trans_peminjaman.php");
    exit;
}
elseif ($aksi == "pengembalian") {

    mysqli_query($koneksi,"
        DELETE FROM pengembalian_detail
        WHERE id_kembali='$id'
    ");

    mysqli_query($koneksi,"
        DELETE FROM denda
        WHERE id_kembali='$id'
    ");

    mysqli_query($koneksi,"
        DELETE FROM pengembalian
        WHERE id_kembali='$id'
    ");

    header("Location: transaksi/trans_pengembalian.php");
    exit;
}
elseif ($aksi == "denda") {
    mysqli_query($koneksi,"
        DELETE FROM denda WHERE id_denda='$id'
    ");
    header("Location: transaksi/trans_denda.php");
    exit;
}
elseif ($aksi == "buku_pengarang") {

    $id_buku = $_GET['id_buku'] ?? '';
    $id_pengarang = $_GET['id_pengarang'] ?? '';

    if ($id_buku == '' || $id_pengarang == '') {
        die("Parameter tidak lengkap");
    }

    mysqli_query($koneksi,"
        DELETE FROM buku_pengarang
        WHERE id_buku='$id_buku'
        AND id_pengarang='$id_pengarang'
    ");

    header("Location: masterdata/master_buku_pengarang.php");
    exit;
}

else {
    echo "Aksi tidak valid";
}
