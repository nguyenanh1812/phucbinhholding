<?php
require dirname(__DIR__) . '/app/bootstrap.php';
header('X-Frame-Options: DENY');
header('X-Robots-Tag: noindex');

function current_user(): ?array
{
    static $u = false;
    if ($u !== false) return $u;
    if (empty($_SESSION['uid'])) return $u = null;
    $st = db()->prepare('SELECT id, email, name FROM users WHERE id = ?');
    $st->execute([$_SESSION['uid']]);
    return $u = ($st->fetch() ?: null);
}

function require_login(): array
{
    $u = current_user();
    if (!$u) redirect(url('admin/login.php'));
    return $u;
}

function user_count(): int
{
    return (int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
}

function unread_count(): int
{
    return (int)db()->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn();
}

function admin_header(string $title, string $active = ''): void
{
    $u = current_user();
    $unread = $u ? unread_count() : 0;
    ?><!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?= e($title) ?> · Quản trị <?= e(cfg('site_name')) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('admin/admin.css')) ?>">
</head>
<body class="<?= $u ? 'is-auth' : 'is-guest' ?>">
<?php if ($u): ?>
<header class="top">
  <a class="top__brand" href="<?= e(url('admin/')) ?>"><b><?= e(cfg('site_name')) ?></b><small>Quản trị</small></a>
  <nav class="top__nav">
    <a href="<?= e(url('admin/')) ?>" class="<?= $active === 'posts' ? 'on' : '' ?>">Bài viết</a>
    <a href="<?= e(url('admin/edit.php')) ?>" class="<?= $active === 'new' ? 'on' : '' ?>">+ Viết bài</a>
    <a href="<?= e(url('admin/messages.php')) ?>" class="<?= $active === 'messages' ? 'on' : '' ?>">Liên hệ<?php if ($unread): ?> <span class="badge"><?= $unread ?></span><?php endif; ?></a>
    <a href="<?= e(url('admin/account.php')) ?>" class="<?= $active === 'account' ? 'on' : '' ?>">Tài khoản</a>
  </nav>
  <div class="top__right">
    <a href="<?= e(url('/')) ?>" target="_blank" rel="noopener">Xem web ↗</a>
    <form method="post" action="<?= e(url('admin/logout.php')) ?>"><?= csrf_field() ?><button class="linklike">Đăng xuất</button></form>
  </div>
</header>
<?php endif; ?>
<main class="page">
<?php if ($m = flash('ok')): ?><div class="alert ok"><?= e($m) ?></div><?php endif; ?>
<?php if ($m = flash('err')): ?><div class="alert err"><?= e($m) ?></div><?php endif; ?>
<?php
}

function admin_footer(string $extra = ''): void
{
    echo "</main>\n$extra\n</body>\n</html>";
}
