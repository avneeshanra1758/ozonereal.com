(() => {
  const header = document.getElementById('siteHeader');
  const toggle = document.getElementById('navToggle');
  const closeBtn = document.getElementById('navClose');
  const backdrop = document.getElementById('navBackdrop');
  const sheet = document.getElementById('navSheet');
  const promoClose = document.getElementById('promoClose');

  // Promo ticker dismiss (session)
  try {
    if (sessionStorage.getItem('ozone_promo_hidden') === '1') {
      document.body.classList.add('promo-hidden');
    }
  } catch (_) {}
  promoClose?.addEventListener('click', () => {
    document.body.classList.add('promo-hidden');
    try { sessionStorage.setItem('ozone_promo_hidden', '1'); } catch (_) {}
  });

  const setNav = (open) => {
    document.body.classList.toggle('nav-open', open);
    if (toggle) {
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    }
    if (sheet) sheet.setAttribute('aria-hidden', open ? 'false' : 'true');
    if (backdrop) {
      if (open) backdrop.removeAttribute('hidden');
      else backdrop.setAttribute('hidden', '');
    }
    if (open) header?.classList.add('scrolled');
  };

  const onScroll = () => {
    if (!header) return;
    header.classList.toggle('scrolled', window.scrollY > 24 || document.body.classList.contains('nav-open'));
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  const openNav = (e) => {
    e?.preventDefault?.();
    e?.stopPropagation?.();
    setNav(true);
  };
  const closeNav = (e) => {
    e?.preventDefault?.();
    e?.stopPropagation?.();
    setNav(false);
  };
  const toggleNav = (e) => {
    e?.preventDefault?.();
    e?.stopPropagation?.();
    setNav(!document.body.classList.contains('nav-open'));
  };

  toggle?.addEventListener('click', toggleNav);
  closeBtn?.addEventListener('click', closeNav);
  backdrop?.addEventListener('click', closeNav);
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') setNav(false);
  });
  // Close when a sheet link is tapped
  sheet?.querySelectorAll('a').forEach((a) => {
    a.addEventListener('click', () => setNav(false));
  });

  // Reveal on scroll
  const reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) {
          e.target.classList.add('visible');
          io.unobserve(e.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('visible'));
  }

  // Gallery thumbs
  document.querySelectorAll('[data-gallery]').forEach((wrap) => {
    const main = wrap.querySelector('[data-gallery-main]');
    wrap.querySelectorAll('[data-gallery-thumb]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const src = btn.getAttribute('data-src');
        if (main && src) main.src = src;
        wrap.querySelectorAll('[data-gallery-thumb]').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
      });
    });
  });

  // Counter animation for stats
  document.querySelectorAll('[data-count]').forEach((el) => {
    const target = parseInt(el.getAttribute('data-count'), 10) || 0;
    let started = false;
    const run = () => {
      if (started) return;
      started = true;
      const duration = 1200;
      const start = performance.now();
      const tick = (now) => {
        const p = Math.min(1, (now - start) / duration);
        const eased = 1 - Math.pow(1 - p, 3);
        el.textContent = Math.round(target * eased).toLocaleString('en-IN');
        if (p < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((entries) => {
        if (entries.some((e) => e.isIntersecting)) {
          run();
          io.disconnect();
        }
      });
      io.observe(el);
    } else run();
  });

  document.querySelectorAll('.app-tabbar a').forEach((a) => {
    a.addEventListener('touchstart', () => {}, { passive: true });
  });

  // Mobile footer accordion
  const footerAcc = document.getElementById('footerAcc');
  footerAcc?.querySelectorAll('.footer-acc-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      // Only accordion behavior on mobile widths
      if (window.matchMedia('(min-width: 721px)').matches) return;
      const item = btn.closest('.footer-acc-item');
      const open = item.classList.contains('is-open');
      footerAcc.querySelectorAll('.footer-acc-item').forEach((el) => {
        el.classList.remove('is-open');
        el.querySelector('.footer-acc-btn')?.setAttribute('aria-expanded', 'false');
      });
      if (!open) {
        item.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });
})();
