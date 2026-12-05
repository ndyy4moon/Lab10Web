<?php

require_once __DIR__ . '/../../class/Database.php';

$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    echo "<h2>ID barang tidak valid.</h2>";
    echo '<a href="/lab10_php_oop/barang/list">Kembali</a>';

} else {
    $db = new Database();

    $barang = $db->getBarangById($id);

    if (!$barang) {
        echo "<h2>Data barang tidak ditemukan.</h2>";

    } else {
        if ($db->deleteBarang($id)) {
            echo "<h2>Data barang berhasil dihapus.</h2>";
        } else {
            echo "<h2>Data barang gagal dihapus.</h2>";
        }
    }

    $db->close();

    echo '<p><a href="/lab10_php_oop/barang/list">Kembali ke Daftar Barang</a></p>';
}

?>