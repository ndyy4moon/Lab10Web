<?php
ob_start();
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/barang/list";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

$module = $segments[0] ?? "barang";
$page = $segments[1] ?? "list";

$routeKey = $module . "/" . $page;

$routes = [
    // Artikel
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",

    // Barang
    "barang/list" => __DIR__ . "/module/barang/list.php",
    "barang/pagination" => __DIR__ . "/module/barang/pagination.php",
    "barang/api-demo" => __DIR__ . "/module/barang/api-demo.php",
    "barang/tambah" => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah" => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus" => __DIR__ . "/module/barang/hapus.php",

    // Autentikasi
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",

    // Dashboard
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",

    // Admin
    "admin/kelola" => __DIR__ . "/module/admin/kelola.php"
];

// Route yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah",
    "barang/tambah",
    "barang/ubah",
    "barang/hapus",
    "admin/kelola"
];

// Pemeriksaan login
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Pemeriksaan khusus admin
if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}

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
