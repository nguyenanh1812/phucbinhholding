<?php
require __DIR__ . '/app/bootstrap.php';
$slug = (string)($_GET['slug'] ?? '');
// Người quản trị đã đăng nhập được xem trước bài nháp
$isAdmin = !empty($_SESSION['uid']);
$post = $slug !== '' ? find_post($slug, $isAdmin) : null;
if (!$post) {
    http_response_code(404);
    $page = ['title' => 'Không tìm thấy bài viết'];
    $navActive = 'news';
require ROOT . '/app/theme/header.php';
    echo '<section class="section page-head"><div class="wrap narrow"><h1 class="page-title">Không tìm thấy bài viết</h1><p class="empty">Bài viết không tồn tại hoặc đã bị gỡ. <a class="link" href="' . e(url('tin-tuc/')) . '">Xem các bài khác →</a></p></div></section>';
    require ROOT . '/app/theme/footer.php';
    exit;
}
$prev = adjacent_post($post, 'prev');
$next = adjacent_post($post, 'next');
$page = ['title' => $post['title'], 'description' => post_excerpt($post, 40), 'image' => $post['cover']];
$navActive = 'news';
require ROOT . '/app/theme/header.php';
?>
<article class="article">
  <header class="article__head wrap narrow">
    <a class="link" href="<?= e(url('tin-tuc/')) ?>">← Tất cả bài viết</a>
    <?php if ($post['status'] !== 'published' || $post['published_at'] > date('Y-m-d H:i:s')): ?>
      <p class="draft-note">Bản xem trước: bài này chưa hiện công khai.</p>
    <?php endif; ?>
    <p class="post-card__meta"><?php if ($post['category']): ?><span><?= e($post['category']) ?></span> · <?php endif; ?><?= fmt_date($post['published_at']) ?></p>
    <h1><?= e($post['title']) ?></h1>
    <?php if ($post['excerpt']): ?><p class="article__lead"><?= e($post['excerpt']) ?></p><?php endif; ?>
  </header>
  <?php if ($post['cover']): ?>
    <figure class="article__cover wrap"><img src="<?= e(media($post['cover'])) ?>" alt="<?= e($post['title']) ?>"></figure>
  <?php endif; ?>
  <div class="article__body wrap narrow"><?= render_content($post['content']) ?></div>
  <nav class="article__nav wrap narrow">
    <?php if ($prev): ?><a href="<?= e(post_url($prev)) ?>"><small>Bài trước</small><?= e($prev['title']) ?></a><?php else: ?><span></span><?php endif; ?>
    <?php if ($next): ?><a href="<?= e(post_url($next)) ?>" class="right"><small>Bài sau</small><?= e($next['title']) ?></a><?php endif; ?>
  </nav>
</article>
<?php require ROOT . '/app/theme/footer.php';
