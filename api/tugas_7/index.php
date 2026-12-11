<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Spotify Web Player — Music & Synced Lyrics</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --sp-black: #000000;
      --sp-base: #121212;
      --sp-surface: #181818;
      --sp-card: #202020;
      --sp-card-hover: #282828;
      --sp-border: rgba(255, 255, 255, 0.08);
      --sp-green: #1ed760;
      --sp-green-dim: #1db954;
      --sp-green-dark: #169c46;
      --sp-text: #ffffff;
      --sp-text-sub: #b3b3b3;
      --sp-text-muted: #727272;
      --font-main: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      -webkit-tap-highlight-color: transparent;
    }

    body {
      background-color: var(--sp-black);
      color: var(--sp-text);
      font-family: var(--font-main);
      height: 100vh;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      user-select: none;
    }

    /* Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    ::-webkit-scrollbar-track {
      background: transparent;
    }
    ::-webkit-scrollbar-thumb {
      background: rgba(255, 255, 255, 0.2);
      border-radius: 4px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: rgba(255, 255, 255, 0.35);
    }

    /* App Container */
    .app-container {
      display: flex;
      flex-direction: column;
      height: 100vh;
      overflow: hidden;
      padding: 8px 8px 0 8px;
      gap: 8px;
    }

    /* Top Navigation Bar */
    .top-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      padding: 6px 12px;
      background: var(--sp-base);
      border-radius: 8px;
      flex-shrink: 0;
    }

    .brand-logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 800;
      font-size: 19px;
      color: #fff;
      text-decoration: none;
    }
    .brand-logo svg {
      width: 32px;
      height: 32px;
      fill: var(--sp-green);
    }

    /* Spotify URL Input Box */
    .url-importer {
      display: flex;
      align-items: center;
      gap: 8px;
      flex: 1;
      max-width: 680px;
      background: #242424;
      border: 1px solid transparent;
      border-radius: 500px;
      padding: 4px 6px 4px 16px;
      transition: all 0.2s ease;
    }
    .url-importer:focus-within {
      border-color: #ffffff;
      background: #2a2a2a;
    }
    .url-importer svg {
      width: 18px;
      height: 18px;
      fill: var(--sp-text-sub);
      flex-shrink: 0;
    }
    .url-importer input {
      background: transparent;
      border: none;
      outline: none;
      color: #fff;
      font-family: inherit;
      font-size: 14px;
      flex: 1;
      width: 100%;
    }
    .url-importer input::placeholder {
      color: var(--sp-text-muted);
    }
    .btn-import {
      background: var(--sp-green);
      color: #000;
      border: none;
      border-radius: 500px;
      padding: 8px 18px;
      font-weight: 700;
      font-size: 13px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 6px;
      transition: all 0.15s ease;
      white-space: nowrap;
    }
    .btn-import:hover {
      background: var(--sp-green-hover);
      transform: scale(1.03);
    }
    .btn-import:active {
      transform: scale(0.97);
    }

    .top-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .btn-pill {
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
      border: none;
      border-radius: 500px;
      padding: 7px 14px;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.15s;
    }
    .btn-pill:hover {
      background: rgba(255, 255, 255, 0.2);
    }

    /* Main Content Layout */
    .main-layout {
      display: grid;
      grid-template-columns: 340px 1fr 380px;
      gap: 8px;
      flex: 1;
      min-height: 0;
    }

    .panel {
      background: var(--sp-base);
      border-radius: 8px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      position: relative;
    }

    .panel-header {
      padding: 16px 20px 12px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid var(--sp-border);
      flex-shrink: 0;
    }
    .panel-header h2 {
      font-size: 16px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .panel-header .badge {
      font-size: 11px;
      color: var(--sp-text-sub);
      background: rgba(255, 255, 255, 0.08);
      padding: 3px 8px;
      border-radius: 12px;
    }

    /* LEFT PANEL: Now Playing Big View */
    .now-playing-panel {
      padding: 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      overflow-y: auto;
    }
    .np-artwork-wrap {
      width: 100%;
      max-width: 280px;
      aspect-ratio: 1;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 16px 36px rgba(0, 0, 0, 0.7);
      margin-bottom: 20px;
      position: relative;
      background: #282828;
    }
    .np-artwork {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.4s ease;
    }
    .np-artwork-wrap:hover .np-artwork {
      transform: scale(1.03);
    }
    .np-title {
      font-size: 20px;
      font-weight: 800;
      margin-bottom: 6px;
      line-height: 1.25;
      max-width: 100%;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
    .np-artist {
      font-size: 14px;
      color: var(--sp-text-sub);
      font-weight: 500;
      margin-bottom: 16px;
      max-width: 100%;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
    .np-source-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-size: 11px;
      padding: 4px 10px;
      border-radius: 20px;
      background: rgba(30, 215, 96, 0.15);
      color: var(--sp-green);
      font-weight: 600;
    }

    /* CENTER PANEL: Spotify Synced Lyrics View */
    .lyrics-panel {
      background: radial-gradient(circle at 50% 10%, #2c1a3b 0%, #121212 70%);
      transition: background 0.8s ease;
      position: relative;
    }
    .lyrics-scroll-container {
      flex: 1;
      overflow-y: auto;
      padding: 60px 32px 180px 32px;
      scroll-behavior: smooth;
      -webkit-mask-image: linear-gradient(to bottom, transparent 0%, black 15%, black 85%, transparent 100%);
      mask-image: linear-gradient(to bottom, transparent 0%, black 15%, black 85%, transparent 100%);
    }
    .lyric-line {
      font-size: 26px;
      font-weight: 700;
      line-height: 1.5;
      padding: 8px 12px;
      border-radius: 8px;
      color: rgba(255, 255, 255, 0.35);
      cursor: pointer;
      transition: all 0.35s cubic-bezier(0.2, 0, 0, 1);
      transform-origin: left center;
    }
    .lyric-line:hover {
      color: rgba(255, 255, 255, 0.7);
    }
    .lyric-line.active {
      color: #ffffff;
      font-size: 32px;
      transform: scale(1.02);
      text-shadow: 0 0 24px rgba(255, 255, 255, 0.3);
    }
    .lyric-line.active-green {
      color: var(--sp-green);
    }

    .lyrics-empty {
      height: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      color: var(--sp-text-sub);
      gap: 14px;
      text-align: center;
      padding: 20px;
    }
    .lyrics-empty svg {
      width: 52px;
      height: 52px;
      fill: var(--sp-text-muted);
      opacity: 0.6;
    }
    .lyrics-empty h3 {
      font-size: 18px;
      color: #fff;
    }

    /* RIGHT PANEL: Queue / Antrean Lagu */
    .queue-panel {
      display: flex;
      flex-direction: column;
    }
    .queue-header-actions {
      display: flex;
      gap: 6px;
    }
    .btn-icon-tiny {
      background: transparent;
      border: none;
      color: var(--sp-text-sub);
      padding: 4px;
      border-radius: 4px;
      cursor: pointer;
      transition: 0.15s;
    }
    .btn-icon-tiny:hover {
      color: #fff;
      background: rgba(255, 255, 255, 0.1);
    }
    .queue-list {
      flex: 1;
      overflow-y: auto;
      padding: 8px;
      display: flex;
      flex-direction: column;
      gap: 2px;
    }
    .queue-item {
      display: grid;
      grid-template-columns: 28px 44px 1fr 48px 30px;
      align-items: center;
      gap: 10px;
      padding: 6px 8px;
      border-radius: 6px;
      transition: background 0.15s ease;
      cursor: pointer;
    }
    .queue-item:hover {
      background: rgba(255, 255, 255, 0.08);
    }
    .queue-item.active {
      background: rgba(255, 255, 255, 0.12);
    }
    .queue-item.active .qi-title {
      color: var(--sp-green);
    }
    .qi-num {
      font-size: 13px;
      color: var(--sp-text-muted);
      text-align: center;
    }
    .queue-item:hover .qi-num {
      display: none;
    }
    .qi-play-icon {
      display: none;
      width: 14px;
      height: 14px;
      fill: #fff;
      margin: 0 auto;
    }
    .queue-item:hover .qi-play-icon {
      display: block;
    }
    .qi-thumb {
      width: 44px;
      height: 44px;
      border-radius: 4px;
      object-fit: cover;
      background: #282828;
    }
    .qi-info {
      min-width: 0;
    }
    .qi-title {
      font-size: 14px;
      font-weight: 600;
      color: #fff;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .qi-artist {
      font-size: 12px;
      color: var(--sp-text-sub);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      margin-top: 2px;
    }
    .qi-dur {
      font-size: 12px;
      color: var(--sp-text-muted);
      text-align: right;
    }
    .qi-remove {
      background: transparent;
      border: none;
      color: var(--sp-text-muted);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 4px;
      padding: 4px;
      opacity: 0;
      transition: opacity 0.15s;
    }
    .queue-item:hover .qi-remove {
      opacity: 1;
    }
    .qi-remove:hover {
      color: #ff5555;
    }

    /* BOTTOM BAR: Spotify Sticky Music Player */
    .player-bar {
      height: 90px;
      background: var(--sp-black);
      border-top: 1px solid var(--sp-border);
      padding: 0 16px;
      display: grid;
      grid-template-columns: 280px 1fr 280px;
      align-items: center;
      flex-shrink: 0;
      z-index: 50;
    }

    /* Player Left: Track Details */
    .pb-left {
      display: flex;
      align-items: center;
      gap: 14px;
      min-width: 0;
    }
    .pb-thumb {
      width: 56px;
      height: 56px;
      border-radius: 6px;
      object-fit: cover;
      background: #282828;
      flex-shrink: 0;
      box-shadow: 0 4px 10px rgba(0,0,0,0.5);
    }
    .pb-meta {
      min-width: 0;
      overflow: hidden;
    }
    .pb-title {
      font-size: 14px;
      font-weight: 600;
      color: #fff;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .pb-artist {
      font-size: 12px;
      color: var(--sp-text-sub);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      margin-top: 3px;
    }

    /* Player Center: Controls & Timeline */
    .pb-center {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
      max-width: 680px;
      margin: 0 auto;
      width: 100%;
    }
    .pb-controls {
      display: flex;
      align-items: center;
      gap: 16px;
    }
    .btn-ctrl {
      background: transparent;
      border: none;
      color: var(--sp-text-sub);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.15s ease;
      padding: 4px;
    }
    .btn-ctrl:hover {
      color: #fff;
      transform: scale(1.08);
    }
    .btn-ctrl.active {
      color: var(--sp-green);
      position: relative;
    }
    .btn-ctrl.active::after {
      content: "";
      position: absolute;
      bottom: -3px;
      width: 4px;
      height: 4px;
      border-radius: 50%;
      background: var(--sp-green);
    }
    .btn-play {
      background: #fff;
      color: #000;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.15s ease;
      box-shadow: 0 4px 12px rgba(0,0,0,0.4);
    }
    .btn-play:hover {
      transform: scale(1.06);
      background: var(--sp-green);
    }
    .btn-play:active {
      transform: scale(0.96);
    }
    .btn-play svg {
      width: 16px;
      height: 16px;
      fill: currentColor;
    }

    .pb-timeline {
      display: flex;
      align-items: center;
      gap: 8px;
      width: 100%;
    }
    .time-cur, .time-tot {
      font-size: 11px;
      color: var(--sp-text-muted);
      min-width: 38px;
      text-align: center;
      font-variant-numeric: tabular-nums;
    }

    /* Spotify Sliders */
    .sp-slider-wrap {
      flex: 1;
      position: relative;
      height: 14px;
      display: flex;
      align-items: center;
      cursor: pointer;
    }
    .sp-slider-track {
      width: 100%;
      height: 4px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 2px;
      position: relative;
      overflow: hidden;
      transition: height 0.15s;
    }
    .sp-slider-wrap:hover .sp-slider-track {
      height: 6px;
    }
    .sp-slider-fill {
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 0%;
      background: #fff;
      border-radius: 2px;
      transition: background 0.15s;
    }
    .sp-slider-wrap:hover .sp-slider-fill {
      background: var(--sp-green);
    }
    .sp-slider-thumb {
      width: 12px;
      height: 12px;
      background: #fff;
      border-radius: 50%;
      position: absolute;
      left: 0%;
      top: 50%;
      transform: translate(-50%, -50%);
      opacity: 0;
      box-shadow: 0 2px 4px rgba(0,0,0,0.5);
      transition: opacity 0.15s;
      pointer-events: none;
    }
    .sp-slider-wrap:hover .sp-slider-thumb {
      opacity: 1;
    }

    /* Player Right: Lyrics & Queue toggles, Volume */
    .pb-right {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 14px;
    }
    .volume-box {
      display: flex;
      align-items: center;
      gap: 8px;
      width: 130px;
    }

    /* Toast Notification */
    .toast-box {
      position: fixed;
      bottom: 105px;
      left: 50%;
      transform: translateX(-50%) translateY(30px);
      background: #282828;
      color: #fff;
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 500px;
      padding: 10px 22px;
      font-size: 13px;
      font-weight: 600;
      box-shadow: 0 12px 30px rgba(0,0,0,0.6);
      display: flex;
      align-items: center;
      gap: 10px;
      opacity: 0;
      pointer-events: none;
      transition: all 0.25s cubic-bezier(0.2, 0, 0, 1);
      z-index: 100;
    }
    .toast-box.show {
      opacity: 1;
      transform: translateX(-50%) translateY(0);
      pointer-events: auto;
    }
    .toast-box svg {
      width: 18px;
      height: 18px;
      fill: var(--sp-green);
    }

    /* Responsive Viewports */
    @media (max-width: 1100px) {
      .main-layout {
        grid-template-columns: 280px 1fr;
      }
      .now-playing-panel {
        display: none;
      }
    }
    @media (max-width: 780px) {
      .main-layout {
        grid-template-columns: 1fr;
      }
      .queue-panel {
        display: none;
      }
      .player-bar {
        grid-template-columns: 1fr auto;
      }
      .pb-left {
        max-width: 200px;
      }
      .pb-right .volume-box {
        display: none;
      }
      .url-importer input {
        font-size: 12px;
      }
    }
  </style>
</head>
<body>
<a id="museum-back-btn" href="../api/index.php" style="position: fixed !important; top: 16px !important; left: 16px !important; z-index: 99999 !important; background: #191816 !important; color: #F3EFE6 !important; border: 1px solid #8C6A3F !important; padding: 8px 14px !important; font-family: 'Plus Jakarta Sans', sans-serif !important; font-size: 12px !important; letter-spacing: 0.08em !important; text-decoration: none !important; line-height: 1 !important; border-radius: 2px !important; display: inline-block !important;">← Gallery</a>

  <div class="app-container">
    <!-- Top Navigation Bar -->
    <header class="top-bar">
      <a href="#" class="brand-logo" title="Spotify Web Player">
        <svg viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.508 17.308c-.22.357-.687.47-1.044.25-2.863-1.75-6.467-2.146-10.71-1.176-.41.094-.817-.16-.91-.57-.094-.41.16-.817.57-.91 4.654-1.063 8.653-.615 11.844 1.332.357.22.47.687.25 1.044zm1.47-3.26c-.276.45-.865.594-1.315.318-3.277-2.014-8.272-2.598-12.148-1.42-.507.154-1.043-.133-1.197-.64-.154-.507.133-1.043.64-1.197 4.43-1.344 9.943-.695 13.702 1.624.45.276.594.865.318 1.315zm.126-3.41c-3.93-2.334-10.414-2.55-14.184-1.405-.602.183-1.24-.165-1.423-.767-.183-.602.165-1.24.767-1.423 4.33-1.314 11.488-1.062 16.002 1.618.542.32.72 1.02.4 1.562-.32.542-1.02.72-1.562.4z"/></svg>
        <span>Nimpify</span>
      </a>

      <!-- Spotify Link Importer Bar -->
      <div class="url-importer">
        <svg viewBox="0 0 24 24"><path d="M3.9 12c0-1.71 1.39-3.1 3.1-3.1h4V7H7c-2.76 0-5 2.24-5 5s2.24 5 5 5h4v-1.9H7c-1.71 0-3.1-1.39-3.1-3.1zM8 13h8v-2H8v2zm9-6h-4v1.9h4c1.71 0 3.1 1.39 3.1 3.1s-1.39 3.1-3.1 3.1h-4V17h4c2.76 0 5-2.24 5-5s-2.24-5-5-5z"/></svg>
        <input type="text" id="spotifyUrlInput" placeholder="Tempel link playlist, album, atau lagu Spotify di sini (contoh: https://open.spotify.com/playlist/...)" autocomplete="off">
        <button class="btn-import" id="btnImportSpotify">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
          <span>Tambah ke List</span>
        </button>
      </div>

      <div class="top-actions">
        <button class="btn-pill" id="btnQuickSample" title="Muat rekomendasi lagu">Contoh Playlist</button>
      </div>
    </header>

    <!-- Main Player & Lyrics & Queue Workspace -->
    <main class="main-layout">
      <!-- Left: Now Playing Big Card -->
      <section class="panel now-playing-panel" id="nowPlayingCard">
        <div class="np-artwork-wrap">
          <img src="https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?w=600&auto=format&fit=crop&q=80" alt="Cover" class="np-artwork" id="npArtwork">
        </div>
        <h2 class="np-title" id="npTitle">Pilih Lagu</h2>
        <p class="np-artist" id="npArtist">Tempel link playlist Spotify di atas</p>
        <div class="np-source-badge" id="npSourceBadge">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9v-2h2v2zm0-4H9V7h2v5z"/></svg>
          <span id="npStatusText">Siap diputar</span>
        </div>
      </section>

      <!-- Center: Synchronized Lyrics View -->
      <section class="panel lyrics-panel" id="lyricsContainer">
        <div class="panel-header">
          <h2>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="var(--sp-green)"><path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/></svg>
            <span>Lirik Lagu (Sync)</span>
          </h2>
          <span class="badge" id="lyricStatusBadge">Auto-Sync</span>
        </div>
        <div class="lyrics-scroll-container" id="lyricsScroll">
          <div class="lyrics-empty" id="lyricsEmpty">
            <svg viewBox="0 0 24 24"><path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3zm5-3c0 2.76-2.24 5-5 5s-5-2.24-5-5H5c0 3.53 2.61 6.43 6 6.92V21h2v-3.08c3.39-.49 6-3.39 6-6.92h-2z"/></svg>
            <h3>Lirik belum dimuat</h3>
            <p>Putar lagu dari antrean untuk menampilkan lirik lrc yang sinkron.</p>
          </div>
        </div>
      </section>

      <!-- Right: Queue / Playlist Tracklist -->
      <section class="panel queue-panel" id="queueContainer">
        <div class="panel-header">
          <h2>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M15 6H3v2h12V6zm0 4H3v2h12v-2zM3 16h8v-2H3v2zM17 6v8.18c-.31-.11-.65-.18-1-.18-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3V8h3V6h-5z"/></svg>
            <span>Antrean Lagu</span>
          </h2>
          <div class="queue-header-actions">
            <span class="badge" id="queueCount">0 lagu</span>
            <button class="btn-icon-tiny" id="btnClearQueue" title="Kosongkan antrean">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
            </button>
          </div>
        </div>
        <div class="queue-list" id="queueList"></div>
      </section>
    </main>

    <!-- Bottom Playback Controller Bar (Spotify style) -->
    <footer class="player-bar">
      <!-- Left Track Info -->
      <div class="pb-left">
        <img src="https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?w=120&auto=format&fit=crop&q=80" alt="Thumb" class="pb-thumb" id="pbThumb">
        <div class="pb-meta">
          <div class="pb-title" id="pbTitle">Belum ada lagu</div>
          <div class="pb-artist" id="pbArtist">Tambahkan link Spotify</div>
        </div>
      </div>

      <!-- Center Playback Controls & Progress Bar -->
      <div class="pb-center">
        <div class="pb-controls">
          <button class="btn-ctrl" id="btnShuffle" title="Acak urutan" aria-label="Shuffle">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M10.59 9.17L5.41 4 4 5.41l5.17 5.17 1.42-1.41zM14.5 4l2.04 2.04L4 18.59 5.41 20 17.96 7.46 20 9.5V4h-5.5zm.33 9.41l-1.41 1.41 3.13 3.13L14.5 20H20v-5.5l-2.04 2.04-3.13-3.13z"/></svg>
          </button>
          <button class="btn-ctrl" id="btnPrev" title="Sebelumnya" aria-label="Previous">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M6 6h2v12H6zm3.5 6l8.5 6V6z"/></svg>
          </button>
          <button class="btn-play" id="btnPlayPause" title="Putar" aria-label="Play">
            <svg id="playIcon" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            <svg id="pauseIcon" viewBox="0 0 24 24" style="display:none;"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
          </button>
          <button class="btn-ctrl" id="btnNext" title="Berikutnya" aria-label="Next">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/></svg>
          </button>
          <button class="btn-ctrl" id="btnRepeat" title="Ulangi" aria-label="Repeat">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M7 7h10v3l4-4-4-4v3H5v6h2V7zm10 10H7v-3l-4 4 4 4v-3h12v-6h-2v4z"/></svg>
          </button>
        </div>

        <div class="pb-timeline">
          <span class="time-cur" id="timeElapsed">0:00</span>
          <div class="sp-slider-wrap" id="seekWrap">
            <div class="sp-slider-track">
              <div class="sp-slider-fill" id="seekFill"></div>
            </div>
            <div class="sp-slider-thumb" id="seekThumb"></div>
          </div>
          <span class="time-tot" id="timeDuration">0:00</span>
        </div>
      </div>

      <!-- Right Controls: Lyrics, Queue, Volume -->
      <div class="pb-right">
        <button class="btn-ctrl active" id="btnToggleLyrics" title="Tampilkan Lirik">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3zm5-3c0 2.76-2.24 5-5 5s-5-2.24-5-5H5c0 3.53 2.61 6.43 6 6.92V21h2v-3.08c3.39-.49 6-3.39 6-6.92h-2z"/></svg>
        </button>
        <button class="btn-ctrl" id="btnToggleQueue" title="Tampilkan Antrean">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M15 6H3v2h12V6zm0 4H3v2h12v-2zM3 16h8v-2H3v2zM17 6v8.18c-.31-.11-.65-.18-1-.18-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3V8h3V6h-5z"/></svg>
        </button>

        <div class="volume-box">
          <button class="btn-ctrl" id="btnMute" title="Mute/Unmute">
            <svg id="volIcon" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/></svg>
          </button>
          <div class="sp-slider-wrap" id="volWrap">
            <div class="sp-slider-track">
              <div class="sp-slider-fill" id="volFill" style="width: 75%;"></div>
            </div>
            <div class="sp-slider-thumb" id="volThumb" style="left: 75%;"></div>
          </div>
        </div>
      </div>
    </footer>
  </div>

  <!-- Hidden Native Audio Element -->
  <audio id="audioPlayer" preload="auto"></audio>

  <!-- Spotify Floating Toast Notification -->
  <div class="toast-box" id="toastBox">
    <svg viewBox="0 0 24 24"><path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"/></svg>
    <span id="toastMsg">Berhasil</span>
  </div>

  <script>
    "use strict";

    // Application State
    const state = {
      queue: [],
      currentIndex: -1,
      isPlaying: false,
      isShuffle: false,
      isRepeat: false,
      volume: 0.75,
      isMuted: false,
      syncedLyrics: [], // Array of { time: seconds, text: string }
      currentLyricIndex: -1,
      autoScrollLyrics: true
    };

    // DOM Elements
    const audio = document.getElementById("audioPlayer");
    const spotifyUrlInput = document.getElementById("spotifyUrlInput");
    const btnImportSpotify = document.getElementById("btnImportSpotify");
    const btnQuickSample = document.getElementById("btnQuickSample");
    const queueList = document.getElementById("queueList");
    const queueCount = document.getElementById("queueCount");
    const btnClearQueue = document.getElementById("btnClearQueue");

    // Player Elements
    const btnPlayPause = document.getElementById("btnPlayPause");
    const playIcon = document.getElementById("playIcon");
    const pauseIcon = document.getElementById("pauseIcon");
    const btnPrev = document.getElementById("btnPrev");
    const btnNext = document.getElementById("btnNext");
    const btnShuffle = document.getElementById("btnShuffle");
    const btnRepeat = document.getElementById("btnRepeat");
    const timeElapsed = document.getElementById("timeElapsed");
    const timeDuration = document.getElementById("timeDuration");
    const seekWrap = document.getElementById("seekWrap");
    const seekFill = document.getElementById("seekFill");
    const seekThumb = document.getElementById("seekThumb");

    // Volume Elements
    const btnMute = document.getElementById("btnMute");
    const volWrap = document.getElementById("volWrap");
    const volFill = document.getElementById("volFill");
    const volThumb = document.getElementById("volThumb");

    // Big Card & Bar Elements
    const npArtwork = document.getElementById("npArtwork");
    const npTitle = document.getElementById("npTitle");
    const npArtist = document.getElementById("npArtist");
    const npStatusText = document.getElementById("npStatusText");
    const pbThumb = document.getElementById("pbThumb");
    const pbTitle = document.getElementById("pbTitle");
    const pbArtist = document.getElementById("pbArtist");

    // Lyrics Elements
    const lyricsScroll = document.getElementById("lyricsScroll");
    const lyricStatusBadge = document.getElementById("lyricStatusBadge");
    const toastBox = document.getElementById("toastBox");
    const toastMsg = document.getElementById("toastMsg");

    // Helper: Toast Message
    let toastTimer = null;
    function showToast(msg) {
      toastMsg.textContent = msg;
      toastBox.classList.add("show");
      if (toastTimer) clearTimeout(toastTimer);
      toastTimer = setTimeout(() => {
        toastBox.classList.remove("show");
      }, 3500);
    }

    // Helper: Format Seconds to M:SS
    function formatTime(sec) {
      if (isNaN(sec) || sec < 0) return "0:00";
      const m = Math.floor(sec / 60);
      const s = Math.floor(sec % 60);
      return `${m}:${s < 10 ? "0" : ""}${s}`;
    }

    // Initialize Volume
    audio.volume = state.volume;

    // -------------------------------------------------------------
    // Spotify Playlist & Track Import Handler
    // -------------------------------------------------------------
    async function importSpotifyUrl(url) {
      if (!url || !url.trim()) {
        showToast("Masukkan link playlist atau lagu Spotify terlebih dahulu");
        return;
      }

      btnImportSpotify.disabled = true;
      btnImportSpotify.innerHTML = `
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" style="animation:spin 1s linear infinite;"><path d="M12 4V2A10 10 0 0 0 2 12h2a8 8 0 0 1 8-8z"/></svg>
        <span>Mengambil...</span>
      `;

      try {
        const resp = await fetch(`./api.php?action=spotify&url=${encodeURIComponent(url.trim())}`);
        const data = await resp.json();

        if (!data.success) {
          throw new Error(data.error || "Gagal memproses link Spotify");
        }

        const wasEmpty = state.queue.length === 0;
        const newTracks = data.tracks;

        // Append to Queue
        state.queue.push(...newTracks);
        renderQueue();
        showToast(`✓ Ditambahkan ${newTracks.length} lagu dari ${data.title}`);

        spotifyUrlInput.value = "";

        // If nothing was playing, play first song
        if (wasEmpty && state.queue.length > 0) {
          playTrack(0);
        }
      } catch (err) {
        showToast("Error: " + err.message);
      } finally {
        btnImportSpotify.disabled = false;
        btnImportSpotify.innerHTML = `
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
          <span>Tambah ke List</span>
        `;
      }
    }

    btnImportSpotify.addEventListener("click", () => {
      importSpotifyUrl(spotifyUrlInput.value);
    });

    spotifyUrlInput.addEventListener("keydown", (e) => {
      if (e.key === "Enter") {
        importSpotifyUrl(spotifyUrlInput.value);
      }
    });

    // Sample Playlist Button (Hits Playlist)
    btnQuickSample.addEventListener("click", () => {
      spotifyUrlInput.value = "https://open.spotify.com/playlist/37i9dQZF1DXcBWIGoYBM5M";
      importSpotifyUrl(spotifyUrlInput.value);
    });

    // -------------------------------------------------------------
    // Queue Management
    // -------------------------------------------------------------
    function renderQueue() {
      queueCount.textContent = `${state.queue.length} lagu`;
      queueList.innerHTML = "";

      if (state.queue.length === 0) {
        queueList.innerHTML = `
          <div style="text-align:center; padding: 40px 10px; color: var(--sp-text-muted); font-size: 13px;">
            Antrean kosong.<br>Tempel link playlist Spotify di atas.
          </div>
        `;
        return;
      }

      state.queue.forEach((track, idx) => {
        const item = document.createElement("div");
        item.className = `queue-item ${idx === state.currentIndex ? "active" : ""}`;
        item.innerHTML = `
          <div class="qi-num">${idx + 1}</div>
          <svg class="qi-play-icon" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
          <img class="qi-thumb" src="${track.cover || 'https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?w=100&auto=format&fit=crop&q=80'}" alt="Art">
          <div class="qi-info">
            <div class="qi-title">${escapeHtml(track.title)}</div>
            <div class="qi-artist">${escapeHtml(track.artist)}</div>
          </div>
          <div class="qi-dur">${formatTime(track.duration || 180)}</div>
          <button class="qi-remove" title="Hapus dari antrean" data-index="${idx}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
          </button>
        `;

        item.addEventListener("click", (e) => {
          if (e.target.closest(".qi-remove")) return;
          playTrack(idx);
        });

        const removeBtn = item.querySelector(".qi-remove");
        removeBtn.addEventListener("click", (e) => {
          e.stopPropagation();
          removeTrack(idx);
        });

        queueList.appendChild(item);
      });
    }

    function removeTrack(index) {
      if (index === state.currentIndex) {
        audio.pause();
        state.isPlaying = false;
        updatePlayPauseUI();
      }
      state.queue.splice(index, 1);
      if (state.currentIndex > index) {
        state.currentIndex--;
      } else if (state.currentIndex === index) {
        if (state.queue.length > 0) {
          playTrack(Math.min(index, state.queue.length - 1));
        } else {
          state.currentIndex = -1;
          resetPlayerUI();
        }
      }
      renderQueue();
    }

    btnClearQueue.addEventListener("click", () => {
      if (state.queue.length === 0) return;
      if (confirm("Kosongkan semua lagu di antrean?")) {
        audio.pause();
        audio.src = "";
        state.queue = [];
        state.currentIndex = -1;
        state.isPlaying = false;
        state.syncedLyrics = [];
        updatePlayPauseUI();
        resetPlayerUI();
        renderQueue();
        renderLyrics();
        showToast("Antrean berhasil dikosongkan");
      }
    });

    function escapeHtml(str) {
      return (str || "").replace(/[&<>"']/g, m => ({
        "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
      })[m]);
    }

    function resetPlayerUI() {
      npTitle.textContent = "Pilih Lagu";
      npArtist.textContent = "Tempel link playlist Spotify di atas";
      npArtwork.src = "https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?w=600&auto=format&fit=crop&q=80";
      pbTitle.textContent = "Belum ada lagu";
      pbArtist.textContent = "Tambahkan link Spotify";
      pbThumb.src = "https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?w=120&auto=format&fit=crop&q=80";
      timeElapsed.textContent = "0:00";
      timeDuration.textContent = "0:00";
      seekFill.style.width = "0%";
      seekThumb.style.left = "0%";
      npStatusText.textContent = "Siap diputar";
    }

    // -------------------------------------------------------------
    // Audio Playback Engine & Fallback Resolver
    // -------------------------------------------------------------
    async function playTrack(index) {
      if (index < 0 || index >= state.queue.length) return;

      state.currentIndex = index;
      const track = state.queue[index];

      // Update UI Meta
      npTitle.textContent = track.title;
      npArtist.textContent = track.artist;
      pbTitle.textContent = track.title;
      pbArtist.textContent = track.artist;

      const coverUrl = track.cover || "https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?w=600&auto=format&fit=crop&q=80";
      npArtwork.src = coverUrl;
      pbThumb.src = coverUrl;

      npStatusText.textContent = "Memuat audio...";
      renderQueue();

      // Check if track has direct audio preview. If not, resolve via open-source audio endpoint
      let audioUrl = track.audio;
      if (!audioUrl) {
        try {
          const res = await fetch(`./api.php?action=resolve_audio&title=${encodeURIComponent(track.title)}&artist=${encodeURIComponent(track.artist)}`);
          const resolveData = await res.json();
          if (resolveData.success && resolveData.audio) {
            audioUrl = resolveData.audio;
            track.audio = audioUrl; // Cache it
            if (resolveData.cover && !track.cover) {
              track.cover = resolveData.cover;
              npArtwork.src = resolveData.cover;
              pbThumb.src = resolveData.cover;
            }
          }
        } catch (e) {
          console.warn("Audio resolve failed:", e);
        }
      }

      if (!audioUrl) {
        npStatusText.textContent = "Audio preview tidak tersedia";
        showToast(`Audio preview untuk "${track.title}" tidak ditemukan`);
        // Try skipping to next track after 2 seconds
        setTimeout(() => {
          if (state.currentIndex === index) playNext();
        }, 2000);
        return;
      }

      audio.src = audioUrl;
      audio.load();

      try {
        await audio.play();
        state.isPlaying = true;
        npStatusText.textContent = "Sedang diputar";
        updatePlayPauseUI();
      } catch (err) {
        console.warn("Autoplay was blocked or failed:", err);
        state.isPlaying = false;
        updatePlayPauseUI();
      }

      // Fetch Synced Lyrics for this song!
      fetchLyrics(track.title, track.artist, track.duration);
    }

    function togglePlayPause() {
      if (state.queue.length === 0) {
        showToast("Silakan tambahkan playlist atau lagu Spotify terlebih dahulu");
        return;
      }

      if (state.currentIndex === -1) {
        playTrack(0);
        return;
      }

      if (audio.paused) {
        audio.play().then(() => {
          state.isPlaying = true;
          updatePlayPauseUI();
        }).catch(err => console.error(err));
      } else {
        audio.pause();
        state.isPlaying = false;
        updatePlayPauseUI();
      }
    }

    function updatePlayPauseUI() {
      if (state.isPlaying) {
        playIcon.style.display = "none";
        pauseIcon.style.display = "block";
        btnPlayPause.title = "Jeda";
      } else {
        playIcon.style.display = "block";
        pauseIcon.style.display = "none";
        btnPlayPause.title = "Putar";
      }
    }

    function playNext() {
      if (state.queue.length === 0) return;
      if (state.isShuffle) {
        let nextIdx = Math.floor(Math.random() * state.queue.length);
        if (state.queue.length > 1 && nextIdx === state.currentIndex) {
          nextIdx = (nextIdx + 1) % state.queue.length;
        }
        playTrack(nextIdx);
      } else {
        const nextIdx = (state.currentIndex + 1) % state.queue.length;
        playTrack(nextIdx);
      }
    }

    function playPrev() {
      if (state.queue.length === 0) return;
      // If current playback > 3 seconds, replay from start
      if (audio.currentTime > 3) {
        audio.currentTime = 0;
        return;
      }
      const prevIdx = (state.currentIndex - 1 + state.queue.length) % state.queue.length;
      playTrack(prevIdx);
    }

    btnPlayPause.addEventListener("click", togglePlayPause);
    btnNext.addEventListener("click", playNext);
    btnPrev.addEventListener("click", playPrev);

    // Audio Event Handlers
    audio.addEventListener("ended", () => {
      if (state.isRepeat) {
        audio.currentTime = 0;
        audio.play();
      } else {
        playNext();
      }
    });

    audio.addEventListener("timeupdate", () => {
      const cur = audio.currentTime;
      const dur = audio.duration || state.queue[state.currentIndex]?.duration || 0;

      timeElapsed.textContent = formatTime(cur);
      timeDuration.textContent = formatTime(dur);

      if (dur > 0) {
        const pct = (cur / dur) * 100;
        seekFill.style.width = pct + "%";
        seekThumb.style.left = pct + "%";
      }

      // Synchronize Lyrics!
      syncLyricsWithTime(cur);
    });

    // Seek Click & Drag Handler
    let isSeeking = false;
    function handleSeek(e) {
      const rect = seekWrap.getBoundingClientRect();
      const clickX = Math.max(0, Math.min(e.clientX - rect.left, rect.width));
      const pct = clickX / rect.width;
      const dur = audio.duration || state.queue[state.currentIndex]?.duration || 0;
      if (dur > 0) {
        audio.currentTime = pct * dur;
      }
    }

    seekWrap.addEventListener("mousedown", (e) => {
      isSeeking = true;
      handleSeek(e);
      const onMouseMove = (ev) => {
        if (isSeeking) handleSeek(ev);
      };
      const onMouseUp = () => {
        isSeeking = false;
        window.removeEventListener("mousemove", onMouseMove);
        window.removeEventListener("mouseup", onMouseUp);
      };
      window.addEventListener("mousemove", onMouseMove);
      window.addEventListener("mouseup", onMouseUp);
    });

    // Shuffle & Repeat Toggles
    btnShuffle.addEventListener("click", () => {
      state.isShuffle = !state.isShuffle;
      btnShuffle.classList.toggle("active", state.isShuffle);
      showToast(state.isShuffle ? "Acak lagu: Aktif" : "Acak lagu: Nonaktif");
    });

    btnRepeat.addEventListener("click", () => {
      state.isRepeat = !state.isRepeat;
      btnRepeat.classList.toggle("active", state.isRepeat);
      showToast(state.isRepeat ? "Ulangi lagu: Aktif" : "Ulangi lagu: Nonaktif");
    });

    // Volume Controls
    function handleVolume(e) {
      const rect = volWrap.getBoundingClientRect();
      const clickX = Math.max(0, Math.min(e.clientX - rect.left, rect.width));
      const pct = clickX / rect.width;
      state.volume = pct;
      audio.volume = pct;
      volFill.style.width = (pct * 100) + "%";
      volThumb.style.left = (pct * 100) + "%";
    }

    volWrap.addEventListener("click", handleVolume);

    btnMute.addEventListener("click", () => {
      state.isMuted = !state.isMuted;
      audio.muted = state.isMuted;
      if (state.isMuted) {
        volFill.style.width = "0%";
        volThumb.style.left = "0%";
      } else {
        volFill.style.width = (state.volume * 100) + "%";
        volThumb.style.left = (state.volume * 100) + "%";
      }
    });

    // -------------------------------------------------------------
    // Synchronized Lyrics Engine (LRCLIB open-source integration)
    // -------------------------------------------------------------
    async function fetchLyrics(title, artist, duration) {
      lyricStatusBadge.textContent = "Mencari lirik...";
      state.syncedLyrics = [];
      state.currentLyricIndex = -1;

      try {
        const res = await fetch(`./api.php?action=lyrics&title=${encodeURIComponent(title)}&artist=${encodeURIComponent(artist)}&duration=${duration || 0}`);
        const data = await res.json();

        if (data.success && data.syncedLyrics) {
          parseLrcLyrics(data.syncedLyrics);
          lyricStatusBadge.textContent = "Sync Aktif";
          renderLyrics();
        } else if (data.success && data.plainLyrics) {
          // Fallback plain lyrics (unsynced)
          parsePlainLyrics(data.plainLyrics);
          lyricStatusBadge.textContent = "Lirik Teks";
          renderLyrics();
        } else {
          showNoLyrics("Lirik tidak ditemukan untuk lagu ini.");
        }
      } catch (err) {
        console.warn("Lyrics fetch error:", err);
        showNoLyrics("Tidak dapat memuat lirik saat ini.");
      }
    }

    function parseLrcLyrics(lrcText) {
      const lines = lrcText.split("\n");
      const result = [];
      const timeRegex = /\[(\d{2}):(\d{2}(?:\.\d{1,3})?)\]/g;

      for (const line of lines) {
        const text = line.replace(timeRegex, "").trim();
        let match;
        timeRegex.lastIndex = 0;
        while ((match = timeRegex.exec(line)) !== null) {
          const min = parseFloat(match[1]);
          const sec = parseFloat(match[2]);
          const time = min * 60 + sec;
          if (text) {
            result.push({ time, text });
          }
        }
      }

      result.sort((a, b) => a.time - b.time);
      state.syncedLyrics = result;
    }

    function parsePlainLyrics(plain) {
      const lines = plain.split("\n").filter(l => l.trim().length > 0);
      state.syncedLyrics = lines.map(text => ({ time: null, text }));
    }

    function showNoLyrics(msg) {
      lyricStatusBadge.textContent = "Tidak Tersedia";
      lyricsScroll.innerHTML = `
        <div class="lyrics-empty">
          <svg viewBox="0 0 24 24"><path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3zm5-3c0 2.76-2.24 5-5 5s-5-2.24-5-5H5c0 3.53 2.61 6.43 6 6.92V21h2v-3.08c3.39-.49 6-3.39 6-6.92h-2z"/></svg>
          <h3>${escapeHtml(msg)}</h3>
          <p>Lirik belum tersedia dalam database terbuka LRCLIB untuk judul ini.</p>
        </div>
      `;
    }

    function renderLyrics() {
      if (state.syncedLyrics.length === 0) return;

      lyricsScroll.innerHTML = "";
      state.syncedLyrics.forEach((item, idx) => {
        const div = document.createElement("div");
        div.className = "lyric-line";
        div.id = `lyric-${idx}`;
        div.textContent = item.text;

        // Click lyric to jump to time!
        if (item.time !== null) {
          div.addEventListener("click", () => {
            audio.currentTime = item.time;
            if (audio.paused) audio.play();
          });
        }

        lyricsScroll.appendChild(div);
      });
    }

    function syncLyricsWithTime(currentTime) {
      if (state.syncedLyrics.length === 0 || state.syncedLyrics[0].time === null) return;

      let activeIndex = -1;
      for (let i = 0; i < state.syncedLyrics.length; i++) {
        if (currentTime >= state.syncedLyrics[i].time - 0.25) {
          activeIndex = i;
        } else {
          break;
        }
      }

      if (activeIndex !== state.currentLyricIndex && activeIndex !== -1) {
        // Remove previous active
        if (state.currentLyricIndex !== -1) {
          const prevEl = document.getElementById(`lyric-${state.currentLyricIndex}`);
          if (prevEl) {
            prevEl.classList.remove("active");
          }
        }

        state.currentLyricIndex = activeIndex;
        const currentEl = document.getElementById(`lyric-${activeIndex}`);
        if (currentEl) {
          currentEl.classList.add("active");

          // Smooth Spotify auto-scroll to center active line
          if (state.autoScrollLyrics) {
            const containerHeight = lyricsScroll.clientHeight;
            const targetScroll = currentEl.offsetTop - (containerHeight / 2) + (currentEl.clientHeight / 2);
            lyricsScroll.scrollTo({
              top: Math.max(0, targetScroll),
              behavior: "smooth"
            });
          }
        }
      }
    }

    // Toggle views (Lyrics & Queue panels)
    const btnToggleLyrics = document.getElementById("btnToggleLyrics");
    const btnToggleQueue = document.getElementById("btnToggleQueue");
    const lyricsContainer = document.getElementById("lyricsContainer");
    const queueContainer = document.getElementById("queueContainer");

    btnToggleLyrics.addEventListener("click", () => {
      const isVisible = lyricsContainer.style.display !== "none";
      lyricsContainer.style.display = isVisible ? "none" : "flex";
      btnToggleLyrics.classList.toggle("active", !isVisible);
    });

    btnToggleQueue.addEventListener("click", () => {
      const isVisible = queueContainer.style.display !== "none";
      queueContainer.style.display = isVisible ? "none" : "flex";
      btnToggleQueue.classList.toggle("active", !isVisible);
    });

    // Keyboard Shortcuts (Space for Play/Pause, Arrow Left/Right for Seek)
    window.addEventListener("keydown", (e) => {
      if (e.target.tagName === "INPUT" || e.target.tagName === "TEXTAREA") return;
      if (e.code === "Space") {
        e.preventDefault();
        togglePlayPause();
      } else if (e.code === "ArrowRight") {
        audio.currentTime = Math.min(audio.duration || 0, audio.currentTime + 5);
      } else if (e.code === "ArrowLeft") {
        audio.currentTime = Math.max(0, audio.currentTime - 5);
      }
    });

    // On Load: Auto-load default popular hits so page is immediately ready and beautiful!
    window.addEventListener("DOMContentLoaded", () => {
      // Load top hits playlist initially
      importSpotifyUrl("https://open.spotify.com/playlist/37i9dQZF1DXcBWIGoYBM5M");
    });
  </script>
</body>
</html>
