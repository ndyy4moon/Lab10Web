<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();
$barang = $db->getAllBarang();
?>

<h2>Daftar Barang</h2>

<a class="tombol" href="/lab10_php_oop/barang/tambah">
    + Tambah Barang
</a>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Gambar</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Jual</th>
            <th>Harga Beli</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php if (count($barang) > 0): ?>
            <?php $no = 1; ?>

            <?php foreach ($barang as $row): ?>
                <tr>
                    <td><?= $no++; ?></td>

                    <td>
                        <?php if (!empty($row["gambar"])): ?>
                            <img
                                src="/lab10_php_oop/gambar/<?= htmlspecialchars($row["gambar"]); ?>"
                                width="65"
                                alt="Gambar barang"
                            >
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($row["nama"]); ?></td>
                    <td><?= htmlspecialchars($row["kategori"]); ?></td>

                    <td>
                        Rp <?= number_format($row["harga_jual"], 0, ',', '.'); ?>
                    </td>

                    <td>
                        Rp <?= number_format($row["harga_beli"], 0, ',', '.'); ?>
                    </td>

                    <td><?= htmlspecialchars($row["stok"]); ?></td>

                    <td>
                        <a href="/lab10_php_oop/barang/ubah?id=<?= $row["id_barang"]; ?>">
                            Ubah
                        </a>
                        |
                        <a
                            href="/lab10_php_oop/barang/hapus?id=<?= $row["id_barang"]; ?>"
                            onclick="return confirm('Yakin ingin menghapus barang ini?')"
                        >
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php else: ?>
            <tr>
                <td colspan="8">Belum ada data barang.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php $db->close(); ?>