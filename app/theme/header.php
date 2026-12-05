<?php
$desc  = $page['description'] ?? cfg('description');
$ogimg = !empty($page['image']) ? media($page['image']) : (cfg('og_image') ? url(cfg('og_image')) : '');
if ($ogimg && !preg_match('#^https?://#', $ogimg) && isset($_SERVER['HTTP_HOST'])) {
    $ogimg = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $ogimg;
}
$isHome = !empty($isHome);
$nav = [
    'he-sinh-thai' => 'Hệ sinh thái',
    'san-pham'     => 'Sản phẩm',
    'gia-tri'      => 'Giá trị',
    'cong-dong'    => 'Cộng đồng',
];
?><!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(!empty($page['title']) ? $page['title'] . ' — ' . cfg('site_name') : cfg('site_name') . ' — ' . cfg('tagline')) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="theme-color" content="#1f2b1f">
<meta property="og:type" content="<?= isset($post) ? 'article' : 'website' ?>">
<meta property="og:title" content="<?= e($page['title'] ?? cfg('site_name')) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<?php if ($ogimg): ?><meta property="og:image" content="<?= e($ogimg) ?>"><?php endif; ?>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='16' fill='%231f2b1f'/%3E%3Cpath d='M16 25V14M16 17c0-4.5-3.3-7-8-7 0 4.5 3.3 7 8 7zM16 14.5c0-3.6 2.8-6 7-6 0 3.6-2.8 6-7 6z' fill='none' stroke='%23e9dcc0' stroke-width='1.8' stroke-linecap='round'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..700&family=Be+Vietnam+Pro:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('assets/styles.css')) ?>">
<script>document.documentElement.classList.add('js')</script>
</head>
<body class="<?= $isHome ? 'is-home' : 'is-inner' ?>">
<?php require __DIR__ . '/icons.php'; ?>
<a class="skip" href="#main">Bỏ qua menu</a>

<header class="hdr" id="top">
  <div class="wrap hdr__in">
    <a class="logo" href="<?= e(url('/')) ?>" aria-label="Phúc Bình Holding — Trang chủ">
      <svg class="logo__mark" viewBox="0 0 40 40" aria-hidden="true">
        <circle cx="20" cy="20" r="19" fill="currentColor"/>
        <path d="M20 31V17.5" stroke="var(--logo-ink)" stroke-width="1.8" stroke-linecap="round"/>
        <path d="M20 21.5c0-5.6-4-8.6-9.5-8.6 0 5.6 4 8.6 9.5 8.6z" fill="none" stroke="var(--logo-ink)" stroke-width="1.6"/>
        <path d="M20 18.2c0-4.4 3.3-7.4 8.4-7.4 0 4.4-3.3 7.4-8.4 7.4z" fill="var(--logo-ink)"/>
      </svg>
      <span class="logo__txt"><b>Phúc Bình</b><small>Holding</small></span>
    </a>
    <nav class="hdr__nav" aria-label="Menu chính">
      <?php foreach ($nav as $id => $label): ?>
        <a href="<?= e(url('/')) ?>#<?= $id ?>"><?= $label ?></a>
      <?php endforeach; ?>
      <a href="<?= e(url('tin-tuc/')) ?>" class="<?= !empty($navActive) && $navActive === 'news' ? 'is-on' : '' ?>">Tin tức</a>
    </nav>
    <a class="btn btn--sm hdr__cta" href="<?= e(url('/')) ?>#lien-he">Liên hệ<svg class="ic"><use href="#i-arrow"/></svg></a>
    <button class="burger" aria-label="Mở menu" aria-expanded="false" aria-controls="mnav"><span></span><span></span></button>
  </div>
</header>

<div class="mnav" id="mnav" hidden>
  <nav>
    <?php $i = 1; foreach ($nav as $id => $label): ?>
      <a href="<?= e(url('/')) ?>#<?= $id ?>"><small>0<?= $i++ ?></small><?= $label ?></a>
    <?php endforeach; ?>
    <a href="<?= e(url('tin-tuc/')) ?>"><small>0<?= $i++ ?></small>Tin tức</a>
    <a href="<?= e(url('/')) ?>#lien-he"><small>0<?= $i ?></small>Liên hệ</a>
  </nav>
  <p>Hệ sinh thái dinh dưỡng công nghệ Quang Sinh</p>
</div>

<main id="main">
