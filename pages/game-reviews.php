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
    "Game Reviews – $site_name",
"Concise, respectful reviews with clear pros and cons, performance insights, accessibility notes, and a verdict you can rely on."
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
        'About' => 'about-pixel-edition.php',
        'Reviews' => 'game-reviews.php',
        'News' => 'gaming-newsroom.php',
        'Gallery' => '../index.php#gallery',
        'History' => '../index.php#gaming-history',
        'Contact' => 'contact-pixel-edition.php',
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
  <section id="reviews" class="bg-pixel-cream text-pixel-dark py-20 px-6">
    <div class="mx-auto max-w-6xl">
      <div class="text-center mb-12">
        <h2 class="font-display text-3xl md:text-4xl font-extrabold text-discovery-red">
          Pixel Edition — Editor’s Picks
        </h2>
        <p class="mt-3 text-pixel-brown max-w-2xl mx-auto text-white">
  Honest, time-saving reviews with quick pros and cons, clear pacing notes, accessibility callouts, and a verdict that tells you exactly whether a game fits your kind of evening.
</p>

      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <article class="rounded-2xl overflow-hidden bg-white border border-pixel-brown/20 hover:shadow-lg transition">
          <a href="game-reviews.php#echo-harbor" class="block group">
            <img src="../images/reviews/echo-harbor-cover.jpg" alt="Echo Harbor — poster"
              class="w-full object-cover group-hover:scale-[1.02] transition" loading="lazy">
            <div class="p-6">
              <div class="flex items-center justify-between gap-3">
                <h3 class="font-display text-xl text-pixel-dark">Echo Harbor</h3>
                <span
                  class="px-3 py-1 rounded-full bg-pixel-green text-pixel-dark text-xs font-semibold ring-1 ring-black/10">
                  8.5 / 10
                </span>
              </div>
              <p class="mt-1 text-[11px] uppercase tracking-wide text-pixel-brown/80">Game Review</p>
             <p class="mt-2 text-pixel-brown">
  A quiet coastal tale of drifting notes, warm lantern paths, and puzzles that sort memories like gentle tides.
</p>

              <div class="mt-3 flex flex-wrap gap-2">
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Adventure</span>
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Puzzle</span>
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Cozy</span>
              </div>
              <div class="mt-5 flex gap-2">
                <a href="game-reviews.php#echo-harbor"
                  class="flex-1 text-center px-4 py-2 rounded-full bg-pixel-teal text-pixel-dark font-semibold ring-1 ring-black/10 hover:bg-pixel-green transition">
                  Read Review
                </a>
                <a href="../images/reviews/echo-harbor-cover.jpg" target="_blank" rel="noopener"
                  class="px-4 py-2 rounded-full border border-pixel-brown/30 text-pixel-dark hover:bg-pixel-cream/70 transition">
                  View Poster
                </a>
              </div>
            </div>
          </a>
        </article>
        <article class="rounded-2xl overflow-hidden bg-white border border-pixel-brown/20 hover:shadow-lg transition">
          <a href="game-reviews.php#mecha-run-2099" class="block group">
            <img src="../images/reviews/mecha-run-2099-cover.jpg" alt="Mecha Run 2099 — poster"
              class="w-full object-cover group-hover:scale-[1.02] transition" loading="lazy">
            <div class="p-6">
              <div class="flex items-center justify-between gap-3">
                <h3 class="font-display text-xl text-pixel-dark">Mecha Run 2099</h3>
                <span
                  class="px-3 py-1 rounded-full bg-pixel-green text-pixel-dark text-xs font-semibold ring-1 ring-black/10">8.0
                  / 10</span>
              </div>
              <p class="mt-1 text-[11px] uppercase tracking-wide text-pixel-brown/80">Game Review</p>
             <p class="mt-2 text-pixel-brown">
  Neon straights, crunchy impacts, and scoreboards that pull you back in for just “one more sprint”.
</p>

              <div class="mt-3 flex flex-wrap gap-2">
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Arcade</span>
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Racing</span>
                <span class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Time
                  Trials</span>
              </div>
              <div class="mt-5 flex gap-2">
                <a href="game-reviews.php#mecha-run-2099"
                  class="flex-1 text-center px-4 py-2 rounded-full bg-pixel-teal text-pixel-dark font-semibold ring-1 ring-black/10 hover:bg-pixel-green transition">
                  Read Review
                </a>
                <a href="../images/reviews/mecha-run-2099-cover.jpg" target="_blank" rel="noopener"
                  class="px-4 py-2 rounded-full border border-pixel-brown/30 text-pixel-dark hover:bg-pixel-cream/70 transition">
                  View Poster
                </a>
              </div>
            </div>
          </a>
        </article>
        <article class="rounded-2xl overflow-hidden bg-white border border-pixel-brown/20 hover:shadow-lg transition">
          <a href="game-reviews.php#verdant-saga" class="block group">
            <img src="../images/reviews/verdant-saga-cover.jpg" alt="Verdant Saga — poster"
              class="w-full object-cover group-hover:scale-[1.02] transition" loading="lazy">
            <div class="p-6">
              <div class="flex items-center justify-between gap-3">
                <h3 class="font-display text-xl text-pixel-dark">Verdant Saga</h3>
                <span
                  class="px-3 py-1 rounded-full bg-pixel-green text-pixel-dark text-xs font-semibold ring-1 ring-black/10">9.0
                  / 10</span>
              </div>
              <p class="mt-1 text-[11px] uppercase tracking-wide text-pixel-brown/80">Game Review</p>
             <p class="mt-2 text-pixel-brown">
  Brush-stroke meadows, kindhearted allies, and quests that unfold with the calm of evening storytelling.
</p>

              <div class="mt-3 flex flex-wrap gap-2">
                <span class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">RPG</span>
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Exploration</span>
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Relaxed</span>
              </div>
              <div class="mt-5 flex gap-2">
                <a href="game-reviews.php#verdant-saga"
                  class="flex-1 text-center px-4 py-2 rounded-full bg-pixel-teal text-pixel-dark font-semibold ring-1 ring-black/10 hover:bg-pixel-green transition">
                  Read Review
                </a>
                <a href="../images/reviews/verdant-saga-cover.jpg" target="_blank" rel="noopener"
                  class="px-4 py-2 rounded-full border border-pixel-brown/30 text-pixel-dark hover:bg-pixel-cream/70 transition">
                  View Poster
                </a>
              </div>
            </div>
          </a>
        </article>
        <article class="rounded-2xl overflow-hidden bg-white border border-pixel-brown/20 hover:shadow-lg transition">
          <a href="game-reviews.php#neon-portal" class="block group">
            <img src="../images/reviews/neon-portal-cover.jpg" alt="Neon Portal — poster"
              class="w-full object-cover group-hover:scale-[1.02] transition" loading="lazy">
            <div class="p-6">
              <div class="flex items-center justify-between gap-3">
                <h3 class="font-display text-xl text-pixel-dark">Neon Portal</h3>
                <span
                  class="px-3 py-1 rounded-full bg-pixel-green text-pixel-dark text-xs font-semibold ring-1 ring-black/10">7.8
                  / 10</span>
              </div>
              <p class="mt-1 text-[11px] uppercase tracking-wide text-pixel-brown/80">Game Review</p>
             <p class="mt-2 text-pixel-brown">
  Partner puzzles with playful twists — every solved room glows with that unmistakable “oh, that’s clever”.
</p>

              <div class="mt-3 flex flex-wrap gap-2">
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Puzzle</span>
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Co-op</span>
              </div>
              <div class="mt-5 flex gap-2">
                <a href="game-reviews.php#neon-portal"
                  class="flex-1 text-center px-4 py-2 rounded-full bg-pixel-teal text-pixel-dark font-semibold ring-1 ring-black/10 hover:bg-pixel-green transition">
                  Read Review
                </a>
                <a href="../images/reviews/neon-portal-cover.jpg" target="_blank" rel="noopener"
                  class="px-4 py-2 rounded-full border border-pixel-brown/30 text-pixel-dark hover:bg-pixel-cream/70 transition">
                  View Poster
                </a>
              </div>
            </div>
          </a>
        </article>
        <article class="rounded-2xl overflow-hidden bg-white border border-pixel-brown/20 hover:shadow-lg transition">
          <a href="game-reviews.php#skybound-cartographer" class="block group">
            <img src="../images/reviews/skybound-cartographer-cover.jpg" alt="Skybound Cartographer — poster"
              class="w-full object-cover group-hover:scale-[1.02] transition" loading="lazy">
            <div class="p-6">
              <div class="flex items-center justify-between gap-3">
                <h3 class="font-display text-xl text-pixel-dark">Skybound Cartographer</h3>
                <span
                  class="px-3 py-1 rounded-full bg-pixel-green text-pixel-dark text-xs font-semibold ring-1 ring-black/10">8.2
                  / 10</span>
              </div>
              <p class="mt-1 text-[11px] uppercase tracking-wide text-pixel-brown/80">Game Review</p>
             <p class="mt-2 text-pixel-brown">
  Drift among airborne islands with a sketchbook in hand; exploration becomes reflection as winds shape your route.
</p>

              <div class="mt-3 flex flex-wrap gap-2">
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Exploration</span>
                <span class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Sim</span>
              </div>
              <div class="mt-5 flex gap-2">
                <a href="game-reviews.php#skybound-cartographer"
                  class="flex-1 text-center px-4 py-2 rounded-full bg-pixel-teal text-pixel-dark font-semibold ring-1 ring-black/10 hover:bg-pixel-green transition">
                  Read Review
                </a>
                <a href="../images/reviews/skybound-cartographer-cover.jpg" target="_blank" rel="noopener"
                  class="px-4 py-2 rounded-full border border-pixel-brown/30 text-pixel-dark hover:bg-pixel-cream/70 transition">
                  View Poster
                </a>
              </div>
            </div>
          </a>
        </article>
        <article class="rounded-2xl overflow-hidden bg-white border border-pixel-brown/20 hover:shadow-lg transition">
          <a href="game-reviews.php#frostbite-alley" class="block group">
            <img src="../images/reviews/frostbite-alley-cover.jpg" alt="Frostbite Alley — poster"
              class="w-full object-cover group-hover:scale-[1.02] transition" loading="lazy">
            <div class="p-6">
              <div class="flex items-center justify-between gap-3">
                <h3 class="font-display text-xl text-pixel-dark">Frostbite Alley</h3>
                <span
                  class="px-3 py-1 rounded-full bg-pixel-green text-pixel-dark text-xs font-semibold ring-1 ring-black/10">7.6
                  / 10</span>
              </div>
              <p class="mt-1 text-[11px] uppercase tracking-wide text-pixel-brown/80">Game Review</p>
             <p class="mt-2 text-pixel-brown">
  A frozen gauntlet of choices — share warmth with strangers or chase survival through storm-bitten paths.
</p>

              <div class="mt-3 flex flex-wrap gap-2">
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Survival</span>
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Roguelite</span>
              </div>
              <div class="mt-5 flex gap-2">
                <a href="game-reviews.php#frostbite-alley"
                  class="flex-1 text-center px-4 py-2 rounded-full bg-pixel-teal text-pixel-dark font-semibold ring-1 ring-black/10 hover:bg-pixel-green transition">
                  Read Review
                </a>
                <a href="../images/reviews/frostbite-alley-cover.jpg" target="_blank" rel="noopener"
                  class="px-4 py-2 rounded-full border border-pixel-brown/30 text-pixel-dark hover:bg-pixel-cream/70 transition">
                  View Poster
                </a>
              </div>
            </div>
          </a>
        </article>
        <article class="rounded-2xl overflow-hidden bg-white border border-pixel-brown/20 hover:shadow-lg transition">
          <a href="game-reviews.php#clockwork-caravan" class="block group">
            <img src="../images/reviews/clockwork-caravan-cover.jpg" alt="Clockwork Caravan — poster"
              class="w-full object-cover group-hover:scale-[1.02] transition" loading="lazy">
            <div class="p-6">
              <div class="flex items-center justify-between gap-3">
                <h3 class="font-display text-xl text-pixel-dark">Clockwork Caravan</h3>
                <span
                  class="px-3 py-1 rounded-full bg-pixel-green text-pixel-dark text-xs font-semibold ring-1 ring-black/10">8.1
                  / 10</span>
              </div>
              <p class="mt-1 text-[11px] uppercase tracking-wide text-pixel-brown/80">Game Review</p>
              <p class="mt-2 text-pixel-brown">
  Brass routes, small-town tensions, and a trading rhythm where every decision nudges the story of your convoy.
</p>

              <div class="mt-3 flex flex-wrap gap-2">
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Strategy</span>
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Sandbox</span>
              </div>
              <div class="mt-5 flex gap-2">
                <a href="game-reviews.php#clockwork-caravan"
                  class="flex-1 text-center px-4 py-2 rounded-full bg-pixel-teal text-pixel-dark font-semibold ring-1 ring-black/10 hover:bg-pixel-green transition">
                  Read Review
                </a>
                <a href="../images/reviews/clockwork-caravan-cover.jpg" target="_blank" rel="noopener"
                  class="px-4 py-2 rounded-full border border-pixel-brown/30 text-pixel-dark hover:bg-pixel-cream/70 transition">
                  View Poster
                </a>
              </div>
            </div>
          </a>
        </article>
        <article class="rounded-2xl overflow-hidden bg-white border border-pixel-brown/20 hover:shadow-lg transition">
          <a href="game-reviews.php#starling-comet-train" class="block group">
            <img src="../images/reviews/starling-comet-train-cover.jpg" alt="Starling & the Comet Train — poster"
              class="w-full object-cover group-hover:scale-[1.02] transition" loading="lazy">
            <div class="p-6">
              <div class="flex items-center justify-between gap-3">
                <h3 class="font-display text-xl text-pixel-dark">Starling & the Comet Train</h3>
                <span
                  class="px-3 py-1 rounded-full bg-pixel-green text-pixel-dark text-xs font-semibold ring-1 ring-black/10">8.7
                  / 10</span>
              </div>
              <p class="mt-1 text-[11px] uppercase tracking-wide text-pixel-brown/80">Game Review</p>
            <p class="mt-2 text-pixel-brown">
  A melodic journey on rails: switch tracks, gather stardust, and uncover a soft-spoken family mystery.
</p>

              <div class="mt-3 flex flex-wrap gap-2">
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Rhythm</span>
                <span
                  class="px-2 py-1 text-xs rounded-full border border-pixel-brown/30 text-pixel-brown/90">Narrative</span>
              </div>
              <div class="mt-5 flex gap-2">
                <a href="game-reviews.php#starling-comet-train"
                  class="flex-1 text-center px-4 py-2 rounded-full bg-pixel-teal text-pixel-dark font-semibold ring-1 ring-black/10 hover:bg-pixel-green transition">
                  Read Review
                </a>
                <a href="../images/reviews/starling-comet-train-cover.jpg" target="_blank" rel="noopener"
                  class="px-4 py-2 rounded-full border border-pixel-brown/30 text-pixel-dark hover:bg-pixel-cream/70 transition">
                  View Poster
                </a>
              </div>
            </div>
          </a>
        </article>
      </div>
      <div class="mt-10 text-center">
        <a href="game-reviews.php"
          class="inline-flex items-center gap-2 rounded-full bg-pixel-teal px-5 py-3 text-sm font-semibold text-pixel-dark ring-1 ring-black/10 hover:bg-pixel-green transition">
          See all reviews
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
          </svg>
        </a>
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
        <form method="POST" action="../index.php"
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
            <a href="../legal/privacy-policy.php"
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
                <a href="../legal/cookie-policy.php" class="underline hover:text-powerup transition">Learn more</a>.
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
    'About' => 'about-pixel-edition.php',
    'Reviews' => 'game-reviews.php',
    'News' => 'gaming-newsroom.php',
    'Gallery' => '../index.php#gallery',
    'History' => '../index.php#gaming-history',
    'Subscribe' => '../index.php#subscribe',
    'Contact' => 'contact-pixel-edition.php',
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
                    <li><a href="../legal/privacy-policy.php"
                            class="text-pixel-cream/80 hover:text-pixel-cream hover:underline underline-offset-4 transition">Privacy
                            Policy</a></li>
                    <li><a href="../legal/terms-of-use.php"
                            class="text-pixel-cream/80 hover:text-pixel-cream hover:underline underline-offset-4 transition">Terms
                            of Use</a></li>
                    <li><a href="../legal/cookie-policy.php"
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