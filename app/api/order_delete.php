<?php
// app/api/order_delete.php
require_once __DIR__ . '/../lib/http.php';
require_once __DIR__ . '/../lib/auth.php';

$user = require_login(false);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'error' => 'method_not_allowed'], 405);
}

$csrf_token = $_POST['csrf_token'] ?? '';
if (!verify_csrf_token($csrf_token)) {
    json_response(['success' => false, 'error' => 'csrf_token_invalid'], 403);
}

$orderId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($orderId <= 0) {
    json_response(['success' => false, 'error' => 'invalid_id'], 400);
}

try {
    $pdo = db();
    $stmt = $pdo->prepare('DELETE FROM orders WHERE id = :id');
    $stmt->execute([':id' => $orderId]);

    if ($stmt->rowCount() <= 0) {
        json_response(['success' => false, 'error' => 'not_found'], 404);
    }

    json_response(['success' => true, 'data' => ['deleted' => $orderId]]);
} catch (Throwable $e) {
    json_response(['success' => false, 'error' => 'db_error'], 500);
}
