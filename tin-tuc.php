<?php
require __DIR__ . '/app/bootstrap.php';
$per = 9;
$total = count_published();
$pages = max(1, (int)ceil($total / $per));
$cur = min($pages, max(1, (int)($_GET['trang'] ?? 1)));
$posts = published_posts($per, ($cur - 1) * $per);
$page = ['title' => 'Tin tức', 'description' => 'Tin tức và hoạt động của ' . cfg('site_name')];
$navActive = 'news';
require ROOT . '/app/theme/header.php';
?>
<section class="section page-head">
  <div class="wrap">
    <header class="sec-head reveal">
      <p class="eyebrow">Tin tức</p>
      <h1 class="page-title">Bài viết &amp; hoạt động</h1>
    </header>
    <?php if ($posts): ?>
      <div class="posts">
        <?php foreach ($posts as $p) require ROOT . '/app/theme/post-card.php'; ?>
      </div>
      <?php if ($pages > 1): ?>
        <nav class="pager" aria-label="Phân trang">
          <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a href="<?= e(url('tin-tuc/' . ($i > 1 ? '?trang=' . $i : ''))) ?>" class="<?= $i === $cur ? 'is-cur' : '' ?>"><?= $i ?></a>
          <?php endfor; ?>
        </nav>
      <?php endif; ?>
    <?php else: ?>
      <p class="empty">Chưa có bài viết nào.</p>
    <?php endif; ?>
  </div>
</section>
<?php require ROOT . '/app/theme/footer.php';
