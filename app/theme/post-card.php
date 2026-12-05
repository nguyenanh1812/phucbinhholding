<article class="post-card reveal">
  <a href="<?= e(post_url($p)) ?>" class="post-card__img">
    <?php if ($p['cover']): ?><img src="<?= e(media($p['cover'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy"><?php else: ?><span class="post-card__ph" aria-hidden="true"></span><?php endif; ?>
  </a>
  <div class="post-card__body">
    <p class="post-card__meta"><?php if ($p['category']): ?><span><?= e($p['category']) ?></span> · <?php endif; ?><?= fmt_date($p['published_at']) ?></p>
    <h3><a href="<?= e(post_url($p)) ?>"><?= e($p['title']) ?></a></h3>
    <p><?= e(post_excerpt($p)) ?></p>
  </div>
</article>
