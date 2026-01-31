<?php
function autoID($koneksi, $tabel, $pk, $prefix) {

    $q = mysqli_query($koneksi,"
        SELECT $pk FROM $tabel
        WHERE $pk LIKE '$prefix%'
        ORDER BY LENGTH($pk) DESC, $pk DESC
        LIMIT 1
    ");

    if (mysqli_num_rows($q) > 0) {
        $d = mysqli_fetch_assoc($q);

        // ambil angka terakhir (apa pun formatnya)
        preg_match('/(\d+)$/', $d[$pk], $match);
        $n = isset($match[1]) ? ((int)$match[1] + 1) : 1;

    } else {
        $n = 1;
    }

    return $prefix . "-" . str_pad($n, 3, "0", STR_PAD_LEFT);
}
