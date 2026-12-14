<!doctype html>
<html lang="en" class="scroll-smooth">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CampusBite — College Cafeteria Food Ordering</title>
    <meta
      name="description"
      content="Order your favorite college cafeteria meals online and pick them up when they're ready. Skip the queue with CampusBite."
    />
    <meta name="theme-color" content="#FFF7ED" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1D1610" media="(prefers-color-scheme: dark)" />

    <!-- Favicon (inline, no file needed) -->
    <link
      rel="icon"
      href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍔</text></svg>"
    />

    <!-- Fonts: Bricolage Grotesque (display) + Nunito Sans (body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Nunito+Sans:wght@400;600;700;800&display=swap"
      rel="stylesheet"
    />

    <!-- Resolve the theme before first paint so dark mode never flashes -->
    <script>
      (function () {
        try {
          var stored = localStorage.getItem("cb-theme");
          var wantsDark =
            stored === "dark" ||
            (!stored && window.matchMedia("(prefers-color-scheme: dark)").matches);
          if (wantsDark) document.documentElement.classList.add("dark");
        } catch (e) {}
      })();
    </script>

    <!-- Skip preloader immediately on repeat visits in the same session to avoid flash -->
    <script>
      (function () {
        try {
          if (
            sessionStorage.getItem("cb-visited") === "1" ||
            window.matchMedia("(prefers-reduced-motion: reduce)").matches
          ) {
            document.documentElement.classList.add("cb-skip-preloader");
          }
        } catch (e) {}
      })();
    </script>

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tailwind CSS Configuration (must come AFTER the CDN script) -->
    <script>
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              cream: "#FFF7ED",
              ink: "#201A15",
            },
            fontFamily: {
              display: ['"Bricolage Grotesque"', "ui-sans-serif", "sans-serif"],
              body: ['"Nunito Sans"', "ui-sans-serif", "sans-serif"],
            },
            boxShadow: {
              card: "0 10px 30px -12px rgba(180, 83, 9, 0.16)",
              float: "0 24px 48px -16px rgba(180, 83, 9, 0.28)",
            },
          },
        },
      };
    </script>

    <style>
      /* Baseline colors before CDN compiles */
      body {
        background-color: #fff7ed;
        color: #201a15;
        overflow-x: hidden;
      }
      html.dark body {
        background-color: #1d1610;
        color: #e7e5e4;
      }

      html.is-loading,
      html.is-loading body {
        overflow: hidden;
      }

      html.cb-skip-preloader #preloader {
        display: none !important;
      }

      /* Global dark-theme mappings */
      html.dark .bg-white {
        background-color: #251c16;
      }
      html.dark .bg-white\/95 {
        background-color: rgba(37, 28, 22, 0.94);
      }
      html.dark .text-ink {
        color: #f5f5f4;
      }
      html.dark .text-stone-700,
      html.dark .text-stone-600,
      html.dark .text-stone-500 {
        color: #a8a29e;
      }
      html.dark .bg-cream {
        background-color: #2a211a;
      }
      html.dark .bg-orange-50 {
        background-color: rgba(249, 115, 22, 0.1);
      }
      html.dark .border-stone-200,
      html.dark .border-stone-200\/80,
      html.dark .border-orange-100 {
        border-color: rgba(255, 255, 255, 0.09);
      }
      html.dark .ring-stone-900\/5 {
        --tw-ring-color: rgba(255, 255, 255, 0.08);
      }
      html.dark .bg-orange-100.text-orange-700,
      html.dark .inline-block.bg-orange-100 {
        background-color: rgba(249, 115, 22, 0.16);
        color: #fb923c;
      }

      .bg-ink {
        background-color: #201a15;
      }

      /* Tactile editorial film grain */
      .noise-overlay {
        position: fixed;
        inset: 0;
        z-index: 55;
        pointer-events: none;
        opacity: 0.032;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
      }

      /* Floating pill morph on scroll */
      #site-header {
        transition: padding 0.35s cubic-bezier(0.22, 1, 0.36, 1);
      }
      #site-header .nav-shell {
        transition:
          max-width 0.45s cubic-bezier(0.22, 1, 0.36, 1),
          background-color 0.3s ease,
          box-shadow 0.35s ease,
          border-color 0.35s ease,
          border-radius 0.35s ease,
          padding 0.35s ease;
      }
      #site-header.is-scrolled {
        padding-top: 0.75rem;
      }
      #site-header.is-scrolled .nav-shell {
        max-width: 70rem;
        border-radius: 9999px;
        background-color: rgba(255, 255, 255, 0.86);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        box-shadow: 0 18px 40px -16px rgba(32, 26, 21, 0.18);
        border-color: rgba(249, 115, 22, 0.16);
      }
      html.dark #site-header.is-scrolled .nav-shell {
        background-color: rgba(31, 25, 21, 0.86);
        box-shadow: 0 20px 44px -16px rgba(0, 0, 0, 0.55);
        border-color: rgba(255, 255, 255, 0.1);
      }

      /* Hamburger icon morphs into an X */
      #nav-toggle span {
        transition:
          transform 0.25s ease,
          opacity 0.2s ease;
      }
      #nav-toggle.open span:nth-child(1) {
        transform: translateY(8px) rotate(45deg);
      }
      #nav-toggle.open span:nth-child(2) {
        opacity: 0;
      }
      #nav-toggle.open span:nth-child(3) {
        transform: translateY(-8px) rotate(-45deg);
      }

      #mobile-menu.open {
        animation: menu-drop 0.28s ease-out;
      }
      @keyframes menu-drop {
        from {
          opacity: 0;
          transform: translateY(-10px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      /* Brand gradients */
      .text-gradient,
      .no-underline .text-gradient {
        background: linear-gradient(120deg, #f97316, #f43f5e);
        -webkit-background-clip: text;
        background-clip: text;
        color: #c2410c;
        -webkit-text-fill-color: transparent;
      }
      .bg-brand-gradient {
        background-image: linear-gradient(120deg, #f97316, #f43f5e);
      }
      .bg-brand-gradient:hover {
        background-image: linear-gradient(120deg, #ea6a0a, #e11d48);
      }

      /* Ambient hero aura */
      .hero-glow {
        background: radial-gradient(
          closest-side,
          rgba(249, 115, 22, 0.36),
          rgba(244, 63, 94, 0.14) 55%,
          rgba(255, 247, 237, 0) 100%
        );
      }
      html.dark .hero-glow {
        background: radial-gradient(
          closest-side,
          rgba(249, 115, 22, 0.32),
          rgba(244, 63, 94, 0.1) 55%,
          rgba(255, 247, 237, 0) 100%
        );
      }

      /* Masked kinetic lines */
      .line-mask {
        display: block;
        overflow: hidden;
        padding-bottom: 0.08em;
      }

      /* Slow orbital ring animation */
      @keyframes orbit-spin {
        from {
          transform: rotate(0deg);
        }
        to {
          transform: rotate(360deg);
        }
      }
      .orbit-spin {
        animation: orbit-spin 28s linear infinite;
      }

      /* Infinite editorial marquee */
      @keyframes marquee-scroll {
        0% {
          transform: translate3d(0, 0, 0);
        }
        100% {
          transform: translate3d(-50%, 0, 0);
        }
      }
      .marquee-track {
        display: flex;
        width: max-content;
        will-change: transform;
      }
      .marquee-track.is-animated {
        animation: marquee-scroll 28s linear infinite;
      }
      .marquee-wrap:hover .marquee-track.is-animated {
        animation-play-state: paused;
      }

      /* Pointer spotlight sheen on cards */
      .spotlight-card {
        position: relative;
        --mx: 50%;
        --my: 50%;
        --spot-opacity: 0;
      }
      .spotlight-card::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        pointer-events: none;
        opacity: var(--spot-opacity);
        transition: opacity 0.35s ease;
        background: radial-gradient(
          360px circle at var(--mx) var(--my),
          rgba(249, 115, 22, 0.13),
          transparent 65%
        );
      }
      .spotlight-card:hover {
        --spot-opacity: 1;
      }

      /* 3D perspective tilt container */
      .tilt-card {
        transform-style: preserve-3d;
        will-change: transform;
      }

      /* Custom desktop cursor follower */
      #cb-cursor {
        position: fixed;
        top: 0;
        left: 0;
        z-index: 65;
        pointer-events: none;
        display: none;
        align-items: center;
        justify-content: center;
        width: 14px;
        height: 14px;
        border-radius: 9999px;
        background-color: #ea580c;
        color: #ffffff;
        font-family: "Bricolage Grotesque", sans-serif;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        transform: translate3d(-100px, -100px, 0) translate(-50%, -50%);
        transition:
          width 0.28s cubic-bezier(0.22, 1, 0.36, 1),
          height 0.28s cubic-bezier(0.22, 1, 0.36, 1),
          background-color 0.22s ease,
          opacity 0.22s ease;
        opacity: 0;
        box-shadow: 0 10px 25px -5px rgba(234, 88, 12, 0.45);
      }
      @media (hover: hover) and (pointer: fine) {
        body.has-custom-cursor #cb-cursor {
          display: flex;
        }
      }
      #cb-cursor.is-active {
        opacity: 1;
      }
      #cb-cursor.is-pill {
        width: 78px;
        height: 32px;
        background-color: #201a15;
        padding: 0 12px;
      }
      html.dark #cb-cursor.is-pill {
        background-color: #f97316;
        color: #1d1610;
      }

      /* Theme toggle icon swap */
      #theme-toggle .icon-sun {
        display: none;
      }
      #theme-toggle .icon-moon {
        display: block;
      }
      html.dark #theme-toggle .icon-sun {
        display: block;
      }
      html.dark #theme-toggle .icon-moon {
        display: none;
      }

      ::selection {
        background: #fed7aa;
        color: #201a15;
      }

      @media (prefers-reduced-motion: reduce) {
        .orbit-spin,
        .marquee-track.is-animated {
          animation: none !important;
        }
        #cb-cursor {
          display: none !important;
        }
      }

      /* ===== CampusBite polish layer: page curtain, hero light, wordmark wave ===== */
      #cb-curtain {
        position: fixed;
        inset: 0;
        z-index: 60;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
        background: linear-gradient(120deg, #f97316, #f43f5e);
        clip-path: inset(100% 0 0 0);
        will-change: clip-path;
      }
      #cb-curtain.is-on {
        pointer-events: all;
      }
      .cb-curtain-label {
        font-family: "Bricolage Grotesque", sans-serif;
        font-weight: 800;
        font-size: clamp(2rem, 7vw, 5rem);
        letter-spacing: -0.03em;
        color: #fff7ed;
        text-align: center;
        padding: 0 1.5rem;
        opacity: 0;
      }
      .cb-hero-light {
        position: absolute;
        inset: 0;
        z-index: -1;
        pointer-events: none;
        --hx: 70%;
        --hy: 30%;
        background: radial-gradient(
          560px circle at var(--hx) var(--hy),
          rgba(249, 115, 22, 0.2),
          rgba(244, 63, 94, 0.07) 45%,
          transparent 70%
        );
      }
      .cb-wm-l {
        display: inline-block;
        --lift: 0;
        transform: translateY(calc(var(--lift) * -0.1em));
        color: color-mix(in srgb, #f97316 calc(var(--lift) * 100%), rgba(255, 255, 255, 0.06));
        transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), color 0.3s ease;
      }
    </style>
  </head>

  <body class="bg-cream font-body text-stone-700 antialiased">
    <!-- Top Scroll Progress Hairline -->
    <div
      id="scroll-progress"
      class="pointer-events-none fixed inset-x-0 top-0 z-[60] h-[3px] origin-left scale-x-0 bg-brand-gradient"
      aria-hidden="true"
    ></div>

    <!-- Tactile Grain Overlay -->
    <div class="noise-overlay" aria-hidden="true"></div>

    <!-- Custom Magnetic Cursor (Desktop pointer:fine only) -->
    <div id="cb-cursor" aria-hidden="true">
      <span id="cb-cursor-label"></span>
    </div>

    <!-- Kinetic Preloader Curtain (once per session) -->
    <div
      id="preloader"
      class="fixed inset-0 z-[70] flex flex-col items-center justify-between bg-[#1D1610] px-6 py-10 text-[#FFF7ED]"
      aria-hidden="true"
    >
      <div class="flex w-full max-w-7xl items-center justify-between text-xs font-bold uppercase tracking-[0.25em] text-stone-400">
        <span>CampusBite Kitchen</span>
        <span>Est. 2026</span>
      </div>

      <div class="flex flex-col items-center text-center">
        <span
          class="pre-logo flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-orange-500 to-rose-500 shadow-2xl shadow-orange-600/30"
        >
          <svg class="h-10 w-10" viewBox="0 0 40 40" fill="#FFF7ED" aria-hidden="true">
            <path d="M8 17.5c0-4.7 5.4-7.5 12-7.5s12 2.8 12 7.5v1.2H8z" />
            <circle cx="14" cy="13.6" r="1.2" fill="#EA580C" />
            <circle cx="20" cy="12.2" r="1.2" fill="#EA580C" />
            <circle cx="26" cy="13.6" r="1.2" fill="#EA580C" />
            <rect x="8" y="21" width="24" height="2.6" rx="1.3" opacity=".7" />
            <rect x="8" y="25.2" width="24" height="2.6" rx="1.3" />
            <path d="M8 29.6h24v.9c0 2.6-5.4 4.5-12 4.5S8 33.1 8 30.5z" />
          </svg>
        </span>
        <div class="mt-5 overflow-hidden">
          <p class="pre-word font-display text-3xl font-extrabold tracking-tight sm:text-5xl">
            Campus<span class="text-orange-400">Bite</span>
          </p>
        </div>
        <p class="mt-2 text-xs font-semibold uppercase tracking-[0.28em] text-stone-400">
          Preparing today's menu
        </p>
      </div>

      <div class="flex w-full max-w-7xl items-end justify-between">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-stone-500">
          Zero Queue Ordering
        </span>
        <p class="font-display text-4xl font-extrabold tabular-nums text-orange-400 sm:text-6xl">
          <span id="pre-count">0</span><span class="text-xl text-stone-500 sm:text-2xl">%</span>
        </p>
      </div>
    </div>

    <!-- Accessibility: skip straight to the content -->
    <a
      href="#home"
      class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[80] focus:rounded-full focus:bg-ink focus:px-5 focus:py-3 focus:text-sm focus:font-bold focus:text-white"
    >
      Skip to content
    </a>

    <!-- ============================================================
       NAVBAR (fixed, morphs into floating glass pill on scroll)
    ============================================================ -->
    <header id="site-header" class="fixed inset-x-0 top-0 z-40 px-2 sm:px-4">
      <div
        class="nav-shell mx-auto rounded-xl max-w-7xl border border-transparent bg-white/85 px-4 backdrop-blur-md dark:bg-[#1f1915]/85 sm:px-6 lg:px-8"
      >
        <nav
          class="flex h-20 items-center justify-between"
          aria-label="Main navigation"
        >
          <!-- Logo -->
          <a
            href="#home"
            id="nav-logo"
            class="flex items-center gap-2.5"
            aria-label="CampusBite — home"
          >
            <span
              class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-600 shadow-sm"
            >
              <svg
                class="h-7 w-7"
                viewBox="0 0 40 40"
                fill="#FFF7ED"
                aria-hidden="true"
              >
                <path d="M8 17.5c0-4.7 5.4-7.5 12-7.5s12 2.8 12 7.5v1.2H8z" />
                <circle cx="14" cy="13.6" r="1.2" fill="#EA580C" />
                <circle cx="20" cy="12.2" r="1.2" fill="#EA580C" />
                <circle cx="26" cy="13.6" r="1.2" fill="#EA580C" />
                <rect
                  x="8"
                  y="21"
                  width="24"
                  height="2.6"
                  rx="1.3"
                  opacity=".7"
                />
                <rect x="8" y="25.2" width="24" height="2.6" rx="1.3" />
                <path d="M8 29.6h24v.9c0 2.6-5.4 4.5-12 4.5S8 33.1 8 30.5z" />
              </svg>
            </span>
            <span class="font-display text-xl font-bold text-ink dark:text-stone-100"
              >Campus<span class="text-orange-600 dark:text-orange-400">Bite</span></span
            >
          </a>

          <!-- Desktop links -->
          <ul class="hidden items-center gap-1 lg:flex">
            <li>
              <a
                href="#home"
                class="nav-link rounded-full px-4 py-2 text-[15px] font-bold text-stone-600 transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-300 dark:hover:bg-white/5 dark:hover:text-orange-400"
                >Home</a
              >
            </li>
            <li>
              <a
                href="#menu"
                class="nav-link rounded-full px-4 py-2 text-[15px] font-bold text-stone-600 transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-300 dark:hover:bg-white/5 dark:hover:text-orange-400"
                >Menu</a
              >
            </li>
            <li>
              <a
                href="#how-it-works"
                class="nav-link rounded-full px-4 py-2 text-[15px] font-bold text-stone-600 transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-300 dark:hover:bg-white/5 dark:hover:text-orange-400"
                >How It Works</a
              >
            </li>
            <li>
              <a
                href="#about"
                class="nav-link rounded-full px-4 py-2 text-[15px] font-bold text-stone-600 transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-300 dark:hover:bg-white/5 dark:hover:text-orange-400"
                >About</a
              >
            </li>
            <li>
              <a
                href="#contact"
                class="nav-link rounded-full px-4 py-2 text-[15px] font-bold text-stone-600 transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-300 dark:hover:bg-white/5 dark:hover:text-orange-400"
                >Contact</a
              >
            </li>
          </ul>

          <!-- Desktop CTAs -->
          <div class="hidden items-center gap-3 lg:flex">
            <a
              href="login.php"
              class="nav-action rounded-lg px-3 py-2 text-sm font-bold text-ink transition-colors hover:text-orange-700 dark:text-stone-200 dark:hover:text-orange-400"
              >Login</a
            >
            <button
              id="theme-toggle"
              type="button"
              class="nav-action flex h-10 w-10 items-center justify-center rounded-xl border border-stone-200 bg-white text-ink transition-colors hover:text-orange-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 dark:border-white/15 dark:bg-white/5 dark:text-stone-200 dark:hover:text-orange-400"
              aria-label="Toggle dark mode"
              title="Toggle dark mode"
            >
              <svg class="icon-sun h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="4.5" />
                <path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M19.1 4.9l-1.8 1.8M6.7 17.3l-1.8 1.8" />
              </svg>
              <svg class="icon-moon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12.8A8.5 8.5 0 1 1 11.2 3a6.6 6.6 0 0 0 9.8 9.8z" />
              </svg>
            </button>
            <a
              href="register.php"
              data-cursor="Join"
              class="nav-action magnetic rounded-full bg-brand-gradient px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-orange-600/25 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 focus-visible:ring-offset-2"
              >Get Started</a
            >
          </div>

          <!-- Hamburger (mobile only) -->
          <button
            id="nav-toggle"
            class="nav-action flex h-11 w-11 flex-col items-center justify-center gap-[6px] rounded-xl border border-stone-200 bg-white lg:hidden focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 dark:border-white/15 dark:bg-white/5 dark:text-stone-100"
            aria-expanded="false"
            aria-controls="mobile-menu"
            aria-label="Toggle navigation menu"
          >
            <span class="block h-[2px] w-6 rounded bg-ink dark:bg-stone-100"></span>
            <span class="block h-[2px] w-6 rounded bg-ink dark:bg-stone-100"></span>
            <span class="block h-[2px] w-6 rounded bg-ink dark:bg-stone-100"></span>
          </button>
        </nav>

        <!-- Mobile dropdown menu -->
        <div
          id="mobile-menu"
          class="hidden lg:hidden mb-4 rounded-2xl border border-stone-200 bg-white p-3 shadow-xl dark:border-white/10 dark:bg-[#241c17]"
        >
          <nav class="flex flex-col" aria-label="Mobile navigation">
            <a
              href="#home"
              class="rounded-xl px-4 py-3 text-base font-bold text-ink transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-200 dark:hover:bg-white/5 dark:hover:text-orange-400"
              >Home</a
            >
            <a
              href="#menu"
              class="rounded-xl px-4 py-3 text-base font-bold text-ink transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-200 dark:hover:bg-white/5 dark:hover:text-orange-400"
              >Menu</a
            >
            <a
              href="#how-it-works"
              class="rounded-xl px-4 py-3 text-base font-bold text-ink transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-200 dark:hover:bg-white/5 dark:hover:text-orange-400"
              >How It Works</a
            >
            <a
              href="#about"
              class="rounded-xl px-4 py-3 text-base font-bold text-ink transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-200 dark:hover:bg-white/5 dark:hover:text-orange-400"
              >About</a
            >
            <a
              href="#contact"
              class="rounded-xl px-4 py-3 text-base font-bold text-ink transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-200 dark:hover:bg-white/5 dark:hover:text-orange-400"
              >Contact</a
            >
          </nav>
          <div class="mt-3 grid grid-cols-2 gap-3 border-t border-stone-100 pt-3 dark:border-white/10">
            <a
              href="login.php"
              class="rounded-full border-2 border-stone-200 py-2.5 text-center text-sm font-bold text-ink transition-colors hover:border-orange-300 hover:text-orange-700 dark:border-white/15 dark:text-stone-200 dark:hover:border-orange-500/50 dark:hover:text-orange-400"
              >Login</a
            >
            <a
              href="register.php"
              class="rounded-full bg-brand-gradient py-2.5 text-center text-sm font-bold text-white"
              >Get Started</a
            >
          </div>
        </div>
      </div>
    </header>

    <main>
      <!-- ============================================================
         HERO — two columns on desktop, kinetic type + 3D parallax stage
      ============================================================ -->
      <section id="home" class="relative scroll-mt-24 overflow-hidden">
        <div
          class="mx-auto grid max-w-7xl items-center gap-14 px-4 pb-16 pt-28 sm:px-6 sm:pt-32 lg:grid-cols-2 lg:gap-12 lg:px-8 lg:pb-24 lg:pt-36"
        >
          <!-- Left: copy -->
          <div class="max-w-xl">
            <span
              id="hero-badge"
              class="inline-flex items-center gap-2.5 rounded-full border border-orange-200 bg-orange-50 px-4 py-1.5 text-[13px] font-bold text-orange-700 dark:border-orange-500/30 dark:text-orange-300"
            >
              <span class="relative flex h-2 w-2">
                <span
                  class="absolute inline-flex h-full w-full animate-ping rounded-full bg-green-500 opacity-60"
                ></span>
                <span
                  class="relative inline-flex h-2 w-2 rounded-full bg-green-500"
                ></span>
              </span>
              Kitchen Open • ~6 min avg pickup
            </span>

            <h1
              class="hero-tagline mt-6 font-display text-5xl font-extrabold leading-[1.02] tracking-tight text-ink sm:text-7xl lg:text-[5.25rem] dark:text-stone-100"
            >
              <span class="line-mask">
                <span class="hero-line block">
                  GOOD <span class="text-gradient">FOOD,</span>
                </span>
              </span>
              <span class="line-mask">
                <span class="hero-line block">
                  <span class="relative inline-block">
                    <span class="text-gradient">LESS</span> WAITING.
                    <svg
                      id="hero-underline"
                      class="absolute -bottom-1 left-0 h-3 w-full"
                      viewBox="0 0 240 14"
                      fill="none"
                      preserveAspectRatio="none"
                      aria-hidden="true"
                    >
                      <path
                        d="M4 10.5C58 4.2 118 3.4 172 6.6c22 1.3 44 1.9 64 1.7"
                        class="stroke-orange-600"
                        stroke-width="5"
                        stroke-linecap="round"
                        pathLength="1"
                      />
                    </svg>
                  </span>
                </span>
              </span>
            </h1>

            <p
              id="hero-sub"
              class="mt-6 text-lg leading-relaxed text-stone-600"
            >
              Order your favorite college cafeteria meals online and pick them
              up hot from the counter when they're ready.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-4">
              <a
                href="menu.php"
                data-cursor="Menu"
                class="hero-btn magnetic group inline-flex items-center gap-2.5 rounded-full bg-brand-gradient px-7 py-3.5 text-base font-bold text-white shadow-lg shadow-orange-600/25 transition-all duration-300 hover:shadow-xl hover:shadow-orange-600/35 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 focus-visible:ring-offset-2"
              >
                Explore Full Menu
                <svg
                  class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <path d="M5 12h14" />
                  <path d="M12 5l7 7-7 7" />
                </svg>
              </a>
              <a
                href="#how-it-works"
                data-cursor="Steps"
                class="hero-btn magnetic inline-flex items-center gap-2.5 rounded-full border-2 border-stone-200 bg-white px-7 py-3.5 text-base font-bold text-ink transition-all duration-300 hover:border-orange-400 hover:text-orange-700 active:scale-95"
              >
                <svg
                  class="h-5 w-5 text-orange-600"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <circle cx="12" cy="12" r="9" />
                  <path d="M10 8.6v6.8l5.6-3.4z" fill="currentColor" />
                </svg>
                How It Works
              </a>
            </div>

            <!-- Trust / benefit indicators -->
            <ul class="mt-10 flex flex-wrap gap-x-8 gap-y-3">
              <li class="hero-benefit flex items-center gap-2.5">
                <span
                  class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-100 text-orange-700"
                >
                  <svg
                    class="h-4 w-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                  >
                    <path
                      d="M4.5 19.5C4.5 11 11 4.5 19.5 4.5c0 8.5-6.5 15-15 15z"
                    />
                    <path d="M4.5 19.5 12.5 11.5" />
                  </svg>
                </span>
                <span class="text-sm font-bold text-stone-600"
                  >Freshly prepared</span
                >
              </li>
              <li class="hero-benefit flex items-center gap-2.5">
                <span
                  class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-100 text-orange-700"
                >
                  <svg
                    class="h-4 w-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                  >
                    <path d="M13 2 4.5 13.5h6.5l-1 8.5 8.5-11.5h-6.5l1-8.5z" />
                  </svg>
                </span>
                <span class="text-sm font-bold text-stone-600"
                  >Quick pickup</span
                >
              </li>
              <li class="hero-benefit flex items-center gap-2.5">
                <span
                  class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-100 text-orange-700"
                >
                  <svg
                    class="h-4 w-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                  >
                    <path
                      d="M12.6 2.5H3.5v9.1l9 9a1.6 1.6 0 0 0 2.3 0l6.8-6.8a1.6 1.6 0 0 0 0-2.3z"
                    />
                    <circle cx="7.6" cy="7.6" r="1.4" />
                  </svg>
                </span>
                <span class="text-sm font-bold text-stone-600"
                  >Student-friendly prices</span
                >
              </li>
            </ul>
          </div>

          <!-- Right: food composition with mouse parallax -->
          <div
            id="hero-visual"
            class="relative mx-auto w-full max-w-[420px] lg:max-w-[500px]"
          >
            <!-- Ambient glow -->
            <div
              class="hero-glow pointer-events-none absolute left-1/2 top-1/2 -z-10 h-[120%] w-[120%] -translate-x-1/2 -translate-y-1/2 rounded-full"
              aria-hidden="true"
            ></div>
            <!-- Rotating orbital ring -->
            <div
              class="orbit-spin pointer-events-none absolute -bottom-10 -left-10 hidden h-40 w-40 rounded-full border-[3px] border-dashed border-orange-400/50 sm:block"
              aria-hidden="true"
            ></div>
            <svg
              class="pointer-events-none absolute -left-14 -top-10 hidden h-28 w-28 opacity-70 lg:block"
              aria-hidden="true"
            >
              <defs>
                <pattern
                  id="hero-dots"
                  width="16"
                  height="16"
                  patternUnits="userSpaceOnUse"
                >
                  <circle cx="2.5" cy="2.5" r="2.5" fill="#FDBA74" />
                </pattern>
              </defs>
              <rect width="100%" height="100%" fill="url(#hero-dots)" />
            </svg>

            <!-- Main dish card -->
            <div
              data-parallax="10"
              class="relative aspect-[4/5] overflow-hidden rounded-[2.5rem] bg-orange-100 shadow-float ring-1 ring-ink/5"
            >
              <img
                src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?q=80&w=900&auto=format&fit=crop"
                alt="Veg cheese burger with fresh lettuce and tomato on a sesame bun"
                class="h-full w-full object-cover transition-transform duration-700 hover:scale-105"
              />
              <!-- Mini order card -->
              <div
                class="absolute inset-x-4 bottom-4 flex items-center gap-3 rounded-2xl bg-white/95 p-3 shadow-card backdrop-blur-md"
              >
                <img
                  src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?q=80&w=200&auto=format&fit=crop"
                  alt=""
                  class="h-12 w-12 rounded-xl object-cover"
                />
                <div class="min-w-0 flex-1">
                  <p class="truncate text-sm font-bold text-ink">
                    Veg Cheese Burger
                  </p>
                  <p
                    class="mt-0.5 flex items-center gap-1.5 text-xs font-bold text-stone-500"
                  >
                    <svg
                      class="h-3.5 w-3.5 text-orange-500"
                      viewBox="0 0 24 24"
                      fill="currentColor"
                      aria-hidden="true"
                    >
                      <path
                        d="M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9z"
                      />
                    </svg>
                    4.5
                    <span class="text-stone-300" aria-hidden="true">•</span> ₹80
                  </p>
                </div>
                <button
                  type="button"
                  data-add-to-cart
                  data-cursor="Add"
                  aria-label="Add Veg Cheese Burger to cart"
                  class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-600 text-white transition-all hover:bg-orange-700 active:scale-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-600"
                >
                  <svg
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.5"
                    stroke-linecap="round"
                    aria-hidden="true"
                  >
                    <path d="M12 5v14M5 12h14" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Floating card: French Fries -->
            <div
              id="float-fries"
              data-parallax="-22"
              class="float-card absolute -left-4 top-14 z-10 flex items-center gap-3 rounded-2xl bg-white p-3 pr-5 shadow-float sm:-left-12"
            >
              <img
                src="https://images.unsplash.com/photo-1573080496219-bb080dd4f877?q=80&w=400&auto=format&fit=crop"
                alt="Crispy golden french fries"
                class="h-12 w-12 rounded-xl object-cover"
              />
              <div>
                <p class="text-sm font-bold text-ink">French Fries</p>
                <p class="text-xs font-bold text-orange-600">₹60</p>
              </div>
            </div>

            <!-- Floating card: Cold Coffee -->
            <div
              id="float-coffee"
              data-parallax="24"
              class="float-card absolute -right-4 top-44 z-10 flex items-center gap-3 rounded-2xl bg-white p-3 pr-5 shadow-float sm:-right-12"
            >
              <img
                src="https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?q=80&w=400&auto=format&fit=crop"
                alt="Iced cold coffee in a tall glass"
                class="h-12 w-12 rounded-xl object-cover"
              />
              <div>
                <p class="text-sm font-bold text-ink">Cold Coffee</p>
                <p class="text-xs font-bold text-orange-600">₹50</p>
              </div>
            </div>

            <!-- Floating bubble: Pizza -->
            <div
              id="float-pizza"
              data-parallax="-16"
              class="float-card absolute -right-3 -top-5 z-10 flex flex-col items-center sm:-right-8"
            >
              <img
                src="https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=300&auto=format&fit=crop"
                alt="Margherita pizza"
                class="h-16 w-16 rounded-full object-cover shadow-card ring-4 ring-white sm:h-20 sm:w-20"
              />
              <span
                class="mt-1.5 rounded-full bg-white px-3 py-1 text-[11px] font-extrabold text-ink shadow-card"
                >₹120</span
              >
            </div>
          </div>
        </div>
      </section>

      <!-- ============================================================
         KINETIC EDITORIAL MARQUEE
      ============================================================ -->
      <div
        class="marquee-wrap overflow-hidden border-y border-orange-500/20 bg-ink py-4 text-cream"
        aria-label="CampusBite highlights"
      >
        <div class="marquee-track items-center">
          <div class="flex shrink-0 items-center gap-8 pr-8 font-display text-sm font-extrabold uppercase tracking-[0.22em] sm:text-base">
            <span>Freshly Prepared Daily</span>
            <span class="text-orange-500">✦</span>
            <span>Zero Queue Pickup</span>
            <span class="text-orange-500">✦</span>
            <span>Student-Friendly ₹40 – ₹140</span>
            <span class="text-orange-500">✦</span>
            <span>Order in 30 Seconds</span>
            <span class="text-orange-500">✦</span>
            <span>Live Kitchen Status</span>
            <span class="text-orange-500">✦</span>
          </div>
        </div>
      </div>

      <!-- ============================================================
         FOOD CATEGORIES
      ============================================================ -->
      <section id="menu" class="scroll-mt-24 bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="section-head mx-auto max-w-2xl text-center">
            <span
              class="inline-block rounded-full bg-orange-100 px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.2em] text-orange-700"
              >Today's Menu</span
            >
            <h2
              class="mt-4 font-display text-3xl font-extrabold tracking-tight text-ink sm:text-4xl"
            >
              What are you craving?
            </h2>
            <p class="mt-3 text-lg leading-relaxed text-stone-500">
              Find something you'll love from today's cafeteria menu.
            </p>
          </div>

          <div
            id="categories-grid"
            class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-5 lg:grid-cols-6"
          >
            <a
              href="#favorites"
              data-cursor="Browse"
              class="category-card spotlight-card group rounded-2xl border border-stone-200/80 bg-cream p-5 transition-all duration-300 hover:-translate-y-1.5 hover:border-orange-300 hover:bg-white hover:shadow-card"
            >
              <span
                class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-100 text-orange-700 transition-all duration-300 group-hover:scale-110 group-hover:bg-orange-700 group-hover:text-white"
              >
                <svg
                  class="h-6 w-6"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <path d="M4 9.5c0-3.2 3.6-5 8-5s8 1.8 8 5" />
                  <path d="M9 7h.01M12 6.2h.01M15 7h.01" />
                  <path d="M3.5 13h17M3.5 16.5h17" />
                  <path d="M4 20c0 1.5 3.6 2.4 8 2.4s8-.9 8-2.4" />
                </svg>
              </span>
              <h3 class="mt-4 font-display text-lg font-bold text-ink">
                Burgers
              </h3>
              <p class="mt-1.5 text-[13px] leading-snug text-stone-500">
                Freshly prepared burgers and sandwiches.
              </p>
            </a>

            <a
              href="#favorites"
              data-cursor="Browse"
              class="category-card spotlight-card group rounded-2xl border border-stone-200/80 bg-cream p-5 transition-all duration-300 hover:-translate-y-1.5 hover:border-red-300 hover:bg-white hover:shadow-card"
            >
              <span
                class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-100 text-red-700 transition-all duration-300 group-hover:scale-110 group-hover:bg-red-700 group-hover:text-white"
              >
                <svg
                  class="h-6 w-6"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <path d="M12 20.8 5.4 6.6C8 5.2 16 5.2 18.6 6.6L12 20.8z" />
                  <circle cx="12" cy="9.5" r="1.1" fill="currentColor" stroke="none" />
                  <circle cx="9.4" cy="12.6" r="1.1" fill="currentColor" stroke="none" />
                  <circle cx="14.6" cy="12.2" r="1.1" fill="currentColor" stroke="none" />
                </svg>
              </span>
              <h3 class="mt-4 font-display text-lg font-bold text-ink">
                Pizza
              </h3>
              <p class="mt-1.5 text-[13px] leading-snug text-stone-500">
                Hot, cheesy slices and personal pizzas.
              </p>
            </a>

            <a
              href="#favorites"
              data-cursor="Browse"
              class="category-card spotlight-card group rounded-2xl border border-stone-200/80 bg-cream p-5 transition-all duration-300 hover:-translate-y-1.5 hover:border-amber-300 hover:bg-white hover:shadow-card"
            >
              <span
                class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-700 transition-all duration-300 group-hover:scale-110 group-hover:bg-amber-700 group-hover:text-white"
              >
                <svg
                  class="h-6 w-6"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <path d="M4.5 11.5h15a7.5 7.5 0 0 1-15 0z" />
                  <path d="M9.5 8.5c-.7-1 .7-2 0-3.2" />
                  <path d="M14.5 8.5c-.7-1 .7-2 0-3.2" />
                </svg>
              </span>
              <h3 class="mt-4 font-display text-lg font-bold text-ink">
                Meals
              </h3>
              <p class="mt-1.5 text-[13px] leading-snug text-stone-500">
                Rice, curries, and full thali plates.
              </p>
            </a>

            <a
              href="#favorites"
              data-cursor="Browse"
              class="category-card spotlight-card group rounded-2xl border border-stone-200/80 bg-cream p-5 transition-all duration-300 hover:-translate-y-1.5 hover:border-yellow-300 hover:bg-white hover:shadow-card"
            >
              <span
                class="flex h-12 w-12 items-center justify-center rounded-xl bg-yellow-100 text-yellow-700 transition-all duration-300 group-hover:scale-110 group-hover:bg-yellow-700 group-hover:text-white"
              >
                <svg
                  class="h-6 w-6"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <circle cx="12" cy="12" r="8.3" />
                  <circle cx="9" cy="9.8" r="1.1" fill="currentColor" stroke="none" />
                  <circle cx="14.6" cy="9.2" r="1.1" fill="currentColor" stroke="none" />
                  <circle cx="12" cy="13.8" r="1.1" fill="currentColor" stroke="none" />
                  <circle cx="8.6" cy="14.6" r="1.1" fill="currentColor" stroke="none" />
                </svg>
              </span>
              <h3 class="mt-4 font-display text-lg font-bold text-ink">
                Snacks
              </h3>
              <p class="mt-1.5 text-[13px] leading-snug text-stone-500">
                Samosas, fries, and quick bites.
              </p>
            </a>

            <a
              href="#favorites"
              data-cursor="Browse"
              class="category-card spotlight-card group rounded-2xl border border-stone-200/80 bg-cream p-5 transition-all duration-300 hover:-translate-y-1.5 hover:border-teal-300 hover:bg-white hover:shadow-card"
            >
              <span
                class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-100 text-teal-700 transition-all duration-300 group-hover:scale-110 group-hover:bg-teal-700 group-hover:text-white"
              >
                <svg
                  class="h-6 w-6"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <path d="M7 6h10l-1.2 13.9a1.6 1.6 0 0 1-1.6 1.5h-4.4a1.6 1.6 0 0 1-1.6-1.5z" />
                  <path d="M11.5 6V3.2l3-1.7" />
                </svg>
              </span>
              <h3 class="mt-4 font-display text-lg font-bold text-ink">
                Drinks
              </h3>
              <p class="mt-1.5 text-[13px] leading-snug text-stone-500">
                Cold coffees, juices, and shakes.
              </p>
            </a>

            <a
              href="#favorites"
              data-cursor="Browse"
              class="category-card spotlight-card group rounded-2xl border border-stone-200/80 bg-cream p-5 transition-all duration-300 hover:-translate-y-1.5 hover:border-pink-300 hover:bg-white hover:shadow-card"
            >
              <span
                class="flex h-12 w-12 items-center justify-center rounded-xl bg-pink-100 text-pink-700 transition-all duration-300 group-hover:scale-110 group-hover:bg-pink-700 group-hover:text-white"
              >
                <svg
                  class="h-6 w-6"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <path d="M9 11.2c-2.1 0-3.2-1.5-3.2-3.1 0-1.5 1-2.8 2.4-3.1C8.5 3 10.1 1.6 12 1.6s3.5 1.4 3.8 3.4c1.4.3 2.4 1.6 2.4 3.1 0 1.6-1.1 3.1-3.2 3.1z" />
                  <path d="M9.2 11.2 12 20.6l2.8-9.4" />
                </svg>
              </span>
              <h3 class="mt-4 font-display text-lg font-bold text-ink">
                Desserts
              </h3>
              <p class="mt-1.5 text-[13px] leading-snug text-stone-500">
                Cakes, brownies, and sweets.
              </p>
            </a>
          </div>
        </div>
      </section>

      <!-- ============================================================
         STUDENT FAVORITES — 3D Tilt + Spotlight + Clip-Path Reveals
      ============================================================ -->
      <section id="favorites" class="scroll-mt-24 bg-cream py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div
            class="section-head flex flex-col gap-6 md:flex-row md:items-end md:justify-between"
          >
            <div class="max-w-xl">
              <span
                class="inline-block rounded-full bg-orange-100 px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.2em] text-orange-700"
                >Most Ordered</span
              >
              <h2
                class="mt-4 font-display text-3xl font-extrabold tracking-tight text-ink sm:text-4xl"
              >
                Student Favorites
              </h2>
              <p class="mt-3 text-lg leading-relaxed text-stone-500">
                The food students keep coming back for.
              </p>
            </div>
            <a
              href="menu.php"
              data-cursor="Menu"
              class="magnetic group inline-flex shrink-0 self-start items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-bold text-ink shadow-card ring-1 ring-stone-900/5 transition-all hover:-translate-y-0.5 hover:text-orange-700 md:self-auto"
            >
              View Full Menu
              <svg
                class="h-4 w-4 transition-transform group-hover:translate-x-0.5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2.2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
              >
                <path d="M5 12h14" />
                <path d="M12 5l7 7-7 7" />
              </svg>
            </a>
          </div>

          <div
            id="favorites-grid"
            class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
          >
            <!-- Card 1 -->
            <article
              data-cursor="Order"
              class="food-card tilt-card spotlight-card group flex flex-col overflow-hidden rounded-3xl bg-white shadow-card ring-1 ring-stone-900/5 transition-shadow duration-300 hover:shadow-float"
            >
              <div class="reveal-media relative aspect-[4/3] overflow-hidden bg-orange-50">
                <img
                  src="https://images.unsplash.com/photo-1571091718767-18b5b1457add?q=80&w=700&auto=format&fit=crop"
                  alt="Veg cheese burger served with fries"
                  class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                  loading="lazy"
                />
                <span
                  class="absolute left-3.5 top-3.5 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-green-700 shadow-sm"
                  ><span class="h-1.5 w-1.5 rounded-full bg-green-500"></span
                  >Veg</span
                >
                <span
                  class="absolute right-3.5 top-3.5 inline-flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-1 text-xs font-bold text-ink shadow-sm"
                >
                  <svg class="h-3.5 w-3.5 text-orange-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9z" />
                  </svg>
                  4.5
                </span>
              </div>
              <div class="flex flex-1 flex-col p-5">
                <div class="flex items-center justify-between gap-2">
                  <h3 class="font-display text-lg font-bold text-ink">
                    Veg Cheese Burger
                  </h3>
                  <span class="text-xs font-bold text-stone-400">~6 min</span>
                </div>
                <p class="mt-1 text-sm leading-relaxed text-stone-500">
                  Crispy veg patty with melted cheese and fresh veggies in a
                  toasted bun.
                </p>
                <div class="mt-auto flex items-center justify-between pt-4">
                  <p class="font-display text-xl font-extrabold text-ink">
                    ₹80
                  </p>
                  <button
                    type="button"
                    data-add-to-cart
                    class="inline-flex items-center gap-1.5 rounded-full bg-orange-600 px-5 py-2.5 text-sm font-bold text-white transition-all duration-200 hover:bg-orange-700 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 focus-visible:ring-offset-2"
                  >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                      <path d="M12 5v14M5 12h14" />
                    </svg>
                    Add to Cart
                  </button>
                </div>
              </div>
            </article>

            <!-- Card 2 -->
            <article
              data-cursor="Order"
              class="food-card tilt-card spotlight-card group flex flex-col overflow-hidden rounded-3xl bg-white shadow-card ring-1 ring-stone-900/5 transition-shadow duration-300 hover:shadow-float"
            >
              <div class="reveal-media relative aspect-[4/3] overflow-hidden bg-orange-50">
                <img
                  src="https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=700&q=80"
                  alt="Paneer wrap rolled in a soft tortilla"
                  class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                  loading="lazy"
                />
                <span
                  class="absolute left-3.5 top-3.5 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-green-700 shadow-sm"
                  ><span class="h-1.5 w-1.5 rounded-full bg-green-500"></span
                  >Veg</span
                >
                <span
                  class="absolute right-3.5 top-3.5 inline-flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-1 text-xs font-bold text-ink shadow-sm"
                >
                  <svg class="h-3.5 w-3.5 text-orange-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9z" />
                  </svg>
                  4.4
                </span>
              </div>
              <div class="flex flex-1 flex-col p-5">
                <div class="flex items-center justify-between gap-2">
                  <h3 class="font-display text-lg font-bold text-ink">
                    Paneer Wrap
                  </h3>
                  <span class="text-xs font-bold text-stone-400">~5 min</span>
                </div>
                <p class="mt-1 text-sm leading-relaxed text-stone-500">
                  Spiced paneer cubes rolled in a soft roti with mint chutney.
                </p>
                <div class="mt-auto flex items-center justify-between pt-4">
                  <p class="font-display text-xl font-extrabold text-ink">
                    ₹70
                  </p>
                  <button
                    type="button"
                    data-add-to-cart
                    class="inline-flex items-center gap-1.5 rounded-full bg-orange-600 px-5 py-2.5 text-sm font-bold text-white transition-all duration-200 hover:bg-orange-700 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 focus-visible:ring-offset-2"
                  >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                      <path d="M12 5v14M5 12h14" />
                    </svg>
                    Add to Cart
                  </button>
                </div>
              </div>
            </article>

            <!-- Card 3 -->
            <article
              data-cursor="Order"
              class="food-card tilt-card spotlight-card group flex flex-col overflow-hidden rounded-3xl bg-white shadow-card ring-1 ring-stone-900/5 transition-shadow duration-300 hover:shadow-float"
            >
              <div class="reveal-media relative aspect-[4/3] overflow-hidden bg-orange-50">
                <img
                  src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?q=80&w=700&auto=format&fit=crop"
                  alt="Margherita pizza topped with cheese and basil"
                  class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                  loading="lazy"
                />
                <span
                  class="absolute left-3.5 top-3.5 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-green-700 shadow-sm"
                  ><span class="h-1.5 w-1.5 rounded-full bg-green-500"></span
                  >Veg</span
                >
                <span
                  class="absolute right-3.5 top-3.5 inline-flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-1 text-xs font-bold text-ink shadow-sm"
                >
                  <svg class="h-3.5 w-3.5 text-orange-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9z" />
                  </svg>
                  4.6
                </span>
              </div>
              <div class="flex flex-1 flex-col p-5">
                <div class="flex items-center justify-between gap-2">
                  <h3 class="font-display text-lg font-bold text-ink">
                    Margherita Pizza
                  </h3>
                  <span class="text-xs font-bold text-stone-400">~8 min</span>
                </div>
                <p class="mt-1 text-sm leading-relaxed text-stone-500">
                  Hand-stretched base topped with mozzarella and fresh basil.
                </p>
                <div class="mt-auto flex items-center justify-between pt-4">
                  <p class="font-display text-xl font-extrabold text-ink">
                    ₹120
                  </p>
                  <button
                    type="button"
                    data-add-to-cart
                    class="inline-flex items-center gap-1.5 rounded-full bg-orange-600 px-5 py-2.5 text-sm font-bold text-white transition-all duration-200 hover:bg-orange-700 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 focus-visible:ring-offset-2"
                  >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                      <path d="M12 5v14M5 12h14" />
                    </svg>
                    Add to Cart
                  </button>
                </div>
              </div>
            </article>

            <!-- Card 4 -->
            <article
              data-cursor="Order"
              class="food-card tilt-card spotlight-card group flex flex-col overflow-hidden rounded-3xl bg-white shadow-card ring-1 ring-stone-900/5 transition-shadow duration-300 hover:shadow-float"
            >
              <div class="reveal-media relative aspect-[4/3] overflow-hidden bg-orange-50">
                <img
                  src="https://images.unsplash.com/photo-1630383249896-424e482df921?q=80&w=700&auto=format&fit=crop"
                  alt="Crispy masala dosa with chutney"
                  class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                  loading="lazy"
                />
                <span
                  class="absolute left-3.5 top-3.5 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-green-700 shadow-sm"
                  ><span class="h-1.5 w-1.5 rounded-full bg-green-500"></span
                  >Veg</span
                >
                <span
                  class="absolute right-3.5 top-3.5 inline-flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-1 text-xs font-bold text-ink shadow-sm"
                >
                  <svg class="h-3.5 w-3.5 text-orange-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9z" />
                  </svg>
                  4.7
                </span>
              </div>
              <div class="flex flex-1 flex-col p-5">
                <div class="flex items-center justify-between gap-2">
                  <h3 class="font-display text-lg font-bold text-ink">
                    Masala Dosa
                  </h3>
                  <span class="text-xs font-bold text-stone-400">~6 min</span>
                </div>
                <p class="mt-1 text-sm leading-relaxed text-stone-500">
                  Golden crispy dosa with potato masala, sambar, and chutney.
                </p>
                <div class="mt-auto flex items-center justify-between pt-4">
                  <p class="font-display text-xl font-extrabold text-ink">
                    ₹60
                  </p>
                  <button
                    type="button"
                    data-add-to-cart
                    class="inline-flex items-center gap-1.5 rounded-full bg-orange-600 px-5 py-2.5 text-sm font-bold text-white transition-all duration-200 hover:bg-orange-700 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 focus-visible:ring-offset-2"
                  >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                      <path d="M12 5v14M5 12h14" />
                    </svg>
                    Add to Cart
                  </button>
                </div>
              </div>
            </article>

            <!-- Card 5 -->
            <article
              data-cursor="Order"
              class="food-card tilt-card spotlight-card group flex flex-col overflow-hidden rounded-3xl bg-white shadow-card ring-1 ring-stone-900/5 transition-shadow duration-300 hover:shadow-float"
            >
              <div class="reveal-media relative aspect-[4/3] overflow-hidden bg-orange-50">
                <img
                  src="https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?q=80&w=700&auto=format&fit=crop"
                  alt="Frothy iced cold coffee in a glass"
                  class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                  loading="lazy"
                />
                <span
                  class="absolute left-3.5 top-3.5 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-green-700 shadow-sm"
                  ><span class="h-1.5 w-1.5 rounded-full bg-green-500"></span
                  >Veg</span
                >
                <span
                  class="absolute right-3.5 top-3.5 inline-flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-1 text-xs font-bold text-ink shadow-sm"
                >
                  <svg class="h-3.5 w-3.5 text-orange-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9z" />
                  </svg>
                  4.5
                </span>
              </div>
              <div class="flex flex-1 flex-col p-5">
                <div class="flex items-center justify-between gap-2">
                  <h3 class="font-display text-lg font-bold text-ink">
                    Cold Coffee
                  </h3>
                  <span class="text-xs font-bold text-stone-400">~3 min</span>
                </div>
                <p class="mt-1 text-sm leading-relaxed text-stone-500">
                  Chilled and frothy blended coffee with milk and ice.
                </p>
                <div class="mt-auto flex items-center justify-between pt-4">
                  <p class="font-display text-xl font-extrabold text-ink">
                    ₹50
                  </p>
                  <button
                    type="button"
                    data-add-to-cart
                    class="inline-flex items-center gap-1.5 rounded-full bg-orange-600 px-5 py-2.5 text-sm font-bold text-white transition-all duration-200 hover:bg-orange-700 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 focus-visible:ring-offset-2"
                  >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                      <path d="M12 5v14M5 12h14" />
                    </svg>
                    Add to Cart
                  </button>
                </div>
              </div>
            </article>

            <!-- Card 6 -->
            <article
              data-cursor="Order"
              class="food-card tilt-card spotlight-card group flex flex-col overflow-hidden rounded-3xl bg-white shadow-card ring-1 ring-stone-900/5 transition-shadow duration-300 hover:shadow-float"
            >
              <div class="reveal-media relative aspect-[4/3] overflow-hidden bg-orange-50">
                <img
                  src="https://images.unsplash.com/photo-1573080496219-bb080dd4f877?q=80&w=700&auto=format&fit=crop"
                  alt="Golden salted french fries"
                  class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                  loading="lazy"
                />
                <span
                  class="absolute left-3.5 top-3.5 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-green-700 shadow-sm"
                  ><span class="h-1.5 w-1.5 rounded-full bg-green-500"></span
                  >Veg</span
                >
                <span
                  class="absolute right-3.5 top-3.5 inline-flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-1 text-xs font-bold text-ink shadow-sm"
                >
                  <svg class="h-3.5 w-3.5 text-orange-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9z" />
                  </svg>
                  4.3
                </span>
              </div>
              <div class="flex flex-1 flex-col p-5">
                <div class="flex items-center justify-between gap-2">
                  <h3 class="font-display text-lg font-bold text-ink">
                    French Fries
                  </h3>
                  <span class="text-xs font-bold text-stone-400">~4 min</span>
                </div>
                <p class="mt-1 text-sm leading-relaxed text-stone-500">
                  Golden salted fries served with a ketchup dip.
                </p>
                <div class="mt-auto flex items-center justify-between pt-4">
                  <p class="font-display text-xl font-extrabold text-ink">
                    ₹60
                  </p>
                  <button
                    type="button"
                    data-add-to-cart
                    class="inline-flex items-center gap-1.5 rounded-full bg-orange-600 px-5 py-2.5 text-sm font-bold text-white transition-all duration-200 hover:bg-orange-700 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 focus-visible:ring-offset-2"
                  >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                      <path d="M12 5v14M5 12h14" />
                    </svg>
                    Add to Cart
                  </button>
                </div>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- ============================================================
         HOW IT WORKS — scroll-scrubbed progress rail
      ============================================================ -->
      <section id="how-it-works" class="scroll-mt-24 bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="section-head mx-auto max-w-2xl text-center">
            <span
              class="inline-block rounded-full bg-orange-100 px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.2em] text-orange-700"
              >How It Works</span
            >
            <h2
              class="mt-4 font-display text-3xl font-extrabold tracking-tight text-ink sm:text-4xl"
            >
              Order in 4 Easy Steps
            </h2>
            <p class="mt-3 text-lg leading-relaxed text-stone-500">
              From craving to pickup — here's how CampusBite works.
            </p>
          </div>

          <div
            id="steps-grid"
            class="relative mt-16 grid gap-12 md:grid-cols-4 md:gap-8"
          >
            <!-- Connector rail track + scrubbed gradient bar (desktop only) -->
            <div
              class="pointer-events-none absolute left-[12.5%] right-[12.5%] top-9 hidden h-[3px] rounded-full bg-orange-100 dark:bg-white/10 md:block"
              aria-hidden="true"
            >
              <div
                id="steps-progress-line"
                class="h-full w-full origin-left scale-x-0 rounded-full bg-brand-gradient"
              ></div>
            </div>

            <div
              class="step group relative flex items-start gap-5 md:flex-col md:items-center md:gap-6 md:text-center"
            >
              <div
                class="flex h-[72px] w-[72px] shrink-0 items-center justify-center rounded-2xl bg-orange-600 font-display text-2xl font-extrabold text-white shadow-lg shadow-orange-600/30 transition-transform duration-300 group-hover:-translate-y-1 group-hover:rotate-3"
              >
                01
              </div>
              <div>
                <h3 class="font-display text-xl font-bold text-ink">Browse</h3>
                <p class="mt-2 text-[15px] leading-relaxed text-stone-500">
                  Explore the cafeteria menu.
                </p>
              </div>
            </div>

            <div
              class="step group relative flex items-start gap-5 md:flex-col md:items-center md:gap-6 md:text-center"
            >
              <div
                class="flex h-[72px] w-[72px] shrink-0 items-center justify-center rounded-2xl bg-orange-600 font-display text-2xl font-extrabold text-white shadow-lg shadow-orange-600/30 transition-transform duration-300 group-hover:-translate-y-1 group-hover:-rotate-3"
              >
                02
              </div>
              <div>
                <h3 class="font-display text-xl font-bold text-ink">Choose</h3>
                <p class="mt-2 text-[15px] leading-relaxed text-stone-500">
                  Select your favorite food.
                </p>
              </div>
            </div>

            <div
              class="step group relative flex items-start gap-5 md:flex-col md:items-center md:gap-6 md:text-center"
            >
              <div
                class="flex h-[72px] w-[72px] shrink-0 items-center justify-center rounded-2xl bg-orange-600 font-display text-2xl font-extrabold text-white shadow-lg shadow-orange-600/30 transition-transform duration-300 group-hover:-translate-y-1 group-hover:rotate-3"
              >
                03
              </div>
              <div>
                <h3 class="font-display text-xl font-bold text-ink">Order</h3>
                <p class="mt-2 text-[15px] leading-relaxed text-stone-500">
                  Add your items to the cart and place your pickup order.
                </p>
              </div>
            </div>

            <div
              class="step group relative flex items-start gap-5 md:flex-col md:items-center md:gap-6 md:text-center"
            >
              <div
                class="flex h-[72px] w-[72px] shrink-0 items-center justify-center rounded-2xl bg-orange-600 font-display text-2xl font-extrabold text-white shadow-lg shadow-orange-600/30 transition-transform duration-300 group-hover:-translate-y-1 group-hover:-rotate-3"
              >
                04
              </div>
              <div>
                <h3 class="font-display text-xl font-bold text-ink">Pick Up</h3>
                <p class="mt-2 text-[15px] leading-relaxed text-stone-500">
                  Collect your freshly prepared food from the cafeteria.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ============================================================
         WHY CAMPUSBITE — dark inset bento + animated telemetry counters
      ============================================================ -->
      <section id="about" class="scroll-mt-24 bg-cream py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div
            class="relative overflow-hidden rounded-[2.5rem] bg-ink px-6 py-14 sm:px-10 sm:py-16 lg:px-16 lg:py-20"
          >
            <!-- Decorations -->
            <svg
              class="pointer-events-none absolute -right-8 -top-8 h-40 w-40 opacity-10"
              aria-hidden="true"
            >
              <defs>
                <pattern
                  id="why-dots"
                  width="16"
                  height="16"
                  patternUnits="userSpaceOnUse"
                >
                  <circle cx="2.5" cy="2.5" r="2.5" fill="#FFFFFF" />
                </pattern>
              </defs>
              <rect width="100%" height="100%" fill="url(#why-dots)" />
            </svg>
            <div
              class="orbit-spin pointer-events-none absolute -bottom-24 -left-24 h-64 w-64 rounded-full border-[3px] border-dashed border-orange-500/30"
              aria-hidden="true"
            ></div>

            <div class="relative flex flex-col gap-10 lg:flex-row lg:items-end lg:justify-between">
              <div class="section-head max-w-2xl">
                <span
                  class="inline-block rounded-full bg-orange-500/15 px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.2em] text-orange-400"
                  >Why CampusBite</span
                >
                <h2
                  class="mt-4 font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl"
                >
                  Why Students Choose CampusBite
                </h2>
                <p class="mt-3 text-lg leading-relaxed text-stone-400">
                  Made for busy schedules, tight budgets, and serious cravings.
                </p>
              </div>

              <!-- Animated Stat Bento Strip -->
              <div
                id="stats-strip"
                class="grid grid-cols-2 gap-4 sm:grid-cols-4 lg:gap-6"
              >
                <div class="rounded-2xl border border-white/10 bg-white/5 px-5 py-4 backdrop-blur-sm">
                  <p class="font-display text-2xl font-extrabold tabular-nums text-orange-400 sm:text-3xl">
                    <span class="counter-num" data-target="1200" data-suffix="+">1200+</span>
                  </p>
                  <p class="mt-1 text-xs font-bold uppercase tracking-wider text-stone-400">
                    Daily Orders
                  </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 px-5 py-4 backdrop-blur-sm">
                  <p class="font-display text-2xl font-extrabold tabular-nums text-orange-400 sm:text-3xl">
                    <span class="counter-num" data-target="6" data-suffix="m">6m</span>
                  </p>
                  <p class="mt-1 text-xs font-bold uppercase tracking-wider text-stone-400">
                    Avg Pickup
                  </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 px-5 py-4 backdrop-blur-sm">
                  <p class="font-display text-2xl font-extrabold tabular-nums text-orange-400 sm:text-3xl">
                    <span class="counter-num" data-target="4.8" data-decimals="1" data-suffix="★">4.8★</span>
                  </p>
                  <p class="mt-1 text-xs font-bold uppercase tracking-wider text-stone-400">
                    Rating
                  </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 px-5 py-4 backdrop-blur-sm">
                  <p class="font-display text-2xl font-extrabold tabular-nums text-orange-400 sm:text-3xl">
                    <span class="counter-num" data-target="25" data-suffix="+">25+</span>
                  </p>
                  <p class="mt-1 text-xs font-bold uppercase tracking-wider text-stone-400">
                    Fresh Dishes
                  </p>
                </div>
              </div>
            </div>

            <!-- Editorial-style features -->
            <div
              id="features-grid"
              class="relative mt-14 grid gap-x-12 gap-y-10 sm:grid-cols-2 lg:gap-x-20"
            >
              <div class="border-t border-white/15 pt-7">
                <svg class="h-8 w-8 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M13 2 4.5 13.5h6.5l-1 8.5 8.5-11.5h-6.5l1-8.5z" />
                </svg>
                <h3 class="mt-4 font-display text-xl font-bold text-white">
                  Skip the Queue
                </h3>
                <p class="mt-2 text-[15px] leading-relaxed text-stone-400">
                  Order before reaching the cafeteria.
                </p>
              </div>
              <div class="border-t border-white/15 pt-7">
                <svg class="h-8 w-8 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M12.6 2.5H3.5v9.1l9 9a1.6 1.6 0 0 0 2.3 0l6.8-6.8a1.6 1.6 0 0 0 0-2.3z" />
                  <circle cx="7.6" cy="7.6" r="1.4" />
                </svg>
                <h3 class="mt-4 font-display text-xl font-bold text-white">
                  Student-Friendly Prices
                </h3>
                <p class="mt-2 text-[15px] leading-relaxed text-stone-400">
                  Quickly find affordable meals and snacks.
                </p>
              </div>
              <div class="border-t border-white/15 pt-7">
                <svg class="h-8 w-8 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                  <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                </svg>
                <h3 class="mt-4 font-display text-xl font-bold text-white">
                  Easy Pickup
                </h3>
                <p class="mt-2 text-[15px] leading-relaxed text-stone-400">
                  Know when your food is ready.
                </p>
              </div>
              <div class="border-t border-white/15 pt-7">
                <svg class="h-8 w-8 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                  <path d="M3 6h18" />
                  <path d="M16 10a4 4 0 0 1-8 0" />
                </svg>
                <h3 class="mt-4 font-display text-xl font-bold text-white">
                  Simple Ordering
                </h3>
                <p class="mt-2 text-[15px] leading-relaxed text-stone-400">
                  Browse, order, and pick up without unnecessary steps.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ============================================================
         FINAL CTA
      ============================================================ -->
      <section id="cta" class="bg-cream pb-16 sm:pb-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div
            id="cta-card"
            class="relative overflow-hidden rounded-[2.5rem] bg-orange-700 px-6 py-14 sm:px-12 sm:py-16 lg:px-16 lg:py-20"
          >
            <!-- Decorations -->
            <svg
              class="pointer-events-none absolute -left-8 -top-8 h-40 w-40 opacity-20"
              aria-hidden="true"
            >
              <defs>
                <pattern
                  id="cta-dots"
                  width="16"
                  height="16"
                  patternUnits="userSpaceOnUse"
                >
                  <circle cx="2.5" cy="2.5" r="2.5" fill="#FFF7ED" />
                </pattern>
              </defs>
              <rect width="100%" height="100%" fill="url(#cta-dots)" />
            </svg>
            <div
              class="orbit-spin pointer-events-none absolute -bottom-16 -right-16 h-52 w-52 rounded-full border-[3px] border-dashed border-white/30"
              aria-hidden="true"
            ></div>

            <div
              class="relative grid items-center gap-12 lg:grid-cols-[1.15fr_0.85fr]"
            >
              <div id="cta-copy" class="text-center lg:text-left">
                <h2
                  class="font-display text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl lg:text-[2.75rem]"
                >
                  Hungry? Your next meal is a few clicks away.
                </h2>
                <p class="mt-4 text-lg leading-relaxed text-orange-100">
                  Browse today's cafeteria menu and order your favorites before
                  the queue gets long.
                </p>
                <div class="mt-8 flex justify-center lg:justify-start">
                  <a
                    href="menu.php"
                    data-cursor="Order"
                    class="cta-btn magnetic group inline-flex items-center gap-2.5 rounded-full bg-white px-8 py-4 text-base font-bold text-orange-800 shadow-xl shadow-orange-900/10 transition-all duration-300 hover:bg-orange-50 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                  >
                    Browse Menu
                    <svg
                      class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2.2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      aria-hidden="true"
                    >
                      <path d="M5 12h14" />
                      <path d="M12 5l7 7-7 7" />
                    </svg>
                  </a>
                </div>
              </div>

              <!-- Food visual -->
              <div
                id="cta-visual"
                class="relative mx-auto h-48 w-48 sm:h-60 sm:w-60 lg:h-64 lg:w-64"
              >
                <div
                  class="orbit-spin absolute -inset-3 rounded-full border-2 border-dashed border-white/40"
                  aria-hidden="true"
                ></div>
                <img
                  src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?q=80&w=700&auto=format&fit=crop"
                  alt="Fresh colorful meal bowl garnished with vegetables"
                  class="h-full w-full rounded-full object-cover shadow-2xl"
                  loading="lazy"
                />
                <span
                  class="absolute bottom-0 left-1/2 flex -translate-x-1/2 translate-y-1/2 items-center gap-1.5 whitespace-nowrap rounded-full bg-white px-4 py-2 text-xs font-extrabold text-ink shadow-card"
                >
                  <svg class="h-3.5 w-3.5 text-orange-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9z" />
                  </svg>
                  4.8 · Loved by students
                </span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ============================================================
         TEAM SECTION
      ============================================================ -->
      <section id="team" class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="section-head text-center">
            <p
              class="text-sm font-extrabold uppercase tracking-widest text-orange-600"
            >
              The People Behind CampusBite
            </p>
            <h2
              class="mt-3 font-display text-4xl font-extrabold tracking-tight text-ink sm:text-5xl"
            >
              Meet Our Team
            </h2>
            <p class="mx-auto mt-4 max-w-2xl text-stone-500">
              Passionate students building a smarter, faster way to order campus
              food — no queues, no hassle.
            </p>
          </div>

          <div
            id="team-grid"
            class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-3"
          >
            <!-- Chirag — Admin -->
            <article
              class="team-card tilt-card spotlight-card group overflow-hidden rounded-3xl border border-orange-100 bg-cream shadow-card transition-shadow duration-300 hover:shadow-float"
            >
              <div class="reveal-media relative h-72 overflow-hidden bg-orange-100">
                <img
                  src="assets/chirag.webp"
                  alt="Chirag — CampusBite Admin"
                  class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                  loading="lazy"
                />
                <span
                  class="absolute bottom-3 left-3 rounded-full bg-ink/80 px-3 py-1 text-xs font-extrabold text-white backdrop-blur"
                  >Admin</span
                >
              </div>
              <div class="p-6 text-center">
                <h3 class="font-display text-xl font-extrabold text-ink">
                  Chirag
                </h3>
                <p class="mt-1 text-sm font-bold text-orange-600">
                  Project Admin
                </p>
                <p class="mt-3 text-sm leading-relaxed text-stone-500">
                  Oversees the platform, manages menus, and keeps the cafeteria
                  pipeline running smoothly.
                </p>
              </div>
            </article>

            <!-- Dhairya — User -->
            <article
              class="team-card tilt-card spotlight-card group overflow-hidden rounded-3xl border border-orange-100 bg-cream shadow-card transition-shadow duration-300 hover:shadow-float"
            >
              <div class="reveal-media relative h-72 overflow-hidden bg-orange-100">
                <img
                  src="assets/dhairya.jpeg"
                  alt="Dhairya — CampusBite User"
                  class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                  loading="lazy"
                />
                <span
                  class="absolute bottom-3 left-3 rounded-full bg-orange-600/90 px-3 py-1 text-xs font-extrabold text-white backdrop-blur"
                  >Student</span
                >
              </div>
              <div class="p-6 text-center">
                <h3 class="font-display text-xl font-extrabold text-ink">
                  Dhairya
                </h3>
                <p class="mt-1 text-sm font-bold text-orange-600">
                  Student User
                </p>
                <p class="mt-3 text-sm leading-relaxed text-stone-500">
                  Represents the student experience — browsing the menu, placing
                  orders, and skipping the queue.
                </p>
              </div>
            </article>

            <!-- Jeet — Guest User -->
            <article
              class="team-card tilt-card spotlight-card group overflow-hidden rounded-3xl border border-orange-100 bg-cream shadow-card transition-shadow duration-300 hover:shadow-float"
            >
              <div class="reveal-media relative h-72 overflow-hidden bg-orange-100">
                <img
                  src="assets/jeet.jpeg"
                  alt="Jeet — CampusBite Guest User"
                  class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                  loading="lazy"
                />
                <span
                  class="absolute bottom-3 left-3 rounded-full bg-stone-600/80 px-3 py-1 text-xs font-extrabold text-white backdrop-blur"
                  >Guest</span
                >
              </div>
              <div class="p-6 text-center">
                <h3 class="font-display text-xl font-extrabold text-ink">
                  Jeet
                </h3>
                <p class="mt-1 text-sm font-bold text-orange-600">
                  Guest User
                </p>
                <p class="mt-3 text-sm leading-relaxed text-stone-500">
                  Explores the menu as a guest — proof that CampusBite works
                  for anyone, not just enrolled students.
                </p>
              </div>
            </article>
          </div>
        </div>
      </section>
    </main>

    <!-- ============================================================
       FOOTER — Editorial layout + oversized display wordmark
    ============================================================ -->
    <footer id="contact" class="scroll-mt-24 overflow-hidden bg-ink text-stone-400">
      <div class="mx-auto max-w-7xl px-4 pb-8 pt-16 sm:px-6 lg:px-8">
        <div
          class="grid gap-12 md:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr_1.4fr]"
        >
          <!-- Brand -->
          <div>
            <a
              href="#home"
              class="flex items-center gap-2.5"
              aria-label="CampusBite — home"
            >
              <span
                class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-600"
              >
                <svg class="h-7 w-7" viewBox="0 0 40 40" fill="#FFF7ED" aria-hidden="true">
                  <path d="M8 17.5c0-4.7 5.4-7.5 12-7.5s12 2.8 12 7.5v1.2H8z" />
                  <circle cx="14" cy="13.6" r="1.2" fill="#EA580C" />
                  <circle cx="20" cy="12.2" r="1.2" fill="#EA580C" />
                  <circle cx="26" cy="13.6" r="1.2" fill="#EA580C" />
                  <rect x="8" y="21" width="24" height="2.6" rx="1.3" opacity=".7" />
                  <rect x="8" y="25.2" width="24" height="2.6" rx="1.3" />
                  <path d="M8 29.6h24v.9c0 2.6-5.4 4.5-12 4.5S8 33.1 8 30.5z" />
                </svg>
              </span>
              <span class="font-display text-xl font-bold text-white"
                >Campus<span class="text-orange-400">Bite</span></span
              >
            </a>
            <p class="mt-5 max-w-xs text-[15px] leading-relaxed">
              A simple way for college students to order cafeteria food and skip
              the queue.
            </p>
          </div>

          <!-- Quick Links -->
          <nav aria-label="Quick links">
            <h3
              class="font-display text-sm font-extrabold uppercase tracking-[0.15em] text-white"
            >
              Quick Links
            </h3>
            <ul class="mt-5 space-y-3 text-[15px]">
              <li><a href="#home" class="transition-colors hover:text-orange-400">Home</a></li>
              <li><a href="#menu" class="transition-colors hover:text-orange-400">Menu</a></li>
              <li><a href="#how-it-works" class="transition-colors hover:text-orange-400">How It Works</a></li>
              <li><a href="#about" class="transition-colors hover:text-orange-400">About</a></li>
              <li><a href="#contact" class="transition-colors hover:text-orange-400">Contact</a></li>
            </ul>
          </nav>

          <!-- Student links -->
          <nav aria-label="Student links">
            <h3
              class="font-display text-sm font-extrabold uppercase tracking-[0.15em] text-white"
            >
              Student
            </h3>
            <ul class="mt-5 space-y-3 text-[15px]">
              <li><a href="login.php" class="transition-colors hover:text-orange-400">Login</a></li>
              <li><a href="register.php" class="transition-colors hover:text-orange-400">Register</a></li>
              <li><a href="orders.php" class="transition-colors hover:text-orange-400">My Orders</a></li>
            </ul>
          </nav>

          <!-- Contact -->
          <div>
            <h3
              class="font-display text-sm font-extrabold uppercase tracking-[0.15em] text-white"
            >
              Contact
            </h3>
            <ul class="mt-5 space-y-4 text-[15px]">
              <li class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z" />
                  <circle cx="12" cy="10" r="3" />
                </svg>
                College Cafeteria, Main Block
              </li>
              <li class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <circle cx="12" cy="12" r="9" />
                  <path d="M12 7.5V12l3 2" />
                </svg>
                Mon – Sat · 8:00 AM – 8:00 PM
              </li>
              <li class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect x="3" y="5" width="18" height="14" rx="2.5" />
                  <path d="m4.5 7.5 7.5 5.5 7.5-5.5" />
                </svg>
                <a href="mailto:hello@campusbite.in" class="transition-colors hover:text-orange-400">hello@campusbite.in</a>
              </li>
              <li class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.9 19.9 0 0 1-8.6-3.1 19.6 19.6 0 0 1-6-6A19.9 19.9 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .3 1.9.7 2.8a2 2 0 0 1-.4 2.1L8 10a16 16 0 0 0 6 6l1.3-1.4a2 2 0 0 1 2.1-.4c.9.4 1.8.6 2.8.7a2 2 0 0 1 1.8 2z" />
                </svg>
                <a href="tel:+919876543210" class="transition-colors hover:text-orange-400">+91 98765 43210</a>
              </li>
            </ul>
            <a
              href="contact.php"
              class="mt-6 inline-flex items-center gap-2 rounded-full bg-brand-gradient px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-orange-600/20 transition-transform hover:scale-[1.02] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400"
            >
              Contact Us
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14" />
                <path d="m12 5 7 7-7 7" />
              </svg>
            </a>
          </div>
        </div>

        <div
          class="mt-14 flex flex-col items-center gap-4 border-t border-white/10 pt-7 sm:flex-row sm:justify-between"
        >
          <p class="text-sm">
            © 2026 CampusBite. College Food Ordering System.
          </p>
          <a
            href="#home"
            data-cursor="Top"
            class="magnetic inline-flex items-center gap-1.5 text-sm font-bold text-stone-300 transition-colors hover:text-orange-400"
          >
            Back to top
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M12 19V5" />
              <path d="M5 12l7-7 7 7" />
            </svg>
          </a>
        </div>

        <!-- Oversized Editorial Brand Wordmark -->
        <div class="mt-10 overflow-hidden select-none" aria-hidden="true">
          <p
            id="footer-wordmark"
            class="text-center font-display text-[14vw] font-extrabold leading-[0.85] tracking-tighter text-white/[0.06] sm:text-[11vw]"
          >
            CAMPUSBITE
          </p>
        </div>
      </div>
    </footer>

    <!-- Toast notification -->
    <div
      id="toast"
      role="status"
      aria-live="polite"
      class="pointer-events-none fixed bottom-6 left-1/2 z-50 flex w-[calc(100vw-2.5rem)] max-w-md -translate-x-1/2 translate-y-6 items-center gap-3 rounded-2xl bg-ink px-4 py-3.5 text-white opacity-0 shadow-float transition-all duration-300"
    >
      <span
        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-500/20 text-green-400"
      >
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M20 6 9 17l-5-5" />
        </svg>
      </span>
      <p id="toast-message" class="text-sm font-semibold leading-snug">
        Please visit the Menu to add items to your cart.
      </p>
    </div>

    <!-- Smooth Scroll (Lenis) + GSAP + ScrollTrigger -->
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="js/script.js"></script>

    <!-- Dark-mode toggle -->
    <script>
      (function () {
        var btn = document.getElementById("theme-toggle");
        if (!btn) return;
        btn.addEventListener("click", function () {
          var isDark = document.documentElement.classList.toggle("dark");
          try {
            localStorage.setItem("cb-theme", isDark ? "dark" : "light");
          } catch (e) {}
        });

        var media = window.matchMedia("(prefers-color-scheme: dark)");
        var onChange = function (event) {
          try {
            if (localStorage.getItem("cb-theme")) return;
          } catch (e) {}
          document.documentElement.classList.toggle("dark", event.matches);
        };
        if (media.addEventListener) media.addEventListener("change", onChange);
      })();
    </script>

    <!-- CampusBite polish layer (additive; links and markup untouched) -->
    <script>
      (function () {
        var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        var fine = window.matchMedia("(hover: hover) and (pointer: fine)").matches;
        var g = window.gsap;
        if (!g) return;
        try { if (window.ScrollTrigger) g.registerPlugin(window.ScrollTrigger); } catch (e) {}

        /* 1. Page transition: orange curtain wipes up, then the SAME href loads */
        var curtain = document.createElement("div");
        curtain.id = "cb-curtain";
        curtain.setAttribute("aria-hidden", "true");
        curtain.innerHTML = '<span class="cb-curtain-label"></span>';
        document.body.appendChild(curtain);
        var label = curtain.firstChild;
        var words = {
          "menu.php": "Opening the menu",
          "login.php": "Taking you to login",
          "register.php": "Setting up your seat",
          "orders.php": "Fetching your orders"
        };
        document.addEventListener("click", function (e) {
          if (reduce || e.defaultPrevented || e.button !== 0) return;
          if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
          var a = e.target.closest && e.target.closest("a[href]");
          if (!a || a.hasAttribute("download") || a.hasAttribute("data-add-to-cart")) return;
          if (a.target && a.target !== "_self") return;
          var url;
          try { url = new URL(a.href, location.href); } catch (err) { return; }
          if (url.origin !== location.origin || !/\.php$/.test(url.pathname)) return;
          if (url.pathname === location.pathname) return;
          e.preventDefault();
          label.textContent = words[url.pathname.split("/").pop()] || "One moment";
          curtain.classList.add("is-on");
          var go = function () { location.href = url.href; };
          g.timeline({ onComplete: go })
            .to(curtain, { clipPath: "inset(0% 0 0 0)", duration: 0.7, ease: "power4.inOut" })
            .fromTo(label, { y: 40, opacity: 0 }, { y: 0, opacity: 1, duration: 0.45, ease: "power3.out" }, "-=0.25")
            .to({}, { duration: 0.15 });
          setTimeout(go, 2500);
        });
        window.addEventListener("pageshow", function (e) {
          if (!e.persisted) return;
          curtain.classList.remove("is-on");
          g.set(curtain, { clipPath: "inset(100% 0 0 0)" });
          g.set(label, { opacity: 0 });
        });

        if (reduce) return;

        /* 2. Marquee reacts to scroll: faster when you scroll fast, band skews slightly */
        var wrap = document.querySelector(".marquee-wrap");
        if (wrap && window.ScrollTrigger) {
          var boost = 0, tgt = 0, sk = 0;
          window.ScrollTrigger.create({
            start: 0,
            end: "max",
            onUpdate: function (s) {
              var v = s.getVelocity();
              boost = Math.min(Math.abs(v) / 350, 5);
              tgt = g.utils.clamp(-5, 5, -v / 250);
            }
          });
          g.ticker.add(function () {
            boost *= 0.94; tgt *= 0.9; sk += (tgt - sk) * 0.15;
            wrap.style.transform = "skewX(" + sk.toFixed(2) + "deg)";
            wrap.querySelectorAll(".marquee-track").forEach(function (t) {
              t.getAnimations().forEach(function (an) {
                if (an.animationName === "marquee-scroll") an.playbackRate = 1 + boost;
              });
            });
          });
        }

        if (!fine) return;

        /* 3. Hero: a warm light that follows the pointer */
        var hero = document.getElementById("home");
        if (hero) {
          var light = document.createElement("div");
          light.className = "cb-hero-light";
          light.setAttribute("aria-hidden", "true");
          hero.insertBefore(light, hero.firstChild);
          var hx = 70, hy = 30, tx = 70, ty = 30;
          hero.addEventListener("pointermove", function (e) {
            var r = hero.getBoundingClientRect();
            tx = ((e.clientX - r.left) / r.width) * 100;
            ty = ((e.clientY - r.top) / r.height) * 100;
          });
          g.ticker.add(function () {
            hx += (tx - hx) * 0.07; hy += (ty - hy) * 0.07;
            light.style.setProperty("--hx", hx.toFixed(1) + "%");
            light.style.setProperty("--hy", hy.toFixed(1) + "%");
          });
        }

        /* 4. Footer wordmark: letters rise and warm up as the pointer passes */
        var wm = document.getElementById("footer-wordmark");
        if (wm && wm.children.length === 0) {
          var text = wm.textContent.trim();
          wm.textContent = "";
          var letters = text.split("").map(function (ch) {
            var s = document.createElement("span");
            s.className = "cb-wm-l";
            s.textContent = ch;
            wm.appendChild(s);
            return s;
          });
          var foot = document.getElementById("contact");
          foot.addEventListener("pointermove", function (e) {
            letters.forEach(function (s) {
              var r = s.getBoundingClientRect();
              var d = Math.abs(e.clientX - (r.left + r.width / 2));
              var near = Math.abs(e.clientY - (r.top + r.height / 2)) < r.height * 1.3;
              s.style.setProperty("--lift", near ? Math.max(0, 1 - d / 200).toFixed(2) : 0);
            });
          });
          foot.addEventListener("pointerleave", function () {
            letters.forEach(function (s) { s.style.setProperty("--lift", 0); });
          });
        }
      })();
    </script>
  </body>
</html>
