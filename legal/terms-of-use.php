<?php

$domain = 'gamecodex.info';
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$canonical = 'https://' . $domain . $uri;

$site_name = 'GameCodex';

$routes = [
    '/' => [
        "Home – $site_name",
        "Video-game news, clear reviews, gorgeous fan art, and friendly guides. Start your Pixel Edition journey here."
    ],
    
    'about-pixel-edition.php' => [
        "About $site_name",
        "Why a site named Rules of Board Games covers video games too: because great games share great rules. Meet the team and our approach."
    ],
    
    'game-reviews.php' => [
        "Game Reviews – $site_name",
        "Honest, time-saving reviews with quick pros/cons, performance notes, accessibility callouts, and a clear verdict."
    ],
    
    'gaming-newsroom.php' => [
        "Gaming Newsroom – $site_name",
        "Daily headlines, patch notes, studio moves, and event highlights—just the bits that matter."
    ],
    
    'contact-pixel-edition.php' => [
        "Contact – $site_name",
        "Press keys, review requests, tips, or corrections—reach the Pixel Edition editors here."
    ],
    
    'privacy-policy.php' => [
        "Privacy Policy – $site_name",
        "How we handle data, cookies, analytics, and newsletter subscriptions—written in plain English."
    ],
    'terms-of-use.php' => [
        "Terms of Use – $site_name",
        "The rules of the site—content usage, attribution, and community submissions."
    ],
    'cookie-policy.php' => [
        "Cookie Policy – $site_name",
        "What cookies we set and how to manage them for a smoother experience."
    ],
];

list($title, $description) = $routes[$uri] ?? [
    "Terms of Use – $site_name",
    "The rules of the site—content usage, attribution, and community submissions."
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>" />
    <meta name="description" content="<?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?>" />
    <meta name="robots" content="index, follow" />
    <link rel="icon" type="image/x-icon" href="../images/logo.png" />
    <link rel="icon" type="image/x-icon" href="../favicon/favicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=DM+Sans:wght@400;700&family=JetBrains+Mono:wght@400;600&display=swap"
        rel="stylesheet">
    <script src="../tailwind.js"></script>
    
</head>
<body>
    <?php
    
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    // Бренд
    $brand_name = 'GameCodex';
   
    $nav = [
        'Home' => '../index.php',
        'About' => '../pages/about-pixel-edition.php',
        'Reviews' => '../pages/game-reviews.php',
        'News' => '../pages/gaming-newsroom.php',
        'Gallery' => '../index.php#gallery',
        'History' => '../index.php#gaming-history',
        'Contact' => '../pages/contact-pixel-edition.php',
    ];
    
    function is_active($href, $uri)
    {
        return rtrim($href, '/') === rtrim($uri, '/') ? 'true' : 'false';
    }
    ?>
    <header class="sticky top-0 z-50 w-full bg-pixel-dark/95 backdrop-blur border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <a href="../index.php" class="flex items-center gap-3 group">
                    <img src="../images/logo.png" alt="<?= htmlspecialchars($brand_name) ?> Logo"
                        class="h-12 w-auto rounded-md ring-1 ring-white/10" />
                    <div class="leading-tight">
                        <h1 style="font-size:10px; line-height:1"
                            class="font-display text-base sm:text-lg font-semibold tracking-wide text-pixel-cream group-hover:text-pixel-green transition">
                            <?= htmlspecialchars($brand_name) ?>
                        </h1>
                        
                    </div>
                </a>
                <nav class="hidden md:flex items-center gap-1 bg-white/5 rounded-xl p-1 ring-1 ring-white/10">
                    <?php foreach ($nav as $label => $href):
                        $active = is_active($href, $uri) === 'true'; ?>
                        <a href="<?= htmlspecialchars($href) ?>" aria-current="<?= $active ? 'page' : 'false' ?>" class="px-4 py-2 text-sm font-medium rounded-lg transition
             <?= $active
                 ? 'bg-pixel-green text-pixel-dark shadow-sm'
                 : 'text-pixel-cream/80 hover:bg-white/10 hover:text-pixel-cream' ?>">
                            <?= htmlspecialchars($label) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
                <a href="../index.php#subscribe"
                    class="hidden md:inline-flex items-center gap-2 rounded-lg bg-pixel-teal px-4 py-2 text-sm font-semibold text-pixel-dark ring-1 ring-black/10 hover:bg-pixel-green transition">
                    Subscribe
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
                <button id="mobile-toggle" aria-label="Toggle menu" aria-expanded="false"
                    class="md:hidden inline-flex items-center justify-center rounded-lg p-2 text-pixel-cream hover:bg-white/10 ring-1 ring-white/10">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
        <div class="h-1 w-full bg-gradient-to-r from-pixel-teal via-pixel-green to-pixel-brown/70"></div>
        <div id="mobile-menu" class="md:hidden hidden border-t border-white/10 bg-pixel-dark/98 backdrop-blur">
            <nav class="flex flex-col px-6 py-3 space-y-1">
                <?php foreach ($nav as $label => $href):
                    $active = is_active($href, $uri) === 'true'; ?>
                    <a href="<?= htmlspecialchars($href) ?>" aria-current="<?= $active ? 'page' : 'false' ?>" class="px-4 py-2 text-sm rounded-lg transition
           <?= $active
               ? 'bg-pixel-green text-pixel-dark'
               : 'text-pixel-cream/90 hover:bg-white/10 hover:text-pixel-cream' ?>">
                        <?= htmlspecialchars($label) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>
    <script>
        (() => {
            const btn = document.getElementById('mobile-toggle');
            const menu = document.getElementById('mobile-menu');
            if (!btn || !menu) return;
            btn.addEventListener('click', () => {
                const isOpen = !menu.classList.contains('hidden');
                menu.classList.toggle('hidden');
                btn.setAttribute('aria-expanded', String(!isOpen));
            });
        })();
    </script>
<main class="bg-pixel-cream text-pixel-dark py-16 md:py-20 px-6 min-h-screen">
  <div class="max-w-5xl mx-auto space-y-10 md:space-y-12 leading-relaxed text-base md:text-lg font-sans">
    <header class="text-center">
      <span class="inline-flex items-center gap-2 text-pixel-brown/80 text-xs text-white">
        <span class="inline-block h-2 w-2 rounded-full bg-pixel-teal"></span>
        Legal · Terms
      </span>
      <h1 class="mt-2 text-3xl md:text-4xl font-display text-white">
        Terms of Use — <span class="text-discovery-red"><?= htmlspecialchars($site_name) ?></span>
      </h1>
      <p class="mt-3 text-pixel-brown/90 max-w-2xl mx-auto text-white">
        Simple rules to keep our world welcoming for readers, reviewers, and artists — safe, fun, and creative for all.
      </p>
    </header>
    <section class="rounded-3xl border border-pixel-brown/20 bg-white p-6 md:p-8 shadow">
      <p>
        Welcome to <strong><?= htmlspecialchars($site_name) ?></strong>! These Terms act as your
        <em>player’s guide</em> — how to explore our content, what we expect from visitors, and how we protect
        this space for the community.
      </p>
    </section>
    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="rounded-3xl border border-pixel-brown/20 bg-white p-6 md:p-8 shadow">
        <h2 class="flex items-center gap-2 text-xl md:text-2xl font-display border-b border-pixel-brown/20 pb-2">
          <span class="px-3 py-1 text-sm rounded-full bg-pixel-teal/20 text-pixel-teal">1</span>
          Access & Usage
        </h2>
        <p class="mt-3">
          We grant you a personal, non-commercial license to browse and enjoy our site. Play fair, credit fairly,
          and respect the spirit of the community.
        </p>
      </div>
      <div class="rounded-3xl border border-pixel-brown/20 bg-white p-6 md:p-8 shadow">
        <h2 class="flex items-center gap-2 text-xl md:text-2xl font-display border-b border-pixel-brown/20 pb-2">
          <span class="px-3 py-1 text-sm rounded-full bg-pixel-teal/20 text-pixel-teal">2</span>
          Age Guidelines
        </h2>
        <p class="mt-3">
          Content on <?= htmlspecialchars($site_name) ?> is for readers aged 13+. If you’re under 13, please explore
          with a parent or guardian.
        </p>
      </div>
      <div class="md:col-span-2 rounded-3xl border border-pixel-brown/20 bg-white p-6 md:p-8 shadow">
        <h2 class="flex items-center gap-2 text-xl md:text-2xl font-display border-b border-pixel-brown/20 pb-2">
          <span class="px-3 py-1 text-sm rounded-full bg-pixel-teal/20 text-pixel-teal">3</span>
          Community Guidelines
        </h2>
        <ul class="mt-3 space-y-2 list-disc pl-5 marker:text-pixel-brown">
          <li>Be kind. Harassment, hate speech, and toxic behavior are not tolerated.</li>
          <li>No bots, scrapers, or automated harvesting of content or data.</li>
          <li>No exploits or spam. Abuse may result in restrictions or a ban.</li>
        </ul>
      </div>
    </section>
    <section class="rounded-3xl border border-pixel-brown/20 bg-white p-6 md:p-8 shadow">
      <h2 class="flex items-center gap-2 text-xl md:text-2xl font-display border-b border-pixel-brown/20 pb-2">
        <span class="px-3 py-1 text-sm rounded-full bg-pixel-teal/20 text-pixel-teal">4</span>
        Content & Ownership
      </h2>
      <p class="mt-3">
        All original reviews, layouts, and articles belong to <strong><?= htmlspecialchars($site_name) ?></strong>.
        Fan art, screenshots, and tributes remain the property of their creators and are shared under fair use
        to celebrate gaming culture.
      </p>
    </section>
    <section class="rounded-3xl border border-pixel-brown/20 bg-white p-6 md:p-8 shadow">
      <h2 class="flex items-center gap-2 text-xl md:text-2xl font-display border-b border-pixel-brown/20 pb-2">
        <span class="px-3 py-1 text-sm rounded-full bg-pixel-teal/20 text-pixel-teal">5</span>
        Site Updates
      </h2>
      <p class="mt-3">
        Like a live game, features and visuals evolve. By continuing to use the site after changes, you accept the
        updated Terms.
      </p>
    </section>
    <section class="rounded-3xl border border-pixel-brown/20 bg-white p-6 md:p-8 shadow">
      <h2 class="flex items-center gap-2 text-xl md:text-2xl font-display border-b border-pixel-brown/20 pb-2">
        <span class="px-3 py-1 text-sm rounded-full bg-pixel-teal/20 text-pixel-teal">6</span>
        Data & Analytics
      </h2>
      <p class="mt-3">We collect anonymous technical data to keep the site smooth:</p>
      <ul class="mt-2 space-y-2 list-disc pl-5 marker:text-pixel-brown">
        <li>Device, browser, and screen size</li>
        <li>Page performance and load times</li>
        <li>Error tracking and uptime checks</li>
      </ul>
      <p class="mt-3">
        None of this is tied to your identity. Details in our
        <a href="privacy-policy.php" class="text-discovery-red underline hover:opacity-90">Privacy Policy</a>.
      </p>
    </section>
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="rounded-3xl border border-pixel-brown/20 bg-white p-6 md:p-8 shadow">
        <h2 class="flex items-center gap-2 text-xl md:text-2xl font-display border-b border-pixel-brown/20 pb-2">
          <span class="px-3 py-1 text-sm rounded-full bg-pixel-teal/20 text-pixel-teal">7</span>
          Enforcement
        </h2>
        <p class="mt-3">
          Violations (abuse, scraping, exploits) can lead to content removal, access limits, or bans.
        </p>
      </div>
      <div class="rounded-3xl border border-pixel-brown/20 bg-white p-6 md:p-8 shadow">
        <h2 class="flex items-center gap-2 text-xl md:text-2xl font-display border-b border-pixel-brown/20 pb-2">
          <span class="px-3 py-1 text-sm rounded-full bg-pixel-teal/20 text-pixel-teal">8</span>
          Disclaimer
        </h2>
        <p class="mt-3">
          <?= htmlspecialchars($site_name) ?> is provided “as is.” We strive for accuracy and uptime but can’t guarantee
          an error-free experience.
        </p>
      </div>
      <div class="rounded-3xl border border-pixel-brown/20 bg-white p-6 md:p-8 shadow">
        <h2 class="flex items-center gap-2 text-xl md:text-2xl font-display border-b border-pixel-brown/20 pb-2">
          <span class="px-3 py-1 text-sm rounded-full bg-pixel-teal/20 text-pixel-teal">9</span>
          Governing Law
        </h2>
        <p class="mt-3">
          These Terms are governed by applicable laws in your region. Disputes are handled by competent local courts,
          unless required otherwise.
        </p>
      </div>
    </section>
    <section class="rounded-3xl border-2 border-pixel-teal bg-white/80 backdrop-blur p-6 md:p-8 shadow">
      <h2 class="flex items-center gap-2 text-xl md:text-2xl font-display border-b border-pixel-brown/20 pb-2">
        <span class="px-3 py-1 text-sm rounded-full bg-pixel-teal/20 text-pixel-teal">10</span>
        Contact Us
      </h2>
      <p class="mt-3">
        Questions about these Terms? Write us:
        <a href="mailto:contact@<?= htmlspecialchars($domain) ?>" class="text-discovery-red underline hover:opacity-90">
          contact@<?= htmlspecialchars($domain) ?>
        </a>
      </p>
    </section>
    <footer class="text-sm mt-8 text-center text-pixel-brown/80 border-t border-pixel-brown/20 pt-6 text-white">
      Last updated: <?= date('F Y') ?> · Related:
      <a href="privacy-policy.php" class="underline hover:text-discovery-red">Privacy Policy</a> ·
      <a href="cookie-policy.php" class="underline hover:text-discovery-red">Cookie Policy</a>
    </footer>
  </div>
</main>
<div id="cookieBar" class="fixed bottom-4 inset-x-4 md:inset-x-20 z-[60] max-w-[1100px] mx-auto
            bg-base/95 backdrop-blur-md text-hud-glow rounded-3xl border border-portal shadow-portalGlow
            px-6 py-6 md:px-8 md:py-7
            opacity-0 pointer-events-none transition-opacity duration-500">
    <div class="flex flex-col md:flex-row md:items-center gap-5">
        <div class="flex-1">
            <strong class="block font-heading text-xl md:text-2xl text-portal">
                🍪 Cookies for the Journey
            </strong>
            <p class="mt-1 text-sm md:text-base text-hud-200 leading-relaxed">
                We use cookies to keep pages fast, fix bugs, and remember what you like across the game world.
                <a href="cookie-policy.php" class="underline hover:text-powerup transition">Learn more</a>.
            </p>
        </div>
        <div class="flex items-center gap-3 md:gap-4 shrink-0">
            <button type="button" id="cookieAccept" class="px-5 py-3 rounded-pill bg-quest text-hud-900 font-heading text-sm md:text-base
                     hover:bg-quest-light shadow-lootGlow transition">
                Accept
            </button>
            <button type="button" id="cookieDecline" class="px-5 py-3 rounded-pill border border-hud-200 text-hud-200 font-heading text-sm md:text-base
                     hover:border-portal hover:text-portal transition">
                Decline
            </button>
        </div>
    </div>
</div>
<script>
    (function () {
        const NAME = 'cookieConsent';
        const DAYS = 30;
        const bar = document.getElementById('cookieBar');
        const btnAccept = document.getElementById('cookieAccept');
        const btnDecline = document.getElementById('cookieDecline');
        function setCookie(name, value, days) {
            const expires = new Date(Date.now() + days * 864e5).toUTCString();
            const secure = location.protocol === 'https:' ? '; Secure' : '';
            document.cookie = `${name}=${encodeURIComponent(value)}; expires=${expires}; path=/; SameSite=Lax${secure}`;
        }
        function getCookie(name) {
            return document.cookie.split('; ').find(r => r.startsWith(name + '='))?.split('=')[1];
        }
        function showBar() {
            bar.style.opacity = '1';
            bar.style.pointerEvents = 'auto';
        }
        function hideBar() {
            bar.style.opacity = '0';
            bar.style.pointerEvents = 'none';
        }
        // Respect reduced motion
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            bar.style.transition = 'none';
        }
        btnAccept.addEventListener('click', () => {
            setCookie(NAME, JSON.stringify({ accepted: true, ts: Date.now() }), DAYS);
            hideBar();
        });
        btnDecline.addEventListener('click', () => {
            hideBar();
        });
        // Показ при отсутствии решения
        document.addEventListener('DOMContentLoaded', () => {
            const hasDecision = !!getCookie(NAME);
            if (!hasDecision) showBar();
        });
    })();
</script>
<?php
// Бренд + навигация (совпадает с сайтом)
$brand_name = $brand_name ?? 'GameCodex';
$nav = [
    'Home' => '../index.php',
    'About' => '../pages/about-pixel-edition.php',
    'Reviews' => '../pages/game-reviews.php',
    'News' => '../pages/gaming-newsroom.php',
    'Gallery' => '../index.php#gallery',
    'History' => '../index.php#gaming-history',
    'Subscribe' => '../index.php#subscribe',
    'Contact' => '../pages/contact-pixel-edition.php',
];
?>
<footer class="relative border-t border-white/10 bg-pixel-dark text-pixel-cream">
    <div class="h-1 w-full bg-gradient-to-r from-pixel-teal via-pixel-green to-pixel-brown/70"></div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-14 pb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 md:gap-12 text-center md:text-left">
            <div class="max-w-xs mx-auto md:mx-0">
                <div class="flex items-center justify-center md:justify-start gap-3 mb-3">
                    <img src="../images/logo.png" alt="<?= htmlspecialchars($brand_name) ?> Logo"
                        class="h-10 w-auto rounded-md ring-1 ring-white/10">
                    <h2 class="font-display text-xl sm:text-2xl font-semibold tracking-wide">
                        <?= htmlspecialchars($brand_name) ?>
                    </h2>
                </div>
                <p class="text-sm text-pixel-cream/70 leading-relaxed">
                    Clean reviews, quick news, and curated fan art from the video-game multiverse.
                </p>
            </div>
            <div>
                <h3 class="font-display text-lg mb-4 inline-flex items-center gap-2">
                    Navigation
                    <span class="h-1 w-14 bg-pixel-teal/70 rounded"></span>
                </h3>
                <ul class="space-y-3 text-sm">
                    <?php foreach ($nav as $label => $href): ?>
                        <li>
                            <a href="<?= htmlspecialchars($href) ?>"
                                class="text-pixel-cream/80 hover:text-pixel-cream hover:underline underline-offset-4 transition">
                                <?= htmlspecialchars($label) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div>
                <h3 class="font-display text-lg mb-4 inline-flex items-center gap-2">
                    Legal
                    <span class="h-1 w-14 bg-pixel-teal/70 rounded"></span>
                </h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="privacy-policy.php"
                            class="text-pixel-cream/80 hover:text-pixel-cream hover:underline underline-offset-4 transition">Privacy
                            Policy</a></li>
                    <li><a href="terms-of-use.php"
                            class="text-pixel-cream/80 hover:text-pixel-cream hover:underline underline-offset-4 transition">Terms
                            of Use</a></li>
                    <li><a href="cookie-policy.php"
                            class="text-pixel-cream/80 hover:text-pixel-cream hover:underline underline-offset-4 transition">Cookie
                            Policy</a></li>
                </ul>
            </div>
            <div class="max-w-xs mx-auto md:mx-0">
                <h3 class="font-display text-lg mb-4 inline-flex items-center gap-2">
                    Newsletter
                    <span class="h-1 w-14 bg-pixel-teal/70 rounded"></span>
                </h3>
                <p class="text-sm text-pixel-cream/70 mb-4">
                    Weekly picks: 5-minute brief, 2 must-play reviews, 1 fan-art spotlight.
                </p>
                <a href="../index.php#subscribe"
                    class="inline-flex items-center gap-2 rounded-lg bg-pixel-teal px-4 py-2 text-sm font-semibold text-pixel-dark ring-1 ring-black/10 hover:bg-pixel-green transition">
                    Subscribe
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>
        <div class="mt-12 border-t border-white/10 pt-6 text-center text-xs text-pixel-cream/60 select-none">
            &copy; <?= date('Y') ?> <?= htmlspecialchars($brand_name) ?>. Powered by quests & pixels. All rights
            reserved.
        </div>
    </div>
</footer>
<script>
    AOS.init();
</script>
</body>
</html>