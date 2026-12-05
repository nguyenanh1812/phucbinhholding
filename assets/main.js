(function () {
  var hdr = document.querySelector('.hdr');
  var burger = document.querySelector('.burger');
  var mnav = document.getElementById('mnav');

  // Header đổi nền khi cuộn
  function onScroll() {
    if (hdr) hdr.classList.toggle('is-scrolled', window.scrollY > 24);
  }

  // Menu điện thoại
  function setMenu(open) {
    if (!burger || !mnav) return;
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    burger.setAttribute('aria-label', open ? 'Đóng menu' : 'Mở menu');
    mnav.hidden = !open;
    document.body.classList.toggle('menu-open', open);
  }
  if (burger && mnav) {
    burger.addEventListener('click', function () { setMenu(mnav.hidden); });
    mnav.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });
    window.addEventListener('resize', function () { if (window.innerWidth > 1080) setMenu(false); });
  }

  // Hiện dần khi cuộn tới
  var items = [].slice.call(document.querySelectorAll('.reveal'));
  function reveal() {
    var h = window.innerHeight;
    items = items.filter(function (el) {
      var r = el.getBoundingClientRect();
      if (r.top < h * 0.92 && r.bottom > 0) {
        var sibs = el.parentElement ? [].slice.call(el.parentElement.children).filter(function (c) { return c.classList.contains('reveal'); }) : [];
        var idx = Math.max(0, sibs.indexOf(el));
        el.style.transitionDelay = Math.min(idx, 5) * 70 + 'ms';
        el.classList.add('in');
        return false;
      }
      return true;
    });
  }

  var ticking = false;
  window.addEventListener('scroll', function () {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(function () { onScroll(); reveal(); ticking = false; });
  }, { passive: true });
  window.addEventListener('resize', reveal);
  window.addEventListener('load', reveal);
  onScroll();
  reveal();

  // Hết thời gian chờ thì hiện hết, phòng khi trình duyệt không cuộn
  setTimeout(function () { items.forEach(function (el) { if (el.getBoundingClientRect().top < window.innerHeight) el.classList.add('in'); }); }, 1500);
})();

// Xem ảnh phóng to: nút đóng, trước/sau, Esc, bấm nền để đóng, vuốt trên điện thoại
(function () {
  var links = [].slice.call(document.querySelectorAll('a[data-lightbox]'));
  if (!links.length) return;
  var box = document.createElement('div');
  box.className = 'lb';
  box.hidden = true;
  box.setAttribute('role', 'dialog');
  box.setAttribute('aria-modal', 'true');
  box.setAttribute('aria-label', 'Xem ảnh');
  box.innerHTML =
    '<button class="lb__close" type="button" aria-label="Đóng">✕</button>' +
    '<button class="lb__nav lb__prev" type="button" aria-label="Ảnh trước">‹</button>' +
    '<figure class="lb__fig"><img alt=""><figcaption></figcaption></figure>' +
    '<button class="lb__nav lb__next" type="button" aria-label="Ảnh sau">›</button>' +
    '<span class="lb__count"></span>';
  document.body.appendChild(box);
  var img = box.querySelector('img'), cap = box.querySelector('figcaption'), count = box.querySelector('.lb__count');
  var cur = 0, lastFocus = null;

  function show(i) {
    cur = (i + links.length) % links.length;
    var a = links[cur];
    img.src = a.getAttribute('href');
    img.alt = a.getAttribute('data-caption') || '';
    cap.textContent = a.getAttribute('data-caption') || '';
    count.textContent = (cur + 1) + ' / ' + links.length;
  }
  function open(i) {
    lastFocus = document.activeElement;
    show(i);
    box.hidden = false;
    document.body.classList.add('lb-open');
    box.querySelector('.lb__close').focus();
  }
  function close() {
    box.hidden = true;
    document.body.classList.remove('lb-open');
    img.removeAttribute('src');
    if (lastFocus) lastFocus.focus();
  }

  links.forEach(function (a, i) {
    a.addEventListener('click', function (e) { e.preventDefault(); open(i); });
  });
  box.querySelector('.lb__close').addEventListener('click', close);
  box.querySelector('.lb__prev').addEventListener('click', function () { show(cur - 1); });
  box.querySelector('.lb__next').addEventListener('click', function () { show(cur + 1); });
  box.addEventListener('click', function (e) { if (e.target === box || e.target.classList.contains('lb__fig')) close(); });
  document.addEventListener('keydown', function (e) {
    if (box.hidden) return;
    if (e.key === 'Escape') close();
    else if (e.key === 'ArrowLeft') show(cur - 1);
    else if (e.key === 'ArrowRight') show(cur + 1);
  });
  var x0 = null;
  box.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
  box.addEventListener('touchend', function (e) {
    if (x0 === null) return;
    var dx = e.changedTouches[0].clientX - x0;
    if (Math.abs(dx) > 50) show(cur + (dx < 0 ? 1 : -1));
    x0 = null;
  });
})();
