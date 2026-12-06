</main>

<footer class="ftr">
  <div class="wrap ftr__cols">
    <div class="ftr__brand">
      <a class="logo" href="<?= e(url('/')) ?>" aria-label="Phúc Bình Holding — Trang chủ">
        <svg class="logo__mark" viewBox="0 0 40 40" aria-hidden="true">
          <circle cx="20" cy="20" r="19" fill="currentColor"/>
          <path d="M20 31V17.5" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/>
          <path d="M20 21.5c0-5.6-4-8.6-9.5-8.6 0 5.6 4 8.6 9.5 8.6z" fill="none" stroke="#fff" stroke-width="1.6"/>
          <path d="M20 18.2c0-4.4 3.3-7.4 8.4-7.4 0 4.4-3.3 7.4-8.4 7.4z" fill="#F6B43C"/>
        </svg>
        <span class="logo__txt"><b>Phúc Bình<sup>Holding</sup></b><small>Dẫn lối từ vườn đến sức khỏe tế bào</small></span>
      </a>
      <a href="<?= e(url('/')) ?>#cau-chuyen">Câu chuyện Phúc Bình</a>
      <a href="<?= e(url('/')) ?>#gia-tri">Giá trị cốt lõi</a>
      <a href="<?= e(url('/')) ?>#he-sinh-thai">Hệ sinh thái</a>
    </div>
    <div>
      <h4>Công nghệ</h4>
      <a href="<?= e(url('/')) ?>#vi-chat">Khoáng hữu cơ</a>
      <a href="<?= e(url('/')) ?>#cong-nghe">Làm giàu khoáng thực vật</a>
      <a href="<?= e(url('/')) ?>#nguyen-lieu">Nguyên liệu và kiểm nghiệm</a>
    </div>
    <div>
      <h4>Thông tin khác</h4>
      <a href="<?= e(url('tin-tuc/')) ?>">Tin tức</a>
      <a href="<?= e(url('/')) ?>#cong-dong">Định hướng cộng đồng</a>
      <a href="<?= e(url('/')) ?>#lien-he">Liên hệ hợp tác</a>
    </div>
    <div>
      <h4>Website liên kết</h4>
      <a href="https://iart-si.com" target="_blank" rel="noopener">Viện IART-SI <svg class="ic"><use href="#i-arrow-ne"/></svg></a>
      <span>Plant Based — R&amp;D, sản xuất</span>
      <span>Phúc Việt — Cộng đồng</span>
    </div>
  </div>
  <div class="wrap ftr__info">
    <h4>Phúc Bình Holding</h4>
    <p><svg class="ic"><use href="#i-pin"/></svg>Địa chỉ: đang cập nhật</p>
    <p><svg class="ic"><use href="#i-phone"/></svg>Hotline: đang cập nhật</p>
    <p><svg class="ic"><use href="#i-mail"/></svg>Email: đang cập nhật</p>
  </div>
  <div class="ftr__bot">
    <div class="wrap ftr__bot-in">
      <span>© <?= date('Y') ?> Phúc Bình Holding. 100% thực vật · Thuận tự nhiên</span>
      <a href="#top" class="totop">Lên đầu trang ↑</a>
    </div>
  </div>
</footer>

<script src="<?= e(asset('assets/main.js')) ?>"></script>
</body>
</html>
