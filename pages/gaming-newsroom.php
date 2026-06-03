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
    "Gaming Newsroom – $site_name",
    "Fresh updates, crucial patch details, studio changes, and notable events — just the news that really counts."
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
<main class="bg-pixel-cream text-pixel-dark">
  <div class="h-1 w-full bg-gradient-to-r from-pixel-teal via-pixel-green to-pixel-brown/70"></div>
  <section class="px-6 pt-14 pb-6">
  <div class="mx-auto max-w-6xl text-center">
    <div class="inline-flex items-center gap-2 text-pixel-brown/80 text-xs mb-2">
      <span class="inline-block h-2 w-2 rounded-full bg-pixel-teal text-white"></span>
      <span class="text-white">GameCodex</span>
    </div>
    <h1 class="font-display text-3xl md:text-4xl font-extrabold text-discovery-red">Gaming Newsroom</h1>
    <p class="mt-3 text-pixel-brown max-w-2xl mx-auto text-white">
      Daily headlines, quick patch recaps, studio shifts, and event highlights — clean, focused, noise-free.
    </p>
    <nav id="newsFilters" class="mt-6 inline-flex flex-wrap justify-center gap-2">
      <button data-filter="all"
        class="rounded-full border border-pixel-brown/30 px-3 py-1 text-xs hover:bg-white transition text-white">All</button>
      <button data-filter="Headlines"
        class="rounded-full border border-pixel-brown/30 px-3 py-1 text-xs hover:bg-white transition text-white">Headlines</button>
      <button data-filter="Updates"
        class="rounded-full border border-pixel-brown/30 px-3 py-1 text-xs hover:bg-white transition text-white">Updates</button>
      <button data-filter="Events"
        class="rounded-full border border-pixel-brown/30 px-3 py-1 text-xs hover:bg-white transition text-white">Events</button>
      <button data-filter="Patches"
        class="rounded-full border border-pixel-brown/30 px-3 py-1 text-xs hover:bg-white transition text-white">Patches</button>
    </nav>
  </div>
</section>

  <section class="px-6 pb-20">
    <div id="newsGrid" class="mx-auto max-w-6xl grid grid-cols-1 md:grid-cols-3 gap-8"></div>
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
                <span text-white>GameCodex</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-display text-discovery-red mb-3 text-white">
                Subscribe for Weekly Highlights
            </h2>
            <p class="text-pixel-cream/80 sm:text-lg leading-relaxed max-w-xl mx-auto text-white">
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
                     hover:bg-pixel-green ring-1 ring-black/10 transition whitespace-nowrap text-white">
                Subscribe
            </button>
        </form>
        <p class="text-pixel-cream/60 text-xs sm:text-sm mt-4 text-white" >
            By subscribing, you agree to our
            <a href="../legal/privacy-policy.php"
                class="underline underline-offset-4 decoration-pixel-teal/60 hover:text-pixel-cream transition text-white">
                Privacy Policy
            </a>. No spam — just pixel-perfect news.
        </p>
    </div>
    <div class="pointer-events-none absolute -z-10 inset-0 opacity-40" style="background:
         radial-gradient(40% 50% at 20% 80%, rgba(55,150,131,0.18) 0%, rgba(0,0,0,0) 60%),
         radial-gradient(30% 40% at 85% 10%, rgba(92,219,149,0.18) 0%, rgba(0,0,0,0) 60%);">
    </div>
</section>
  <div id="newsModal" class="fixed inset-0 z-[70] hidden" aria-hidden="true">
    <div class="absolute inset-0 bg-black/60"></div>
    <div
      class="relative mx-auto max-w-3xl w-[92%] md:w-[80%] lg:w-[60%] mt-10 md:mt-20 rounded-2xl overflow-hidden bg-white text-pixel-dark">
      <div class="flex items-start justify-between gap-4 px-5 py-4 border-b border-pixel-brown/20 bg-pixel-cream">
        <div>
          <div id="modalCategory"
            class="inline-block text-[11px] rounded-full border border-pixel-brown/30 px-2 py-0.5 text-pixel-brown/80">
          </div>
          <h3 id="modalTitle" class="mt-2 font-display text-xl md:text-2xl"></h3>
          <p id="modalMeta" class="mt-1 text-xs text-pixel-brown/80"></p>
        </div>
        <button id="modalClose" class="rounded-full p-2 text-pixel-dark/80 hover:bg-pixel-cream/70" aria-label="Close">
          ✕
        </button>
      </div>
      <img id="modalImage" src="" alt="" class="w-full max-h-[340px] object-cover">
      <div class="px-5 py-5">
        <p id="modalDeck" class="text-pixel-brown mb-3"></p>
        <div id="modalBody" class="prose prose-sm max-w-none">
        </div>
        <div id="modalTags" class="mt-5 flex flex-wrap gap-2 text-[11px] text-pixel-brown/90"></div>
        <div class="mt-6 flex items-center gap-2">
          <a id="modalPoster" href="#" target="_blank" rel="noopener"
            class="inline-flex items-center justify-center rounded-full border border-pixel-brown/30 px-4 py-2 text-sm hover:bg-pixel-cream/70 transition">
            View Poster
          </a>
          <button id="modalCloseBottom"
            class="ml-auto inline-flex items-center justify-center rounded-full bg-pixel-teal px-4 py-2 text-sm font-semibold text-pixel-dark ring-1 ring-black/10 hover:bg-pixel-green transition">
            Close
          </button>
        </div>
      </div>
    </div>
  </div>
</main>
<script>
  const NEWS = [
    {
      id: "nebula-loom",
      title: "Nebula Loom: The Star-Weaving RPG Shines Bright",
      deck: "Forge celestial armor by stitching constellations and weaving star-dust into your skill fabric.",
      body: [
        "Nebula Loom unfolds within a breathing observatory where each thread is a spell and each constellation a path. Gather comet fragments and refine luminous ‘star threads’ to tailor your equipment.",
        "Every crafted piece carries its own cosmic logic: ‘Orion Knot’ grants teleport dashes, while ‘Siren Weft’ boosts resonance fields during co-op play.",
        "Navigation redefines the map — instead of roads, you draw ‘sky paths’ between constellations to reveal new shortcuts and secret nodes.",
        "Invite friends to participate in ‘guest stitches,’ temporarily binding their skills into your fabric for cooperative boosts."
      ],
      img: "../images/newsroom/nebula-loom.jpg",
      poster: "../images/newsroom/nebula-loom.jpg",
      category: "Headlines",
      tags: ["RPG", "Crafting", "Co-op"],
      dateOffsetMonths: 1
    },
    {
      id: "quiet-protocol",
      title: "Quiet Protocol: When Silence Fights Back",
      deck: "A stealth-horror experiment where every sound you make becomes your greatest enemy.",
      body: [
        "Quiet Protocol redefines horror through precision silence. Each click, breath, and door creak drains your ‘tension bar,’ awakening unseen entities lurking in the static corridors.",
        "Electricity pulses intermittently — move only during hum cycles to stay hidden. It’s a chilling dance between fear and rhythm.",
        "The latest patch introduces audio visualization overlays, haptic cues, and subtitle waveforms for accessibility without diluting suspense."
      ],
      img: "../images/newsroom/hush-labs-awakening.jpg",
      poster: "../images/newsroom/hush-labs-awakening.jpg",
      category: "Features",
      tags: ["Horror", "Stealth", "Experimental"],
      dateOffsetMonths: 2
    },
    {
      id: "sentinel-skyline",
      title: "Sentinel Skyline: Blueprint the Hero Within",
      deck: "Mix gadgets, power signatures, and patrol plans in a metropolis that learns from you.",
      body: [
        "In Sentinel Skyline, the city itself remembers your routes — every rescue, failure, and shortcut subtly reconfigures NPC behaviors and skyline layouts.",
        "Tinker with kinetic, sonic, or spectral cores; pair them with gear trees like tether launchers, pulse grenades, or glide drones. Each choice reshapes patrol outcomes.",
        "Your allies are mercurial: short-term sidekicks governed by trust meters. Ignore them too long, and they’ll abandon the mission mid-quest."
      ],
      img: "../images/newsroom/guardian-city-hero.jpg",
      poster: "../images/newsroom/guardian-city-hero.jpg",
      category: "Headlines",
      tags: ["Action RPG", "AI Simulation", "City Systems"],
      dateOffsetMonths: 3
    },
    {
      id: "runebloom-expedition",
      title: "Runebloom Expedition: Beyond the Three Frontiers",
      deck: "Journey through frost peaks, emerald bogs, and sun-flayed ruins where nature rewrites its own magic.",
      body: [
        "Runebloom expands into three elemental frontiers — the Glassreach Tundra, Thornveil Marsh, and Sunspire Expanse. Each region hides rune puzzles woven into the terrain.",
        "Spirit allies now evolve via ‘Symbiosis Threads,’ unlocking traversal mechanics like wind-borne platforms or water bridges.",
        "Customization blooms too: robe stitching supports gradient dyes and hand-beaded patterns unlocked through trial shrines."
      ],
      img: "../images/newsroom/rune-realms-expedition.jpg",
      poster: "../images/newsroom/rune-realms-expedition.jpg",
      category: "Updates",
      tags: ["RPG", "Exploration", "Lore Expansion"],
      dateOffsetMonths: 4
    },
    {
      id: "synth-drift-razor",
      title: "Synth Drift: Razorline Rivals Ignite Neon Mayhem",
      deck: "Weaponized hover-racing returns — swap chassis mid-lap, and outplay your own ghost data.",
      body: [
        "The new Razorline Circuit introduces heat mechanics that reward tight drift control and punish reckless boosts.",
        "Mid-race garage pads allow frame swapping — heavy for brawls, glide for aerial cuts. Every choice has rhythm.",
        "Reactive synthwave soundtrack evolves with your pace, syncing beats to parries, collisions, and turbo activations."
      ],
      img: "../images/newsroom/drift-circuit.jpg",
      poster: "../images/newsroom/drift-circuit.jpg",
      category: "Events",
      tags: ["Racing", "Arcade", "Sound Design"],
      dateOffsetMonths: 5
    },
    {
      id: "dynasty-architect",
      title: "Dynasty Architect: Stadiums That Breathe With the Crowd",
      deck: "Design arenas that shift moods, momentum, and team performance in real time.",
      body: [
        "In this sports-sim evolution, your stadium layout is more than decoration — it’s a living organism influencing fan morale and gameplay rhythm.",
        "Mood rails, light choreography, and fan AI determine how noise amplifies player focus or chaos.",
        "Multiplayer leagues now feature blueprint sharing, allowing communities to vote on creative stadium meta-designs."
      ],
      img: "../images/newsroom/dynasty-draft-sports-sim.jpg",
      poster: "../images/newsroom/dynasty-draft-sports-sim.jpg",
      category: "Spotlight",
      tags: ["Simulation", "Sports", "Design"],
      dateOffsetMonths: 6
    },
    {
      id: "prism-shift",
      title: "Prism Shift: When Light Becomes the Labyrinth",
      deck: "Manipulate color-based gravity fields in this painterly puzzle platformer built for speed and thought.",
      body: [
        "Prism Shift transforms hues into physics — red merges updrafts, green alters inertia, blue cancels falls. Combine colors to rewrite the laws of motion.",
        "Hidden ‘Mirror Gates’ introduce timing microdelays, letting pros exploit infinitesimal frame skips for record-breaking routes.",
        "New Creator Mode exports puzzles as color seeds, sharable across the community leaderboard."
      ],
      img: "../images/newsroom/prism-shift-puzzler.jpg",
      poster: "../images/newsroom/prism-shift-puzzler.jpg",
      category: "Headlines",
      tags: ["Puzzle", "Physics", "Speedrunning"],
      dateOffsetMonths: 2
    },
    {
      id: "oathbound-ashfall",
      title: "Oathbound Ashfall: The Weight of Every Promise",
      deck: "Forge alliances or burn bridges — every vow leaves a scar across the wasteland.",
      body: [
        "Ashfall introduces a morality ledger that remembers your betrayals. Keep faith for consistent buffs or break oaths for rogue rewards.",
        "Settlements adjust prices, vendors, and gossip networks based on your history. Even your fast-travel costs react to your reputation.",
        "Raids now include ‘Witness Trials,’ where NPCs testify about your past deeds — every lie or truth reshaping the frontier’s balance."
      ],
      img: "../images/newsroom/ashfall-frontier-rpg.jpg",
      poster: "../images/newsroom/ashfall-frontier-rpg.jpg",
      category: "Patches",
      tags: ["RPG", "Reputation", "Morality"],
      dateOffsetMonths: 4
    },
    {
      id: "abyss-breath",
      title: "Abyss Breath VR: The Deep Beckons You Home",
      deck: "Dive freely through radiant coral realms and hum with whales in an underwater VR symphony.",
      body: [
        "Hand-tracking introduces new precision — every gesture ripples water physics and influences nearby marine life.",
        "The ‘Calm Pulse’ system measures your breathing rhythm, rewarding stillness and patience during exploration.",
        "Players can now capture ambient ‘aqua postcards’ — floating snapshots of the ocean’s living color spectrum."
      ],
      img: "../images/newsroom/abyss-breath-vr.jpg",
      poster: "../images/newsroom/abyss-breath-vr.jpg",
      category: "Features",
      tags: ["VR", "Exploration", "Relaxation"],
      dateOffsetMonths: 5
    }
  ];
  /** РЕНДЕР КАРТОЧЕК */
  const grid = document.getElementById('newsGrid');
  function renderCards(filter = 'all') {
    grid.innerHTML = '';
    const data = filter === 'all' ? NEWS : NEWS.filter(n => n.category === filter);
    data.forEach(n => {
      const tagChips = n.tags.map(t => `<span class="rounded-full border border-pixel-brown/30 px-2 py-1">${t}</span>`).join('');
      const card = document.createElement('article');
      card.className = "bg-white rounded-2xl border border-pixel-brown/20 overflow-hidden hover:shadow-lg transition";
      card.innerHTML = `
      <img src="${n.img}" alt="${n.title}" class="w-full object-cover" loading="lazy">
      <div class="p-6">
        <div class="flex items-start justify-between gap-3">
          <h3 class="font-display text-xl">${n.title}</h3>
          <span class="shrink-0 rounded-full bg-pixel-green text-pixel-dark text-[11px] font-semibold px-2 py-1 ring-1 ring-black/10">${n.category}</span>
        </div>
        <p class="mt-2 text-pixel-brown">${n.deck}</p>
        <div class="mt-4 flex items-center gap-2 text-[11px] text-pixel-brown/80">${tagChips}</div>
        <div class="mt-5 flex gap-2">
          <a href="${n.poster}" target="_blank" rel="noopener"
             class="flex-1 text-center px-4 py-2 rounded-full border border-pixel-brown/30 hover:bg-pixel-cream/70 transition">
            View Poster
          </a>
          <button data-id="${n.id}"
             class="read-brief px-4 py-2 rounded-full bg-pixel-teal text-pixel-dark font-semibold ring-1 ring-black/10 hover:bg-pixel-green transition">
            Read Brief
          </button>
        </div>
      </div>`;
      grid.appendChild(card);
    });
  }
  renderCards();
  /** ФИЛЬТРЫ */
  const filters = document.getElementById('newsFilters');
  filters.addEventListener('click', (e) => {
    if (e.target.matches('[data-filter]')) {
      renderCards(e.target.getAttribute('data-filter'));
    }
  });
  /** МОДАЛКА */
  const modal = document.getElementById('newsModal');
  const modalClose = document.getElementById('modalClose');
  const modalCloseBottom = document.getElementById('modalCloseBottom');
  const modalTitle = document.getElementById('modalTitle');
  const modalDeck = document.getElementById('modalDeck');
  const modalBody = document.getElementById('modalBody');
  const modalImage = document.getElementById('modalImage');
  const modalPoster = document.getElementById('modalPoster');
  const modalCategory = document.getElementById('modalCategory');
  const modalMeta = document.getElementById('modalMeta');
  function openModal(item) {
    modalTitle.textContent = item.title;
    modalDeck.textContent = item.deck;
    modalBody.innerHTML = item.body.map(p => `<p class="mt-3">${p}</p>`).join('');
    modalImage.src = item.img;
    modalImage.alt = item.title;
    modalPoster.href = item.poster;
    modalCategory.textContent = item.category;
    modalMeta.textContent = new Date(resolveDate(item))
      .toLocaleDateString('EN', { year: 'numeric', month: 'long', day: 'numeric' });
    modal.classList.remove('hidden');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }
  /** Динамическая дата: сегодня + N месяцев → YYYY-MM-DD */
  function dateInMonths(months) {
    const d = new Date();
    d.setMonth(d.getMonth() + Number(months || 0));
    const yyyy = d.getFullYear();
    const mm = String(d.getMonth() + 1).padStart(2, '0');
    const dd = String(d.getDate()).padStart(2, '0');
    return `${yyyy}-${mm}-${dd}`;
  }
  /** Универсальный резолвер даты (строка или смещение в месяцах) */
  function resolveDate(item) {
    if (item.date) return item.date; // если когда-то захочешь захардкодить
    if (item.dateOffsetMonths != null) return dateInMonths(item.dateOffsetMonths);
    return dateInMonths(0);
  }
  function closeModal() {
    modal.classList.add('hidden');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }
  document.addEventListener('click', (e) => {
    // Открыть
    if (e.target.closest('.read-brief')) {
      const id = e.target.closest('.read-brief').getAttribute('data-id');
      const item = NEWS.find(n => n.id === id);
      if (item) openModal(item);
    }
    // Закрыть по клику на фон
    if (e.target === modal || e.target === modal.querySelector('.absolute.inset-0')) {
      closeModal();
    }
  });
  modalClose.addEventListener('click', closeModal);
  modalCloseBottom.addEventListener('click', closeModal);
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
</script>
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