<?php
function sec_title(string $title, string $more = '', string $href = ''): void {
    echo '<header class="stitle reveal"><h2>' . $title . '</h2>';
    if ($more !== '') echo '<a class="stitle__more" href="' . e($href) . '">' . e($more) . ' <svg class="ic"><use href="#i-arrow"/></svg></a>';
    echo '</header>';
}
?>
<!-- BANNER -->
<section class="hero">
  <div class="hero__bg" aria-hidden="true"></div>
  <div class="wrap hero__grid">
    <div class="hero__copy">
      <p class="hero__kicker reveal">Hệ sinh thái dinh dưỡng công nghệ Quang Sinh</p>
      <h1 class="hero__title reveal">Dẫn lối từ<br>khu vườn<em>đến sức khỏe tế bào</em></h1>
      <p class="hero__lead reveal">Chúng tôi không chỉ làm công nghệ. Chúng tôi kiến tạo một lộ trình hồi sinh từ cấp độ tế bào, bằng dưỡng chất 100% thực vật và thuận tự nhiên.</p>
      <div class="hero__cta reveal">
        <a href="#san-pham" class="btn btn--light">Khám phá GAI.A <svg class="ic"><use href="#i-arrow"/></svg></a>
        <a href="#he-sinh-thai" class="btn btn--ghost">Về hệ sinh thái</a>
      </div>
    </div>
    <figure class="hero__media reveal">
      <img src="<?= e(url('assets/he-sinh-thai.jpg')) ?>" alt="Hệ sinh thái dinh dưỡng Phúc Bình: từ hạt giống, mầm cây đến sản phẩm" fetchpriority="high">
      <span class="hero__badge hero__badge--a"><svg class="ic"><use href="#i-leaf"/></svg>100% thực vật</span>
      <span class="hero__badge hero__badge--b"><svg class="ic"><use href="#i-sun"/></svg>Công nghệ Quang Sinh</span>
    </figure>
  </div>
</section>

<!-- TIN TỨC -->
<?php if ($latest): $first = array_shift($latest); ?>
<section class="sec" id="tin-tuc">
  <div class="wrap">
    <?php sec_title('Tin tức – Sự kiện', 'Xem tất cả', url('tin-tuc/')); ?>
    <div class="news<?= $latest ? '' : ' news--solo' ?>">
      <article class="news__main reveal">
        <a href="<?= e(post_url($first)) ?>" class="news__img">
          <?php if ($first['cover']): ?><img src="<?= e(media($first['cover'])) ?>" alt="<?= e($first['title']) ?>" loading="lazy"><?php else: ?><span class="ph" aria-hidden="true"></span><?php endif; ?>
        </a>
        <div class="news__txt">
          <h3><a href="<?= e(post_url($first)) ?>"><?= e($first['title']) ?></a></h3>
          <p><?= e(post_excerpt($first)) ?></p>
          <time><?= fmt_date($first['published_at']) ?></time>
        </div>
      </article>
      <?php if ($latest): ?>
      <div class="news__grid">
        <?php foreach ($latest as $p): ?>
        <article class="news__item reveal">
          <a href="<?= e(post_url($p)) ?>" class="news__img">
            <?php if ($p['cover']): ?><img src="<?= e(media($p['cover'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy"><?php else: ?><span class="ph" aria-hidden="true"></span><?php endif; ?>
          </a>
          <h3><a href="<?= e(post_url($p)) ?>"><?= e($p['title']) ?></a></h3>
          <time><?= fmt_date($p['published_at']) ?></time>
        </article>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CÂU CHUYỆN + GIÁ TRỊ -->
<section class="sec sec--tint" id="cau-chuyen">
  <div class="wrap duo">
    <div class="duo__col">
      <?php sec_title('Triết lý – Sứ mệnh'); ?>
      <figure class="story__img reveal"><img src="<?= e(url('assets/gia-dinh.jpg')) ?>" alt="Gia đình vui vẻ giữa thiên nhiên xanh" loading="lazy"></figure>
      <blockquote class="story__quote reveal">“Vì một cộng đồng khỏe mạnh bằng trí tuệ thảo dược Việt.”<cite>— Phúc Việt Group Founder</cite></blockquote>
      <p class="reveal">“Thân thiện môi trường” là mối quan hệ mềm mại giữa con người với vũ trụ: vừa uống một ly trà sữa có hương và màu nguồn gốc tự nhiên, vừa đồng nhịp với vũ trụ nhờ nguyên liệu tự nhiên.</p>
      <a href="#he-sinh-thai" class="btn reveal">Xem thêm <svg class="ic"><use href="#i-arrow"/></svg></a>
    </div>
    <div class="duo__col" id="gia-tri">
      <?php sec_title('Giá trị cốt lõi'); ?>
      <ol class="vlist">
        <li class="reveal"><svg class="ic"><use href="#i-leaf"/></svg><div><h3>Dưỡng chất tự nhiên chất lượng cao</h3><p>Nguyên liệu 100% nguồn gốc thực vật, thuận tự nhiên.</p></div></li>
        <li class="reveal"><svg class="ic"><use href="#i-sun"/></svg><div><h3>Hệ sinh thái dinh dưỡng công nghệ Quang Sinh</h3><p>Ứng dụng ánh sáng sinh học vào dinh dưỡng.</p></div></li>
        <li class="reveal"><svg class="ic"><use href="#i-mineral"/></svg><div><h3>Công nghệ tạo khoáng thực vật</h3><p>Khoáng chất thiết yếu ở dạng thực vật.</p></div></li>
        <li class="reveal"><svg class="ic"><use href="#i-cycle"/></svg><div><h3>Vườn tuần hoàn thuận tự nhiên</h3><p>Canh tác tuần hoàn, thuận theo tự nhiên.</p></div></li>
        <li class="reveal"><svg class="ic"><use href="#i-dna"/></svg><div><h3>Dẫn lối từ vườn đến sức khỏe tế bào</h3><p>Một hành trình liền mạch, từ khu vườn tới từng tế bào.</p></div></li>
      </ol>
    </div>
  </div>
</section>

<!-- BĂNG RÔN -->
<section class="band" aria-label="Thân thiện · Bản địa · Khoa học">
  <div class="wrap band__in">
    <p class="band__big reveal"><span>Dưỡng chất</span><b>XANH</b></p>
    <ul class="band__list reveal">
      <li><svg class="ic"><use href="#i-heart"/></svg><b>Thân thiện</b><span>Lành tính với cơ thể và đời sống hằng ngày</span></li>
      <li><svg class="ic"><use href="#i-leaf"/></svg><b>Bản địa</b><span>Trí tuệ thảo dược Việt</span></li>
      <li><svg class="ic"><use href="#i-dna"/></svg><b>Khoa học</b><span>Đi từ gene, tế bào đến sản phẩm</span></li>
    </ul>
  </div>
</section>

<!-- SẢN PHẨM -->
<section class="sec" id="san-pham">
  <div class="wrap">
    <header class="ctitle reveal">
      <h2>Dòng sản phẩm GAI.A</h2>
      <p>Ba công thức bổ sung vi chất và khoáng thiết yếu, nguồn gốc thực vật, thiết kế riêng cho từng giai đoạn của cuộc sống.</p>
    </header>
    <div class="products">
      <?php
      $products = [
        ['daily', 'Daily', 'Cho nhịp sống hằng ngày', 'Bổ sung vi chất, khoáng thiết yếu hằng ngày, giúp bù thiếu vi chất trong hoạt động hằng ngày. Hỗ trợ sự tập trung và trí nhớ.', 'Nhân viên văn phòng, người 13–60 tuổi cần sự tập trung trong công việc và trí nhớ, giảm stress.'],
        ['healthy', 'Healthy', 'Cho phục hồi và tuổi vàng', 'Bổ sung vi chất, khoáng thiết yếu cho người lớn tuổi, người đang điều trị và người cần phục hồi sức khỏe sau điều trị.', 'Người trên 60 tuổi, người đang điều trị bệnh phải dùng nhiều sản phẩm hóa dược, người cần phục hồi sức khỏe sau bệnh tật, và người trên 13 tuổi.'],
        ['kid', 'Kid', 'Cho bé lớn khôn mỗi ngày', 'Bổ sung vi chất cho trẻ em, cung cấp đầy đủ dưỡng chất thiết yếu cho sự phát triển thể lực và não bộ, hỗ trợ tiêu hóa, ăn ngon, ngủ ngon.', 'Trẻ từ 6 tháng đến 12 tuổi.'],
      ];
      foreach ($products as [$key, $name, $line, $desc, $for]): ?>
      <article class="prod prod--<?= $key ?> reveal">
        <div class="prod__stage">
          <div class="pack" aria-hidden="true">
            <span class="pack__brand">GAI.A</span>
            <span class="pack__name"><?= $name ?></span>
            <span class="pack__rule"></span>
            <span class="pack__meta">Thực phẩm bổ sung<br>100% thực vật</span>
            <svg class="pack__leaf"><use href="#i-leaf"/></svg>
          </div>
        </div>
        <div class="prod__info">
          <p class="prod__tag"><?= $line ?></p>
          <h3>GAI.A <?= $name ?></h3>
          <p><?= $desc ?></p>
          <p class="prod__for"><b>Dành cho:</b> <?= $for ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <p class="disclaimer reveal">* Sản phẩm này không phải là thuốc và không có tác dụng thay thế thuốc chữa bệnh.</p>
  </div>
</section>

<!-- HỆ SINH THÁI -->
<section class="sec sec--tint" id="he-sinh-thai">
  <div class="wrap eco">
    <div class="eco__copy">
      <?php sec_title('Hệ sinh thái'); ?>
      <p class="reveal">Ba mắt xích, một vòng tuần hoàn. Từ nghiên cứu, đến sản xuất, rồi đến cộng đồng — mỗi mắt xích giữ một vai trò, cùng hướng về sức khỏe chủ động.</p>
      <ul class="stats reveal">
        <li><b>3</b><span>Mắt xích trong hệ sinh thái</span></li>
        <li><b>3</b><span>Công thức GAI.A cho từng độ tuổi</span></li>
        <li><b>100%</b><span>Nguồn gốc thực vật</span></li>
        <li><b>5</b><span>Giá trị cốt lõi</span></li>
      </ul>
      <ul class="goals reveal">
        <li><svg class="ic"><use href="#i-check"/></svg>Nâng cao hệ miễn dịch, phục hồi chức năng</li>
        <li><svg class="ic"><use href="#i-check"/></svg>Hỗ trợ cơ thể bằng vi chất dinh dưỡng</li>
        <li><svg class="ic"><use href="#i-check"/></svg>Giúp cơ thể tự chữa lành, chăm sóc sức khỏe chủ động</li>
      </ul>
    </div>
    <div class="orbit reveal" aria-label="Sơ đồ hệ sinh thái">
      <div class="orbit__ring" aria-hidden="true"></div>
      <div class="orbit__core"><svg class="ic"><use href="#i-leaf"/></svg><b>Phúc Bình</b><span>Holding</span></div>
      <a class="orbit__node orbit__node--1" href="https://iart-si.com" target="_blank" rel="noopener">
        <svg class="ic"><use href="#i-flask"/></svg><b>Triết lý dinh dưỡng</b><span>Viện nghiên cứu IART-SI ↗</span>
      </a>
      <div class="orbit__node orbit__node--2">
        <svg class="ic"><use href="#i-sprout"/></svg><b>R&amp;D — Sản xuất</b><span>Công ty CP Dinh dưỡng Y học Plant Based</span>
      </div>
      <div class="orbit__node orbit__node--3">
        <svg class="ic"><use href="#i-people"/></svg><b>Cộng đồng khỏe mạnh</b><span>Công ty Phúc Việt</span>
      </div>
    </div>
  </div>
</section>

<!-- CỘNG ĐỒNG -->
<section class="sec" id="cong-dong">
  <div class="wrap comm">
    <div class="comm__copy">
      <?php sec_title('Định hướng cộng đồng'); ?>
      <p class="reveal">Xây dựng cộng đồng lối sống thân thiện. Khi tổ chức hội chợ, mỗi gian hàng đều có một Góc bảo tàng lưu giữ quá trình phát triển sản phẩm, cùng một Gallery.</p>
      <a href="#lien-he" class="btn reveal">Đồng hành cùng chúng tôi <svg class="ic"><use href="#i-arrow"/></svg></a>
    </div>
    <div class="comm__cards">
      <article class="icard reveal"><span class="icard__ic"><svg class="ic"><use href="#i-vase"/></svg></span><h3>Góc bảo tàng</h3><p>Lưu giữ quá trình phát triển của sản phẩm và tổ chức.</p></article>
      <article class="icard reveal"><span class="icard__ic"><svg class="ic"><use href="#i-frame"/></svg></span><h3>Gallery</h3><p>Không gian trưng bày đi kèm Góc bảo tàng tại mỗi gian hàng.</p></article>
      <article class="icard reveal"><span class="icard__ic"><svg class="ic"><use href="#i-drop"/></svg></span><h3>Màu từ tự nhiên</h3><p>Chất tạo màu sắc đều có nguồn gốc từ tự nhiên.</p></article>
      <article class="icard reveal"><span class="icard__ic"><svg class="ic"><use href="#i-cup"/></svg></span><h3>Hương vị tự nhiên</h3><p>Ly trà sữa có hương và màu sắc nguồn gốc tự nhiên.</p></article>
    </div>
  </div>

  <div class="wrap event">
    <header class="event__head reveal">
      <p class="event__tag">Hoạt động cộng đồng · 23/11/2026</p>
      <h3>Lễ phát động Ngày Cộng đồng lần thứ nhất &amp; ra mắt chương trình “Người gần nhất”</h3>
      <p>Phúc Bình Holding tham dự lễ phát động chào mừng kỷ niệm 80 năm Ngày thành lập Hội Chữ thập đỏ Việt Nam (23/11/1946 – 23/11/2026). <em>“Gần để thấu hiểu – Gọi để kết nối – Giúp để lan tỏa nhân ái.”</em></p>
    </header>
    <div class="event__grid">
      <?php
      $photos = [
        ['ky-ket', 'Lễ ký kết chương trình phối hợp giữa Hội Chữ thập đỏ Việt Nam với Bộ Nông nghiệp và Môi trường, Bộ Giáo dục và Đào tạo'],
        ['khoi-dong', 'Khởi động mạng lưới “Người gần nhất”'],
        ['tap-the', 'Ảnh lưu niệm tại lễ phát động'],
        ['ep-tim', 'Thực hành mô phỏng kỹ thuật ép tim ngoài lồng ngực'],
        ['giao-luu', 'Giao lưu bên lề sự kiện'],
      ];
      foreach ($photos as $i => [$f, $cap]): ?>
      <figure class="event__item<?= $i === 0 ? ' event__item--big' : '' ?> reveal">
        <a href="<?= e(url('assets/cong-dong/' . $f . '.jpg')) ?>" data-lightbox="cong-dong" data-caption="<?= e($cap) ?>">
          <img src="<?= e(url('assets/cong-dong/' . $f . '.jpg')) ?>" alt="<?= e($cap) ?>" loading="lazy">
        </a>
        <figcaption><?= e($cap) ?></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- LIÊN HỆ -->
<section class="sec sec--green" id="lien-he">
  <div class="wrap contact">
    <div class="contact__copy">
      <h2 class="reveal">Liên hệ hợp tác</h2>
      <p class="reveal">Trở thành đối tác, nhà phân phối, hay đơn giản là muốn tìm hiểu thêm về sản phẩm — để lại lời nhắn, chúng tôi sẽ liên hệ lại sớm.</p>
      <ul class="clist reveal">
        <li><svg class="ic"><use href="#i-pin"/></svg><span><small>Địa chỉ</small>Đang cập nhật</span></li>
        <li><svg class="ic"><use href="#i-phone"/></svg><span><small>Hotline</small>Đang cập nhật</span></li>
        <li><svg class="ic"><use href="#i-mail"/></svg><span><small>Email</small>Đang cập nhật</span></li>
      </ul>
    </div>
    <form class="form reveal" method="post" action="<?= e(url('lien-he.php')) ?>">
      <h3 class="form__title">Gửi lời nhắn</h3>
      <?= csrf_field() ?>
      <?php if ($sent): ?><p class="form-alert ok"><svg class="ic"><use href="#i-check"/></svg>Cảm ơn bạn! Lời nhắn đã được gửi, chúng tôi sẽ liên hệ sớm.</p><?php endif; ?>
      <?php if ($err): ?><p class="form-alert err"><?= e($err) ?></p><?php endif; ?>
      <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
      <div class="form__row">
        <label class="field"><span>Họ và tên *</span><input required name="name" autocomplete="name"></label>
        <label class="field"><span>Số điện thoại *</span><input required name="phone" type="tel" autocomplete="tel"></label>
      </div>
      <label class="field"><span>Email (không bắt buộc)</span><input name="email" type="email" autocomplete="email"></label>
      <fieldset class="chips">
        <legend>Bạn quan tâm</legend>
        <?php foreach (['Sản phẩm GAI.A', 'Hợp tác phân phối', 'Không gian cộng đồng', 'Khác'] as $n => $t): ?>
          <label><input type="radio" name="topic" value="<?= e($t) ?>" <?= $n === 0 ? 'checked' : '' ?>><span><?= e($t) ?></span></label>
        <?php endforeach; ?>
      </fieldset>
      <label class="field"><span>Lời nhắn</span><textarea name="message" rows="4"></textarea></label>
      <button class="btn btn--full" type="submit">Gửi lời nhắn <svg class="ic"><use href="#i-arrow"/></svg></button>
    </form>
  </div>
</section>
