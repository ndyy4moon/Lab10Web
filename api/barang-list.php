<?php

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $keyword = trim($_GET['keyword'] ?? '');

    $page = filter_var(
        $_GET['page'] ?? 1,
        FILTER_VALIDATE_INT
    );

    if ($page === false || $page < 1) {
        $page = 1;
    }

    $limit = 5;
    $db = new Database();

    $totalData = $db->countBarang($keyword);
    $totalPages = (int) ceil($totalData / $limit);

    if ($totalPages > 0 && $page > $totalPages) {
        $page = $totalPages;
    }

    $offset = ($page - 1) * $limit;

    $data = $db->getBarangPagination(
        $keyword,
        $limit,
        $offset
    );

    $db->close();

    echo json_encode([
        'success' => true,
        'data' => $data,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $limit,
            'total_data' => $totalData,
            'total_pages' => $totalPages
        ]
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
