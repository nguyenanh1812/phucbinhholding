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
      <p class="hero__kicker reveal">Công nghệ sinh học thực vật Việt Nam</p>
      <h1 class="hero__title reveal">Khoáng thực vật<br>từ mầm hạt<em>cải thiện sức khỏe cộng đồng</em></h1>
      <p class="hero__lead reveal">Phúc Bình phát triển công nghệ làm giàu khoáng thực vật: từ hạt nảy mầm, tạo ra nguồn khoáng vi lượng hữu cơ, 100% nguồn gốc thực vật, dễ hấp thu.</p>
      <div class="hero__cta reveal">
        <a href="#cong-nghe" class="btn btn--light">Tìm hiểu công nghệ <svg class="ic"><use href="#i-arrow"/></svg></a>
        <a href="#he-sinh-thai" class="btn btn--ghost">Về hệ sinh thái</a>
      </div>
    </div>
    <figure class="hero__media reveal">
      <img src="<?= e(url('assets/phuc-binh-dong-ruong.jpg')) ?>" alt="Hệ sinh thái dinh dưỡng Phúc Bình: từ hạt nảy mầm đến sản phẩm VNIFO, VNIDI" fetchpriority="high">
      <span class="hero__badge hero__badge--a"><svg class="ic"><use href="#i-leaf"/></svg>100% thực vật</span>
      <span class="hero__badge hero__badge--b"><svg class="ic"><use href="#i-mineral"/></svg>Khoáng vi lượng hữu cơ</span>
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
      <blockquote class="story__quote reveal"><svg class="story__mark" viewBox="0 0 48 36" aria-hidden="true"><path d="M0 36V22C0 9 7 2 19 0l2 5c-7 2-10 7-10 13h9v18H0Zm27 0V22C27 9 34 2 46 0l2 5c-7 2-10 7-10 13h9v18H27Z"/></svg>“Chúng tôi không chỉ làm công nghệ, chúng tôi đang kiến tạo một lộ trình hồi sinh từ cấp độ tế bào. Vì một cộng đồng khỏe mạnh bằng trí tuệ thảo dược Việt.”<cite>— Phúc Việt Group Founder</cite></blockquote>
      <p class="reveal">“Thân thiện môi trường” là mối quan hệ mềm mại giữa con người với vũ trụ: vừa uống một ly trà sữa có hương và màu nguồn gốc tự nhiên, vừa đồng nhịp với vũ trụ nhờ nguyên liệu tự nhiên.</p>
      <a href="#he-sinh-thai" class="btn reveal">Xem thêm <svg class="ic"><use href="#i-arrow"/></svg></a>
    </div>
    <div class="duo__col" id="gia-tri">
      <?php sec_title('05 giá trị cốt lõi'); ?>
      <p class="vsub reveal">Công ty CP Dinh dưỡng Y học Plant Based</p>
      <ol class="vlist">
        <li class="reveal"><svg class="ic"><use href="#i-leaf"/></svg><div><h3>Dưỡng chất tự nhiên chất lượng cao</h3><p>Nguyên liệu 100% nguồn gốc thực vật, thuận tự nhiên.</p></div></li>
        <li class="reveal"><svg class="ic"><use href="#i-sun"/></svg><div><h3>Hệ sinh thái dinh dưỡng công nghệ Quang Sinh</h3><p>Ứng dụng ánh sáng sinh học vào dinh dưỡng.</p></div></li>
        <li class="reveal"><svg class="ic"><use href="#i-mineral"/></svg><div><h3>Công nghệ tạo khoáng thực vật</h3><p>Khoáng chất thiết yếu ở dạng thực vật.</p></div></li>
        <li class="reveal"><svg class="ic"><use href="#i-cycle"/></svg><div><h3>Công nghệ Vườn tuần hoàn thuận tự nhiên</h3><p>Canh tác tuần hoàn, thuận theo tự nhiên.</p></div></li>
        <li class="reveal"><svg class="ic"><use href="#i-dna"/></svg><div><h3>Dẫn lối từ vườn đến sức khỏe tế bào</h3><p>Một hành trình liền mạch, từ khu vườn tới từng tế bào.</p></div></li>
      </ol>
    </div>
  </div>
</section>

<!-- CÔNG NGHỆ SINH HỌC THỰC VẬT -->
<section class="cnsh" aria-labelledby="cnsh-t">
  <div class="wrap cnsh__in">
    <h2 class="cnsh__title reveal" id="cnsh-t"><span>Công nghệ sinh học thực vật</span>Tương lai y dược Việt Nam</h2>
    <ul class="cnsh__list reveal">
      <li><svg class="ic"><use href="#i-dna"/></svg><b>“Chìa khóa” của sức khỏe</b><span>Công nghệ sinh học giúp giải quyết các thách thức về y tế, sức khỏe cộng đồng, dịch bệnh, biến đổi khí hậu và già hóa dân số.</span></li>
      <li><svg class="ic"><use href="#i-leaf"/></svg><b>Khoảng 4.000 loài thực vật</b><span>được dùng trong các bài thuốc cổ truyền: nguồn tài nguyên phong phú để phát triển dược sinh học.</span></li>
      <li><svg class="ic"><use href="#i-globe"/></svg><b>Định hướng phát triển xanh</b><span>Nhà nước ưu tiên nghiên cứu dược liệu trong nước và các dòng sản phẩm xanh, thân thiện với môi trường.</span></li>
    </ul>
  </div>
</section>

<!-- VẤN ĐỀ -->
<section class="sec" id="van-de">
  <div class="wrap">
    <header class="ctitle reveal">
      <h2>Gánh nặng kép dinh dưỡng người Việt</h2>
      <p>“Con hồng cháu lạc”: những tồn tại về dinh dưỡng và sức khỏe mà mỗi gia đình Việt đều có thể gặp.</p>
    </header>
    <div class="burden reveal">
      <div class="burden__side burden__side--l">
        <h3>Dinh dưỡng</h3>
        <ul><li>Suy dinh dưỡng thấp còi</li><li>Thừa cân, béo phì</li><li>Thiếu vi chất dinh dưỡng</li><li>Sức đề kháng kém</li></ul>
      </div>
      <div class="burden__hub"><span>Dinh dưỡng Việt Nam</span><b>Gánh nặng kép</b><span>sức khỏe người Việt</span></div>
      <div class="burden__side burden__side--r">
        <h3>Sức khỏe</h3>
        <ul><li>Tuổi thọ cao, tuổi khỏe mạnh thấp</li><li>Gánh nặng bệnh không lây nhiễm</li><li>Trẻ em: thấp còi, bệnh hô hấp, tiêu hóa, sâu răng</li><li>Trẻ lo âu, áp lực học tập</li></ul>
      </div>
    </div>
    <div class="why">
      <h3 class="why__t reveal">Vấn đề là</h3>
      <p class="why__i reveal"><svg class="ic"><use href="#i-people"/></svg><span>Lối sống, thói quen ăn uống <b>khó thay đổi</b></span></p>
      <p class="why__i reveal"><svg class="ic"><use href="#i-drop"/></svg><span>Môi trường ô nhiễm, dùng nhiều thuốc tây, thực phẩm thiếu khoáng dẫn tới <b>thiếu hụt vi chất, đặc biệt là khoáng vi lượng</b></span></p>
    </div>
    <p class="solve reveal"><span>Giải pháp</span><b>Khoáng vi lượng sinh học · Vi chất · Hoạt chất tự nhiên</b></p>
  </div>
</section>

<!-- KHOÁNG HỮU CƠ -->
<section class="sec sec--tint" id="vi-chat">
  <div class="wrap">
    <?php sec_title('Vì sao chọn khoáng hữu cơ'); ?>
    <p class="eco__lead reveal">Khoáng chất tồn tại ở một trong hai dạng: muối khoáng vô cơ hoặc khoáng hữu cơ. Cách cơ thể hấp thu hai dạng này rất khác nhau.</p>
    <div class="cmp">
      <article class="cmp__col cmp__col--no reveal">
        <h3>Muối khoáng vô cơ</h3>
        <ul>
          <li>Bị phân tách khi tiêu hóa, mang điện tích dương (+)</li>
          <li>Bị chất xơ, chất béo trong thức ăn hút giữ, làm mất khoáng</li>
          <li>Các khoáng phải cạnh tranh nhau để vào tế bào</li>
          <li>Canxi lượng lớn có thể cản trở hấp thu các khoáng cần thiết khác</li>
        </ul>
      </article>
      <figure class="cmp__fig reveal" aria-label="Phức hợp khoáng hữu cơ: khoáng được hai axit amin bao bọc">
        <svg viewBox="0 0 260 200" aria-hidden="true">
          <g stroke="#C9A227" stroke-width="3" fill="none"><path d="M130 100 92 66M130 100 92 134M130 100l38-34M130 100l38 34"/><path d="M92 66 58 80v40l34 14M168 66l34 14v40l-34 14"/></g>
          <g font-family="Be Vietnam Pro, sans-serif" font-weight="700" font-size="15" text-anchor="middle" fill="#fff">
            <circle cx="92" cy="66" r="15" fill="#2F7FB5"/><text x="92" y="71">N</text>
            <circle cx="92" cy="134" r="15" fill="#E8761E"/><text x="92" y="139">O</text>
            <circle cx="168" cy="66" r="15" fill="#E8761E"/><text x="168" y="71">O</text>
            <circle cx="168" cy="134" r="15" fill="#2F7FB5"/><text x="168" y="139">N</text>
            <circle cx="58" cy="80" r="11" fill="#39443D"/><circle cx="58" cy="120" r="11" fill="#39443D"/>
            <circle cx="202" cy="80" r="11" fill="#39443D"/><circle cx="202" cy="120" r="11" fill="#39443D"/>
            <circle cx="130" cy="100" r="30" fill="#14773A"/><text x="130" y="108" font-size="24">M</text>
          </g>
          <g font-family="Be Vietnam Pro, sans-serif" font-size="13" font-weight="600" fill="#59645D" text-anchor="middle"><text x="58" y="178">Axit amin</text><text x="202" y="178">Axit amin</text><text x="130" y="24">Khoáng (M)</text></g>
        </svg>
        <figcaption>Khoáng được axit amin “ôm” và bảo vệ</figcaption>
      </figure>
      <article class="cmp__col cmp__col--yes reveal">
        <h3>Khoáng hữu cơ</h3>
        <ul>
          <li>Axit amin bao bọc, bảo vệ khoáng suốt quá trình tiêu hóa</li>
          <li>Trung hòa điện tích, không liên kết với các chất thức ăn khác</li>
          <li>Hấp thu chủ động qua niêm mạc ruột, không cạnh tranh với khoáng khác</li>
          <li>Không gây tác dụng phụ với niêm mạc dạ dày</li>
        </ul>
      </article>
    </div>
  </div>
</section>

<!-- CÔNG NGHỆ -->
<section class="sec" id="cong-nghe">
  <div class="wrap">
    <header class="ctitle reveal">
      <h2>Công nghệ làm giàu khoáng thực vật</h2>
      <p>Công nghệ sản xuất bột mầm đậu giàu khoáng vi lượng hữu cơ, tận dụng chính khả năng tự nhiên của quá trình hạt nảy mầm.</p>
    </header>
    <ol class="steps">
      <li class="reveal"><span class="steps__ic"><svg class="ic"><use href="#i-drop"/></svg></span><b>Hạt</b><p>Một “nhà kho” chứa vitamin, khoáng chất, men, acid béo thiết yếu và protein.</p></li>
      <li class="reveal"><span class="steps__ic"><svg class="ic"><use href="#i-sprout"/></svg></span><b>Nảy mầm</b><p>Nhà kho mở ra, dưỡng chất được phân cắt thành phân tử đơn giản, dễ tiêu hóa, dễ hấp thu.</p></li>
      <li class="reveal"><span class="steps__ic"><svg class="ic"><use href="#i-mineral"/></svg></span><b>Làm giàu khoáng</b><p>Hàm lượng khoáng trong mầm hạt có thể tăng đến hàng nghìn lần so với mầm hạt tự nhiên.</p></li>
      <li class="reveal"><span class="steps__ic"><svg class="ic"><use href="#i-flask"/></svg></span><b>Tinh chế</b><p>Khoáng vi lượng được cô đặc 5–10 lần, tùy theo nhu cầu hàm lượng của từng khoáng chất.</p></li>
    </ol>
    <ul class="tstats reveal">
      <li><b>300–1200%</b><span>Dưỡng chất tăng lên khi hạt nảy mầm</span></li>
      <li><b>5–10 lần</b><span>Khoáng vi lượng được cô đặc</span></li>
      <li><b>100%</b><span>Hữu cơ, nguồn gốc thực vật</span></li>
      <li><b>Nano</b><span>Kích thước phân tử nhỏ, hấp thu thân thiện</span></li>
    </ul>
    <div class="apps">
      <h3 class="apps__title reveal">Ứng dụng</h3>
      <article class="icard reveal"><span class="icard__ic"><svg class="ic"><use href="#i-cup"/></svg></span><h3>Thực phẩm, sữa</h3><p>Nguồn bổ sung khoáng vi lượng, protein, enzyme và nhiều loại vitamin có giá trị.</p></article>
      <article class="icard reveal"><span class="icard__ic"><svg class="ic"><use href="#i-leaf"/></svg></span><h3>Thực phẩm bổ sung</h3><p>Nguyên liệu khoáng thực vật cho các sản phẩm bổ sung vi chất.</p></article>
      <article class="icard reveal"><span class="icard__ic"><svg class="ic"><use href="#i-heart"/></svg></span><h3>Dinh dưỡng y học</h3><p>Với công thức phù hợp, bột mầm giàu khoáng cung cấp các chức năng cần thiết cho cơ thể.</p></article>
    </div>
    <p class="world reveal"><b>Khoáng thực vật trên thế giới</b> có giá nguyên liệu và giá thành phẩm cao, hầu như không xuất khẩu. Vì vậy, Phúc Bình chọn làm chủ công nghệ ngay tại Việt Nam.</p>
  </div>
</section>

<!-- NGUYÊN LIỆU & KIỂM NGHIỆM -->
<section class="sec sec--tint" id="nguyen-lieu">
  <div class="wrap">
    <?php sec_title('Nguyên liệu và kiểm nghiệm'); ?>
    <div class="mats">
      <article class="mat mat--mix reveal">
        <div class="mat__stage"><span class="pile"></span><span class="mat__el">B</span></div>
        <div class="mat__body"><span class="mat__tag">TCCS 03:2025/PBN</span><h3>Bột mầm đậu giàu vi chất</h3><p>Hỗn hợp vitamin nhóm B và khoáng vi lượng (sắt, kẽm), sản xuất bằng công nghệ làm giàu khoáng thực vật.</p></div>
      </article>
      <article class="mat mat--fe reveal">
        <div class="mat__stage"><span class="pile"></span><span class="mat__el">Fe</span></div>
        <div class="mat__body"><span class="mat__tag">Giàu sắt</span><h3>Bột mầm đậu đỏ</h3><p>Hàm lượng sắt <b>0,70%</b> theo kết quả kiểm nghiệm.</p></div>
      </article>
      <article class="mat mat--zn reveal">
        <div class="mat__stage"><span class="pile"></span><span class="mat__el">Zn</span></div>
        <div class="mat__body"><span class="mat__tag">Giàu kẽm</span><h3>Bột mầm đậu xanh</h3><p>Hàm lượng kẽm <b>1,66%</b> theo kết quả kiểm nghiệm.</p></div>
      </article>
    </div>
    <div class="lab reveal">
      <svg class="ic"><use href="#i-check"/></svg>
      <p>Kiểm nghiệm tại <b>Viện Kiểm nghiệm An toàn Vệ sinh Thực phẩm Quốc gia (NIFC)</b>, tháng 11/2025: vi sinh vật gây bệnh và kim loại nặng (asen, chì, thủy ngân) không phát hiện hoặc dưới ngưỡng định lượng.</p>
      <span class="lab__since"><b>2013</b>Nguyên liệu đồng hành cùng nhiều sản phẩm dinh dưỡng từ năm 2013</span>
    </div>
  </div>
</section>

<!-- HỆ SINH THÁI -->
<section class="sec" id="he-sinh-thai">
  <div class="wrap">
    <?php sec_title('Hệ sinh thái'); ?>
    <p class="eco__lead reveal">Ba mắt xích, một vòng tuần hoàn: từ triết lý dinh dưỡng, đến nghiên cứu và sản xuất, rồi đến cộng đồng khỏe mạnh.</p>
    <ol class="chain3">
      <li class="reveal">
        <a class="chain3__card" href="https://iart-si.com" target="_blank" rel="noopener">
          <span class="chain3__ic"><svg class="ic"><use href="#i-dna"/></svg></span>
          <b>Triết lý dinh dưỡng</b><span>Viện nghiên cứu IART-SI ↗</span>
        </a>
      </li>
      <li class="reveal">
        <div class="chain3__card">
          <span class="chain3__ic"><svg class="ic"><use href="#i-flask"/></svg></span>
          <b>R&amp;D – Sản xuất</b><span>Công ty CP Dinh dưỡng Y học Plant Based</span>
        </div>
      </li>
      <li class="reveal">
        <div class="chain3__card">
          <span class="chain3__ic"><svg class="ic"><use href="#i-people"/></svg></span>
          <b>Cộng đồng khỏe mạnh</b><span>Công ty Phúc Việt</span>
        </div>
      </li>
    </ol>

    <div class="model">
      <div class="venn reveal" aria-label="Mô hình giải pháp thuận tự nhiên">
        <div class="venn__c venn__c--top"><b>Nâng cao<br>miễn dịch</b><span>Phục hồi chức năng</span></div>
        <div class="venn__c venn__c--left"><b>Vi chất<br>dinh dưỡng</b><span>Phòng bệnh, hỗ trợ phục hồi</span></div>
        <div class="venn__c venn__c--right"><b>100%<br>thực vật</b><span>Nguồn gốc tự nhiên</span></div>
        <span class="venn__core"><svg class="ic"><use href="#i-leaf"/></svg>Thuận<br>tự nhiên</span>
      </div>
      <div class="model__text reveal">
        <span class="model__wm" aria-hidden="true">XANH</span>
        <h3>Mô hình giải pháp<br>thuận tự nhiên</h3>
        <p>Ba trụ cột gặp nhau ở một điểm chung: thuận theo tự nhiên. Từ đó, Phúc Bình hướng tới giải pháp giúp cơ thể tự chữa lành, bảo vệ – chăm sóc sức khỏe chủ động cho mỗi cá nhân và cộng đồng.</p>
        <ul class="model__stats">
          <li><b>3</b>mắt xích</li>
          <li><b>2013</b>khởi đầu</li>
          <li><b>100%</b>thực vật</li>
          <li><b>5</b>giá trị</li>
        </ul>
        <a href="#cong-nghe" class="model__btn">Xem công nghệ <span aria-hidden="true">»</span></a>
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
      <p class="reveal">Trở thành đối tác, nhà phân phối, hay muốn tìm hiểu thêm về công nghệ và nguyên liệu khoáng thực vật — để lại lời nhắn, chúng tôi sẽ liên hệ lại sớm.</p>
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
        <?php foreach (['Nguyên liệu khoáng thực vật', 'Hợp tác phân phối', 'Không gian cộng đồng', 'Khác'] as $n => $t): ?>
          <label><input type="radio" name="topic" value="<?= e($t) ?>" <?= $n === 0 ? 'checked' : '' ?>><span><?= e($t) ?></span></label>
        <?php endforeach; ?>
      </fieldset>
      <label class="field"><span>Lời nhắn</span><textarea name="message" rows="4"></textarea></label>
      <button class="btn btn--full" type="submit">Gửi lời nhắn <svg class="ic"><use href="#i-arrow"/></svg></button>
    </form>
  </div>
</section>
