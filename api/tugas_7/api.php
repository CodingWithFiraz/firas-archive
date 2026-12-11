<?php
/**
 * Spotify & Music Data Proxy API
 * Provides endpoints to fetch Spotify playlist/album/track metadata,
 * fallback audio previews, and synchronized lyrics via LRCLIB.
 */

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$action = $_GET['action'] ?? '';

function fetchUrl($url, $customHeaders = []) {
    $defaultHeaders = [
        "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36",
        "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,application/json,*/*;q=0.8",
        "Accept-Language: en-US,en;q=0.9"
    ];
    $headers = array_merge($defaultHeaders, $customHeaders);

    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 12);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $res = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($httpCode >= 200 && $httpCode < 400 && $res) {
            return $res;
        }
    }

    $opts = [
        'http' => [
            'method' => 'GET',
            'header' => implode("\r\n", $headers) . "\r\n",
            'timeout' => 12,
            'ignore_errors' => true
        ],
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false
        ]
    ];
    $context = stream_context_create($opts);
    return @file_get_contents($url, false, $context);
}

function cleanString($str) {
    // Remove unwanted featured artist tags or punctuation for better search matching
    $cleaned = preg_replace('/\s*[\(\[\{](feat|ft|with)[\.\s].*?[\)\]\}]/i', '', $str);
    return trim($cleaned);
}

function getAudioFallback($title, $artist) {
    $cleanTitle = cleanString($title);
    $query = urlencode("$cleanTitle $artist");
    $url = "https://itunes.apple.com/search?term={$query}&entity=song&limit=1";
    $json = fetchUrl($url);
    if ($json) {
        $data = json_decode($json, true);
        if (!empty($data['results'][0]['previewUrl'])) {
            return [
                'audio' => $data['results'][0]['previewUrl'],
                'cover' => str_replace('100x100bb', '600x600bb', $data['results'][0]['artworkUrl100'] ?? '')
            ];
        }
    }
    return ['audio' => null, 'cover' => null];
}

// -------------------------------------------------------------
// Action: spotify (Fetch playlist, album, or track)
// -------------------------------------------------------------
if ($action === 'spotify') {
    $rawUrl = trim($_GET['url'] ?? '');
    if (empty($rawUrl)) {
        echo json_encode(['success' => false, 'error' => 'URL Spotify harus diisi']);
        exit;
    }

    // Match Spotify URL formats:
    // https://open.spotify.com/playlist/{id}
    // https://open.spotify.com/album/{id}
    // https://open.spotify.com/track/{id}
    // spotify:playlist:{id}
    $type = 'playlist';
    $id = '';

    if (preg_match('/open\.spotify\.com\/(playlist|album|track)\/([a-zA-Z0-9]+)/i', $rawUrl, $matches)) {
        $type = strtolower($matches[1]);
        $id = $matches[2];
    } elseif (preg_match('/spotify:(playlist|album|track):([a-zA-Z0-9]+)/i', $rawUrl, $matches)) {
        $type = strtolower($matches[1]);
        $id = $matches[2];
    } else {
        echo json_encode(['success' => false, 'error' => 'Format link Spotify tidak valid. Masukkan link playlist, album, atau lagu dari Spotify.']);
        exit;
    }

    $embedUrl = "https://open.spotify.com/embed/{$type}/{$id}";
    $html = fetchUrl($embedUrl);

    if (!$html) {
        echo json_encode(['success' => false, 'error' => 'Gagal mengambil data dari Spotify embed.']);
        exit;
    }

    $tracks = [];
    $title = 'Spotify Playlist';
    $cover = '';

    if (preg_match('/<script id="__NEXT_DATA__"[^>]*>(.*?)<\/script>/s', $html, $scriptMatches)) {
        $jsonData = json_decode($scriptMatches[1], true);
        $entity = $jsonData['props']['pageProps']['state']['data']['entity'] ?? null;

        if ($entity) {
            $title = $entity['name'] ?? $entity['title'] ?? 'Spotify Playlist';
            if (!empty($entity['coverArt']['sources'])) {
                $cover = $entity['coverArt']['sources'][0]['url'] ?? '';
            }

            $rawTracks = [];
            if ($type === 'track') {
                $rawTracks[] = $entity;
            } elseif (!empty($entity['trackList'])) {
                $rawTracks = $entity['trackList'];
            }

            foreach ($rawTracks as $index => $item) {
                $trackTitle = $item['title'] ?? ($item['name'] ?? 'Unknown Title');
                $trackArtist = $item['subtitle'] ?? ($item['artists'][0]['name'] ?? 'Unknown Artist');
                $durationMs = $item['duration'] ?? 180000;
                $audioUrl = $item['audioPreview']['url'] ?? null;
                $trackCover = $cover;

                // Track cover fallback if present on track level
                if (!empty($item['coverArt']['sources'][0]['url'])) {
                    $trackCover = $item['coverArt']['sources'][0]['url'];
                }

                $tracks[] = [
                    'id' => $item['uri'] ?? ("spotify:track:" . ($item['id'] ?? $index)),
                    'title' => $trackTitle,
                    'artist' => $trackArtist,
                    'duration' => round($durationMs / 1000),
                    'audio' => $audioUrl,
                    'cover' => $trackCover,
                    'hasDirectAudio' => !empty($audioUrl)
                ];
            }
        }
    }

    // Fallback: If __NEXT_DATA__ was not found or empty tracklist, try oEmbed
    if (empty($tracks)) {
        $oembedUrl = "https://open.spotify.com/oembed?url=" . urlencode($rawUrl);
        $oembedJson = fetchUrl($oembedUrl);
        if ($oembedJson) {
            $oembedData = json_decode($oembedJson, true);
            if (!empty($oembedData['title'])) {
                $title = $oembedData['title'];
                $cover = $oembedData['thumbnail_url'] ?? '';
                // Add single item for oEmbed track
                $tracks[] = [
                    'id' => 'spotify:track:' . $id,
                    'title' => $title,
                    'artist' => 'Spotify',
                    'duration' => 180,
                    'audio' => null,
                    'cover' => $cover,
                    'hasDirectAudio' => false
                ];
            }
        }
    }

    if (empty($tracks)) {
        echo json_encode([
            'success' => false,
            'error' => 'Tidak dapat menemukan lagu pada playlist ini. Pastikan playlist bersifat Publik di Spotify.'
        ]);
        exit;
    }

    echo json_encode([
        'success' => true,
        'type' => $type,
        'title' => $title,
        'cover' => $cover,
        'total' => count($tracks),
        'tracks' => $tracks
    ]);
    exit;
}

// -------------------------------------------------------------
// Action: resolve_audio (Resolve audio stream if track has no audioPreview)
// -------------------------------------------------------------
if ($action === 'resolve_audio') {
    $title = trim($_GET['title'] ?? '');
    $artist = trim($_GET['artist'] ?? '');

    if (empty($title)) {
        echo json_encode(['success' => false, 'error' => 'Title is required']);
        exit;
    }

    $fallback = getAudioFallback($title, $artist);
    if ($fallback['audio']) {
        echo json_encode([
            'success' => true,
            'audio' => $fallback['audio'],
            'cover' => $fallback['cover']
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Audio preview tidak ditemukan untuk lagu ini'
        ]);
    }
    exit;
}

// -------------------------------------------------------------
// Action: lyrics (Get synced LRC lyrics from LRCLIB open-source API)
// -------------------------------------------------------------
if ($action === 'lyrics') {
    $trackName = trim($_GET['title'] ?? '');
    $artistName = trim($_GET['artist'] ?? '');
    $duration = intval($_GET['duration'] ?? 0);

    if (empty($trackName)) {
        echo json_encode(['success' => false, 'error' => 'Track title is required']);
        exit;
    }

    // Clean track name for higher match rate (e.g., remove "(Remastered 2021)" or "- Radio Edit")
    $cleanTrack = cleanString($trackName);
    $cleanArtist = cleanString($artistName);

    $lrclibHeaders = [
        "User-Agent: SpotifyWebPlayer/1.0 (https://github.com/afgan/spotify-web-player)"
    ];

    $lrcData = null;

    // Try 1: Exact match with duration
    $params = [
        'track_name' => $cleanTrack,
        'artist_name' => $cleanArtist
    ];
    if ($duration > 0) {
        $params['duration'] = $duration;
    }

    $urlExact = "https://lrclib.net/api/get?" . http_build_query($params);
    $res = fetchUrl($urlExact, $lrclibHeaders);

    if ($res) {
        $parsed = json_decode($res, true);
        if (!empty($parsed['syncedLyrics']) || !empty($parsed['plainLyrics'])) {
            $lrcData = $parsed;
        }
    }

    // Try 2: General search query if exact match not found
    if (!$lrcData) {
        $searchQuery = trim("$cleanTrack $cleanArtist");
        $urlSearch = "https://lrclib.net/api/search?" . http_build_query(['q' => $searchQuery]);
        $searchRes = fetchUrl($urlSearch, $lrclibHeaders);

        if ($searchRes) {
            $list = json_decode($searchRes, true);
            if (is_array($list) && count($list) > 0) {
                // Find first with syncedLyrics, or fall back to plainLyrics
                foreach ($list as $cand) {
                    if (!empty($cand['syncedLyrics'])) {
                        $lrcData = $cand;
                        break;
                    }
                }
                if (!$lrcData && !empty($list[0])) {
                    $lrcData = $list[0];
                }
            }
        }
    }

    if ($lrcData) {
        echo json_encode([
            'success' => true,
            'syncedLyrics' => $lrcData['syncedLyrics'] ?? null,
            'plainLyrics' => $lrcData['plainLyrics'] ?? null,
            'instrumental' => $lrcData['instrumental'] ?? false,
            'trackName' => $lrcData['trackName'] ?? $trackName,
            'artistName' => $lrcData['artistName'] ?? $artistName
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Lirik tidak ditemukan untuk lagu ini'
        ]);
    }
    exit;
}

// -------------------------------------------------------------
// Action: search (Quick search for songs)
// -------------------------------------------------------------
if ($action === 'search') {
    $q = trim($_GET['q'] ?? '');
    if (empty($q)) {
        echo json_encode(['success' => false, 'error' => 'Query is required']);
        exit;
    }

    $query = urlencode($q);
    $url = "https://itunes.apple.com/search?term={$query}&entity=song&limit=15";
    $json = fetchUrl($url);
    if ($json) {
        $res = json_decode($json, true);
        $results = [];
        if (!empty($res['results'])) {
            foreach ($res['results'] as $item) {
                $results[] = [
                    'id' => 'itunes:' . ($item['trackId'] ?? uniqid()),
                    'title' => $item['trackName'] ?? 'Unknown',
                    'artist' => $item['artistName'] ?? 'Unknown',
                    'duration' => round(($item['trackTimeMillis'] ?? 180000) / 1000),
                    'audio' => $item['previewUrl'] ?? null,
                    'cover' => str_replace('100x100bb', '600x600bb', $item['artworkUrl100'] ?? ''),
                    'hasDirectAudio' => !empty($item['previewUrl'])
                ];
            }
        }
        echo json_encode(['success' => true, 'tracks' => $results]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Search failed']);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid action. Supported: spotify, resolve_audio, lyrics, search']);
