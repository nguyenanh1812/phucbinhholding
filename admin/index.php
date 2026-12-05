<?php
require __DIR__ . '/_auth.php';
require_login();
$q = trim((string)($_GET['q'] ?? ''));
$sql = 'SELECT id, title, slug, category, status, published_at, updated_at, cover FROM posts';
$args = [];
if ($q !== '') { $sql .= ' WHERE title LIKE ?'; $args[] = '%' . $q . '%'; }
$sql .= ' ORDER BY published_at DESC, id DESC';
$st = db()->prepare($sql); $st->execute($args);
$posts = $st->fetchAll();
$now = date('Y-m-d H:i:s');
admin_header('Bài viết', 'posts');
?>
<div class="head">
  <h1>Bài viết</h1>
  <form class="search" method="get"><input name="q" value="<?= e($q) ?>" placeholder="Tìm theo tiêu đề…"></form>
  <a class="btn" href="<?= e(url('admin/edit.php')) ?>">+ Viết bài mới</a>
</div>
<?php if (!$posts): ?>
  <div class="empty-box">
    <p><?= $q !== '' ? 'Không có bài nào khớp.' : 'Chưa có bài viết nào.' ?></p>
    <?php if ($q === ''): ?><a class="btn" href="<?= e(url('admin/edit.php')) ?>">Viết bài đầu tiên</a><?php endif; ?>
  </div>
<?php else: ?>
<div class="table">
  <?php foreach ($posts as $p):
    $state = $p['status'] !== 'published' ? ['Nháp', 'draft'] : ($p['published_at'] > $now ? ['Hẹn giờ', 'sched'] : ['Đã đăng', 'live']); ?>
  <div class="row">
    <a class="row__thumb" href="<?= e(url('admin/edit.php?id=' . $p['id'])) ?>"><?php if ($p['cover']): ?><img src="<?= e(media($p['cover'])) ?>" alt=""><?php endif; ?></a>
    <div class="row__main">
      <a class="row__title" href="<?= e(url('admin/edit.php?id=' . $p['id'])) ?>"><?= e($p['title']) ?></a>
      <div class="row__meta"><span class="pill <?= $state[1] ?>"><?= $state[0] ?></span> <?= e($p['category'] ?: 'Chưa phân loại') ?> · <?= fmt_date($p['published_at']) ?></div>
    </div>
    <div class="row__act">
      <a href="<?= e(post_url($p)) ?>" target="_blank" rel="noopener"><?= $state[1] === 'live' ? 'Xem' : 'Xem trước' ?></a>
      <a href="<?= e(url('admin/edit.php?id=' . $p['id'])) ?>">Sửa</a>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif;
admin_footer();
