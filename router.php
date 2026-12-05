<?php
// Chỉ dùng khi chạy thử trên máy: php -S localhost:5501 router.php
// Trên hosting Apache thì .htaccess làm việc này.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
if (preg_match('#^/(data|app)(/|$)#', $path) || preg_match('#^/uploads/.*\.(php|phtml|phar)$#i', $path) || str_contains($path, '..')) {
    http_response_code(403); exit('Forbidden');
}
if (preg_match('#^/tin-tuc/?$#', $path)) { require __DIR__ . '/tin-tuc.php'; return true; }
if (preg_match('#^/tin-tuc/([a-z0-9-]+)/?$#', $path, $m)) { $_GET['slug'] = $m[1]; require __DIR__ . '/bai-viet.php'; return true; }
if ($path === '/admin') { header('Location: /admin/'); return true; }
return false;
