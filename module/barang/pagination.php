<?php
$pageTitle = 'Daftar Barang - Pagination AJAX';
?>

<h2>Daftar Barang</h2>

<div>
    <label for="search">Cari Barang:</label>
    <input
        type="text"
        id="search"
        placeholder="Cari nama atau kategori barang..."
    >
</div>

<p id="status">Memuat data...</p>

<div id="barang-list"></div>

<div id="pagination"></div>

<script src="/lab10_php_oop/assets/js/barang-list.js"></script>
