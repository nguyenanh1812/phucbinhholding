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
