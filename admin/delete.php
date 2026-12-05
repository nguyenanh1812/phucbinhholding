<?php
require __DIR__ . '/_auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(url('admin/'));
csrf_check();
db()->prepare('DELETE FROM posts WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
flash('ok', 'Đã xoá bài viết.');
redirect(url('admin/'));
