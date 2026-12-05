<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
$GLOBALS['CFG'] = require ROOT . '/app/config.php';
date_default_timezone_set(cfg('timezone', 'Asia/Ho_Chi_Minh'));
mb_internal_encoding('UTF-8');
ini_set('display_errors', '0');
ini_set('log_errors', '1');

if (session_status() === PHP_SESSION_NONE) {
    session_name('sid');
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'use_strict_mode' => true,
    ]);
}

function cfg(string $key, $default = null)
{
    return $GLOBALS['CFG'][$key] ?? $default;
}

/* ---------- Database ---------- */

function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;
    $dir = ROOT . '/data';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $pdo = new PDO('sqlite:' . $dir . '/site.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA journal_mode = WAL; PRAGMA foreign_keys = ON;');
    $pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  email TEXT NOT NULL UNIQUE,
  name TEXT NOT NULL,
  password_hash TEXT NOT NULL,
  created_at TEXT NOT NULL DEFAULT (datetime('now','localtime'))
);
CREATE TABLE IF NOT EXISTS posts (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  title TEXT NOT NULL,
  slug TEXT NOT NULL UNIQUE,
  category TEXT,
  excerpt TEXT,
  content TEXT NOT NULL DEFAULT '',
  cover TEXT,
  status TEXT NOT NULL DEFAULT 'draft',
  published_at TEXT NOT NULL,
  created_at TEXT NOT NULL DEFAULT (datetime('now','localtime')),
  updated_at TEXT NOT NULL DEFAULT (datetime('now','localtime'))
);
CREATE INDEX IF NOT EXISTS idx_posts_pub ON posts(status, published_at);
CREATE TABLE IF NOT EXISTS messages (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT, phone TEXT, email TEXT, org TEXT, topic TEXT, message TEXT,
  ip TEXT, is_read INTEGER NOT NULL DEFAULT 0,
  created_at TEXT NOT NULL DEFAULT (datetime('now','localtime'))
);
CREATE TABLE IF NOT EXISTS attempts (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  kind TEXT NOT NULL, ip TEXT NOT NULL,
  at INTEGER NOT NULL
);
SQL);
    return $pdo;
}

/* ---------- Helpers ---------- */

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return rtrim((string)cfg('base', ''), '/') . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = ROOT . '/' . ltrim($path, '/');
    return url($path) . (is_file($file) ? '?v=' . filemtime($file) : '');
}

/** Đường dẫn ảnh lưu trong DB là tương đối (uploads/...), hoặc URL đầy đủ */
function media(?string $path): string
{
    if (!$path) return '';
    return preg_match('#^https?://#', $path) ? $path : url($path);
}

function redirect(string $to): void
{
    header('Location: ' . $to);
    exit;
}

function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function flash(string $key, ?string $msg = null): ?string
{
    if ($msg !== null) { $_SESSION['flash'][$key] = $msg; return null; }
    $m = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $m;
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $sent = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(419);
        exit('Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại.');
    }
}

/* ---------- Giới hạn số lần thử (đăng nhập, gửi form) ---------- */

function too_many(string $kind, int $max, int $windowSec): bool
{
    $st = db()->prepare('SELECT COUNT(*) FROM attempts WHERE kind = ? AND ip = ? AND at > ?');
    $st->execute([$kind, client_ip(), time() - $windowSec]);
    return (int)$st->fetchColumn() >= $max;
}

function hit(string $kind): void
{
    db()->prepare('INSERT INTO attempts(kind, ip, at) VALUES(?,?,?)')->execute([$kind, client_ip(), time()]);
    db()->prepare('DELETE FROM attempts WHERE at < ?')->execute([time() - 86400]);
}

function clear_hits(string $kind): void
{
    db()->prepare('DELETE FROM attempts WHERE kind = ? AND ip = ?')->execute([$kind, client_ip()]);
}

/* ---------- Bài viết ---------- */

function slugify(string $s): string
{
    $s = mb_strtolower(trim($s));
    $map = [
        'a' => 'àáạảãâầấậẩẫăằắặẳẵ', 'e' => 'èéẹẻẽêềếệểễ', 'i' => 'ìíịỉĩ',
        'o' => 'òóọỏõôồốộổỗơờớợởỡ', 'u' => 'ùúụủũưừứựửữ', 'y' => 'ỳýỵỷỹ', 'd' => 'đ',
    ];
    foreach ($map as $ascii => $chars) {
        $s = preg_replace('/[' . $chars . ']/u', $ascii, $s);
    }
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    $s = trim((string)$s, '-');
    return $s !== '' ? mb_substr($s, 0, 90) : 'bai-viet';
}

function unique_slug(string $base, ?int $exceptId = null): string
{
    $slug = $base; $i = 2;
    $st = db()->prepare('SELECT id FROM posts WHERE slug = ? AND id IS NOT ?');
    while (true) {
        $st->execute([$slug, $exceptId]);
        if (!$st->fetchColumn()) return $slug;
        $slug = $base . '-' . $i++;
    }
}

const PUBLISHED_WHERE = "status = 'published' AND published_at <= datetime('now','localtime')";

function published_posts(int $limit, int $offset = 0): array
{
    $st = db()->prepare('SELECT * FROM posts WHERE ' . PUBLISHED_WHERE . ' ORDER BY published_at DESC, id DESC LIMIT ? OFFSET ?');
    $st->execute([$limit, $offset]);
    return $st->fetchAll();
}

function count_published(): int
{
    return (int)db()->query('SELECT COUNT(*) FROM posts WHERE ' . PUBLISHED_WHERE)->fetchColumn();
}

function find_post(string $slug, bool $allowDraft = false): ?array
{
    $sql = 'SELECT * FROM posts WHERE slug = ?' . ($allowDraft ? '' : ' AND ' . PUBLISHED_WHERE);
    $st = db()->prepare($sql);
    $st->execute([$slug]);
    return $st->fetch() ?: null;
}

function adjacent_post(array $post, string $dir): ?array
{
    $cmp = $dir === 'prev' ? '<' : '>';
    $ord = $dir === 'prev' ? 'DESC' : 'ASC';
    $st = db()->prepare('SELECT title, slug FROM posts WHERE ' . PUBLISHED_WHERE .
        " AND (published_at $cmp ? OR (published_at = ? AND id $cmp ?)) ORDER BY published_at $ord, id $ord LIMIT 1");
    $st->execute([$post['published_at'], $post['published_at'], $post['id']]);
    return $st->fetch() ?: null;
}

function post_url(array $p): string
{
    return url('tin-tuc/' . $p['slug']);
}

function fmt_date(string $ts): string
{
    return date('d/m/Y', strtotime($ts));
}

function post_excerpt(array $p, int $words = 28): string
{
    $text = trim((string)($p['excerpt'] ?: strip_tags(str_replace('</p>', ' </p>', $p['content']))));
    $text = preg_replace('/\s+/u', ' ', html_entity_decode($text, ENT_QUOTES, 'UTF-8'));
    $parts = explode(' ', $text);
    return count($parts) > $words ? implode(' ', array_slice($parts, 0, $words)) . '…' : $text;
}

/* ---------- Làm sạch HTML nội dung bài viết ---------- */

function clean_html(string $html): string
{
    $allowed = [
        'p' => [], 'br' => [], 'h2' => [], 'h3' => [], 'h4' => [], 'strong' => [], 'b' => [], 'em' => [],
        'i' => [], 'u' => [], 's' => [], 'a' => ['href', 'target', 'rel'], 'ul' => [], 'ol' => [], 'li' => [],
        'blockquote' => [], 'img' => ['src', 'alt'], 'figure' => [], 'figcaption' => [], 'hr' => [],
        'pre' => [], 'code' => [], 'span' => [], 'sub' => [], 'sup' => [],
        'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [], 'th' => [], 'td' => [],
    ];
    if (trim($html) === '') return '';
    $doc = new DOMDocument('1.0', 'UTF-8');
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="UTF-8"><div id="__root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    $root = $doc->getElementById('__root');
    if (!$root) return '';

    $walk = function (DOMNode $node) use (&$walk, $allowed, $doc) {
        for ($i = $node->childNodes->length - 1; $i >= 0; $i--) {
            $child = $node->childNodes->item($i);
            if ($child instanceof DOMComment) { $node->removeChild($child); continue; }
            if (!$child instanceof DOMElement) continue;
            $tag = strtolower($child->tagName);
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'svg', 'math'], true)) {
                $node->removeChild($child); continue;
            }
            $walk($child);
            if (!isset($allowed[$tag])) {
                while ($child->firstChild) $node->insertBefore($child->firstChild, $child);
                $node->removeChild($child); continue;
            }
            $keepClass = '';
            if ($child->hasAttribute('class') && preg_match_all('/\bql-align-(center|right|justify)\b/', $child->getAttribute('class'), $m)) {
                $keepClass = implode(' ', $m[0]);
            }
            foreach (iterator_to_array($child->attributes) as $attr) {
                $name = strtolower($attr->name);
                if (!in_array($name, $allowed[$tag], true)) { $child->removeAttribute($attr->name); continue; }
                $val = trim($attr->value);
                if (in_array($name, ['href', 'src'], true) && !preg_match('#^(https?:|mailto:|tel:|/|uploads/|\#)#i', $val)) {
                    $child->removeAttribute($attr->name);
                }
            }
            if ($keepClass) $child->setAttribute('class', $keepClass);
            if ($tag === 'a' && $child->getAttribute('target') === '_blank') $child->setAttribute('rel', 'noopener');
            if ($tag === 'img') {
                if (!$child->hasAttribute('src')) { $node->removeChild($child); continue; }
                $child->setAttribute('loading', 'lazy');
            }
        }
    };
    $walk($root);
    $out = '';
    foreach ($root->childNodes as $c) $out .= $doc->saveHTML($c);
    return $out;
}

/** Ảnh trong nội dung lưu dạng "uploads/..." — gắn thêm base khi hiển thị */
function render_content(string $html): string
{
    $base = rtrim((string)cfg('base', ''), '/') . '/';
    return preg_replace('/(<img[^>]+src=")(uploads\/)/i', '$1' . $base . '$2', $html);
}

/* ---------- Tải ảnh ---------- */

function save_upload(array $file): string
{
    $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if (in_array($err, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        throw new RuntimeException('Ảnh vượt giới hạn của máy chủ (' . ini_get('upload_max_filesize') . '). Hãy chọn ảnh nhỏ hơn.');
    }
    if ($err !== UPLOAD_ERR_OK) throw new RuntimeException('Tải ảnh không thành công (mã lỗi ' . $err . ').');
    if ($file['size'] > 15 * 1024 * 1024) throw new RuntimeException('Ảnh quá lớn, tối đa 15 MB.');
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($types[$mime]) || @getimagesize($file['tmp_name']) === false) {
        throw new RuntimeException('Chỉ nhận ảnh JPG, PNG, WEBP hoặc GIF.');
    }
    $rel = 'uploads/' . date('Y/m');
    if (!is_dir(ROOT . '/' . $rel)) mkdir(ROOT . '/' . $rel, 0775, true);
    $name = date('dHis') . '-' . bin2hex(random_bytes(4)) . '.' . $types[$mime];
    $dest = ROOT . "/$rel/$name";
    if (extension_loaded('gd')) {
        reencode_image($file['tmp_name'], $dest, $mime);
    } elseif (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Không lưu được ảnh lên máy chủ.');
    }
    return "$rel/$name";
}

/** Vẽ lại ảnh bằng GD: bỏ mọi dữ liệu lạ trong file, xoay đúng chiều, thu nhỏ ảnh quá lớn */
function reencode_image(string $src, string $dest, string $mime, int $max = 2000): void
{
    $img = match ($mime) {
        'image/jpeg' => @imagecreatefromjpeg($src),
        'image/png'  => @imagecreatefrompng($src),
        'image/webp' => @imagecreatefromwebp($src),
        'image/gif'  => @imagecreatefromgif($src),
        default      => false,
    };
    if (!$img) throw new RuntimeException('File ảnh bị lỗi hoặc không đọc được.');

    if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
        $o = (int)(@exif_read_data($src)['Orientation'] ?? 1);
        $deg = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
        if ($deg) { $r = imagerotate($img, $deg, 0); if ($r) $img = $r; }
    }
    $w = imagesx($img); $h = imagesy($img);
    if (max($w, $h) > $max) {
        $k = $max / max($w, $h);
        $nw = (int)round($w * $k); $nh = (int)round($h * $k);
        $dst = imagecreatetruecolor($nw, $nh);
        if ($mime !== 'image/jpeg') { imagealphablending($dst, false); imagesavealpha($dst, true); }
        imagecopyresampled($dst, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
        $img = $dst;
    } elseif ($mime !== 'image/jpeg') {
        imagealphablending($img, false); imagesavealpha($img, true);
    }
    $ok = match ($mime) {
        'image/jpeg' => imagejpeg($img, $dest, 85),
        'image/png'  => imagepng($img, $dest, 6),
        'image/webp' => imagewebp($img, $dest, 85),
        'image/gif'  => imagegif($img, $dest),
    };
    if (!$ok) throw new RuntimeException('Không lưu được ảnh lên máy chủ.');
}
