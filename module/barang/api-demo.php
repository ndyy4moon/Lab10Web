<h2>Daftar Barang dari API</h2>

<h3>Tambah Barang</h3>

<form id="form-barang">
    <p>
        <label>Nama Barang</label><br>
        <input type="text" name="nama" required>
    </p>

    <p>
        <label>Kategori</label><br>
        <input type="text" name="kategori" required>
    </p>

    <p>
        <label>Harga Jual</label><br>
        <input type="number" name="harga_jual" required>
    </p>

    <p>
        <label>Harga Beli</label><br>
        <input type="number" name="harga_beli" min="0" required>
    </p>

    <p>
        <label>Stok</label><br>
        <input type="number" name="stok" min="0" step="1" required>
    </p>

    <p>
        <label>Nama File Gambar (opsional)</label><br>
        <input type="text" name="gambar">
    </p>

    <button type="submit">Simpan Barang</button>
</form>

<p id="pesan-api" aria-live="polite"></p>

<hr>

<h3>Daftar Barang</h3>

<div id="daftar-barang" aria-live="polite">
    Data akan dimuat...
</div>

<script src="/lab10_php_oop/assets/js/barang-api.js" defer></script>
