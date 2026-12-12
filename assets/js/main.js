(function () {
  'use strict';

  /* Header shadow + back to top */
  var nav = document.getElementById('siteNav');
  var toTop = document.getElementById('toTop');
  function onScroll() {
    var y = window.scrollY || window.pageYOffset;
    if (nav) { nav.classList.toggle('scrolled', y > 8); }
    if (toTop) { toTop.classList.toggle('show', y > 480); }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (toTop) {
    toTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* Reveal on scroll */
  var revealEls = document.querySelectorAll('[data-reveal]');
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (revealEls.length && 'IntersectionObserver' in window && !reduced) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(function (el) { io.observe(el); });
  }

  /* Tutup menu hamburger setelah link diketuk (HP) */
  var menu = document.getElementById('menu');
  if (menu) {
    menu.addEventListener('click', function (e) {
      if (e.target.classList.contains('nav-link') && menu.classList.contains('show')) {
        bootstrap.Collapse.getOrCreateInstance(menu).hide();
      }
    });
  }

  /* Pratinjau foto sebelum diunggah (admin) */
  document.querySelectorAll('input[type=file][data-preview]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      var box = document.getElementById(inp.getAttribute('data-preview'));
      if (box && inp.files && inp.files[0]) {
        box.src = URL.createObjectURL(inp.files[0]);
        box.classList.remove('d-none');
      }
    });
  });

  /* Konfirmasi hapus */
  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!confirm(f.getAttribute('data-confirm'))) { e.preventDefault(); }
    });
  });

  /* Lightbox galeri */
  var lightboxEl = document.getElementById('lightbox');
  if (lightboxEl && window.bootstrap) {
    var lightbox = bootstrap.Modal.getOrCreateInstance(lightboxEl);
    var lbImg = document.getElementById('lightboxImg');
    var lbCap = document.getElementById('lightboxTitle');
    document.querySelectorAll('[data-gallery]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var src = btn.getAttribute('data-img');
        var title = btn.getAttribute('data-title') || '';
        if (lbImg) { lbImg.src = src; lbImg.alt = title; }
        if (lbCap) {
          lbCap.textContent = title;
          lbCap.style.display = title ? '' : 'none';
        }
        lightbox.show();
      });
    });
    lightboxEl.addEventListener('hidden.bs.modal', function () {
      if (lbImg) { lbImg.src = ''; }
    });
  }
})();
