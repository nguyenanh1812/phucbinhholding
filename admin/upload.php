<?php
// Nhận ảnh chèn trong nội dung bài viết, trả về JSON {url}
require __DIR__ . '/_auth.php';
header('Content-Type: application/json; charset=utf-8');
if (!current_user()) { http_response_code(401); echo json_encode(['error' => 'Phiên đăng nhập đã hết, vui lòng đăng nhập lại.']); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
csrf_check();
try {
    $path = save_upload($_FILES['image'] ?? []);
    echo json_encode(['url' => media($path)]);
} catch (RuntimeException $ex) {
    http_response_code(422);
    echo json_encode(['error' => $ex->getMessage()]);
}
