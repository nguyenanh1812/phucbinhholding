<?php
require __DIR__ . '/_auth.php';
$me = require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'profile') {
        $name = trim((string)($_POST['name'] ?? ''));
        $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) flash('err', 'Vui lòng nhập họ tên và email hợp lệ.');
        else {
            try {
                db()->prepare('UPDATE users SET name = ?, email = ? WHERE id = ?')->execute([$name, $email, $me['id']]);
                flash('ok', 'Đã cập nhật thông tin.');
            } catch (PDOException $ex) { flash('err', 'Email này đã có người dùng.'); }
        }
    } elseif ($action === 'password') {
        $st = db()->prepare('SELECT password_hash FROM users WHERE id = ?'); $st->execute([$me['id']]);
        $new = (string)($_POST['new'] ?? '');
        if (!password_verify((string)($_POST['current'] ?? ''), (string)$st->fetchColumn())) flash('err', 'Mật khẩu hiện tại chưa đúng.');
        elseif (mb_strlen($new) < 8) flash('err', 'Mật khẩu mới cần ít nhất 8 ký tự.');
        elseif ($new !== ($_POST['confirm'] ?? '')) flash('err', 'Hai lần nhập mật khẩu mới không khớp.');
        else {
            db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $me['id']]);
            session_regenerate_id(true);
            flash('ok', 'Đã đổi mật khẩu.');
        }
    } elseif ($action === 'add_user') {
        $name = trim((string)($_POST['name'] ?? ''));
        $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
        $pass = (string)($_POST['password'] ?? '');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($pass) < 8) flash('err', 'Cần họ tên, email hợp lệ và mật khẩu ít nhất 8 ký tự.');
        else {
            try {
                db()->prepare('INSERT INTO users(email, name, password_hash) VALUES(?,?,?)')->execute([$email, $name, password_hash($pass, PASSWORD_DEFAULT)]);
                flash('ok', 'Đã thêm người quản trị ' . $name . '.');
            } catch (PDOException $ex) { flash('err', 'Email này đã có người dùng.'); }
        }
    } elseif ($action === 'remove_user') {
        $uid = (int)($_POST['id'] ?? 0);
        if ($uid === (int)$me['id']) flash('err', 'Không thể tự xoá tài khoản đang đăng nhập.');
        else { db()->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]); flash('ok', 'Đã xoá người quản trị.'); }
    }
    redirect(url('admin/account.php'));
}
$me = current_user();
$users = db()->query('SELECT id, name, email, created_at FROM users ORDER BY id')->fetchAll();
admin_header('Tài khoản', 'account');
?>
<div class="head"><h1>Tài khoản</h1></div>
<div class="grid2">
  <form method="post" class="card stack">
    <h3>Thông tin của bạn</h3>
    <?= csrf_field() ?><input type="hidden" name="action" value="profile">
    <label>Họ tên<input name="name" value="<?= e($me['name']) ?>" required></label>
    <label>Email đăng nhập<input type="email" name="email" value="<?= e($me['email']) ?>" required></label>
    <button class="btn">Lưu</button>
  </form>
  <form method="post" class="card stack">
    <h3>Đổi mật khẩu</h3>
    <?= csrf_field() ?><input type="hidden" name="action" value="password">
    <label>Mật khẩu hiện tại<input type="password" name="current" required autocomplete="current-password"></label>
    <label>Mật khẩu mới<input type="password" name="new" required minlength="8" autocomplete="new-password"></label>
    <label>Nhập lại mật khẩu mới<input type="password" name="confirm" required minlength="8" autocomplete="new-password"></label>
    <button class="btn">Đổi mật khẩu</button>
  </form>
  <div class="card">
    <h3>Người quản trị</h3>
    <ul class="users">
      <?php foreach ($users as $u): ?>
        <li><span><b><?= e($u['name']) ?></b><small><?= e($u['email']) ?></small></span>
          <?php if ((int)$u['id'] !== (int)$me['id']): ?>
          <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="remove_user"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button class="linklike red" onclick="return confirm('Xoá quyền quản trị của <?= e($u['name']) ?>?')">Xoá</button></form>
          <?php else: ?><small class="muted">(bạn)</small><?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <form method="post" class="card stack">
    <h3>Thêm người quản trị</h3>
    <?= csrf_field() ?><input type="hidden" name="action" value="add_user">
    <label>Họ tên<input name="name" required></label>
    <label>Email<input type="email" name="email" required autocomplete="off"></label>
    <label>Mật khẩu ban đầu (ít nhất 8 ký tự)<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
    <button class="btn ghost">Thêm</button>
  </form>
</div>
<?php admin_footer();
