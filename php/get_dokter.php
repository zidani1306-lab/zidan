<?php
// php/get_dokter.php
require_once __DIR__.'/koneksi.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $stmt = $pdo->prepare("SELECT id, nama FROM users WHERE role = 'dokter' ORDER BY nama");
    $stmt->execute();
    $rows = $stmt->fetchAll();
    echo json_encode($rows);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([]);
}
