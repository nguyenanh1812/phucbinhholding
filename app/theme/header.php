<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(isset($page['title']) && $page['title'] ? $page['title'] . ' — ' . cfg('site_name') : cfg('site_name') . ' — ' . cfg('tagline')) ?></title>
<?php $desc = $page['description'] ?? cfg('description'); $ogimg = !empty($page['image']) ? media($page['image']) : url(cfg('og_image', '')); ?>
<meta name="description" content="<?= e($desc) ?>">
<meta property="og:type" content="<?= isset($post) ? 'article' : 'website' ?>">
<meta property="og:title" content="<?= e($page['title'] ?? cfg('site_name')) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<?php if ($ogimg && $ogimg !== url('')): ?><meta property="og:image" content="<?= e((isset($_SERVER['HTTP_HOST']) && !preg_match('#^https?://#', $ogimg) ? (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST'] : '') . $ogimg) ?>"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Lora:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('assets/styles.css')) ?>">
<script>document.documentElement.classList.add('js')</script>
</head>
<body>

<header class="nav" id="top">
  <div class="wrap nav__in">
    <a class="brand" href="<?= e(url('/')) ?>" aria-label="Phúc Bình Holding">
      <svg class="brand__mark" viewBox="0 0 48 48" aria-hidden="true">
        <circle cx="24" cy="24" r="22" fill="none" stroke="currentColor" stroke-width="2"/>
        <path d="M24 38V20" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
        <path d="M24 26c-7 0-11-5-11-11 7 0 11 4 11 11z" fill="#6f9a3e"/>
        <path d="M24 22c0-6 4-10 11-10 0 6-4 10-11 10z" fill="#3f6b2a"/>
        <circle cx="35" cy="11" r="3.2" fill="#e8b64a"/>
      </svg>
      <span><b>PHÚC BÌNH</b><small>HOLDING</small></span>
    </a>
    <button class="nav__toggle" aria-label="Mở menu" aria-expanded="false"><span></span><span></span><span></span></button>
    <nav class="nav__links">
      <a href="<?= e(url('/')) ?>#he-sinh-thai">Hệ sinh thái</a>
      <a href="<?= e(url('/')) ?>#gia-tri">Giá trị cốt lõi</a>
      <a href="<?= e(url('/')) ?>#san-pham">Sản phẩm</a>
      <a href="<?= e(url('/')) ?>#cong-dong">Cộng đồng</a>
      <a href="<?= e(url('tin-tuc/')) ?>">Tin tức</a>
      <a href="<?= e(url('/')) ?>#lien-he" class="btn btn--sm">Liên hệ</a>
    </nav>
  </div>
</header>

<main>
