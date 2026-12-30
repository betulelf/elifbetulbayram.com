<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Yetkisiz işlem']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Geçersiz istek']);
    exit;
}

$allowed = ['projects','blog','album','about','education','certificates','languages','technologies','tools','settings'];
$payload = json_decode((string) file_get_contents('php://input'), true);
$order = $payload['order'] ?? null;

if (!is_array($order) || count($order) !== count($allowed)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Geçersiz sıralama']);
    exit;
}

$order = array_values(array_unique(array_map('strval', $order)));
$sortedA = $order;
$sortedB = $allowed;
sort($sortedA);
sort($sortedB);
if ($sortedA !== $sortedB) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Geçersiz modül listesi']);
    exit;
}

$dataDir = __DIR__ . '/data';
if (!is_dir($dataDir)) {
    @mkdir($dataDir, 0775, true);
}
$file = $dataDir . '/dashboard_order.json';
$result = @file_put_contents($file, json_encode($order, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
if ($result === false) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Dosyaya yazılamadı']);
    exit;
}

echo json_encode(['ok' => true]);
