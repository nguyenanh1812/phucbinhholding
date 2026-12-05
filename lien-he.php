<?php
require __DIR__ . '/app/bootstrap.php';
$back = url('/') . '#' . cfg('contact_anchor', 'lien-he');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect($back);
csrf_check();

// Bẫy bot: ô ẩn "website" phải để trống
if (trim((string)($_POST['website'] ?? '')) !== '') { flash('contact_ok', '1'); redirect($back); }

if (too_many('contact', 5, 3600)) {
    flash('contact_err', 'Bạn đã gửi quá nhiều lần, vui lòng thử lại sau.');
    redirect($back);
}

$f = [];
foreach (['name' => 120, 'phone' => 30, 'email' => 160, 'org' => 160, 'topic' => 120, 'message' => 5000] as $k => $max) {
    $f[$k] = mb_substr(trim((string)($_POST[$k] ?? '')), 0, $max);
}
if ($f['name'] === '' || ($f['phone'] === '' && $f['email'] === '')) {
    flash('contact_err', 'Vui lòng điền họ tên và số điện thoại hoặc email.');
    redirect($back);
}
if ($f['email'] !== '' && !filter_var($f['email'], FILTER_VALIDATE_EMAIL)) {
    flash('contact_err', 'Email chưa đúng định dạng.');
    redirect($back);
}

db()->prepare('INSERT INTO messages(name, phone, email, org, topic, message, ip) VALUES(?,?,?,?,?,?,?)')
    ->execute([$f['name'], $f['phone'], $f['email'], $f['org'], $f['topic'], $f['message'], client_ip()]);
hit('contact');

// Gửi email báo (nếu đã cấu hình và hosting hỗ trợ mail())
if ($to = cfg('notify_email')) {
    $body = "Có liên hệ mới từ website " . cfg('site_name') . ":\n\n";
    foreach ($f as $k => $v) if ($v !== '') $body .= ucfirst($k) . ': ' . $v . "\n";
    $body .= "\nXem trong trang quản trị: " . (isset($_SERVER['HTTP_HOST']) ? 'https://' . $_SERVER['HTTP_HOST'] . url('admin/messages.php') : '');
    @mail($to, '=?UTF-8?B?' . base64_encode('[Website] Liên hệ mới từ ' . $f['name']) . '?=', $body,
        "Content-Type: text/plain; charset=UTF-8\r\n" . ($f['email'] ? 'Reply-To: ' . $f['email'] : ''));
}

flash('contact_ok', '1');
redirect($back);
