<?php
require __DIR__ . '/_auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $mid = (int)($_POST['id'] ?? 0);
    switch ($_POST['action'] ?? '') {
        case 'read':     db()->prepare('UPDATE messages SET is_read = 1 WHERE id = ?')->execute([$mid]); break;
        case 'unread':   db()->prepare('UPDATE messages SET is_read = 0 WHERE id = ?')->execute([$mid]); break;
        case 'read_all': db()->exec('UPDATE messages SET is_read = 1'); flash('ok', 'Đã đánh dấu tất cả là đã đọc.'); break;
        case 'delete':   db()->prepare('DELETE FROM messages WHERE id = ?')->execute([$mid]); flash('ok', 'Đã xoá tin nhắn.'); break;
    }
    redirect(url('admin/messages.php'));
}
$rows = db()->query('SELECT * FROM messages ORDER BY id DESC LIMIT 500')->fetchAll();
$labels = ['phone' => 'Điện thoại', 'email' => 'Email', 'org' => 'Tổ chức', 'topic' => 'Quan tâm'];
admin_header('Liên hệ', 'messages');
?>
<div class="head">
  <h1>Tin nhắn liên hệ</h1>
  <?php if (unread_count()): ?>
  <form method="post"><?= csrf_field() ?><button class="btn ghost" name="action" value="read_all">Đánh dấu đã đọc tất cả</button></form>
  <?php endif; ?>
</div>
<?php if (!$rows): ?>
  <div class="empty-box"><p>Chưa có tin nhắn nào. Khi khách gửi form liên hệ trên web, tin nhắn sẽ hiện ở đây.</p></div>
<?php endif; ?>
<div class="msgs">
<?php foreach ($rows as $m): ?>
  <article class="msg <?= $m['is_read'] ? '' : 'unread' ?>">
    <header>
      <b><?= e($m['name']) ?></b>
      <span class="muted"><?= e(date('H:i d/m/Y', strtotime($m['created_at']))) ?></span>
    </header>
    <dl>
      <?php foreach ($labels as $k => $lb): if ($m[$k] === '' || $m[$k] === null) continue; ?>
        <div><dt><?= $lb ?></dt><dd><?php if ($k === 'email'): ?><a href="mailto:<?= e($m[$k]) ?>"><?= e($m[$k]) ?></a><?php elseif ($k === 'phone'): ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $m[$k])) ?>"><?= e($m[$k]) ?></a><?php else: ?><?= e($m[$k]) ?><?php endif; ?></dd></div>
      <?php endforeach; ?>
    </dl>
    <?php if ($m['message']): ?><p class="msg__body"><?= nl2br(e($m['message'])) ?></p><?php endif; ?>
    <form method="post" class="msg__act">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
      <?php if ($m['is_read']): ?><button class="linklike" name="action" value="unread">Đánh dấu chưa đọc</button><?php else: ?><button class="linklike" name="action" value="read">Đánh dấu đã đọc</button><?php endif; ?>
      <button class="linklike red" name="action" value="delete" onclick="return confirm('Xoá tin nhắn này?')">Xoá</button>
    </form>
  </article>
<?php endforeach; ?>
</div>
<?php admin_footer();
