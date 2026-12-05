<?php
// Tạo tài khoản quản trị đầu tiên. Chỉ mở được khi chưa có tài khoản nào,
// và phải nhập mã cài đặt nằm trong file data/SETUP_KEY trên máy chủ.
require __DIR__ . '/_auth.php';
if (user_count() > 0) redirect(url('admin/login.php'));

$keyFile = ROOT . '/data/SETUP_KEY';
if (!is_file($keyFile)) {
    file_put_contents($keyFile, strtoupper(bin2hex(random_bytes(4))) . "\n");
    @chmod($keyFile, 0600);
}
$error = '';
$v = ['name' => '', 'email' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $v['name'] = trim((string)($_POST['name'] ?? ''));
    $v['email'] = mb_strtolower(trim((string)($_POST['email'] ?? '')));
    $pass = (string)($_POST['password'] ?? '');
    if (too_many('setup', 10, 900)) $error = 'Thử quá nhiều lần, vui lòng đợi 15 phút.';
    elseif (!hash_equals(trim((string)file_get_contents($keyFile)), strtoupper(trim((string)($_POST['key'] ?? ''))))) { hit('setup'); $error = 'Mã cài đặt không đúng.'; }
    elseif ($v['name'] === '' || !filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $error = 'Vui lòng nhập họ tên và email hợp lệ.';
    elseif (mb_strlen($pass) < 8) $error = 'Mật khẩu cần ít nhất 8 ký tự.';
    else {
        db()->prepare('INSERT INTO users(email, name, password_hash) VALUES(?,?,?)')
            ->execute([$v['email'], $v['name'], password_hash($pass, PASSWORD_DEFAULT)]);
        @unlink($keyFile);
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)db()->lastInsertId();
        flash('ok', 'Đã tạo tài khoản quản trị. Chào mừng ' . $v['name'] . '!');
        redirect(url('admin/'));
    }
}
admin_header('Cài đặt lần đầu');
?>
<div class="auth">
  <h1>Cài đặt lần đầu</h1>
  <p class="muted">Tạo tài khoản quản trị cho <?= e(cfg('site_name')) ?>. Mã cài đặt nằm trong file <code>data/SETUP_KEY</code> trên máy chủ.</p>
  <?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="stack">
    <?= csrf_field() ?>
    <label>Mã cài đặt<input name="key" required autocomplete="off"></label>
    <label>Họ tên<input name="name" value="<?= e($v['name']) ?>" required></label>
    <label>Email đăng nhập<input type="email" name="email" value="<?= e($v['email']) ?>" required autocomplete="username"></label>
    <label>Mật khẩu (ít nhất 8 ký tự)<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
    <button class="btn">Tạo tài khoản</button>
  </form>
</div>
<?php admin_footer();
