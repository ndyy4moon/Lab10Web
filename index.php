<?php

session_start();

$path = $_SERVER["PATH_INFO"] ?? "/barang/list";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

$module = $segments[0] ?? "barang";
$page = $segments[1] ?? "list";

$routes = [
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",

    "barang/list" => __DIR__ . "/module/barang/list.php",
    "barang/tambah" => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah" => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus" => __DIR__ . "/module/barang/hapus.php"
];

$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);

    echo "<h2>404 - Halaman Tidak Ditemukan</h2>";
    echo "<p>Route yang diminta tidak tersedia.</p>";
}

include __DIR__ . "/template/footer.php";

?>