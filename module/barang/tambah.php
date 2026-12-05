<?php
require_once __DIR__ . '/../../class/Form.php';
require_once __DIR__ . '/../../class/Database.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $data = [
        "gambar" => trim($_POST["gambar"] ?? ""),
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
        $db = new Database();

        if ($db->insertBarang($data)) {
            $pesan = "Data barang berhasil ditambahkan.";
        } else {
            $pesan = "Data barang gagal ditambahkan.";
        }

        $db->close();
    }
}

$form = new Form("", "Simpan Barang");

$form->addField("gambar", "Nama File Gambar", "text", "", false);
$form->addField("nama", "Nama Barang");
$form->addField(
    "kategori",
    "Kategori",
    "select",
    "",
    true,
    ["Elektronik", "Pakaian", "Makanan", "Peralatan", "Lainnya"]
);
$form->addField("harga_jual", "Harga Jual", "number");
$form->addField("harga_beli", "Harga Beli", "number");
$form->addField("stok", "Stok", "number");
?>

<h2>Tambah Barang</h2>

<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8"); ?></p>

<?php $form->displayForm(); ?>

<p>
    <a href="/lab10_php_oop/barang/list">Kembali ke Daftar Barang</a>
</p>