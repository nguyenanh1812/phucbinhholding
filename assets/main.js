(() => {
  const nav = document.querySelector('.nav');
  const toggle = document.querySelector('.nav__toggle');
  toggle?.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', open);
  });
  document.querySelectorAll('.nav__links a').forEach(a =>
    a.addEventListener('click', () => nav.classList.remove('open')));

  // Hiện dần khi cuộn: tự kiểm vị trí, không phụ thuộc IntersectionObserver
  let pending = [...document.querySelectorAll('.reveal')];
  pending.forEach((e, i) => { e.style.transitionDelay = (i % 4) * 70 + 'ms'; });
  const check = () => {
    const vh = innerHeight;
    pending = pending.filter(e => {
      const r = e.getBoundingClientRect();
      if (r.top < vh - 40 || r.bottom <= 0) { e.classList.add('in'); return false; }
      return true;
    });
  };
  let raf = 0;
  const onS = () => { if (!raf) raf = requestAnimationFrame(() => { raf = 0; check(); }); };
  addEventListener('scroll', onS, { passive: true });
  addEventListener('resize', onS);
  addEventListener('load', check);
  check();
})();
