<!-- HERO -->
<section class="hero">
  <div class="wrap hero__grid">
    <div class="hero__copy">
      <p class="kicker reveal"><span class="dot"></span>Hệ sinh thái dinh dưỡng công nghệ Quang Sinh</p>
      <h1 class="hero__title reveal">Dẫn lối từ<br><em>khu vườn</em> đến<br>sức khỏe tế bào.</h1>
      <p class="hero__lead reveal">Chúng tôi không chỉ làm công nghệ. Chúng tôi kiến tạo một lộ trình hồi sinh từ cấp độ tế bào, bằng dưỡng chất 100% thực vật và thuận tự nhiên.</p>
      <div class="hero__cta reveal">
        <a href="#san-pham" class="btn">Khám phá GAI.A <svg class="ic"><use href="#i-arrow"/></svg></a>
        <a href="#he-sinh-thai" class="btn btn--line">Về hệ sinh thái</a>
      </div>
    </div>
    <figure class="hero__media reveal">
      <div class="arch"><img src="<?= e(url('assets/he-sinh-thai.jpg')) ?>" alt="Hệ sinh thái dinh dưỡng Phúc Bình: từ hạt giống, mầm cây đến sản phẩm" fetchpriority="high"></div>
      <span class="tag tag--a"><svg class="ic"><use href="#i-leaf"/></svg>100% thực vật</span>
      <span class="tag tag--b"><svg class="ic"><use href="#i-sun"/></svg>Công nghệ Quang Sinh</span>
      <span class="tag tag--c"><svg class="ic"><use href="#i-cycle"/></svg>Vườn tuần hoàn</span>
    </figure>
  </div>
  <div class="ticker" aria-hidden="true">
    <div class="ticker__track">
      <?php for ($k = 0; $k < 2; $k++): ?>
      <span>Thân thiện</span><i>✦</i><span>Bản địa</span><i>✦</i><span>Khoa học</span><i>✦</i><span>Thuận tự nhiên</span><i>✦</i><span>Chủ động phòng bệnh</span><i>✦</i><span>Từ vườn đến tế bào</span><i>✦</i>
      <?php endfor; ?>
    </div>
  </div>
</section>

<!-- TRIẾT LÝ -->
<section class="intro">
  <div class="wrap intro__grid">
    <p class="label reveal">01 — Triết lý</p>
    <div>
      <p class="intro__text reveal">“Thân thiện môi trường” là mối quan hệ mềm mại giữa con người với vũ trụ: vừa uống một ly trà sữa có <em>hương và màu nguồn gốc tự nhiên</em>, vừa đồng nhịp với vũ trụ nhờ nguyên liệu tự nhiên.</p>
      <div class="intro__meta reveal">
        <div><b>Thân thiện</b><span>Lành tính với cơ thể và đời sống hằng ngày</span></div>
        <div><b>Bản địa</b><span>Trí tuệ thảo dược Việt</span></div>
        <div><b>Khoa học</b><span>Đi từ gene, tế bào đến sản phẩm</span></div>
      </div>
    </div>
  </div>
</section>

<!-- HỆ SINH THÁI -->
<section class="sec" id="he-sinh-thai">
  <div class="wrap">
    <header class="sec__head">
      <p class="label reveal">02 — Hệ sinh thái</p>
      <h2 class="reveal">Ba mắt xích,<br><em>một vòng tuần hoàn.</em></h2>
      <p class="sec__sub reveal">Từ nghiên cứu, đến sản xuất, rồi đến cộng đồng. Mỗi mắt xích giữ một vai trò, cùng hướng về sức khỏe chủ động.</p>
    </header>
    <ol class="chain">
      <li class="chain__item reveal">
        <div class="chain__top"><span class="chain__no">01</span><svg class="chain__ic"><use href="#i-flask"/></svg></div>
        <h3>Triết lý dinh dưỡng</h3>
        <p class="chain__who">Viện nghiên cứu IART-SI</p>
        <p>Nghiên cứu công nghệ Quang Sinh và vi chất thực vật — nền tảng triết lý dinh dưỡng của hệ sinh thái.</p>
        <a class="more" href="https://iart-si.com" target="_blank" rel="noopener">Website Viện <svg class="ic"><use href="#i-arrow-ne"/></svg></a>
      </li>
      <li class="chain__item reveal">
        <div class="chain__top"><span class="chain__no">02</span><svg class="chain__ic"><use href="#i-sprout"/></svg></div>
        <h3>R&amp;D — Sản xuất</h3>
        <p class="chain__who">Công ty CP Dinh dưỡng Y học Plant Based</p>
        <p>Nghiên cứu, phát triển và sản xuất sản phẩm 100% thực vật.</p>
      </li>
      <li class="chain__item reveal">
        <div class="chain__top"><span class="chain__no">03</span><svg class="chain__ic"><use href="#i-people"/></svg></div>
        <h3>Cộng đồng khỏe mạnh</h3>
        <p class="chain__who">Công ty Phúc Việt</p>
        <p>Đưa giải pháp đến cộng đồng, chăm sóc sức khỏe chủ động cho mỗi cá nhân và cộng đồng.</p>
      </li>
    </ol>
    <ul class="goals reveal">
      <li><svg class="ic"><use href="#i-check"/></svg>Nâng cao hệ miễn dịch, phục hồi chức năng</li>
      <li><svg class="ic"><use href="#i-check"/></svg>Hỗ trợ cơ thể bằng vi chất dinh dưỡng</li>
      <li><svg class="ic"><use href="#i-check"/></svg>Giúp cơ thể tự chữa lành, chăm sóc sức khỏe chủ động</li>
    </ul>
  </div>
</section>

<!-- SẢN PHẨM -->
<section class="sec sec--dark" id="san-pham">
  <div class="wrap">
    <header class="sec__head sec__head--split">
      <div>
        <p class="label reveal">03 — Dòng sản phẩm GAI.A</p>
        <h2 class="reveal">Vi chất thiết yếu,<br><em>đúng cho từng người.</em></h2>
      </div>
      <p class="sec__sub reveal">Ba công thức bổ sung vi chất và khoáng thiết yếu, nguồn gốc thực vật, thiết kế riêng cho từng giai đoạn của cuộc sống.</p>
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
            <div class="pack__seal"></div>
            <div class="pack__body">
              <span class="pack__brand">GAI.A</span>
              <span class="pack__name"><?= $name ?></span>
              <span class="pack__rule"></span>
              <span class="pack__meta">Thực phẩm bổ sung<br>100% thực vật</span>
              <svg class="pack__leaf"><use href="#i-leaf"/></svg>
            </div>
          </div>
        </div>
        <div class="prod__info">
          <p class="prod__line"><?= $line ?></p>
          <h3>GAI.A <?= $name ?></h3>
          <p><?= $desc ?></p>
          <dl><dt>Dành cho</dt><dd><?= $for ?></dd></dl>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <p class="disclaimer reveal">* Sản phẩm này không phải là thuốc và không có tác dụng thay thế thuốc chữa bệnh.</p>
  </div>
</section>

<!-- GIÁ TRỊ -->
<section class="sec" id="gia-tri">
  <div class="wrap values">
    <header class="values__head">
      <p class="label reveal">04 — Giá trị cốt lõi</p>
      <h2 class="reveal">Năm điều<br><em>chúng tôi giữ.</em></h2>
      <p class="sec__sub reveal">100% thực vật, thuận tự nhiên, dựa trên khoa học.</p>
    </header>
    <ol class="vlist">
      <li class="reveal"><span>01</span><svg class="ic"><use href="#i-leaf"/></svg><div><h3>Dưỡng chất tự nhiên chất lượng cao</h3><p>Nguyên liệu 100% nguồn gốc thực vật, thuận tự nhiên.</p></div></li>
      <li class="reveal"><span>02</span><svg class="ic"><use href="#i-sun"/></svg><div><h3>Hệ sinh thái dinh dưỡng công nghệ Quang Sinh</h3><p>Ứng dụng ánh sáng sinh học vào dinh dưỡng.</p></div></li>
      <li class="reveal"><span>03</span><svg class="ic"><use href="#i-mineral"/></svg><div><h3>Công nghệ tạo khoáng thực vật</h3><p>Khoáng chất thiết yếu ở dạng thực vật.</p></div></li>
      <li class="reveal"><span>04</span><svg class="ic"><use href="#i-cycle"/></svg><div><h3>Vườn tuần hoàn thuận tự nhiên</h3><p>Canh tác tuần hoàn, thuận theo tự nhiên.</p></div></li>
      <li class="reveal"><span>05</span><svg class="ic"><use href="#i-dna"/></svg><div><h3>Dẫn lối từ vườn đến sức khỏe tế bào</h3><p>Một hành trình liền mạch, từ khu vườn tới từng tế bào.</p></div></li>
    </ol>
  </div>
</section>

<!-- CÂU CHUYỆN -->
<section class="story">
  <div class="wrap story__grid">
    <figure class="story__media reveal">
      <img src="<?= e(url('assets/gia-dinh.jpg')) ?>" alt="Gia đình vui vẻ giữa cánh đồng xanh" loading="lazy">
    </figure>
    <div class="story__copy">
      <p class="label reveal">05 — Chủ động chăm sóc sức khỏe</p>
      <blockquote class="reveal">Vì một cộng đồng khỏe mạnh bằng <em>trí tuệ thảo dược Việt.</em></blockquote>
      <p class="reveal">Chủ động chăm sóc sức khỏe, phòng bệnh bằng dưỡng chất 100% thực vật — thân thiện, bản địa và dựa trên khoa học, đi từ gene, tế bào đến sản phẩm.</p>
      <p class="sign reveal">— Phúc Việt Group Founder</p>
    </div>
  </div>
</section>

<!-- CỘNG ĐỒNG -->
<section class="sec sec--bone" id="cong-dong">
  <div class="wrap">
    <header class="sec__head sec__head--split">
      <div>
        <p class="label reveal">06 — Định hướng cộng đồng</p>
        <h2 class="reveal">Xây dựng cộng đồng<br><em>lối sống thân thiện.</em></h2>
      </div>
      <p class="sec__sub reveal">Khi tổ chức hội chợ, mỗi gian hàng đều có một Góc bảo tàng lưu giữ quá trình phát triển sản phẩm, cùng một Gallery.</p>
    </header>
    <div class="bento bento--4">
      <article class="tile tile--xl tile--moss reveal"><svg class="tile__ic"><use href="#i-vase"/></svg><div><h3>Góc bảo tàng</h3><p>Lưu giữ quá trình phát triển của sản phẩm và tổ chức, đặt tại mỗi gian hàng hội chợ.</p></div></article>
      <article class="tile tile--wheat reveal"><svg class="tile__ic"><use href="#i-frame"/></svg><div><h3>Gallery</h3><p>Không gian trưng bày đi kèm Góc bảo tàng tại mỗi gian hàng.</p></div></article>
      <article class="tile reveal"><svg class="tile__ic"><use href="#i-drop"/></svg><div><h3>Màu từ tự nhiên</h3><p>Chất tạo màu sắc đều có nguồn gốc từ tự nhiên.</p></div></article>
      <article class="tile tile--wide tile--clay reveal"><svg class="tile__ic"><use href="#i-cup"/></svg><div><h3>Hương vị tự nhiên</h3><p>Ly trà sữa có hương và màu sắc nguồn gốc tự nhiên — đồng nhịp với vũ trụ nhờ nguyên liệu tự nhiên.</p></div></article>
    </div>
  </div>
</section>

<!-- TIN TỨC -->
<?php if ($latest): ?>
<section class="sec" id="tin-tuc">
  <div class="wrap">
    <header class="sec__head sec__head--row">
      <div>
        <p class="label reveal">07 — Tin tức</p>
        <h2 class="reveal">Câu chuyện <em>mới nhất.</em></h2>
      </div>
      <a class="more reveal" href="<?= e(url('tin-tuc/')) ?>">Xem tất cả bài viết <svg class="ic"><use href="#i-arrow"/></svg></a>
    </header>
    <div class="posts">
      <?php foreach ($latest as $p) require ROOT . '/app/theme/post-card.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- LIÊN HỆ -->
<section class="contact" id="lien-he">
  <div class="wrap contact__grid">
    <div class="contact__copy">
      <p class="label reveal">Liên hệ</p>
      <h2 class="reveal">Cùng lan tỏa<br><em>lối sống thân thiện.</em></h2>
      <p class="reveal">Trở thành đối tác, nhà phân phối, hay đơn giản là muốn tìm hiểu thêm về sản phẩm — để lại lời nhắn, chúng tôi sẽ liên hệ lại sớm.</p>
      <ul class="clist reveal">
        <li><svg class="ic"><use href="#i-pin"/></svg><span><small>Địa chỉ</small>Đang cập nhật</span></li>
        <li><svg class="ic"><use href="#i-phone"/></svg><span><small>Hotline</small>Đang cập nhật</span></li>
        <li><svg class="ic"><use href="#i-mail"/></svg><span><small>Email</small>Đang cập nhật</span></li>
      </ul>
    </div>
    <form class="form reveal" method="post" action="<?= e(url('lien-he.php')) ?>">
      <?= csrf_field() ?>
      <?php if ($sent): ?><p class="form-alert ok"><svg class="ic"><use href="#i-check"/></svg>Cảm ơn bạn! Lời nhắn đã được gửi, chúng tôi sẽ liên hệ sớm.</p><?php endif; ?>
      <?php if ($err): ?><p class="form-alert err"><?= e($err) ?></p><?php endif; ?>
      <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
      <div class="form__row">
        <label class="field"><input required name="name" autocomplete="name" placeholder=" "><span>Họ và tên</span></label>
        <label class="field"><input required name="phone" type="tel" autocomplete="tel" placeholder=" "><span>Số điện thoại</span></label>
      </div>
      <label class="field"><input name="email" type="email" autocomplete="email" placeholder=" "><span>Email (không bắt buộc)</span></label>
      <fieldset class="chips">
        <legend>Bạn quan tâm</legend>
        <?php foreach (['Sản phẩm GAI.A', 'Hợp tác phân phối', 'Không gian cộng đồng', 'Khác'] as $n => $t): ?>
          <label><input type="radio" name="topic" value="<?= e($t) ?>" <?= $n === 0 ? 'checked' : '' ?>><span><?= e($t) ?></span></label>
        <?php endforeach; ?>
      </fieldset>
      <label class="field"><textarea name="message" rows="4" placeholder=" "></textarea><span>Lời nhắn</span></label>
      <button class="btn btn--full" type="submit">Gửi lời nhắn <svg class="ic"><use href="#i-arrow"/></svg></button>
    </form>
  </div>
</section>
