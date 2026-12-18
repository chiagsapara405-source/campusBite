<?php
declare(strict_types=1);
session_start();

if (empty($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['contact_csrf'];
?>
<!doctype html>
<html lang="en" class="scroll-smooth">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contact Us — CampusBite</title>
    <meta
      name="description"
      content="Have feedback, an order question, or a suggestion for CampusBite? Send us a message and our cafeteria team will get back to you."
    />
    <meta name="theme-color" content="#FFF7ED" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1D1610" media="(prefers-color-scheme: dark)" />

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

    <script src="https://cdn.tailwindcss.com"></script>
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
      body {
        background-color: #fff7ed;
        color: #201a15;
        overflow-x: hidden;
      }
      html.dark body {
        background-color: #1d1610;
        color: #e7e5e4;
      }
      .bg-ink {
        background-color: #201a15;
      }
      .bg-brand-gradient {
        background-image: linear-gradient(120deg, #f97316, #f43f5e);
      }
      .bg-brand-gradient:hover {
        background-image: linear-gradient(120deg, #ea6a0a, #e11d48);
      }

      /* Dark mode icon toggle */
      html.dark .icon-sun { display: block; }
      html.dark .icon-moon { display: none; }
      html:not(.dark) .icon-sun { display: none; }
      html:not(.dark) .icon-moon { display: block; }

      /* Input & button micro-transitions */
      .cb-input {
        transition: border-color 180ms ease, box-shadow 180ms ease, background-color 180ms ease, transform 180ms ease;
      }
      .cb-input:focus {
        box-shadow: 0 0 0 4px rgba(255, 247, 237, 0.28);
      }
      .cb-info-row .cb-info-icon {
        transition: transform 200ms ease, background-color 200ms ease;
      }
      .cb-info-row:hover .cb-info-icon {
        transform: translateY(-2px) scale(1.06);
      }

      @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
          animation-duration: 0.01ms !important;
          animation-iteration-count: 1 !important;
          transition-duration: 0.01ms !important;
          scroll-behavior: auto !important;
        }
      }
    </style>
  </head>

  <body class="font-body text-ink antialiased selection:bg-orange-200 selection:text-ink dark:selection:bg-orange-900 dark:selection:text-orange-100">
    <a
      href="#main-content"
      class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[70] focus:rounded-full focus:bg-ink focus:px-4 focus:py-2 focus:text-white"
    >
      Skip to contact form
    </a>

    <!-- ============================================================
       NAVBAR — Reused CampusBite header
    ============================================================ -->
    <header id="site-header" class="sticky top-0 z-40 px-2 pt-2 sm:px-4">
      <div
        class="mx-auto max-w-7xl rounded-xl border border-orange-100/80 bg-white/85 px-4 shadow-sm backdrop-blur-md dark:border-white/10 dark:bg-[#1f1915]/85 sm:px-6 lg:px-8"
      >
        <nav class="flex h-20 items-center justify-between" aria-label="Main navigation">
          <!-- Logo -->
          <a href="index.php" class="flex items-center gap-2.5" aria-label="CampusBite — home">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-600 shadow-sm">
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
            <span class="font-display text-xl font-bold text-ink dark:text-stone-100">
              Campus<span class="text-orange-600 dark:text-orange-400">Bite</span>
            </span>
          </a>

          <!-- Desktop links -->
          <ul class="hidden items-center gap-1 lg:flex">
            <li>
              <a
                href="index.php#home"
                class="rounded-full px-4 py-2 text-[15px] font-bold text-stone-600 transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-300 dark:hover:bg-white/5 dark:hover:text-orange-400"
              >Home</a>
            </li>
            <li>
              <a
                href="index.php#menu"
                class="rounded-full px-4 py-2 text-[15px] font-bold text-stone-600 transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-300 dark:hover:bg-white/5 dark:hover:text-orange-400"
              >Menu</a>
            </li>
            <li>
              <a
                href="index.php#how-it-works"
                class="rounded-full px-4 py-2 text-[15px] font-bold text-stone-600 transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-300 dark:hover:bg-white/5 dark:hover:text-orange-400"
              >How It Works</a>
            </li>
            <li>
              <a
                href="index.php#about"
                class="rounded-full px-4 py-2 text-[15px] font-bold text-stone-600 transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-300 dark:hover:bg-white/5 dark:hover:text-orange-400"
              >About</a>
            </li>
            <li>
              <a
                href="contact.php"
                aria-current="page"
                class="rounded-full bg-orange-100 px-4 py-2 text-[15px] font-extrabold text-orange-700 dark:bg-orange-500/20 dark:text-orange-300"
              >Contact</a>
            </li>
          </ul>

          <!-- Desktop CTAs -->
          <div class="hidden items-center gap-3 lg:flex">
            <a
              href="login.php"
              class="rounded-lg px-3 py-2 text-sm font-bold text-ink transition-colors hover:text-orange-700 dark:text-stone-200 dark:hover:text-orange-400"
            >Login</a>
            <button
              id="theme-toggle"
              type="button"
              class="flex h-10 w-10 items-center justify-center rounded-xl border border-stone-200 bg-white text-ink transition-colors hover:text-orange-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 dark:border-white/15 dark:bg-white/5 dark:text-stone-200 dark:hover:text-orange-400"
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
              class="rounded-full bg-brand-gradient px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-orange-600/25 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 focus-visible:ring-offset-2"
            >Get Started</a>
          </div>

          <!-- Mobile controls -->
          <div class="flex items-center gap-2 lg:hidden">
            <button
              id="theme-toggle-mobile"
              type="button"
              class="flex h-11 w-11 items-center justify-center rounded-xl border border-stone-200 bg-white text-ink dark:border-white/15 dark:bg-white/5 dark:text-stone-200"
              aria-label="Toggle dark mode"
            >
              <svg class="icon-sun h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="4.5" />
                <path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M19.1 4.9l-1.8 1.8M6.7 17.3l-1.8 1.8" />
              </svg>
              <svg class="icon-moon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12.8A8.5 8.5 0 1 1 11.2 3a6.6 6.6 0 0 0 9.8 9.8z" />
              </svg>
            </button>
            <button
              id="nav-toggle"
              type="button"
              class="flex h-11 w-11 flex-col items-center justify-center gap-[6px] rounded-xl border border-stone-200 bg-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 dark:border-white/15 dark:bg-white/5 dark:text-stone-100"
              aria-expanded="false"
              aria-controls="mobile-menu"
              aria-label="Toggle navigation menu"
            >
              <span class="block h-[2px] w-6 rounded bg-ink dark:bg-stone-100"></span>
              <span class="block h-[2px] w-6 rounded bg-ink dark:bg-stone-100"></span>
              <span class="block h-[2px] w-6 rounded bg-ink dark:bg-stone-100"></span>
            </button>
          </div>
        </nav>

        <!-- Mobile dropdown menu -->
        <div
          id="mobile-menu"
          class="mb-4 hidden rounded-2xl border border-stone-200 bg-white p-3 shadow-xl dark:border-white/10 dark:bg-[#241c17] lg:hidden"
        >
          <nav class="flex flex-col" aria-label="Mobile navigation">
            <a href="index.php#home" class="rounded-xl px-4 py-3 text-base font-bold text-ink transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-200 dark:hover:bg-white/5 dark:hover:text-orange-400">Home</a>
            <a href="index.php#menu" class="rounded-xl px-4 py-3 text-base font-bold text-ink transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-200 dark:hover:bg-white/5 dark:hover:text-orange-400">Menu</a>
            <a href="index.php#how-it-works" class="rounded-xl px-4 py-3 text-base font-bold text-ink transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-200 dark:hover:bg-white/5 dark:hover:text-orange-400">How It Works</a>
            <a href="index.php#about" class="rounded-xl px-4 py-3 text-base font-bold text-ink transition-colors hover:bg-orange-50 hover:text-orange-700 dark:text-stone-200 dark:hover:bg-white/5 dark:hover:text-orange-400">About</a>
            <a href="contact.php" aria-current="page" class="rounded-xl bg-orange-100 px-4 py-3 text-base font-extrabold text-orange-700 dark:bg-orange-500/20 dark:text-orange-300">Contact</a>
          </nav>
          <div class="mt-3 grid grid-cols-2 gap-3 border-t border-stone-100 pt-3 dark:border-white/10">
            <a href="login.php" class="rounded-full border-2 border-stone-200 py-2.5 text-center text-sm font-bold text-ink transition-colors hover:border-orange-300 hover:text-orange-700 dark:border-white/15 dark:text-stone-200">Login</a>
            <a href="register.php" class="rounded-full bg-brand-gradient py-2.5 text-center text-sm font-bold text-white">Get Started</a>
          </div>
        </div>
      </div>
    </header>

    <!-- ============================================================
       MAIN — Two-column rounded container
    ============================================================ -->
    <main id="main-content" class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
      <section
        aria-labelledby="contact-heading"
        class="rounded-[2rem] border border-orange-100 bg-white p-5 shadow-card dark:border-white/10 dark:bg-[#251c16] sm:p-8 lg:p-10"
      >
        <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-12 lg:gap-10">
          <!-- Left Column: Eyebrow, Headline, Description & Contact Info -->
          <div class="flex flex-col justify-between lg:col-span-5 lg:py-4">
            <div>
              <span
                class="gsap-eyebrow inline-flex items-center gap-2 rounded-full bg-orange-100 px-3.5 py-1.5 text-xs font-extrabold uppercase tracking-[0.14em] text-orange-700 dark:bg-orange-500/20 dark:text-orange-300"
              >
                <span class="h-2 w-2 rounded-full bg-orange-600 dark:bg-orange-400"></span>
                Contact CampusBite
              </span>

              <h1
                id="contact-heading"
                class="gsap-headline mt-5 font-display text-4xl font-extrabold leading-[1.08] tracking-tight text-ink dark:text-stone-100 sm:text-5xl"
              >
                Let's Talk About Your Experience
              </h1>

              <p class="gsap-desc mt-5 max-w-md text-base leading-relaxed text-stone-600 dark:text-stone-300 sm:text-lg">
                Have a question about an order, food feedback, or a payment issue? Drop us a note and our campus cafeteria team will reply quickly.
              </p>
            </div>

            <div class="mt-10 space-y-4 border-t border-stone-200/80 pt-8 dark:border-white/10">
              <div class="gsap-info-item cb-info-row flex items-start gap-4 rounded-2xl p-2 transition-colors hover:bg-orange-50/70 dark:hover:bg-white/5">
                <span class="cb-info-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-600 dark:bg-orange-500/20 dark:text-orange-400">
                  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z" />
                    <circle cx="12" cy="10" r="3" />
                  </svg>
                </span>
                <div>
                  <p class="text-xs font-extrabold uppercase tracking-wider text-stone-500 dark:text-stone-400">Cafeteria Desk</p>
                  <p class="mt-0.5 text-[15px] font-bold text-ink dark:text-stone-100">College Cafeteria, Main Block</p>
                </div>
              </div>

              <div class="gsap-info-item cb-info-row flex items-start gap-4 rounded-2xl p-2 transition-colors hover:bg-orange-50/70 dark:hover:bg-white/5">
                <span class="cb-info-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-600 dark:bg-orange-500/20 dark:text-orange-400">
                  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7.5V12l3 2" />
                  </svg>
                </span>
                <div>
                  <p class="text-xs font-extrabold uppercase tracking-wider text-stone-500 dark:text-stone-400">Service Hours</p>
                  <p class="mt-0.5 text-[15px] font-bold text-ink dark:text-stone-100">Mon – Sat · 8:00 AM – 8:00 PM</p>
                </div>
              </div>

              <div class="gsap-info-item cb-info-row flex items-start gap-4 rounded-2xl p-2 transition-colors hover:bg-orange-50/70 dark:hover:bg-white/5">
                <span class="cb-info-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-600 dark:bg-orange-500/20 dark:text-orange-400">
                  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="2.5" />
                    <path d="m4.5 7.5 7.5 5.5 7.5-5.5" />
                  </svg>
                </span>
                <div>
                  <p class="text-xs font-extrabold uppercase tracking-wider text-stone-500 dark:text-stone-400">Email</p>
                  <a href="mailto:hello@campusbite.in" class="mt-0.5 inline-block text-[15px] font-bold text-ink transition-colors hover:text-orange-600 dark:text-stone-100 dark:hover:text-orange-400">
                    hello@campusbite.in
                  </a>
                </div>
              </div>

              <div class="gsap-info-item cb-info-row flex items-start gap-4 rounded-2xl p-2 transition-colors hover:bg-orange-50/70 dark:hover:bg-white/5">
                <span class="cb-info-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-600 dark:bg-orange-500/20 dark:text-orange-400">
                  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.9 19.9 0 0 1-8.6-3.1 19.6 19.6 0 0 1-6-6A19.9 19.9 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .3 1.9.7 2.8a2 2 0 0 1-.4 2.1L8 10a16 16 0 0 0 6 6l1.3-1.4a2 2 0 0 1 2.1-.4c.9.4 1.8.6 2.8.7a2 2 0 0 1 1.8 2z" />
                  </svg>
                </span>
                <div>
                  <p class="text-xs font-extrabold uppercase tracking-wider text-stone-500 dark:text-stone-400">Phone</p>
                  <a href="tel:+919876543210" class="mt-0.5 inline-block text-[15px] font-bold text-ink transition-colors hover:text-orange-600 dark:text-stone-100 dark:hover:text-orange-400">
                    +91 98765 43210
                  </a>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Column: Prominent Orange Contact Form Panel -->
          <div class="gsap-form-panel relative overflow-hidden rounded-[1.5rem] bg-gradient-to-br from-orange-500 via-orange-600 to-orange-700 p-6 text-white shadow-float sm:p-8 lg:col-span-7">
            <!-- Subtle decorative highlight -->
            <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-white/10 blur-2xl" aria-hidden="true"></div>

            <div class="relative z-10">
              <h2 class="font-display text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                Send Us a Message
              </h2>
              <p class="mt-1.5 text-sm text-orange-100">
                We typically respond within one campus working day.
              </p>

              <!-- Form-level error banner -->
              <div
                id="form-error-banner"
                role="alert"
                class="mt-5 hidden rounded-2xl border border-red-200/40 bg-red-950/45 px-4 py-3 text-sm font-semibold text-white backdrop-blur-sm"
              >
                <div class="flex items-start gap-2.5">
                  <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 8v4M12 16h.01" />
                  </svg>
                  <span id="form-error-text">Something went wrong. Please try again.</span>
                </div>
              </div>

              <form id="contact-form" class="mt-6 space-y-5" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>" />
                <!-- Honeypot field for basic spam prevention -->
                <div class="hidden" aria-hidden="true">
                  <label for="contact-website">Website</label>
                  <input id="contact-website" type="text" name="website" tabindex="-1" autocomplete="off" />
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                  <!-- Full Name -->
                  <div class="gsap-field">
                    <label for="contact-name" class="block text-sm font-bold text-orange-50">
                      Full Name <span aria-hidden="true" class="text-orange-200">*</span>
                    </label>
                    <input
                      id="contact-name"
                      name="name"
                      type="text"
                      required
                      autocomplete="name"
                      placeholder="e.g. Aarav Patel"
                      aria-describedby="error-name"
                      class="cb-input mt-2 w-full rounded-xl border border-white/25 bg-white/95 px-4 py-3 text-sm font-semibold text-ink placeholder:text-stone-400 focus:border-white focus:bg-white focus:outline-none"
                    />
                    <p id="error-name" class="mt-1.5 hidden text-xs font-bold text-red-100"></p>
                  </div>

                  <!-- Email Address -->
                  <div class="gsap-field">
                    <label for="contact-email" class="block text-sm font-bold text-orange-50">
                      Email Address <span aria-hidden="true" class="text-orange-200">*</span>
                    </label>
                    <input
                      id="contact-email"
                      name="email"
                      type="email"
                      required
                      autocomplete="email"
                      placeholder="you@college.edu"
                      aria-describedby="error-email"
                      class="cb-input mt-2 w-full rounded-xl border border-white/25 bg-white/95 px-4 py-3 text-sm font-semibold text-ink placeholder:text-stone-400 focus:border-white focus:bg-white focus:outline-none"
                    />
                    <p id="error-email" class="mt-1.5 hidden text-xs font-bold text-red-100"></p>
                  </div>
                </div>

                <!-- Subject -->
                <div class="gsap-field">
                  <label for="contact-subject" class="block text-sm font-bold text-orange-50">
                    Subject <span aria-hidden="true" class="text-orange-200">*</span>
                  </label>
                  <select
                    id="contact-subject"
                    name="subject"
                    required
                    aria-describedby="error-subject"
                    class="cb-input mt-2 w-full rounded-xl border border-white/25 bg-white/95 px-4 py-3 text-sm font-semibold text-ink focus:border-white focus:bg-white focus:outline-none"
                  >
                    <option value="">Select a topic...</option>
                    <option value="General">General</option>
                    <option value="Food">Food</option>
                    <option value="Order">Order</option>
                    <option value="Payment">Payment</option>
                    <option value="Feedback">Feedback</option>
                    <option value="Other">Other</option>
                  </select>
                  <p id="error-subject" class="mt-1.5 hidden text-xs font-bold text-red-100"></p>
                </div>

                <!-- Message -->
                <div class="gsap-field">
                  <label for="contact-message" class="block text-sm font-bold text-orange-50">
                    Message <span aria-hidden="true" class="text-orange-200">*</span>
                  </label>
                  <textarea
                    id="contact-message"
                    name="message"
                    rows="5"
                    required
                    placeholder="Tell us about your order, food experience, or feedback..."
                    aria-describedby="error-message"
                    class="cb-input mt-2 w-full resize-y rounded-xl border border-white/25 bg-white/95 px-4 py-3 text-sm font-semibold text-ink placeholder:text-stone-400 focus:border-white focus:bg-white focus:outline-none"
                  ></textarea>
                  <p id="error-message" class="mt-1.5 hidden text-xs font-bold text-red-100"></p>
                </div>

                <!-- Submit Button -->
                <div class="gsap-field pt-1">
                  <button
                    id="contact-submit"
                    type="submit"
                    class="group relative inline-flex w-full items-center justify-center gap-2.5 overflow-hidden rounded-xl bg-ink px-6 py-3.5 text-base font-extrabold text-white shadow-lg transition-colors hover:bg-stone-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-orange-600 disabled:cursor-not-allowed disabled:opacity-80 sm:w-auto"
                  >
                    <span id="send-btn-text">Send Message</span>
                    <span id="send-plane-wrap" class="inline-flex items-center justify-center">
                      <svg
                        id="send-plane-icon"
                        class="h-5 w-5 text-orange-400"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.1"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                      >
                        <path d="M22 2 11 13" />
                        <path d="M22 2 15 22l-4-9-9-4Z" />
                      </svg>
                    </span>
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- ============================================================
       SUCCESS POPUP MODAL (Shown ONLY after PHP confirms delivery)
    ============================================================ -->
    <div
      id="success-modal"
      class="fixed inset-0 z-50 hidden items-center justify-center bg-ink/70 p-4 backdrop-blur-sm"
      role="dialog"
      aria-modal="true"
      aria-labelledby="success-title"
    >
      <div
        id="success-panel"
        class="w-full max-w-md rounded-3xl border border-orange-100 bg-white p-8 text-center shadow-2xl dark:border-white/10 dark:bg-[#251c16]"
      >
        <div class="mx-auto flex h-45 w-50 items-center justify-center">
          <dotlottie-wc
            src="assets/animations/email.lottie"
            autoplay
            loop
            style="width: 150px; height: 170px;"
            aria-hidden="true"
          ></dotlottie-wc>
        </div>
        <h2 id="success-title" class="mt-5 font-display text-2xl font-extrabold text-ink dark:text-stone-100">
          Message Sent Successfully!
        </h2>
        <p class="mt-2.5 text-sm leading-relaxed text-stone-600 dark:text-stone-300">
          Thank you for contacting CampusBite. We'll get back to you soon.
        </p>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-center">
          <button
            id="success-close"
            type="button"
            class="rounded-full bg-brand-gradient px-6 py-3 text-sm font-extrabold text-white shadow-md transition-transform hover:scale-[1.02] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-600"
          >
            Done
          </button>
          <a
            href="index.php"
            class="rounded-full border border-stone-200 px-6 py-3 text-sm font-bold text-ink transition-colors hover:border-orange-300 hover:text-orange-700 dark:border-white/15 dark:text-stone-200"
          >
            Back to Home
          </a>
        </div>
      </div>
    </div>

    <!-- ============================================================
       FOOTER — Reused CampusBite footer
    ============================================================ -->
    <footer id="contact-footer" class="mt-8 overflow-hidden bg-ink text-stone-400">
      <div class="mx-auto max-w-7xl px-4 pb-8 pt-16 sm:px-6 lg:px-8">
        <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr_1.4fr]">
          <!-- Brand -->
          <div>
            <a href="index.php" class="flex items-center gap-2.5" aria-label="CampusBite — home">
              <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-600">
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
              <span class="font-display text-xl font-bold text-white">
                Campus<span class="text-orange-400">Bite</span>
              </span>
            </a>
            <p class="mt-5 max-w-xs text-[15px] leading-relaxed">
              A simple way for college students to order cafeteria food and skip the queue.
            </p>
          </div>

          <!-- Quick Links -->
          <nav aria-label="Quick links">
            <h3 class="font-display text-sm font-extrabold uppercase tracking-[0.15em] text-white">
              Quick Links
            </h3>
            <ul class="mt-5 space-y-3 text-[15px]">
              <li><a href="index.php#home" class="transition-colors hover:text-orange-400">Home</a></li>
              <li><a href="index.php#menu" class="transition-colors hover:text-orange-400">Menu</a></li>
              <li><a href="index.php#how-it-works" class="transition-colors hover:text-orange-400">How It Works</a></li>
              <li><a href="index.php#about" class="transition-colors hover:text-orange-400">About</a></li>
              <li><a href="contact.php" class="font-bold text-orange-400">Contact</a></li>
            </ul>
          </nav>

          <!-- Student links -->
          <nav aria-label="Student links">
            <h3 class="font-display text-sm font-extrabold uppercase tracking-[0.15em] text-white">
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
            <h3 class="font-display text-sm font-extrabold uppercase tracking-[0.15em] text-white">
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
          </div>
        </div>

        <div class="mt-14 flex flex-col items-center gap-4 border-t border-white/10 pt-7 sm:flex-row sm:justify-between">
          <p class="text-sm">© 2026 CampusBite. College Food Ordering System.</p>
          <a href="#main-content" class="inline-flex items-center gap-1.5 text-sm font-bold text-stone-300 transition-colors hover:text-orange-400">
            Back to top
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M12 19V5" />
              <path d="M5 12l7-7 7 7" />
            </svg>
          </a>
        </div>
      </div>
    </footer>

    <!-- dotLottie Web Component for email.lottie -->
    <script src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.6.2/dist/dotlottie-wc.js" type="module"></script>
    <!-- GSAP via CDN (no extra animation libraries) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="js/contact.js"></script>
  </body>
</html>
