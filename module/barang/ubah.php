<?php
require_once __DIR__ . '/../../class/Form.php';
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();

$id = (int) ($_GET["id"] ?? 0);
$barang = $db->getBarangById($id);

if (!$barang) {
    echo "<h2>Data barang tidak ditemukan.</h2>";
    echo '<a href="/lab10_php_oop/barang/list">Kembali</a>';
    $db->close();
    return;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $gambar = trim($_POST["gambar"] ?? "");

    $data = [
        "gambar" => $gambar !== "" ? $gambar : $barang["gambar"],
        "nama" => trim($_POST["nama"] ?? ""),
        "kategori" => trim($_POST["kategori"] ?? ""),
        "harga_jual" => (float) ($_POST["harga_jual"] ?? 0),
        "harga_beli" => (float) ($_POST["harga_beli"] ?? 0),
        "stok" => (int) ($_POST["stok"] ?? 0)
    ];

    if (
        $data["nama"] === "" ||
        $data["kategori"] === "" ||
        $data["harga_jual"] < 0 ||
        $data["harga_beli"] < 0 ||
        $data["stok"] < 0
    ) {
        $pesan = "Periksa kembali data yang dimasukkan.";
    } else {
        if ($db->updateBarang($id, $data)) {
            $pesan = "Data barang berhasil diubah.";
            $barang = array_merge($barang, $data);
        } else {
            $pesan = "Data barang gagal diubah.";
        }
    }
}

$form = new Form("", "Simpan Perubahan");

$form->addField(
    "gambar",
    "Nama File Gambar",
    "text",
    $barang["gambar"],
    false
);

$form->addField(
    "nama",
    "Nama Barang",
    "text",
    $barang["nama"]
);

$form->addField(
    "kategori",
    "Kategori",
    "select",
    $barang["kategori"],
    true,
    ["Elektronik", "Pakaian", "Makanan", "Peralatan", "Lainnya"]
);

$form->addField(
    "harga_jual",
    "Harga Jual",
    "number",
    $barang["harga_jual"]
);

$form->addField(
    "harga_beli",
    "Harga Beli",
    "number",
    $barang["harga_beli"]
);

$form->addField(
    "stok",
    "Stok",
    "number",
    $barang["stok"]
);
?>

<h2>Ubah Barang</h2>

<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8"); ?></p>

<?php $form->displayForm(); ?>

<p>
    <a href="/lab10_php_oop/barang/list">Kembali ke Daftar Barang</a>
</p>

<?php $db->close(); ?>