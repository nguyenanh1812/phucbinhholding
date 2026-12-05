<?php
require __DIR__ . '/_auth.php';
require_login();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$post = ['id' => 0, 'title' => '', 'slug' => '', 'category' => '', 'excerpt' => '', 'content' => '',
         'cover' => '', 'status' => 'draft', 'published_at' => date('Y-m-d H:i:s')];
if ($id) {
    $st = db()->prepare('SELECT * FROM posts WHERE id = ?');
    $st->execute([$id]);
    $post = $st->fetch() ?: null;
    if (!$post) { flash('err', 'Không tìm thấy bài viết.'); redirect(url('admin/')); }
}
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $post['title']    = mb_substr(trim((string)($_POST['title'] ?? '')), 0, 250);
    $post['category'] = mb_substr(trim((string)($_POST['category'] ?? '')), 0, 80);
    $post['excerpt']  = mb_substr(trim((string)($_POST['excerpt'] ?? '')), 0, 500);
    $post['content']  = clean_html((string)($_POST['content'] ?? ''));
    $post['status']   = ($_POST['action'] ?? '') === 'publish' ? 'published' : (($_POST['action'] ?? '') === 'unpublish' ? 'draft' : $post['status']);
    if (($_POST['action'] ?? '') === 'draft') $post['status'] = 'draft';
    $when = (string)($_POST['published_at'] ?? '');
    $ts = $when !== '' ? strtotime($when) : time();
    $post['published_at'] = date('Y-m-d H:i:s', $ts ?: time());
    $slugIn = slugify((string)($_POST['slug'] ?? '') ?: $post['title']);

    if ($post['title'] === '') $errors[] = 'Bài viết cần có tiêu đề.';

    if (!empty($_POST['remove_cover'])) $post['cover'] = '';
    if (!empty($_FILES['cover']['name'])) {
        try { $post['cover'] = save_upload($_FILES['cover']); }
        catch (RuntimeException $ex) { $errors[] = $ex->getMessage(); }
    }

    if (!$errors) {
        $post['slug'] = unique_slug($slugIn, $id ?: null);
        if ($id) {
            db()->prepare('UPDATE posts SET title=?, slug=?, category=?, excerpt=?, content=?, cover=?, status=?, published_at=?, updated_at=datetime(\'now\',\'localtime\') WHERE id=?')
                ->execute([$post['title'], $post['slug'], $post['category'], $post['excerpt'], $post['content'], $post['cover'], $post['status'], $post['published_at'], $id]);
        } else {
            db()->prepare('INSERT INTO posts(title, slug, category, excerpt, content, cover, status, published_at) VALUES(?,?,?,?,?,?,?,?)')
                ->execute([$post['title'], $post['slug'], $post['category'], $post['excerpt'], $post['content'], $post['cover'], $post['status'], $post['published_at']]);
            $id = (int)db()->lastInsertId();
        }
        $msg = $post['status'] === 'published'
            ? ($post['published_at'] > date('Y-m-d H:i:s') ? 'Đã lưu. Bài sẽ tự hiện lên web lúc ' . date('H:i d/m/Y', strtotime($post['published_at'])) . '.' : 'Đã đăng bài lên web.')
            : 'Đã lưu bản nháp.';
        flash('ok', $msg);
        redirect(url('admin/edit.php?id=' . $id));
    }
}

$cats = cfg('categories', []);
$isLive = $post['status'] === 'published';
admin_header($id ? 'Sửa bài' : 'Viết bài mới', $id ? 'posts' : 'new');
?>
<?php foreach ($errors as $er): ?><div class="alert err"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" enctype="multipart/form-data" class="editor" id="post-form">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= (int)$id ?>">
  <div class="editor__main">
    <input class="title-input" name="title" value="<?= e($post['title']) ?>" placeholder="Tiêu đề bài viết" required maxlength="250" autofocus>
    <div class="slug-line">Đường dẫn: <span><?= e(url('tin-tuc/')) ?></span><input name="slug" value="<?= e($post['slug']) ?>" placeholder="tu-dong-theo-tieu-de"></div>
    <div id="quill"></div>
    <textarea name="content" id="content" hidden><?= e($post['content']) ?></textarea>
    <label class="block">Tóm tắt <small>(1–2 câu, hiện ở danh sách bài và khi chia sẻ lên mạng xã hội)</small>
      <textarea name="excerpt" rows="3" maxlength="500"><?= e($post['excerpt']) ?></textarea>
    </label>
  </div>
  <aside class="editor__side">
    <div class="card">
      <h3>Đăng bài</h3>
      <p class="muted state">Trạng thái: <b><?= $isLive ? ($post['published_at'] > date('Y-m-d H:i:s') ? 'Hẹn giờ đăng' : 'Đang hiện trên web') : 'Bản nháp' ?></b></p>
      <label>Ngày đăng<input type="datetime-local" name="published_at" value="<?= e(date('Y-m-d\TH:i', strtotime($post['published_at']))) ?>"></label>
      <p class="hint">Chọn giờ trong tương lai để hẹn giờ đăng.</p>
      <div class="btns">
        <button class="btn" name="action" value="publish"><?= $isLive ? 'Cập nhật' : 'Đăng bài' ?></button>
        <?php if ($isLive): ?>
          <button class="btn ghost" name="action" value="unpublish">Gỡ xuống (về nháp)</button>
        <?php else: ?>
          <button class="btn ghost" name="action" value="draft">Lưu nháp</button>
        <?php endif; ?>
      </div>
      <?php if ($id): ?><a class="preview" href="<?= e(post_url($post)) ?>" target="_blank" rel="noopener"><?= $isLive ? 'Xem bài trên web ↗' : 'Xem trước ↗' ?></a><?php endif; ?>
    </div>
    <div class="card">
      <h3>Chuyên mục</h3>
      <select name="category">
        <option value="">— Chưa phân loại —</option>
        <?php foreach ($cats as $c): ?><option <?= $post['category'] === $c ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="card">
      <h3>Ảnh bìa</h3>
      <div class="cover" id="cover-box">
        <?php if ($post['cover']): ?><img src="<?= e(media($post['cover'])) ?>" alt="" id="cover-img"><?php else: ?><img alt="" id="cover-img" hidden><span class="muted" id="cover-empty">Chưa có ảnh</span><?php endif; ?>
      </div>
      <input type="file" name="cover" accept="image/jpeg,image/png,image/webp,image/gif" id="cover-input">
      <?php if ($post['cover']): ?><label class="check"><input type="checkbox" name="remove_cover" value="1"> Bỏ ảnh bìa</label><?php endif; ?>
      <p class="hint">Ảnh ngang, tối đa 15 MB (ảnh lớn sẽ được tự thu nhỏ).</p>
    </div>
    <?php if ($id): ?>
    <div class="card danger">
      <button class="linklike red" form="delete-form" onclick="return confirm('Xoá hẳn bài viết này? Không khôi phục được.')">Xoá bài viết</button>
    </div>
    <?php endif; ?>
  </aside>
</form>
<?php if ($id): ?>
<form method="post" action="<?= e(url('admin/delete.php')) ?>" id="delete-form"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$id ?>"></form>
<?php endif; ?>
<?php
$csrf = e(csrf_token());
$GLOBALS['__editorjs'] = e(asset('admin/editor.js'));
$up = e(url('admin/upload.php'));
admin_footer(<<<HTML
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>window.EDITOR = { csrf: "$csrf", upload: "$up" };</script>
<script src="{$GLOBALS['__editorjs']}"></script>
HTML);
