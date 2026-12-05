<?php
require __DIR__ . '/_auth.php';
if (user_count() === 0) redirect(url('admin/setup.php'));
if (current_user()) redirect(url('admin/'));

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
    if (too_many('login', 5, 900)) {
        $error = 'Đăng nhập sai quá nhiều lần. Vui lòng thử lại sau 15 phút.';
    } else {
        $st = db()->prepare('SELECT * FROM users WHERE email = ?');
        $st->execute([$email]);
        $u = $st->fetch();
        if ($u && password_verify((string)($_POST['password'] ?? ''), $u['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['uid'] = (int)$u['id'];
            clear_hits('login');
            redirect(url('admin/'));
        }
        hit('login');
        $error = 'Email hoặc mật khẩu chưa đúng.';
    }
}
admin_header('Đăng nhập');
?>
<div class="auth">
  <h1><?= e(cfg('site_name')) ?></h1>
  <p class="muted">Đăng nhập trang quản trị</p>
  <?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="stack">
    <?= csrf_field() ?>
    <label>Email<input type="email" name="email" value="<?= e($email) ?>" required autofocus autocomplete="username"></label>
    <label>Mật khẩu<input type="password" name="password" required autocomplete="current-password"></label>
    <button class="btn">Đăng nhập</button>
  </form>
</div>
<?php admin_footer();
