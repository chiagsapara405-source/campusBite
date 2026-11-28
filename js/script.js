/**
 * CampusBite — College Cafeteria Food Ordering System
 * Landing Page Interaction, Lenis Smooth Scroll & GSAP Choreography
 */

let lenisInstance = null;
let toastTimer = null;

document.addEventListener('DOMContentLoaded', () => {
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const hasGsap = typeof gsap !== 'undefined';

  if (hasGsap && typeof ScrollTrigger !== 'undefined') {
    gsap.registerPlugin(ScrollTrigger);
  }

  initMobileNav();
  initNavbarScrollShadow();
  initAddToCartToast();
  initPhase2Placeholders();
  initAuthLinks();
  initMarquee(prefersReduced);

  if (!prefersReduced) {
    initLenis();
    initCustomCursor();
    initInteractivePhysics(hasGsap);
  }

  initSmoothScroll();

  if (hasGsap && !prefersReduced) {
    initScrollProgress();
    initScrollAnimations();
    initPreloader(() => {
      initHeroEntrance();
    });
  } else {
    // Cleanly remove preloader if GSAP is unavailable or motion is reduced
    const preloader = document.getElementById('preloader');
    if (preloader) preloader.remove();
    document.documentElement.classList.remove('is-loading');
  }
});

/* ============================================================
   1. LENIS SMOOTH SCROLL + GSAP TICKER SYNC
   ============================================================ */
function initLenis() {
  if (typeof Lenis === 'undefined') return;

  lenisInstance = new Lenis({
    duration: 1.15,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    smoothWheel: true,
    touchMultiplier: 1.5
  });

  if (typeof ScrollTrigger !== 'undefined') {
    lenisInstance.on('scroll', ScrollTrigger.update);
  }

  if (typeof gsap !== 'undefined') {
    gsap.ticker.add((time) => {
      lenisInstance.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);
  } else {
    function raf(time) {
      lenisInstance.raf(time);
      requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);
  }
}

/* ============================================================
   2. KINETIC PRELOADER (Once per browser session)
   ============================================================ */
function initPreloader(onReady) {
  const preloader = document.getElementById('preloader');
  let alreadyVisited = false;
  try {
    alreadyVisited = sessionStorage.getItem('cb-visited') === '1';
  } catch (e) {}

  if (!preloader || alreadyVisited || getComputedStyle(preloader).display === 'none') {
    if (preloader) preloader.remove();
    document.documentElement.classList.remove('is-loading');
    if (typeof onReady === 'function') onReady();
    return;
  }

  const root = document.documentElement;
  root.classList.add('is-loading');

  const counterEl = document.getElementById('pre-count');
  const progress = { value: 0 };
  let exited = false;

  function cleanup() {
    root.classList.remove('is-loading');
    preloader.remove();
    try {
      sessionStorage.setItem('cb-visited', '1');
    } catch (e) {}
  }

  function startExit() {
    if (exited) return;
    exited = true;

    const exitTl = gsap.timeline({
      onComplete: cleanup
    });

    exitTl
      .to(preloader, {
        yPercent: -100,
        duration: 0.78,
        ease: 'power4.inOut'
      })
      .call(() => {
        if (typeof onReady === 'function') onReady();
      }, null, '-=0.45');
  }

  const forceFinish = setTimeout(() => {
    startExit();
  }, 3200);

  gsap.from('.pre-logo', {
    scale: 0.65,
    opacity: 0,
    duration: 0.45,
    ease: 'back.out(1.7)'
  });

  gsap.from('.pre-word', {
    yPercent: 115,
    duration: 0.55,
    ease: 'power3.out',
    delay: 0.1
  });

  gsap.to(progress, {
    value: 100,
    duration: 1.15,
    ease: 'power2.inOut',
    onUpdate: () => {
      if (counterEl) counterEl.textContent = Math.round(progress.value);
    },
    onComplete: () => {
      clearTimeout(forceFinish);
      setTimeout(startExit, 180);
    }
  });
}

/* ============================================================
   3. MARQUEE — Seamless infinite scroll
   ============================================================ */
function initMarquee(prefersReduced) {
  const track = document.querySelector('.marquee-track');
  if (!track) return;

  const clone = track.innerHTML;
  track.insertAdjacentHTML('beforeend', clone);

  const halves = track.children;
  if (halves.length >= 2) {
    for (let i = Math.floor(halves.length / 2); i < halves.length; i++) {
      halves[i].setAttribute('aria-hidden', 'true');
    }
  }

  if (!prefersReduced) {
    track.classList.add('is-animated');
  }
}

/* ============================================================
   4. AUTH LINKS & PHASE 2 PLACEHOLDERS
   ============================================================ */
function initAuthLinks() {
  document.querySelectorAll('a[href$="login.php"], a[href$="register.php"]').forEach((link) => {
    link.addEventListener('click', (e) => {
      const href = link.getAttribute('href');
      if (!href) return;
      e.preventDefault();
      window.location.href = href;
    });
  });
}

function initPhase2Placeholders() {
  const phase2Links = document.querySelectorAll('a[href$=".php"]');
  phase2Links.forEach((link) => {
    link.addEventListener('click', (e) => {
      const href = link.getAttribute('href');
      if (href && href.includes('orders')) {
        e.preventDefault();
        const pageLabel = link.textContent.trim() || 'This module';
        showToast(`${pageLabel} is part of Phase 2 and will be connected soon!`);
      }
    });
  });
}

/* ============================================================
   5. MOBILE NAVIGATION & NAVBAR SCROLL PILL
   ============================================================ */
function initMobileNav() {
  const toggleBtn = document.getElementById('nav-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  if (!toggleBtn || !mobileMenu) return;

  function toggleMenu(forceOpen) {
    const isCurrentlyOpen = toggleBtn.classList.contains('open');
    const shouldOpen = typeof forceOpen === 'boolean' ? forceOpen : !isCurrentlyOpen;

    if (shouldOpen) {
      toggleBtn.classList.add('open');
      toggleBtn.setAttribute('aria-expanded', 'true');
      mobileMenu.classList.remove('hidden');
      requestAnimationFrame(() => mobileMenu.classList.add('open'));
    } else {
      toggleBtn.classList.remove('open');
      toggleBtn.setAttribute('aria-expanded', 'false');
      mobileMenu.classList.remove('open');
      mobileMenu.classList.add('hidden');
    }
  }

  toggleBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    toggleMenu();
  });

  mobileMenu.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => toggleMenu(false));
  });

  document.addEventListener('click', (e) => {
    if (!mobileMenu.contains(e.target) && !toggleBtn.contains(e.target)) {
      if (toggleBtn.classList.contains('open')) toggleMenu(false);
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && toggleBtn.classList.contains('open')) {
      toggleMenu(false);
    }
  });
}

function initNavbarScrollShadow() {
  const header = document.getElementById('site-header');
  if (!header) return;

  const onScroll = () => {
    if (window.scrollY > 24) {
      header.classList.add('is-scrolled');
    } else {
      header.classList.remove('is-scrolled');
    }
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

/* ============================================================
   6. TOAST NOTIFICATION
   ============================================================ */
function initAddToCartToast() {
  const addToCartButtons = document.querySelectorAll('[data-add-to-cart]');
  const toast = document.getElementById('toast');
  if (!toast) return;

  addToCartButtons.forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      showToast('Please visit the Menu to add items to your cart.');
    });
  });
}

function showToast(message) {
  const toast = document.getElementById('toast');
  const toastMessage = document.getElementById('toast-message');
  if (!toast) return;

  if (toastMessage && message) {
    toastMessage.textContent = message;
  }

  if (toastTimer) clearTimeout(toastTimer);

  toast.classList.remove('opacity-0', 'translate-y-6', 'pointer-events-none');
  toast.classList.add('opacity-100', 'translate-y-0');

  toastTimer = setTimeout(() => {
    toast.classList.remove('opacity-100', 'translate-y-0');
    toast.classList.add('opacity-0', 'translate-y-6', 'pointer-events-none');
  }, 3200);
}

/* ============================================================
   7. SMOOTH ANCHOR SCROLLING (Lenis-aware)
   ============================================================ */
function initSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', function (e) {
      const targetId = this.getAttribute('href');
      if (!targetId || targetId === '#') return;

      const targetEl = document.querySelector(targetId);
      if (!targetEl) return;

      e.preventDefault();
      if (lenisInstance) {
        lenisInstance.scrollTo(targetEl, { offset: -84 });
      } else {
        const targetTop = targetEl.getBoundingClientRect().top + window.pageYOffset - 84;
        window.scrollTo({ top: targetTop, behavior: 'smooth' });
      }
    });
  });
}

/* ============================================================
   8. CUSTOM CURSOR FOLLOWER (Desktop pointer:fine only)
   ============================================================ */
function initCustomCursor() {
  const isFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const cursor = document.getElementById('cb-cursor');
  const label = document.getElementById('cb-cursor-label');
  if (!isFinePointer || !cursor || !label || typeof gsap === 'undefined') return;

  document.body.classList.add('has-custom-cursor');

  const xTo = gsap.quickTo(cursor, 'x', { duration: 0.22, ease: 'power3.out' });
  const yTo = gsap.quickTo(cursor, 'y', { duration: 0.22, ease: 'power3.out' });

  window.addEventListener('pointermove', (e) => {
    cursor.classList.add('is-active');
    xTo(e.clientX);
    yTo(e.clientY);
  }, { passive: true });

  document.addEventListener('mouseleave', () => {
    cursor.classList.remove('is-active');
  });

  document.querySelectorAll('[data-cursor]').forEach((el) => {
    el.addEventListener('mouseenter', () => {
      const text = el.getAttribute('data-cursor') || '';
      label.textContent = text;
      cursor.classList.add('is-pill');
    });
    el.addEventListener('mouseleave', () => {
      label.textContent = '';
      cursor.classList.remove('is-pill');
    });
  });
}

/* ============================================================
   9. INTERACTIVE PHYSICS (Parallax Hero, 3D Card Tilt, Magnetics)
   ============================================================ */
function initInteractivePhysics(hasGsap) {
  const isFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  if (!isFinePointer) return;

  // A. Pointer spotlight sheen on cards
  document.querySelectorAll('.spotlight-card').forEach((card) => {
    card.addEventListener('pointermove', (e) => {
      const rect = card.getBoundingClientRect();
      card.style.setProperty('--mx', `${e.clientX - rect.left}px`);
      card.style.setProperty('--my', `${e.clientY - rect.top}px`);
    }, { passive: true });
  });

  if (!hasGsap) return;

  // B. Hero mouse-driven 3D parallax stage
  const heroSection = document.getElementById('home');
  const parallaxItems = Array.from(document.querySelectorAll('[data-parallax]')).map((el) => ({
    el,
    depth: parseFloat(el.getAttribute('data-parallax') || '0'),
    xTo: gsap.quickTo(el, 'x', { duration: 0.65, ease: 'power3.out' }),
    yTo: gsap.quickTo(el, 'y', { duration: 0.65, ease: 'power3.out' })
  }));

  if (heroSection && parallaxItems.length) {
    heroSection.addEventListener('pointermove', (e) => {
      const rect = heroSection.getBoundingClientRect();
      const nx = (e.clientX - rect.left) / rect.width - 0.5;
      const ny = (e.clientY - rect.top) / rect.height - 0.5;

      parallaxItems.forEach((item) => {
        item.xTo(nx * item.depth);
        item.yTo(ny * item.depth);
      });
    }, { passive: true });

    heroSection.addEventListener('pointerleave', () => {
      parallaxItems.forEach((item) => {
        item.xTo(0);
        item.yTo(0);
      });
    });
  }

  // C. 3D perspective tilt on food & team cards
  document.querySelectorAll('.tilt-card').forEach((card) => {
    const rxTo = gsap.quickTo(card, 'rotationX', { duration: 0.35, ease: 'power2.out' });
    const ryTo = gsap.quickTo(card, 'rotationY', { duration: 0.35, ease: 'power2.out' });

    gsap.set(card, { transformPerspective: 900 });

    card.addEventListener('pointermove', (e) => {
      const rect = card.getBoundingClientRect();
      const px = (e.clientX - rect.left) / rect.width - 0.5;
      const py = (e.clientY - rect.top) / rect.height - 0.5;
      rxTo(-py * 7);
      ryTo(px * 7);
    }, { passive: true });

    card.addEventListener('pointerleave', () => {
      rxTo(0);
      ryTo(0);
    });
  });

  // D. Magnetic CTA buttons
  document.querySelectorAll('.magnetic').forEach((btn) => {
    btn.addEventListener('pointermove', (e) => {
      const rect = btn.getBoundingClientRect();
      const dx = (e.clientX - (rect.left + rect.width / 2)) * 0.25;
      const dy = (e.clientY - (rect.top + rect.height / 2)) * 0.25;
      gsap.to(btn, { x: dx, y: dy, duration: 0.28, ease: 'power2.out' });
    });

    btn.addEventListener('pointerleave', () => {
      gsap.to(btn, {
        x: 0,
        y: 0,
        duration: 0.55,
        ease: 'elastic.out(1, 0.45)',
        clearProps: 'transform'
      });
    });
  });
}

/* ============================================================
   10. HERO ENTRANCE TIMELINE & FLOATING CARDS
   ============================================================ */
function initHeroEntrance() {
  const navTl = gsap.timeline({ defaults: { ease: 'power3.out' } });

  navTl
    .from('#nav-logo', {
      y: -18,
      opacity: 0,
      duration: 0.45,
      clearProps: 'transform,opacity'
    })
    .from('.nav-link', {
      y: -14,
      opacity: 0,
      stagger: 0.05,
      duration: 0.38,
      clearProps: 'transform,opacity'
    }, '-=0.28')
    .from('.nav-action', {
      y: -12,
      opacity: 0,
      stagger: 0.06,
      duration: 0.35,
      clearProps: 'transform,opacity'
    }, '-=0.25');

  const heroTl = gsap.timeline({
    defaults: { ease: 'power3.out' },
    delay: 0.05
  });

  const underlinePath = document.querySelector('#hero-underline path');
  if (underlinePath) {
    gsap.set(underlinePath, { strokeDasharray: 1, strokeDashoffset: 1 });
  }

  heroTl
    .from('#hero-badge', {
      y: 16,
      opacity: 0,
      duration: 0.45,
      clearProps: 'transform,opacity'
    })
    .from('.hero-line', {
      yPercent: 115,
      stagger: 0.12,
      duration: 0.72,
      ease: 'power4.out',
      clearProps: 'transform'
    }, '-=0.25')
    .to(underlinePath || {}, {
      strokeDashoffset: 0,
      duration: 0.6,
      ease: 'power2.out'
    }, '-=0.25')
    .from('#hero-sub', {
      y: 18,
      opacity: 0,
      duration: 0.48,
      clearProps: 'transform,opacity'
    }, '-=0.35')
    .from('.hero-btn', {
      y: 16,
      opacity: 0,
      stagger: 0.1,
      duration: 0.45,
      clearProps: 'transform,opacity'
    }, '-=0.3')
    .from('.hero-benefit', {
      y: 12,
      opacity: 0,
      stagger: 0.07,
      duration: 0.38,
      clearProps: 'transform,opacity'
    }, '-=0.22')
    .from('#hero-visual', {
      scale: 0.92,
      opacity: 0,
      duration: 0.75,
      ease: 'back.out(1.25)',
      clearProps: 'transform,opacity'
    }, '-=0.65')
    .from('.float-card', {
      scale: 0.78,
      y: 22,
      opacity: 0,
      stagger: 0.12,
      duration: 0.55,
      ease: 'back.out(1.4)',
      clearProps: 'opacity,scale'
    }, '-=0.45')
    .call(startSubtleFloating);
}

function startSubtleFloating() {
  const floats = [
    { el: document.getElementById('float-fries'), y: -10, duration: 3, delay: 0 },
    { el: document.getElementById('float-coffee'), y: 10, duration: 3.4, delay: 0.4 },
    { el: document.getElementById('float-pizza'), y: -8, duration: 2.7, delay: 0.8 }
  ];

  floats.forEach((item) => {
    if (!item.el) return;
    gsap.to(item.el, {
      y: item.y,
      duration: item.duration,
      delay: item.delay,
      repeat: -1,
      yoyo: true,
      ease: 'sine.inOut'
    });
  });
}

/* ============================================================
   11. SCROLL PROGRESS & SCROLLTRIGGER CHOREOGRAPHY
   ============================================================ */
function initScrollProgress() {
  const bar = document.getElementById('scroll-progress');
  if (!bar || typeof ScrollTrigger === 'undefined') return;

  gsap.to(bar, {
    scaleX: 1,
    ease: 'none',
    scrollTrigger: {
      trigger: document.documentElement,
      start: 'top top',
      end: 'bottom bottom',
      scrub: 0.15
    }
  });
}

function initScrollAnimations() {
  if (typeof ScrollTrigger === 'undefined') return;

  // Section headers
  document.querySelectorAll('.section-head').forEach((head) => {
    gsap.from(head.children, {
      scrollTrigger: {
        trigger: head,
        start: 'top 86%'
      },
      y: 22,
      opacity: 0,
      stagger: 0.08,
      duration: 0.55,
      ease: 'power2.out',
      clearProps: 'transform,opacity'
    });
  });

  // Categories stagger
  gsap.from('#categories-grid .category-card', {
    scrollTrigger: {
      trigger: '#categories-grid',
      start: 'top 86%'
    },
    y: 26,
    opacity: 0,
    stagger: 0.06,
    duration: 0.52,
    ease: 'power2.out',
    clearProps: 'transform,opacity'
  });

  // Favorites cards + clip-path media wipe
  gsap.from('#favorites-grid .food-card', {
    scrollTrigger: {
      trigger: '#favorites-grid',
      start: 'top 86%'
    },
    y: 32,
    opacity: 0,
    stagger: 0.08,
    duration: 0.58,
    ease: 'power2.out',
    clearProps: 'transform,opacity'
  });

  document.querySelectorAll('.reveal-media').forEach((media) => {
    const img = media.querySelector('img');
    gsap.fromTo(
      media,
      { clipPath: 'inset(10% 0% 10% 0% round 1.25rem)' },
      {
        clipPath: 'inset(0% 0% 0% 0% round 0rem)',
        duration: 0.8,
        ease: 'power3.out',
        clearProps: 'clipPath',
        scrollTrigger: {
          trigger: media,
          start: 'top 88%'
        }
      }
    );
    if (img) {
      gsap.from(img, {
        scale: 1.12,
        duration: 0.9,
        ease: 'power3.out',
        clearProps: 'transform',
        scrollTrigger: {
          trigger: media,
          start: 'top 88%'
        }
      });
    }
  });

  // How It Works scrubbed progress rail + steps stagger
  const stepsLine = document.getElementById('steps-progress-line');
  if (stepsLine) {
    gsap.to(stepsLine, {
      scaleX: 1,
      ease: 'none',
      scrollTrigger: {
        trigger: '#steps-grid',
        start: 'top 78%',
        end: 'bottom 60%',
        scrub: 0.5
      }
    });
  }

  gsap.from('#steps-grid .step', {
    scrollTrigger: {
      trigger: '#steps-grid',
      start: 'top 85%'
    },
    y: 26,
    opacity: 0,
    stagger: 0.12,
    duration: 0.55,
    ease: 'power2.out',
    clearProps: 'transform,opacity'
  });

  // Animated counters in Why CampusBite
  document.querySelectorAll('.counter-num').forEach((el) => {
    const target = parseFloat(el.getAttribute('data-target') || '0');
    const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
    const suffix = el.getAttribute('data-suffix') || '';
    const counter = { val: 0 };

    gsap.to(counter, {
      val: target,
      duration: 1.4,
      ease: 'power2.out',
      scrollTrigger: {
        trigger: '#stats-strip',
        start: 'top 88%',
        once: true
      },
      onUpdate: () => {
        el.textContent = counter.val.toFixed(decimals) + suffix;
      }
    });
  });

  // Features grid
  gsap.from('#features-grid > div', {
    scrollTrigger: {
      trigger: '#features-grid',
      start: 'top 86%'
    },
    y: 24,
    opacity: 0,
    stagger: 0.09,
    duration: 0.5,
    ease: 'power2.out',
    clearProps: 'transform,opacity'
  });

  // CTA card & visual
  gsap.from('#cta-card', {
    scrollTrigger: {
      trigger: '#cta',
      start: 'top 85%'
    },
    scale: 0.96,
    opacity: 0,
    duration: 0.65,
    ease: 'power2.out',
    clearProps: 'transform,opacity'
  });

  gsap.from('#cta-visual', {
    scrollTrigger: {
      trigger: '#cta-card',
      start: 'top 80%'
    },
    scale: 0.85,
    opacity: 0,
    duration: 0.6,
    ease: 'back.out(1.3)',
    clearProps: 'transform,opacity'
  });

  // Team cards
  gsap.from('#team-grid .team-card', {
    scrollTrigger: {
      trigger: '#team-grid',
      start: 'top 86%'
    },
    y: 28,
    opacity: 0,
    stagger: 0.1,
    duration: 0.55,
    ease: 'power2.out',
    clearProps: 'transform,opacity'
  });

  // Footer oversized wordmark reveal
  const footerWordmark = document.getElementById('footer-wordmark');
  if (footerWordmark) {
    gsap.from(footerWordmark, {
      yPercent: 100,
      opacity: 0,
      duration: 0.85,
      ease: 'power4.out',
      clearProps: 'transform,opacity',
      scrollTrigger: {
        trigger: '#contact',
        start: 'top 88%'
      }
    });
  }
}
