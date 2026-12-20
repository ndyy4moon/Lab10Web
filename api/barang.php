<?php

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$method = $_SERVER['REQUEST_METHOD'];

try {

    // GET: Mengambil daftar barang
    if ($method === 'GET') {

        $db = new Database();
        $data = $db->getAllBarang();
        $db->close();

        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // POST: Menambahkan barang
    if ($method === 'POST') {

        if (!isset($_SESSION['user'])) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ]);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);

        if (!is_array($input)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ]);
            exit;
        }

        $nama = trim($input['nama'] ?? '');
        $kategori = trim($input['kategori'] ?? '');
        $gambar = trim($input['gambar'] ?? '');
        $harga_jual = $input['harga_jual'] ?? '';
        $harga_beli = $input['harga_beli'] ?? '';
        $stok = $input['stok'] ?? '';

        if (
            $nama === '' ||
            $kategori === '' ||
            !is_numeric($harga_jual) ||
            !is_numeric($harga_beli) ||
            filter_var($stok, FILTER_VALIDATE_INT) === false ||
            $harga_jual < 0 ||
            $harga_beli < 0 ||
            $stok < 0
        ) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Data barang tidak valid atau belum lengkap'
            ]);
            exit;
        }

        $data = [
            'gambar' => $gambar,
            'nama' => $nama,
            'kategori' => $kategori,
            'harga_jual' => (float) $harga_jual,
            'harga_beli' => (float) $harga_beli,
            'stok' => (int) $stok
        ];

        $db = new Database();
        $berhasil = $db->insertBarang($data);
        $db->close();

        if ($berhasil) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Barang berhasil ditambahkan'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan barang'
            ]);
        }

        exit;
    }

    // PUT: Memperbarui data barang
    if ($method === 'PUT') {

        if (!isset($_SESSION['user'])) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ]);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);

        if (!is_array($input)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ]);
            exit;
        }

        $id = filter_var(
            $input['id_barang'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID barang tidak valid'
            ]);
            exit;
        }

        $data = [
            'gambar' => trim($input['gambar'] ?? ''),
            'nama' => trim($input['nama'] ?? ''),
            'kategori' => trim($input['kategori'] ?? ''),
            'harga_jual' => $input['harga_jual'] ?? '',
            'harga_beli' => $input['harga_beli'] ?? '',
            'stok' => $input['stok'] ?? ''
        ];

        if (
            $data['nama'] === '' ||
            $data['kategori'] === '' ||
            !is_numeric($data['harga_jual']) ||
            !is_numeric($data['harga_beli']) ||
            $data['harga_jual'] < 0 ||
            $data['harga_beli'] < 0 ||
            filter_var($data['stok'], FILTER_VALIDATE_INT) === false ||
            $data['stok'] < 0
        ) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Data barang tidak valid'
            ]);
            exit;
        }

        $data['harga_jual'] = (float) $data['harga_jual'];
        $data['harga_beli'] = (float) $data['harga_beli'];
        $data['stok'] = (int) $data['stok'];

        $db = new Database();
        $barang = $db->getBarangById($id);

        if (!$barang) {
            $db->close();
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ]);
            exit;
        }

        $berhasil = $db->updateBarang($id, $data);
        $db->close();

        if ($berhasil) {
            echo json_encode([
                'success' => true,
                'message' => 'Barang berhasil diperbarui'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal memperbarui barang'
            ]);
        }

        exit;
    }

    // DELETE: Menghapus barang
    if ($method === 'DELETE') {

        if (!isset($_SESSION['user'])) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ]);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);

        if (!is_array($input)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ]);
            exit;
        }

        $id = filter_var(
            $input['id_barang'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID barang tidak valid'
            ]);
            exit;
        }

        $db = new Database();
        $barang = $db->getBarangById($id);

        if (!$barang) {
            $db->close();
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ]);
            exit;
        }

        $berhasil = $db->deleteBarang($id);
        $db->close();

        if ($berhasil) {
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Barang berhasil dihapus'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menghapus barang'
            ]);
        }

        exit;
    }

    // Method selain GET, POST, PUT, dan DELETE
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
