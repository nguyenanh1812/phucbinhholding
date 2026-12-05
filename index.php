<?php
require __DIR__ . '/app/bootstrap.php';
$isHome = true;
$page = ['title' => null, 'description' => cfg('description')];
$latest = published_posts(3);
$sent = flash('contact_ok');
$err  = flash('contact_err');
require ROOT . '/app/theme/header.php';
require ROOT . '/app/theme/home.php';
require ROOT . '/app/theme/footer.php';
