<?php
declare(strict_types=1);

$exhibitions = [
    [
        'num' => '01',
        'code' => 'TASK 01',
        'category' => 'PHP · MYSQL',
        'title' => 'Multimedia Asset Vault',
        'description' => 'Upload and manage image and audio assets with database persistence and 5 MB payload validation.',
        'target' => 'tugas_1/index.php',
        'thumb' => 'assets/thumbnails/tugas-1.svg',
        'bg' => 'uploads/tugas%201.png',
        'theme' => 'light',
        'ratio' => 'portrait',
    ],
    [
        'num' => '02',
        'code' => 'TASK 02',
        'category' => 'PHP · INTERACTIVE',
        'title' => 'Curatorial Museum Trivia',
        'description' => 'An interactive museum-themed trivia experience with archival prompts and instant scoring.',
        'target' => 'tugas_2/index.php',
        'thumb' => 'assets/thumbnails/tugas-2.svg',
        'bg' => 'uploads/tugas%202.png',
        'theme' => 'dark',
        'ratio' => 'landscape',
    ],
    [
        'num' => '03',
        'code' => 'TASK 03',
        'category' => 'PHP · NETWORKING',
        'title' => 'AI Network & Server Scanner',
        'description' => 'Web-based domain and server diagnostic tool for inspecting host responses and hardware metrics.',
        'target' => 'tugas_3/index.php',
        'thumb' => 'assets/thumbnails/tugas-3.svg',
        'bg' => 'uploads/tugas%203.png',
        'theme' => 'light',
        'ratio' => 'portrait',
    ],
    [
        'num' => '04',
        'code' => 'TASK 04',
        'category' => 'PHP · AUDIO',
        'title' => 'Voice & Flashcard TTS',
        'description' => 'Interactive phonetic flashcards paired with server-side text-to-speech audio narration.',
        'target' => 'tugas_4/index.php',
        'thumb' => 'assets/thumbnails/tugas-4.svg',
        'bg' => 'uploads/tugas%204.png',
        'theme' => 'light',
        'ratio' => 'landscape',
    ],
    [
        'num' => '05',
        'code' => 'TASK 05',
        'category' => 'TF.JS · VISION',
        'title' => 'AI Vision Multi-Target',
        'description' => 'Real-time browser object detection game powered by TensorFlow.js and PHP state management.',
        'target' => 'tugas_5/index.php',
        'thumb' => 'assets/thumbnails/tugas-5.svg',
        'bg' => 'uploads/tugas%205.png',
        'theme' => 'dark',
        'ratio' => 'portrait',
    ],
    [
        'num' => '06',
        'code' => 'TASK 06',
        'category' => 'PHP · STRATEGY',
        'title' => 'Classic Chess',
        'description' => 'A traditional two-player and AI-assisted digital chessboard with clean move validation.',
        'target' => 'tugas_6/index.php',
        'thumb' => 'assets/thumbnails/tugas-6.svg',
        'bg' => 'uploads/tugas%206.png',
        'theme' => 'light',
        'ratio' => 'landscape',
    ],
    [
        'num' => '07',
        'code' => 'TASK 07',
        'category' => 'PHP API · AUDIO',
        'title' => 'Web Music & Synced Lyrics',
        'description' => 'Dark-mode web audio player featuring local API integration and real-time synced lyrics.',
        'target' => 'tugas_7/index.php',
        'thumb' => 'assets/thumbnails/tugas-7.svg',
        'bg' => 'uploads/tugas%207.png',
        'theme' => 'dark',
        'ratio' => 'portrait',
    ],
    [
        'num' => '08',
        'code' => 'TASK 08',
        'category' => 'HTML5 CANVAS · ARCADE',
        'title' => 'Under Earth Snake',
        'description' => 'Subterranean labyrinth snake game with obstacle avoidance, score tracking, and responsive controls.',
        'target' => 'tugas_8/under-earth-snake.html',
        'thumb' => 'assets/thumbnails/tugas-8.svg',
        'bg' => 'uploads/tugas%208.png',
        'theme' => 'light',
        'ratio' => 'landscape',
    ],
    [
        'num' => '09',
        'code' => 'TASK 09',
        'category' => 'HTML · WORD PUZZLE',
        'title' => 'Newspaper Crossword',
        'description' => 'Classic 25x25 newspaper-style crossword puzzle with across and down clues plus live verification.',
        'target' => 'tugas_9/tts-koran.html',
        'thumb' => 'assets/thumbnails/tugas-9.svg',
        'bg' => 'uploads/tugas%209.png',
        'theme' => 'light',
        'ratio' => 'portrait',
    ],
    [
        'num' => '10',
        'code' => 'TASK 10',
        'category' => 'HTML5 CANVAS · ARCADE',
        'title' => 'Classic Tetris — Gundam Edition',
        'description' => 'Mecha-inspired falling-block puzzle game with progressive speed levels and keyboard controls.',
        'target' => 'tugas_10/tetris_klasik_web.html',
        'thumb' => 'assets/thumbnails/tugas-10.svg',
        'bg' => 'uploads/tugas%2010.png',
        'theme' => 'dark',
        'ratio' => 'landscape',
    ],
];

$projectRoot = dirname(__DIR__);
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$assetBase = preg_match('#/api(/|/index\.php)?$#', $requestPath) ? '../' : '';

foreach ($exhibitions as &$item) {
    $fullPath = $projectRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $item['target']);
    $item['available'] = is_file($fullPath);
    $item['target'] = $assetBase . $item['target'];
    $item['thumb'] = $assetBase . $item['thumb'];
    $item['bg'] = $assetBase . $item['bg'];
}
unset($item);

$portraitFallback = $assetBase . 'assets/thumbnails/curator-portrait.svg';
$portraitFile = $projectRoot . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'firas-portrait.jpg';
$portraitPath = is_file($portraitFile)
    ? ($assetBase . 'assets/firas-portrait.jpg')
    : $portraitFallback;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Firas Archive — Collection 01–10</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600&family=Syne:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --canvas: #F3EFE6;
            --surface: #EAE3D5;
            --obsidian: #191816;
            --ink: #1F1C18;
            --slate: #5E584F;
            --bronze: #8C6A3F;
            --gold-muted: #D4B483;
            --hairline: #D6CEC0;
            --font-serif: 'Cormorant Garamond', Georgia, serif;
            --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-brand: 'Syne', sans-serif;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
            background-color: var(--canvas);
            color: var(--ink);
            font-family: var(--font-sans);
        }

        body {
            background-color: var(--canvas);
            color: var(--ink);
            line-height: 1.6;
            overflow-x: hidden;
            position: relative;
        }

        /* Subtle Antique Plaster Wall Texture */
        .wall-texture {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 9000;
            opacity: 0.035;
        }

        .container {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
        }

        /* 1. Top Navigation Bar */
        .site-header {
            background-color: var(--obsidian);
            color: var(--canvas);
            border-bottom: 1px solid rgba(243, 239, 230, 0.12);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 72px;
        }

        .brand-monogram {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            color: var(--canvas);
        }

        .monogram-box {
            width: 36px;
            height: 36px;
            border: 1px solid var(--bronze);
            display: grid;
            place-items: center;
            font-family: var(--font-serif);
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 0.1em;
            color: var(--gold-muted);
        }

        .brand-title {
            font-family: var(--font-brand);
            font-size: 17px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-weight: 700;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }

        .nav-links a {
            color: var(--canvas);
            text-decoration: none;
            font-size: 12px;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            opacity: 0.82;
            transition: opacity 0.2s ease, color 0.2s ease;
        }

        .nav-links a:hover {
            opacity: 1;
            color: var(--gold-muted);
        }

        /* 2. Hero Section & Auto-Scrolling Thumbnail Carousel */
        .hero {
            background-color: var(--obsidian);
            color: var(--canvas);
            padding: 72px 0 84px;
            border-bottom: 1px solid rgba(243, 239, 230, 0.12);
            overflow: hidden;
        }

        .hero-header {
            text-align: center;
            max-width: 780px;
            margin: 0 auto 56px;
            padding: 0 24px;
        }

        .hero-kicker {
            font-size: 11px;
            letter-spacing: 0.28em;
            text-transform: uppercase;
            color: var(--gold-muted);
            margin-bottom: 16px;
        }

        .hero-title {
            font-family: var(--font-serif);
            font-size: clamp(44px, 6vw, 76px);
            font-weight: 400;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            line-height: 1.04;
            margin-bottom: 18px;
        }

        .hero-subtitle {
            font-size: 15px;
            color: rgba(243, 239, 230, 0.74);
            max-width: 560px;
            margin: 0 auto;
        }

        .carousel-viewport {
            width: 100%;
            overflow: hidden;
            position: relative;
            padding: 12px 0;
        }

        .carousel-track {
            display: flex;
            align-items: flex-end;
            gap: 28px;
            width: max-content;
            animation: museumMarquee 52s linear infinite;
        }

        .carousel-viewport:hover .carousel-track {
            animation-play-state: paused;
        }

        @keyframes museumMarquee {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        .carousel-frame {
            display: block;
            text-decoration: none;
            color: var(--canvas);
            flex-shrink: 0;
            border: 1px solid rgba(140, 106, 63, 0.45);
            background-color: #211F1C;
            padding: 10px;
            transition: transform 0.3s ease, border-color 0.3s ease;
        }

        .carousel-frame:hover {
            transform: translateY(-6px);
            border-color: var(--gold-muted);
        }

        .carousel-frame.is-disabled {
            opacity: 0.6;
            cursor: default;
        }

        .carousel-frame.ratio-portrait .thumb-stage {
            width: 210px;
            height: 262px;
        }

        .carousel-frame.ratio-landscape .thumb-stage {
            width: 290px;
            height: 218px;
        }

        /* Layered Parallax Stage (Background + Scrim + Minimalist Icon) */
        .thumb-stage {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: var(--obsidian);
        }

        .parallax-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transform: translate3d(0, 0, 0) scale(1.14);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .parallax-scrim {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 1;
        }

        .parallax-scrim.scrim-light {
            background: rgba(243, 239, 230, 0.12);
        }

        .parallax-scrim.scrim-dark {
            background: rgba(25, 24, 22, 0.12);
        }

        .parallax-icon {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 100%;
            object-fit: contain;
            opacity: 0.950;
            display: block;
            transform: translate3d(0, 0, 0) scale(1);
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
            border: no;
            pointer-events: none;
        }

        .carousel-caption {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 12px;
            margin-top: 10px;
            font-size: 11px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(243, 239, 230, 0.78);
        }

        .carousel-caption span:first-child {
            color: var(--gold-muted);
            flex-shrink: 0;
        }

        /* 3. Exhibitions Section */
        .exhibitions-section {
            padding: 96px 0;
        }

        .section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            padding-bottom: 24px;
            margin-bottom: 48px;
            border-bottom: 1px solid var(--hairline);
        }

        .section-title {
            font-family: var(--font-serif);
            font-size: clamp(34px, 4vw, 52px);
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            line-height: 1;
            color: var(--ink);
        }

        .section-index {
            font-size: 12px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--bronze);
        }

        .exhibitions-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 36px 28px;
            align-items: start;
        }

        .exhibit-card {
            background-color: var(--surface);
            border: 1px solid var(--hairline);
            border-radius: 2px;
            display: flex;
            flex-direction: column;
            transition: border-color 0.25s ease, transform 0.25s ease;
        }

        .exhibit-card-link {
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .exhibit-card:not(.is-archived):hover {
            border-color: var(--bronze);
            transform: translateY(-4px);
        }

        .exhibit-media {
            background-color: var(--obsidian);
            border-bottom: 1px solid var(--hairline);
            overflow: hidden;
            position: relative;
        }

        .exhibit-media.ratio-portrait {
            aspect-ratio: 4 / 5;
        }

        .exhibit-media.ratio-landscape {
            aspect-ratio: 4 / 3;
        }

        .exhibit-body {
            padding: 22px 22px 24px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .exhibit-meta {
            font-size: 11px;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--bronze);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .exhibit-title {
            font-family: var(--font-serif);
            font-size: 25px;
            font-weight: 600;
            line-height: 1.2;
            color: var(--ink);
            margin-bottom: 10px;
        }

        .exhibit-desc {
            font-size: 14px;
            color: var(--slate);
            line-height: 1.55;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 18px;
        }

        .exhibit-footer {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid var(--hairline);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--ink);
        }

        .exhibit-card.is-archived {
            opacity: 0.72;
        }

        /* 4. About Me Section (Asymmetric 2-Column) */
        .about-section {
            padding: 88px 0 104px;
            border-top: 1px solid var(--hairline);
        }

        .about-grid {
            display: grid;
            grid-template-columns: 45fr 55fr;
            gap: 56px;
            align-items: center;
        }

        .about-portrait-frame {
            background-color: var(--surface);
            border: 1px solid var(--hairline);
            padding: 16px;
        }

        .about-portrait-frame img {
            width: 100%;
            aspect-ratio: 4 / 5;
            object-fit: cover;
            display: block;
            border: 1px solid var(--bronze);
        }

        .about-heading {
            font-family: var(--font-serif);
            font-size: clamp(34px, 4vw, 48px);
            font-weight: 500;
            line-height: 1.1;
            color: var(--ink);
            margin-bottom: 8px;
        }

        .about-nim {
            font-size: 13px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--bronze);
            font-weight: 600;
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--hairline);
        }

        .about-text {
            font-size: 15px;
            color: var(--ink);
            line-height: 1.75;
            margin-bottom: 18px;
        }

        .about-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-top: 28px;
            padding-top: 24px;
            border-top: 1px solid var(--hairline);
        }

        .stat-value {
            font-family: var(--font-serif);
            font-size: 24px;
            font-weight: 600;
            color: var(--ink);
            line-height: 1.2;
        }

        .stat-label {
            font-size: 11px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--slate);
            margin-top: 4px;
        }

        /* 5. Wide Scenic Painting Footer */
        .scenic-footer {
            position: relative;
            min-height: 440px;
            background-color: var(--obsidian);
            background-image: url('<?= htmlspecialchars($assetBase, ENT_QUOTES, 'UTF-8') ?>assets/thumbnails/footer-landscape.svg');
            background-size: cover;
            background-position: center;
            color: var(--canvas);
            display: flex;
            align-items: flex-end;
            border-top: 1px solid var(--bronze);
        }

        .scenic-footer::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(25, 24, 22, 0.55) 0%, rgba(25, 24, 22, 0.92) 100%);
            z-index: 1;
        }

        .footer-inner {
            position: relative;
            z-index: 2;
            width: 100%;
            padding: 64px 0 44px;
        }

        .footer-top {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 48px;
            padding-bottom: 40px;
            border-bottom: 1px solid rgba(243, 239, 230, 0.18);
        }

        .footer-statement-label {
            font-size: 11px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--gold-muted);
            margin-bottom: 12px;
        }

        .footer-statement {
            font-family: var(--font-serif);
            font-size: clamp(24px, 3vw, 34px);
            font-weight: 400;
            line-height: 1.3;
            color: var(--canvas);
        }

        .footer-archive-title {
            font-size: 11px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--gold-muted);
            margin-bottom: 14px;
        }

        .footer-archive-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px 20px;
            list-style: none;
        }

        .footer-archive-list a,
        .footer-archive-list span {
            font-size: 13px;
            color: rgba(243, 239, 230, 0.86);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-archive-list a:hover {
            color: var(--gold-muted);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 24px;
            font-size: 12px;
            letter-spacing: 0.1em;
            color: rgba(243, 239, 230, 0.7);
        }

        @media (max-width: 1024px) {
            .exhibitions-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .about-grid {
                grid-template-columns: 1fr;
            }

            .footer-top {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .container {
                padding: 0 20px;
            }

            .nav-links {
                gap: 16px;
            }

            .brand-title {
                font-size: 14px;
                letter-spacing: 0.06em;
            }

            .exhibitions-grid {
                grid-template-columns: 1fr;
            }

            .about-stats {
                grid-template-columns: 1fr;
            }

            .footer-archive-list {
                grid-template-columns: 1fr;
            }

            .footer-bottom {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
        }
    </style>
</head>
<body>
    <!-- Subtle SVG Wall Texture Overlay -->
    <svg class="wall-texture" aria-hidden="true">
        <filter id="museumPlaster">
            <feTurbulence type="fractalNoise" baseFrequency="0.8" numOctaves="3" stitchTiles="stitch" />
        </filter>
        <rect width="100%" height="100%" filter="url(#museumPlaster)" />
    </svg>

    <!-- 1. Top Navigation Bar -->
    <header class="site-header">
        <div class="container nav-inner">
            <a href="#top" class="brand-monogram">
                <span class="brand-title">Firas Archive</span>
            </a>
            <nav aria-label="Primary Navigation">
                <ul class="nav-links">
                    <li><a href="#exhibitions">Exhibitions</a></li>
                    <li><a href="#about">About Me</a></li>
                    <li><a href="#archive">Archive</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- 2. Hero Section & Auto-Scrolling Thumbnail Carousel -->
    <section id="top" class="hero">
        <div class="hero-header">
            <p class="hero-kicker">Jaringan Cerdas Multimedia · Coursework Collection</p>
            <h1 class="hero-title">Archive of Works</h1>
            <p class="hero-subtitle">
                A permanent showcase of ten hands-on web experiments—from PHP asset managers and network scanners to AI vision and classic canvas games.
            </p>
        </div>

        <div class="carousel-viewport" aria-label="Scrolling Showcase of Tasks 1 through 10">
            <div class="carousel-track">
                <?php for ($loop = 0; $loop < 2; $loop++): ?>
                    <?php foreach ($exhibitions as $item): ?>
                        <?php if ($item['available']): ?>
                            <a href="<?= htmlspecialchars($item['target'], ENT_QUOTES, 'UTF-8') ?>"
                               class="carousel-frame ratio-<?= htmlspecialchars($item['ratio'], ENT_QUOTES, 'UTF-8') ?>">
                                <div class="thumb-stage">
                                    <img class="parallax-bg"
                                         src="<?= htmlspecialchars($item['bg'], ENT_QUOTES, 'UTF-8') ?>"
                                         alt=""
                                         loading="lazy">
                                    <span class="parallax-scrim scrim-<?= htmlspecialchars($item['theme'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></span>
                                    <img class="parallax-icon"
                                         src="<?= htmlspecialchars($item['thumb'], ENT_QUOTES, 'UTF-8') ?>"
                                         alt="<?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                                <div class="carousel-caption">
                                    <span><?= htmlspecialchars($item['code'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                            </a>
                        <?php else: ?>
                            <div class="carousel-frame is-disabled ratio-<?= htmlspecialchars($item['ratio'], ENT_QUOTES, 'UTF-8') ?>"
                                 aria-disabled="true">
                                <div class="thumb-stage">
                                    <img class="parallax-bg"
                                         src="<?= htmlspecialchars($item['bg'], ENT_QUOTES, 'UTF-8') ?>"
                                         alt=""
                                         loading="lazy">
                                    <span class="parallax-scrim scrim-<?= htmlspecialchars($item['theme'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></span>
                                    <img class="parallax-icon"
                                         src="<?= htmlspecialchars($item['thumb'], ENT_QUOTES, 'UTF-8') ?>"
                                         alt="<?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                                <div class="carousel-caption">
                                    <span><?= htmlspecialchars($item['code'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span>In Progress</span>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- 3. Section EXHIBITIONS -->
    <main>
        <section id="exhibitions" class="exhibitions-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Exhibitions</h2>
                    <span class="section-index">COLLECTION 01—10</span>
                </div>

                <div class="exhibitions-grid">
                    <?php foreach ($exhibitions as $item): ?>
                        <article class="exhibit-card <?= $item['available'] ? '' : 'is-archived' ?>">
                            <?php if ($item['available']): ?>
                                <a href="<?= htmlspecialchars($item['target'], ENT_QUOTES, 'UTF-8') ?>" class="exhibit-card-link">
                            <?php else: ?>
                                <div class="exhibit-card-link">
                            <?php endif; ?>
                                <div class="exhibit-media ratio-<?= htmlspecialchars($item['ratio'], ENT_QUOTES, 'UTF-8') ?>">
                                    <div class="thumb-stage">
                                        <img class="parallax-bg"
                                             src="<?= htmlspecialchars($item['bg'], ENT_QUOTES, 'UTF-8') ?>"
                                             alt=""
                                             loading="lazy">
                                        <span class="parallax-scrim scrim-<?= htmlspecialchars($item['theme'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></span>
                                        <img class="parallax-icon"
                                             src="<?= htmlspecialchars($item['thumb'], ENT_QUOTES, 'UTF-8') ?>"
                                             alt="<?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>">
                                    </div>
                                </div>
                                <div class="exhibit-body">
                                    <p class="exhibit-meta">
                                        <?= htmlspecialchars($item['code'], ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                    <h3 class="exhibit-title"><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                    <p class="exhibit-desc"><?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?></p>
                                    <div class="exhibit-footer">
                                        <?php if ($item['available']): ?>
                                            <span>Open Project</span>
                                            <span>&rarr;</span>
                                        <?php else: ?>
                                            <span>Pending Archive</span>
                                            <span>&mdash;</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php if ($item['available']): ?>
                                </a>
                            <?php else: ?>
                                </div>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- 4. Section ABOUT ME -->
        <section id="about" class="about-section">
            <div class="container">
                <div class="about-grid">
                    <div class="about-portrait-frame">
                        <img src="<?= htmlspecialchars($portraitPath, ENT_QUOTES, 'UTF-8') ?>"
                         alt="Portrait of Firas Fadly Albar"
                        onerror="this.onerror=null;this.src='<?= htmlspecialchars($portraitFallback, ENT_QUOTES, 'UTF-8') ?>';">
                    </div>
                    <div>
                        <h2 class="about-heading">Firas Fadly Albar</h2>
                        <p class="about-nim">NIM · 2390343046</p>
                        <p class="about-text">
                            This archive brings together ten practical assignments built throughout the semester—starting from PHP multimedia storage and server diagnostics, moving through speech synthesis and browser-based computer vision, and wrapping up with classic strategy and arcade games.
                        </p>
                        <p class="about-text">
                            Every project is kept intact in its original working folder so it can be launched, tested, and revisited directly from one quiet, organized space.
                        </p>
                        <div class="about-stats">
                            <div>
                                <div class="stat-value">10</div>
                                <div class="stat-label">Collected Works</div>
                            </div>
                            <div>
                                <div class="stat-value">PHP &amp; JS</div>
                                <div class="stat-label">Core Stack</div>
                            </div>
                            <div>
                                <div class="stat-value">Jaringan Cerdas Multimedia</div>
                                <div class="stat-label">Course</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- 5. Wide Scenic Painting Footer -->
    <footer id="archive" class="scenic-footer">
        <div class="container footer-inner">
            <div class="footer-top">
                <div>
                    <p class="footer-statement-label">Closing Note</p>
                    <p class="footer-statement">
                        &ldquo;Every piece here marks a step in learning—preserved in its working form so it can be revisited anytime.&rdquo;
                    </p>
                </div>
                <div>
                    <p class="footer-archive-title">Quick Index</p>
                    <ul class="footer-archive-list">
                        <?php foreach ($exhibitions as $item): ?>
                            <li>
                                <?php if ($item['available']): ?>
                                    <a href="<?= htmlspecialchars($item['target'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($item['code'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                <?php else: ?>
                                    <span class="archived-item">
                                        <?= htmlspecialchars($item['code'], ENT_QUOTES, 'UTF-8') ?> · Pending Archive
                                    </span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>FIRAS ARCHIVE — COLLECTION 01–10</span>
                <span>&copy; <?= date('Y') ?> Firas Fadly Albar</span>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const stages = document.querySelectorAll('.thumb-stage');
            stages.forEach((stage) => {
                const bg = stage.querySelector('.parallax-bg');
                const icon = stage.querySelector('.parallax-icon');
                if (!bg || !icon) return;

                stage.addEventListener('mousemove', (e) => {
                    const rect = stage.getBoundingClientRect();
                    const relX = (e.clientX - rect.left) / rect.width - 0.5;
                    const relY = (e.clientY - rect.top) / rect.height - 0.5;

                    bg.style.transform = `translate3d(${(-relX * 14).toFixed(2)}px, ${(-relY * 14).toFixed(2)}px, 0) scale(1.14)`;
                    icon.style.transform = `translate3d(${(relX * 18).toFixed(2)}px, ${(relY * 18).toFixed(2)}px, 0) scale(1.02)`;
                });

                stage.addEventListener('mouseleave', () => {
                    bg.style.transform = 'translate3d(0, 0, 0) scale(1.14)';
                    icon.style.transform = 'translate3d(0, 0, 0) scale(1)';
                });
            });
        })();
    </script>
</body>
</html>
