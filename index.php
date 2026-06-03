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
    
    'pages/about-pixel-edition.php' => [
        "About $site_name",
        "Why a site named Rules of Board Games covers video games too: because great games share great rules. Meet the team and our approach."
    ],
    
    'pages/game-reviews.php' => [
        "Game Reviews – $site_name",
        "Honest, time-saving reviews with quick pros/cons, performance notes, accessibility callouts, and a clear verdict."
    ],
    
    'pages/gaming-newsroom.php' => [
        "Gaming Newsroom – $site_name",
        "Daily headlines, patch notes, studio moves, and event highlights—just the bits that matter."
    ],
    
    'pages/contact-pixel-edition.php' => [
        "Contact – $site_name",
        "Press keys, review requests, tips, or corrections—reach the Pixel Edition editors here."
    ],
    
    '/legal/privacy-policy.php' => [
        "Privacy Policy – $site_name",
        "How we handle data, cookies, analytics, and newsletter subscriptions—written in plain English."
    ],
    '/legal/terms-of-use.php' => [
        "Terms of Use – $site_name",
        "The rules of the site—content usage, attribution, and community submissions."
    ],
    '/legal/cookie-policy.php' => [
        "Cookie Policy – $site_name",
        "What cookies we set and how to manage them for a smoother experience."
    ],
];

list($title, $description) = $routes[$uri] ?? [
    "$site_name",
    "Explore in-depth reviews, the latest gaming news, practical tutorials, and incredible fan creations — all tailored for players of every experience level."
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
    <link rel="icon" type="image/x-icon" href="images/logo.png" />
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
    <script src="tailwind.js"></script>


</head>
<body>
    <?php
    
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    // Бренд
    $brand_name = 'GameCodex';
   
    $nav = [
        'Home' => 'index.php',
        'About' => 'pages/about-pixel-edition.php',
        'Reviews' => 'pages/game-reviews.php',
        'News' => 'pages/gaming-newsroom.php',
        'Gallery' => 'index.php#gallery',
        'History' => 'index.php#gaming-history',
        'Contact' => 'pages/contact-pixel-edition.php',
    ];
    
    function is_active($href, $uri)
    {
        return rtrim($href, '/') === rtrim($uri, '/') ? 'true' : 'false';
    }
    ?>
    <header class="sticky top-0 z-50 w-full bg-pixel-dark/95 backdrop-blur border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <a href="index.php" class="flex items-center gap-3 group">
                    <img src="images/logo.png" alt="<?= htmlspecialchars($brand_name) ?> Logo"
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
                <a href="#subscribe"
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
<main>
<section class="relative overflow-hidden bg-pixel-dark text-pixel-cream">
    <img src="images/pixel-edition-bg.jpg" alt="Collage of legendary gaming realms and dimensions"
         class="absolute inset-0 size-full object-cover opacity-25" loading="lazy" />
    <div class="absolute inset-0 bg-gradient-to-tr from-pixel-teal/20 via-pixel-green/10 to-pixel-brown/10"></div>
    
    <div class="relative py-12 md:py-16 px-6">
      <div class="mx-auto max-w-3xl text-center">
        <span class="inline-block rounded-full bg-pixel-teal text-pixel-dark text-[11px] font-semibold px-3 py-1 ring-1 ring-black/10">
          Fresh drops every week
        </span>
        
        <h1 class="mt-4 font-display text-3xl md:text-6xl font-extrabold leading-tight">
          Board Game Rules: <span class="text-discovery-red">Pixel Realm Edition</span>
        </h1>
        
        <p class="mt-4 md:mt-5 text-base md:text-xl text-pixel-cream/85 max-w-3xl mx-auto">
          Honest game breakdowns, instant updates, and hand-selected community creations from across the digital multiverse.
          We explore the levels — you choose where to warp next.
        </p>
        
        <div class="mt-8 grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-3xl mx-auto">
          <a href="pages/game-reviews.php"
             class="px-4 py-3 rounded-xl bg-pixel-teal text-pixel-dark font-semibold ring-1 ring-black/10 hover:bg-pixel-green transition">
            Reviews
          </a>
          <a href="pages/gaming-newsroom.php"
             class="px-4 py-3 rounded-xl bg-pixel-green text-pixel-dark font-semibold ring-1 ring-black/10 hover:brightness-110 transition">
            News Hub
          </a>
          <a href="pages/about-pixel-edition.php"
             class="px-4 py-3 rounded-xl border border-white/15 text-pixel-cream/90 hover:bg-white/10 transition">
            About Us
          </a>
          <a href="pages/contact-pixel-edition.php"
             class="px-4 py-3 rounded-xl border border-white/15 text-pixel-cream/90 hover:bg-white/10 transition">
            Get in Touch
          </a>
        </div>
        
        <div class="mt-10 grid grid-cols-2 md:grid-cols-4 gap-4">
          <figure class="overflow-hidden rounded-2xl bg-white/5 border border-white/10">
            <img src="images/posters/pixel-cartographer.jpg" alt="Pixel Cartographer artwork"
                 class="w-full object-cover hover:scale-105 transition" loading="lazy">
            <figcaption class="p-3 text-xs text-pixel-cream/80">Cartographer's Dream</figcaption>
          </figure>
          <figure class="overflow-hidden rounded-2xl bg-white/5 border border-white/10">
            <img src="images/posters/retro-relay.jpg" alt="Retro Relay artwork"
                 class="w-full object-cover hover:scale-105 transition" loading="lazy">
            <figcaption class="p-3 text-xs text-pixel-cream/80">Retro Relay</figcaption>
          </figure>
          <figure class="overflow-hidden rounded-2xl bg-white/5 border border-white/10">
            <img src="images/posters/neon-harbor.jpg" alt="Neon Harbor artwork"
                 class="w-full object-cover hover:scale-105 transition" loading="lazy">
            <figcaption class="p-3 text-xs text-pixel-cream/80">Neon Harbor</figcaption>
          </figure>
          <figure class="overflow-hidden rounded-2xl bg-white/5 border border-white/10">
            <img src="images/posters/skybound-corners.jpg" alt="Skybound Corners artwork"
                 class="w-full object-cover hover:scale-105 transition" loading="lazy">
            <figcaption class="p-3 text-xs text-pixel-cream/80">Skybound Realms</figcaption>
          </figure>
        </div>
      </div>
    </div>
  </section>

  <section class="py-16 bg-pixel-dark">
    <div class="mx-auto max-w-6xl px-4">
      <div class="text-center">
        <span class="inline-flex items-center gap-2 text-pixel-cream/70 text-xs">
          <span class="inline-block h-2 w-2 rounded-full bg-pixel-teal"></span>
          Curated Moments
        </span>
        <h2 class="mt-2 text-3xl md:text-4xl font-display text-discovery-red">Realm Showcase</h2>
        <p class="mt-2 text-pixel-cream/80 max-w-3xl mx-auto">
          Carefully chosen screenshots and concept art — minimal selection, maximum atmosphere. Tap any image to view larger.
        </p>
      </div>

      <div class="mt-10 max-w-3xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-6">
        <figure class="group max-h-[500px] md:col-span-7 rounded-2xl overflow-hidden bg-white/5 border border-white/10 relative">
          <img src="images/gallery/echo-harbor-night.jpg" alt="Silent moonlit docks with glowing lanterns"
               class="w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" loading="lazy">
          <figcaption class="absolute inset-x-0 bottom-0 p-4">
            <span class="inline-block rounded-full bg-pixel-teal text-pixel-dark text-[11px] font-semibold px-2 py-0.5 ring-1 ring-black/10">
              Atmosphere
            </span>
            <div class="mt-2 rounded-xl bg-black/55 backdrop-blur px-3 py-2">
              <div class="text-pixel-cream text-sm">Midnight Quay</div>
              <div class="text-pixel-cream/70 text-xs">Lanterns float, carrying forgotten messages across the water.</div>
            </div>
          </figcaption>
        </figure>

        <div class="md:col-span-5 grid grid-rows-2 gap-6">
          <figure class="group rounded-2xl overflow-hidden bg-white/5 border border-white/10 relative">
            <img src="images/gallery/portal-city-vista.jpg" alt="Violet twilight cityscape with glowing portal towers"
                 class="w-full md:h-full object-cover transition-transform duration-300 group-hover:scale-[1.04]" loading="lazy">
            <figcaption class="absolute left-3 top-3">
              <span class="rounded-full bg-pixel-green text-pixel-dark text-[11px] font-semibold px-2 py-0.5 ring-1 ring-black/10">
                Metropolis
              </span>
            </figcaption>
            <div class="absolute inset-x-0 bottom-0 p-3 text-xs text-pixel-cream/80 bg-gradient-to-t from-black/60 to-transparent">
              Gateway Heights — where the skyline pulses like a loading screen.
            </div>
          </figure>

          <figure class="group rounded-2xl overflow-hidden bg-white/5 border border-white/10 relative">
            <img src="images/gallery/retro-market-street.jpg" alt="Warm neon lights over bustling retro vendor stalls"
                 class="w-full md:h-full object-cover transition-transform duration-300 group-hover:scale-[1.04]" loading="lazy">
            <figcaption class="absolute left-3 top-3">
              <span class="rounded-full bg-pixel-brown text-pixel-cream text-[11px] font-semibold px-2 py-0.5 ring-1 ring-black/10">
                Bazaar
              </span>
            </figcaption>
            <div class="absolute inset-x-0 bottom-0 p-3 text-xs text-pixel-cream/80 bg-gradient-to-t from-black/60 to-transparent">
              Vintage Lane — cartridges, relics, and glowing signs at every corner.
            </div>
          </figure>
        </div>

        <figure class="md:col-span-12 rounded-2xl overflow-hidden bg-white/5 border border-white/10 relative">
          <img src="images/gallery/skyforge-docks.jpg" alt="Airships docked under soft blue twilight"
               class="w-full object-cover transition-transform duration-300 hover:scale-[1.02]" loading="lazy">
          <figcaption class="absolute left-4 bottom-4">
            <span class="rounded-full bg-pixel-teal text-pixel-dark text-[11px] font-semibold px-2 py-0.5 ring-1 ring-black/10">
              Journey
            </span>
            <span class="ml-2 text-pixel-cream text-sm">
              Cloud Dock — calm before the wind carries you onward.
            </span>
          </figcaption>
        </figure>
      </div>

      <div class="mt-8 flex items-center justify-center gap-3">
        <a href="pages/gallery.php"
           class="rounded-full border border-white/20 text-pixel-cream px-4 py-[9px] text-sm hover:bg-white/10 transition">
          View Complete Gallery
        </a>
        <a href="pages/gaming-newsroom.php"
           class="rounded-full bg-pixel-teal text-pixel-dark px-4 py-[9px] text-sm font-semibold ring-1 ring-black/10 hover:bg-pixel-green transition">
          Fresh Updates
        </a>
      </div>
    </div>
  </section>

 <section class="py-16 bg-pixel-cream">
  <div class="mx-auto max-w-6xl px-4">

    <div class="flex items-end justify-between gap-4 mb-8">
      <div>
        <span class="inline-flex items-center gap-2 text-pixel-brown/80 text-xs text-white">
          <span class="inline-block h-2 w-2 rounded-full text-white"></span>
          Editor's Choice
        </span>
        <h2 class="mt-1 text-3xl md:text-4xl font-display text-pixel-teal text-white">Highlight Reviews</h2>
      </div>
      <a href="pages/game-reviews.php" class="text-sm text-discovery-red hover:underline">View all reviews →</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

      <article class="group rounded-2xl overflow-hidden bg-white border border-pixel-brown/20 hover:shadow-lg transition">
        <a href="pages/game-reviews.php" class="block">
          <div class="relative">
            <img src="images/reviews/echo-harbor-cover.jpg" alt="Echo Harbor game artwork"
                 class="w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" loading="lazy">
            <span class="absolute left-3 top-3 rounded-full bg-pixel-green text-pixel-dark text-[11px] font-semibold px-2 py-0.5 ring-1 ring-black/10">
              8.7 / 10
            </span>
          </div>
          <div class="p-5">
            <h3 class="font-display text-xl text-pixel-dark">Echo Harbor</h3>
            <p class="mt-2 text-sm text-pixel-brown">
              Mysterious shores filled with subtle riddles and atmospheric clues that unfold like forgotten letters.
            </p>
            <div class="mt-3 flex flex-wrap gap-2 text-[11px] text-pixel-brown/80">
              <span class="rounded-full border border-pixel-brown/30 px-2 py-1">Narrative</span>
              <span class="rounded-full border border-pixel-brown/30 px-2 py-1">Mystery</span>
              <span class="rounded-full border border-pixel-brown/30 px-2 py-1">7–9h</span>
            </div>
          </div>
        </a>
      </article>

      <article class="group rounded-2xl overflow-hidden bg-white border border-pixel-brown/20 hover:shadow-lg transition">
        <a href="pages/game-reviews.php" class="block">
          <div class="relative">
            <img src="images/reviews/mecha-run-2099-cover.jpg" alt="Mecha Run 2099 gameplay screenshot"
                 class="w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" loading="lazy">
            <span class="absolute left-3 top-3 rounded-full bg-pixel-green text-pixel-dark text-[11px] font-semibold px-2 py-0.5 ring-1 ring-black/10">
              8.2 / 10
            </span>
          </div>
          <div class="p-5">
            <h3 class="font-display text-xl text-pixel-dark">Mecha Run 2099</h3>
            <p class="mt-2 text-sm text-pixel-brown">
              Adrenaline-fueled circuits and precision drifts in a cybernetic world that rewards every perfect turn.
            </p>
            <div class="mt-3 flex flex-wrap gap-2 text-[11px] text-pixel-brown/80">
              <span class="rounded-full border border-pixel-brown/30 px-2 py-1">Action</span>
              <span class="rounded-full border border-pixel-brown/30 px-2 py-1">Racing</span>
              <span class="rounded-full border border-pixel-brown/30 px-2 py-1">Replay Value</span>
            </div>
          </div>
        </a>
      </article>

      <article class="group rounded-2xl overflow-hidden bg-white border border-pixel-brown/20 hover:shadow-lg transition">
        <a href="pages/game-reviews.php" class="block">
          <div class="relative">
            <img src="images/reviews/verdant-saga-cover.jpg" alt="Verdant Saga landscape"
                 class="w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" loading="lazy">
            <span class="absolute left-3 top-3 rounded-full bg-pixel-green text-pixel-dark text-[11px] font-semibold px-2 py-0.5 ring-1 ring-black/10">
              9.2 / 10
            </span>
          </div>
          <div class="p-5">
            <h3 class="font-display text-xl text-pixel-dark">Verdant Saga</h3>
            <p class="mt-2 text-sm text-pixel-brown">
              Lush open fields, heartfelt companions, and a journey woven with quiet moments and memorable melodies.
            </p>
            <div class="mt-3 flex flex-wrap gap-2 text-[11px] text-pixel-brown/80">
              <span class="rounded-full border border-pixel-brown/30 px-2 py-1">Adventure RPG</span>
              <span class="rounded-full border border-pixel-brown/30 px-2 py-1">Open World</span>
              <span class="rounded-full border border-pixel-brown/30 px-2 py-1">Emotional</span>
            </div>
          </div>
        </a>
      </article>

    </div>
  </div>
</section>

<section id="gaming-history" class="bg-pixel-dark text-pixel-cream py-20 border-t border-white/10">
  <div class="mx-auto max-w-5xl px-6">

    <div class="text-center mb-12">
      <h2 class="text-3xl md:text-4xl font-display text-discovery-red mb-3">
        Journey Through Gaming Ages
      </h2>
      <p class="text-pixel-cream/80 max-w-2xl mx-auto">
        From the earliest beeps to seamless virtual realms, every era added new layers to interactive storytelling.
      </p>
    </div>

    <div class="relative border-l border-pixel-cream/10 pl-6 space-y-12">

      <div class="relative pl-6">
        <span class="absolute -left-[10px] top-2 h-3 w-3 rounded-full bg-pixel-teal ring-2 ring-pixel-dark"></span>
        <h3 class="font-display text-xl text-pixel-teal mb-1">The Arcade Dawn (1970s–1980s)</h3>
        <p class="text-pixel-cream/80 leading-relaxed">
          Cabinets glowed in dim rooms, quarters clinked, and high scores became legends shared among strangers.
        </p>
      </div>

      <div class="relative pl-6">
        <span class="absolute -left-[10px] top-2 h-3 w-3 rounded-full bg-pixel-green ring-2 ring-pixel-dark"></span>
        <h3 class="font-display text-xl text-pixel-green mb-1">Console Revolution (1990s)</h3>
        <p class="text-pixel-cream/80 leading-relaxed">
          Games entered homes permanently — cartridges clicked in, epic sagas unfolded on living-room screens, and multiplayer nights were born.
        </p>
      </div>

      <div class="relative pl-6">
        <span class="absolute -left-[10px] top-2 h-3 w-3 rounded-full bg-pixel-brown ring-2 ring-pixel-dark"></span>
        <h3 class="font-display text-xl text-pixel-teal mb-1">The Leap to 3D (2000s)</h3>
        <p class="text-pixel-cream/80 leading-relaxed">
          Worlds gained depth and freedom; cameras swirled around living cities, orchestral scores soared, and immersion deepened.
        </p>
      </div>

      <div class="relative pl-6">
        <span class="absolute -left-[10px] top-2 h-3 w-3 rounded-full bg-discovery-red ring-2 ring-pixel-dark"></span>
        <h3 class="font-display text-xl text-discovery-red mb-1">Indie Wave (2010s)</h3>
        <p class="text-pixel-cream/80 leading-relaxed">
          Creators with small teams delivered bold ideas — intimate stories, artistic risks, and experiences that touched hearts in unexpected ways.
        </p>
      </div>

      <div class="relative pl-6">
        <span class="absolute -left-[10px] top-2 h-3 w-3 rounded-full bg-pixel-teal ring-2 ring-pixel-dark"></span>
        <h3 class="font-display text-xl text-pixel-green mb-1">Connected Future (2020s onward)</h3>
        <p class="text-pixel-cream/80 leading-relaxed">
          Boundaries fade: play anywhere, with anyone, on any device. Communities shape games in real time, turning players into co-authors.
        </p>
      </div>

    </div>

    <div class="mt-14 text-center">
      <p class="text-pixel-cream/70 text-sm max-w-xl mx-auto">
        Here at <span class="text-pixel-teal font-semibold">Pixel Edition</span>, we celebrate this ongoing legacy —  
        every pixel, sound, and story is built on the dreams of those who came before.
      </p>
    </div>

  </div>
</section>

 <?php
// ===== Backend остаётся без изменений =====
$submitted = false;
$error = false;
$errorMsg = '';
$brand = 'GameCodex';
// Простая проверка ботов (honeypot)
$honeypotField = 'nickname';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST[$honeypotField] ?? '')) {
        $error = true;
        $errorMsg = 'Something went wrong. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = true;
            $errorMsg = 'Please enter a valid email address.';
        } else {
            if ($phone !== '') {
                $normalized = preg_replace('~[^\d\+\-\s\(\)]~', '', $phone);
                if ($normalized !== $phone || strlen(preg_replace('~\D~', '', $phone)) < 7) {
                    $error = true;
                    $errorMsg = 'Phone number looks invalid.';
                }
            }
            if (!$error) {
                $data = [
                    'email' => htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
                    'phone' => htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'),
                    'source' => $brand,
                    'ts' => time()
                ];
                $options = [
                    'http' => [
                        'header' => "Content-type: application/json\r\n",
                        'method' => 'POST',
                        'content' => json_encode($data),
                        'timeout' => 5,
                    ],
                ];
                $context = stream_context_create($options);
                // Заглушка API — замени на свой HTTPS endpoint
                $response = @file_get_contents('https://jsonplaceholder.typicode.com/posts', false, $context);
                if ($response !== false) {
                    $submitted = true;
                } else {
                    $error = true;
                    $errorMsg = 'Temporary issue sending your request. Please try again in a moment.';
                }
            }
        }
    }
}
?>
<section id="subscribe" class="relative py-20 bg-pixel-dark bg-space-dots text-pixel-cream">
    <div class="mx-auto max-w-2xl px-4 text-center">
        <div class="mb-8">
            <div class="flex items-center justify-center gap-2 text-pixel-cream/60 text-xs mb-1">
                <span class="inline-block h-2 w-2 rounded-full bg-pixel-teal"></span>
                <span>GameCodex</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-display text-discovery-red mb-3">
                Subscribe for Weekly Highlights
            </h2>
            <p class="text-pixel-cream/80 sm:text-lg leading-relaxed max-w-xl mx-auto">
                Get quick reviews, gaming updates, and one standout fan-art pick — delivered every week.
            </p>
        </div>
        <form method="POST" action="index.php"
            class="relative flex flex-col sm:flex-row items-stretch justify-center gap-3 max-w-xl mx-auto">
            <label class="flex-1">
                <span class="sr-only">Email</span>
                <input type="email" name="email" required placeholder="Enter your email" class="w-full px-5 py-3 rounded-full bg-white text-gray-900 placeholder-gray-500
                      border border-white/20 focus:outline-none focus:ring-2 focus:ring-pixel-teal
                      focus:border-pixel-teal transition text-sm sm:text-base" />
            </label>
            <button type="submit" class="px-6 py-3 rounded-full bg-pixel-teal text-pixel-dark font-semibold text-sm sm:text-base
                     hover:bg-pixel-green ring-1 ring-black/10 transition whitespace-nowrap">
                Subscribe
            </button>
        </form>
        <p class="text-pixel-cream/60 text-xs sm:text-sm mt-4">
            By subscribing, you agree to our
            <a href="legal/privacy-policy.php"
                class="underline underline-offset-4 decoration-pixel-teal/60 hover:text-pixel-cream transition">
                Privacy Policy
            </a>. No spam — just pixel-perfect news.
        </p>
    </div>
    <div class="pointer-events-none absolute -z-10 inset-0 opacity-40" style="background:
         radial-gradient(40% 50% at 20% 80%, rgba(55,150,131,0.18) 0%, rgba(0,0,0,0) 60%),
         radial-gradient(30% 40% at 85% 10%, rgba(92,219,149,0.18) 0%, rgba(0,0,0,0) 60%);">
    </div>
</section>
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
                <a href="legal/cookie-policy.php" class="underline hover:text-powerup transition">Learn more</a>.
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
    'Home' => 'index.php',
    'About' => 'pages/about-pixel-edition.php',
    'Reviews' => 'pages/game-reviews.php',
    'News' => 'pages/gaming-newsroom.php',
    'Gallery' => 'index.php#gallery',
    'History' => 'index.php#gaming-history',
    'Subscribe' => 'index.php#subscribe',
    'Contact' => 'pages/contact-pixel-edition.php',
];
?>
<footer class="relative border-t border-white/10 bg-pixel-dark text-pixel-cream">
    <div class="h-1 w-full bg-gradient-to-r from-pixel-teal via-pixel-green to-pixel-brown/70"></div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-14 pb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 md:gap-12 text-center md:text-left">
            <div class="max-w-xs mx-auto md:mx-0">
                <div class="flex items-center justify-center md:justify-start gap-3 mb-3">
                    <img src="images/logo.png" alt="<?= htmlspecialchars($brand_name) ?> Logo"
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
                    <li><a href="legal/privacy-policy.php"
                            class="text-pixel-cream/80 hover:text-pixel-cream hover:underline underline-offset-4 transition">Privacy
                            Policy</a></li>
                    <li><a href="legal/terms-of-use.php"
                            class="text-pixel-cream/80 hover:text-pixel-cream hover:underline underline-offset-4 transition">Terms
                            of Use</a></li>
                    <li><a href="legal/cookie-policy.php"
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
                <a href="#subscribe"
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