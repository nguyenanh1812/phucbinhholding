<?php
$desc  = $page['description'] ?? cfg('description');
$ogimg = !empty($page['image']) ? media($page['image']) : (cfg('og_image') ? url(cfg('og_image')) : '');
if ($ogimg && !preg_match('#^https?://#', $ogimg) && isset($_SERVER['HTTP_HOST'])) {
    $ogimg = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $ogimg;
}
$isHome = !empty($isHome);
$nav = [
    'cau-chuyen'   => 'Câu chuyện',
    'cong-nghe'    => 'Công nghệ',
    'he-sinh-thai' => 'Hệ sinh thái',
    'cong-dong'    => 'Cộng đồng',
];
?><!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(!empty($page['title']) ? $page['title'] . ' — ' . cfg('site_name') : cfg('site_name') . ' — ' . cfg('tagline')) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="theme-color" content="#14773A">
<meta property="og:type" content="<?= isset($post) ? 'article' : 'website' ?>">
<meta property="og:title" content="<?= e($page['title'] ?? cfg('site_name')) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<?php if ($ogimg): ?><meta property="og:image" content="<?= e($ogimg) ?>"><?php endif; ?>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='16' fill='%2314773A'/%3E%3Cpath d='M16 25V14M16 17c0-4.5-3.3-7-8-7 0 4.5 3.3 7 8 7zM16 14.5c0-3.6 2.8-6 7-6 0 3.6-2.8 6-7 6z' fill='none' stroke='%23fff' stroke-width='1.8' stroke-linecap='round'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('assets/styles.css')) ?>">
<script>document.documentElement.classList.add('js')</script>
</head>
<body class="<?= $isHome ? 'is-home' : 'is-inner' ?>">
<?php require __DIR__ . '/icons.php'; ?>
<a class="skip" href="#main">Bỏ qua menu</a>

<div class="topbar">
  <div class="wrap topbar__in">
    <span class="topbar__left"><svg class="ic"><use href="#i-leaf"/></svg>Hệ sinh thái dinh dưỡng công nghệ Quang Sinh</span>
    <nav class="topbar__right" aria-label="Liên kết nhanh">
      <a href="https://iart-si.com" target="_blank" rel="noopener">Viện IART-SI</a>
      <a href="<?= e(url('tin-tuc/')) ?>">Tin tức</a>
      <a href="<?= e(url('/')) ?>#lien-he">Liên hệ</a>
      <span>VN</span>
    </nav>
  </div>
</div>

<header class="hdr" id="top">
  <div class="wrap hdr__in">
    <a class="logo" href="<?= e(url('/')) ?>" aria-label="Phúc Bình Holding — Trang chủ">
      <svg class="logo__mark" viewBox="0 0 40 40" aria-hidden="true">
        <circle cx="20" cy="20" r="19" fill="currentColor"/>
        <path d="M20 31V17.5" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/>
        <path d="M20 21.5c0-5.6-4-8.6-9.5-8.6 0 5.6 4 8.6 9.5 8.6z" fill="none" stroke="#fff" stroke-width="1.6"/>
        <path d="M20 18.2c0-4.4 3.3-7.4 8.4-7.4 0 4.4-3.3 7.4-8.4 7.4z" fill="#F6B43C"/>
      </svg>
      <span class="logo__txt"><b>Phúc Bình<sup>Holding</sup></b><small>Dẫn lối từ vườn đến sức khỏe tế bào</small></span>
    </a>
    <nav class="hdr__nav" aria-label="Menu chính">
      <?php foreach ($nav as $id => $label): ?>
        <a href="<?= e(url('/')) ?>#<?= $id ?>"><?= $label ?></a>
      <?php endforeach; ?>
      <a href="<?= e(url('tin-tuc/')) ?>" class="<?= !empty($navActive) && $navActive === 'news' ? 'is-on' : '' ?>">Tin tức</a>
      <a class="hdr__cta" href="<?= e(url('/')) ?>#lien-he">Liên hệ</a>
    </nav>
    <button class="burger" aria-label="Mở menu" aria-expanded="false" aria-controls="mnav"><span></span><span></span><span></span></button>
  </div>
</header>

<div class="mnav" id="mnav" hidden>
  <nav>
    <a href="<?= e(url('/')) ?>">Trang chủ</a>
    <?php foreach ($nav as $id => $label): ?>
      <a href="<?= e(url('/')) ?>#<?= $id ?>"><?= $label ?></a>
    <?php endforeach; ?>
    <a href="<?= e(url('tin-tuc/')) ?>">Tin tức</a>
    <a href="<?= e(url('/')) ?>#lien-he">Liên hệ</a>
    <a href="https://iart-si.com" target="_blank" rel="noopener">Viện IART-SI ↗</a>
  </nav>
</div>

<main id="main">
