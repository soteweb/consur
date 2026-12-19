<?php

namespace App\Services;

use App\Models\Setting;
use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

class InstagramFeedService
{
    public const CACHE_KEY = 'consur_instagram_feed_v1';

    private const SPANISH_MONTHS = [
        1 => 'Ene',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Abr',
        5 => 'May',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Ago',
        9 => 'Sep',
        10 => 'Oct',
        11 => 'Nov',
        12 => 'Dic',
    ];

    /**
     * Devuelve hasta $limit publicaciones de Instagram cacheadas por 6 horas.
     *
     * @return list<array<string, mixed>>
     */
    public static function getPosts(int $limit = 12): array
    {
        $posts = Cache::remember(self::CACHE_KEY, now()->addHours(6), function (): array {
            $result = self::syncWithStatus();
            if (! empty($result['items'])) {
                return $result['items'];
            }

            return self::loadFallbackJson();
        });

        return array_slice($posts, 0, $limit);
    }

    /**
     * Fuerza una sincronización inmediata limpiando la caché previa.
     *
     * @return array{ok: bool, count: int, source: string, message: string, items: list<array<string, mixed>>}
     */
    public static function forceSync(): array
    {
        Cache::forget(self::CACHE_KEY);
        $result = self::syncWithStatus();

        if (! empty($result['items'])) {
            Cache::put(self::CACHE_KEY, $result['items'], now()->addHours(6));
        }

        return $result;
    }

    /**
     * Sincroniza desde la fuente configurada y devuelve solo el listado de posteos.
     *
     * @return list<array<string, mixed>>
     */
    public static function syncFromSource(): array
    {
        return self::syncWithStatus()['items'];
    }

    /**
     * Ejecuta la sincronización con prioridad:
     * 1) API Oficial de Instagram (Meta Graph API)
     * 2) Feed JSON externo (ej. Behold.so)
     * 3) Respaldo legacy (solo si no hay 1 ni 2 configurados)
     * 4) Último archivo local guardado (storage/app/instagram_feed.json)
     *
     * @return array{ok: bool, count: int, source: string, message: string, items: list<array<string, mixed>>}
     */
    public static function syncWithStatus(): array
    {
        $targetDir = public_path('images/instagram');
        if (! is_dir($targetDir)) {
            @mkdir($targetDir, 0775, true);
        }

        $username = self::configuredUsername();
        $token = self::configuredAccessToken();
        $feedUrl = self::configuredFeedUrl();
        $lastError = '';

        // 1. API Oficial de Instagram (Meta Graph API)
        if ($token !== '') {
            $graphResult = self::fetchFromGraphApi($token, $username, $targetDir);
            if (! empty($graphResult['items'])) {
                self::saveFallbackJson($graphResult['items']);
                self::recordSyncMeta('graph_api', count($graphResult['items']), '');

                return [
                    'ok' => true,
                    'count' => count($graphResult['items']),
                    'source' => 'graph_api',
                    'message' => 'Sincronizado correctamente desde la API oficial de Instagram (' . count($graphResult['items']) . ' publicaciones).',
                    'items' => $graphResult['items'],
                ];
            }

            $lastError = $graphResult['error'] ?: 'No se pudieron obtener publicaciones desde Meta Graph API.';
        }

        // 2. Feed JSON externo (ej. Behold.so)
        if ($feedUrl !== '') {
            $jsonResult = self::fetchFromJsonFeed($feedUrl, $username, $targetDir);
            if (! empty($jsonResult['items'])) {
                self::saveFallbackJson($jsonResult['items']);
                self::recordSyncMeta('json_feed', count($jsonResult['items']), '');

                return [
                    'ok' => true,
                    'count' => count($jsonResult['items']),
                    'source' => 'json_feed',
                    'message' => 'Sincronizado correctamente desde el Feed JSON (' . count($jsonResult['items']) . ' publicaciones).',
                    'items' => $jsonResult['items'],
                ];
            }

            $lastError = $jsonResult['error'] ?: 'No se pudieron obtener publicaciones desde la URL de Feed JSON.';
        }

        // 3. Respaldo legacy temporal (solo si no se configuró Token oficial ni Feed JSON)
        if ($token === '' && $feedUrl === '') {
            $legacyItems = self::fetchFromLegacySource($username, $targetDir);
            if (! empty($legacyItems)) {
                self::saveFallbackJson($legacyItems);
                self::recordSyncMeta('legacy_wp', count($legacyItems), '');

                return [
                    'ok' => true,
                    'count' => count($legacyItems),
                    'source' => 'legacy_wp',
                    'message' => 'Sincronizado desde respaldo temporal (' . count($legacyItems) . ' publicaciones). Configurá el Token oficial de Meta o una URL Behold.so antes de migrar el dominio.',
                    'items' => $legacyItems,
                ];
            }
        }

        // 4. Fallback local (último JSON válido guardado en storage)
        $fallback = self::loadFallbackJson();
        self::recordSyncMeta('fallback_cache', count($fallback), $lastError);

        return [
            'ok' => false,
            'count' => count($fallback),
            'source' => 'fallback_cache',
            'message' => $lastError !== ''
                ? $lastError . ' Se mantienen las últimas ' . count($fallback) . ' publicaciones guardadas en caché local.'
                : 'No hay una fuente externa activa. Se muestran ' . count($fallback) . ' publicaciones desde caché local.',
            'items' => $fallback,
        ];
    }

    /**
     * Renueva automáticamente un token de larga duración de Instagram Graph API (válido por 60 días).
     *
     * @return array{ok: bool, message: string, expires_at: ?string}
     */
    public static function refreshLongLivedToken(): array
    {
        $token = self::configuredAccessToken();
        if ($token === '') {
            return [
                'ok' => false,
                'message' => 'No hay ningún Token de Instagram configurado para renovar.',
                'expires_at' => null,
            ];
        }

        try {
            $response = Http::timeout(15)->get('https://graph.instagram.com/refresh_access_token', [
                'grant_type' => 'ig_refresh_token',
                'access_token' => $token,
            ]);

            $payload = $response->json();

            if (! $response->successful() || ! is_array($payload) || empty($payload['access_token'])) {
                $apiError = is_array($payload) ? (string) ($payload['error']['message'] ?? '') : '';
                $msg = 'Meta rechazó la renovación del token' . ($apiError !== '' ? ': ' . $apiError : ' (HTTP ' . $response->status() . ').');
                self::saveSettingSafe('instagram_last_error', $msg);

                return [
                    'ok' => false,
                    'message' => $msg,
                    'expires_at' => null,
                ];
            }

            $newToken = trim((string) $payload['access_token']);
            $expiresIn = (int) ($payload['expires_in'] ?? 5184000);
            $expiresAt = now()->addSeconds($expiresIn)->toIso8601String();

            self::saveSettingSafe('instagram_access_token', $newToken);
            self::saveSettingSafe('instagram_token_refreshed_at', now()->toIso8601String());
            self::saveSettingSafe('instagram_token_expires_at', $expiresAt);
            self::saveSettingSafe('instagram_last_error', '');

            return [
                'ok' => true,
                'message' => 'Token de Instagram renovado con éxito (válido hasta ' . now()->addSeconds($expiresIn)->format('d/m/Y') . ').',
                'expires_at' => $expiresAt,
            ];
        } catch (Throwable $e) {
            Log::warning('Error renovando token de Instagram: ' . $e->getMessage());

            return [
                'ok' => false,
                'message' => 'Error de conexión al renovar el token: ' . $e->getMessage(),
                'expires_at' => null,
            ];
        }
    }

    /**
     * Consulta la API oficial de Instagram Graph API.
     *
     * @return array{items: list<array<string, mixed>>, error: string}
     */
    protected static function fetchFromGraphApi(string $token, string $defaultUsername, string $targetDir): array
    {
        try {
            $fields = 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp,username,like_count,comments_count';
            $response = Http::timeout(12)->get('https://graph.instagram.com/me/media', [
                'fields' => $fields,
                'limit' => 12,
                'access_token' => $token,
            ]);

            // Si el tipo de token no permite like_count/comments_count, reintentar con los campos básicos
            if (! $response->successful()) {
                $basicResponse = Http::timeout(12)->get('https://graph.instagram.com/me/media', [
                    'fields' => 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp,username',
                    'limit' => 12,
                    'access_token' => $token,
                ]);
                if ($basicResponse->successful()) {
                    $response = $basicResponse;
                }
            }

            $data = $response->json();
            if (! $response->successful() || ! is_array($data) || empty($data['data']) || ! is_array($data['data'])) {
                $apiError = is_array($data) ? (string) ($data['error']['message'] ?? '') : '';

                return [
                    'items' => [],
                    'error' => 'Meta Graph API respondió error' . ($apiError !== '' ? ': ' . $apiError : ' (HTTP ' . $response->status() . ').'),
                ];
            }

            $avatarPath = self::resolveAvatarPath();
            $items = [];

            foreach ($data['data'] as $row) {
                if (! is_array($row) || empty($row['id'])) {
                    continue;
                }

                $id = 'ig_' . $row['id'];
                $mediaTypeRaw = strtoupper((string) ($row['media_type'] ?? 'IMAGE'));
                $rawImg = $mediaTypeRaw === 'VIDEO'
                    ? (string) ($row['thumbnail_url'] ?? $row['media_url'] ?? '')
                    : (string) ($row['media_url'] ?? '');

                $localImg = self::cacheImageLocally($id, $rawImg, $targetDir);
                $ts = isset($row['timestamp']) ? (strtotime((string) $row['timestamp']) ?: time()) : time();

                $items[] = [
                    'id' => $id,
                    'username' => (string) ($row['username'] ?? $defaultUsername),
                    'avatar' => $avatarPath,
                    'date_label' => self::formatSpanishDate($ts),
                    'timestamp' => $ts,
                    'type' => self::normalizeMediaType($mediaTypeRaw),
                    'url' => (string) ($row['permalink'] ?? 'https://www.instagram.com/' . $defaultUsername . '/'),
                    'image' => $localImg ?: $rawImg,
                    'caption' => (string) ($row['caption'] ?? ''),
                    'likes' => (int) ($row['like_count'] ?? 0),
                    'comments' => (int) ($row['comments_count'] ?? 0),
                ];
            }

            return ['items' => $items, 'error' => ''];
        } catch (Throwable $e) {
            Log::warning('Error consultando Instagram Graph API: ' . $e->getMessage());

            return ['items' => [], 'error' => 'Error de conexión con Meta Graph API: ' . $e->getMessage()];
        }
    }

    /**
     * Consulta un Feed JSON externo (compatible con Behold.so v1/v2 y JSON estándar).
     *
     * @return array{items: list<array<string, mixed>>, error: string}
     */
    protected static function fetchFromJsonFeed(string $feedUrl, string $defaultUsername, string $targetDir): array
    {
        if (! str_starts_with(strtolower($feedUrl), 'https://')) {
            return ['items' => [], 'error' => 'La URL del Feed JSON debe comenzar con https://'];
        }

        try {
            $response = Http::timeout(12)
                ->withHeaders(['Accept' => 'application/json'])
                ->get($feedUrl);

            $payload = $response->json();
            if (! $response->successful() || ! is_array($payload)) {
                return ['items' => [], 'error' => 'No se pudo leer el Feed JSON (HTTP ' . $response->status() . ').'];
            }

            $profileUsername = $defaultUsername;
            $avatarPath = self::resolveAvatarPath();

            // Soporte para Behold.so v2: { username, profilePictureUrl, posts: [...] }
            $rows = $payload;
            if (isset($payload['posts']) && is_array($payload['posts'])) {
                $rows = $payload['posts'];
                if (! empty($payload['username']) && is_string($payload['username'])) {
                    $profileUsername = $payload['username'];
                }
                if (! empty($payload['profilePictureUrl']) && is_string($payload['profilePictureUrl'])) {
                    $cachedAvatar = self::cacheImageLocally('avatar', $payload['profilePictureUrl'], $targetDir);
                    if ($cachedAvatar !== null) {
                        $avatarPath = $cachedAvatar;
                    }
                }
            } elseif (isset($payload['data']) && is_array($payload['data'])) {
                $rows = $payload['data'];
            }

            $items = [];
            foreach (array_slice($rows, 0, 12) as $row) {
                if (! is_array($row)) {
                    continue;
                }

                $rawId = (string) ($row['id'] ?? uniqid('feed_'));
                $id = 'feed_' . $rawId;
                $mediaTypeRaw = strtoupper((string) ($row['mediaType'] ?? $row['media_type'] ?? 'IMAGE'));

                $rawImg = '';
                if ($mediaTypeRaw === 'VIDEO') {
                    $rawImg = (string) ($row['thumbnailUrl'] ?? $row['thumbnail_url'] ?? $row['sizes']['medium']['mediaUrl'] ?? $row['mediaUrl'] ?? $row['media_url'] ?? '');
                } else {
                    $rawImg = (string) ($row['sizes']['medium']['mediaUrl'] ?? $row['mediaUrl'] ?? $row['media_url'] ?? $row['thumbnailUrl'] ?? $row['image'] ?? '');
                }

                if ($rawImg === '') {
                    continue;
                }

                $localImg = self::cacheImageLocally($id, $rawImg, $targetDir);
                $tsRaw = $row['timestamp'] ?? null;
                $ts = is_numeric($tsRaw) ? (int) $tsRaw : (is_string($tsRaw) ? (strtotime($tsRaw) ?: time()) : time());

                $items[] = [
                    'id' => $id,
                    'username' => (string) ($row['username'] ?? $profileUsername),
                    'avatar' => $avatarPath,
                    'date_label' => self::formatSpanishDate($ts),
                    'timestamp' => $ts,
                    'type' => self::normalizeMediaType($mediaTypeRaw),
                    'url' => (string) ($row['permalink'] ?? $row['url'] ?? 'https://www.instagram.com/' . $profileUsername . '/'),
                    'image' => $localImg ?: $rawImg,
                    'caption' => (string) ($row['prunedCaption'] ?? $row['caption'] ?? ''),
                    'likes' => (int) ($row['likeCount'] ?? $row['like_count'] ?? $row['likes'] ?? 0),
                    'comments' => (int) ($row['commentsCount'] ?? $row['comments_count'] ?? $row['comments'] ?? 0),
                ];
            }

            if ($items === []) {
                return ['items' => [], 'error' => 'El Feed JSON respondió correctamente pero no contiene publicaciones válidas.'];
            }

            return ['items' => $items, 'error' => ''];
        } catch (Throwable $e) {
            Log::warning('Error consultando Instagram JSON Feed: ' . $e->getMessage());

            return ['items' => [], 'error' => 'Error de conexión con el Feed JSON: ' . $e->getMessage()];
        }
    }

    /**
     * Respaldo legacy temporal mientras el sitio antiguo siga publicado (sin token ni feed URL configurados).
     *
     * @return list<array<string, mixed>>
     */
    protected static function fetchFromLegacySource(string $defaultUsername, string $targetDir): array
    {
        try {
            $response = Http::timeout(10)
                ->withUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36')
                ->get('https://consur.com.py/');

            if (! $response->successful()) {
                return [];
            }

            $html = $response->body();
            if ($html === '' || ! str_contains($html, 'sbi_images')) {
                return [];
            }

            $dom = new DOMDocument();
            @$dom->loadHTML('<?xml encoding="UTF-8">' . $html);
            $xpath = new DOMXPath($dom);

            $nodes = $xpath->query('//div[@id="sbi_images"]/div[contains(@class, "sbi_item")]');
            if (! $nodes || $nodes->length === 0) {
                return [];
            }

            $avatarPath = self::resolveAvatarPath();
            $items = [];

            foreach ($nodes as $node) {
                $id = $node->getAttribute('id') ?: ('sbi_' . uniqid());
                $timestamp = (int) $node->getAttribute('data-date');
                $commentsCount = (int) $node->getAttribute('data-numcomments');
                $classes = $node->getAttribute('class');

                $dateNode = $xpath->query('.//div[contains(@class, "sbi-user-info-inner")]/span', $node)->item(0);
                $dateStr = $dateNode ? trim($dateNode->textContent) : self::formatSpanishDate($timestamp ?: time());

                $captionNode = $xpath->query('.//span[contains(@class, "sbi_caption")]', $node)->item(0);
                $caption = $captionNode ? trim($captionNode->textContent) : '';

                $lbNode = $xpath->query('.//a[contains(@class, "sbi_lb-link")]', $node)->item(0);
                $postUrl = $lbNode ? $lbNode->getAttribute('data-url') : '';
                $mediaType = $lbNode ? $lbNode->getAttribute('data-media-type') : '';
                if (! $mediaType) {
                    $mediaType = str_contains($classes, 'sbi_type_video') ? 'reels' : (str_contains($classes, 'sbi_type_carousel') ? 'carousel' : 'image');
                }

                $photoNode = $xpath->query('.//a[contains(@class, "sbi_photo")]', $node)->item(0);
                $fullRes = $photoNode ? html_entity_decode($photoNode->getAttribute('data-full-res')) : '';
                if (! $postUrl && $photoNode) {
                    $postUrl = $photoNode->getAttribute('href');
                }

                $likesNode = $xpath->query('.//span[contains(@class, "sbi_likes")]', $node)->item(0);
                $likesCount = $likesNode ? (int) preg_replace('/\D/', '', $likesNode->textContent) : 0;

                $localImg = self::cacheImageLocally($id, $fullRes, $targetDir);

                $items[] = [
                    'id' => $id,
                    'username' => $defaultUsername,
                    'avatar' => $avatarPath,
                    'date_label' => $dateStr,
                    'timestamp' => $timestamp,
                    'type' => $mediaType,
                    'url' => $postUrl ?: 'https://www.instagram.com/' . $defaultUsername . '/',
                    'image' => $localImg ?: $fullRes,
                    'caption' => $caption,
                    'likes' => $likesCount,
                    'comments' => $commentsCount,
                ];
            }

            return $items;
        } catch (Throwable) {
            return [];
        }
    }

    protected static function cacheImageLocally(string $id, string $remoteUrl, string $targetDir): ?string
    {
        $safeId = preg_replace('/[^a-zA-Z0-9_-]/', '', $id);
        $localFile = $targetDir . '/' . $safeId . '.jpg';

        if (! file_exists($localFile) || filesize($localFile) < 1000) {
            if ($remoteUrl !== '' && str_starts_with(strtolower($remoteUrl), 'http')) {
                try {
                    $res = Http::timeout(12)->get($remoteUrl);
                    $bin = $res->successful() ? $res->body() : '';
                    if (strlen($bin) > 1000) {
                        @file_put_contents($localFile, $bin);
                    }
                } catch (Throwable) {
                    // Ignorar error de descarga individual y usar URL original como respaldo
                }
            }
        }

        if (file_exists($localFile) && filesize($localFile) > 1000) {
            return '/images/instagram/' . $safeId . '.jpg';
        }

        return null;
    }

    protected static function resolveAvatarPath(): string
    {
        if (file_exists(public_path('images/instagram/avatar.jpg')) && filesize(public_path('images/instagram/avatar.jpg')) > 500) {
            return '/images/instagram/avatar.jpg';
        }

        if (file_exists(public_path('images/instagram-avatar.jpg'))) {
            return '/images/instagram-avatar.jpg';
        }

        return '/images/logoconsurweb.png';
    }

    protected static function normalizeMediaType(string $raw): string
    {
        return match (strtoupper($raw)) {
            'VIDEO', 'REEL', 'REELS' => 'reels',
            'CAROUSEL_ALBUM', 'CAROUSEL' => 'carousel',
            default => 'image',
        };
    }

    protected static function formatSpanishDate(int $timestamp): string
    {
        $month = (int) date('n', $timestamp);
        $day = (int) date('j', $timestamp);

        return (self::SPANISH_MONTHS[$month] ?? date('M', $timestamp)) . ' ' . $day;
    }

    public static function configuredAccessToken(): string
    {
        $fromDb = trim((string) self::getSettingSafe('instagram_access_token', ''));
        if ($fromDb !== '') {
            return $fromDb;
        }

        return trim((string) config('services.instagram.access_token', ''));
    }

    public static function configuredFeedUrl(): string
    {
        $fromDb = trim((string) self::getSettingSafe('instagram_feed_url', ''));
        if ($fromDb !== '') {
            return $fromDb;
        }

        return trim((string) config('services.instagram.feed_url', ''));
    }

    public static function configuredUsername(): string
    {
        $fromDb = trim((string) self::getSettingSafe('instagram_username', ''));
        if ($fromDb !== '') {
            return ltrim($fromDb, '@');
        }

        return ltrim((string) config('services.instagram.username', 'consur_toyota'), '@');
    }

    /**
     * Resumen del estado actual de la integración para mostrar en /admin.
     *
     * @return array{mode: string, mode_label: string, last_sync_at: string, last_count: int, last_error: string, token_expires_at: string}
     */
    public static function getStatusSummary(): array
    {
        $token = self::configuredAccessToken();
        $feedUrl = self::configuredFeedUrl();
        $lastSource = (string) self::getSettingSafe('instagram_last_source', '');

        if ($token !== '') {
            $mode = 'graph_api';
            $modeLabel = 'API Oficial de Instagram (Meta)';
        } elseif ($feedUrl !== '') {
            $mode = 'json_feed';
            $modeLabel = 'Feed JSON Externo (Behold.so)';
        } elseif ($lastSource === 'legacy_wp') {
            $mode = 'legacy_wp';
            $modeLabel = 'Respaldo temporal (pendiente de configurar)';
        } else {
            $mode = 'unconfigured';
            $modeLabel = 'Sin fuente oficial configurada';
        }

        $fallbackCount = count(self::loadFallbackJson());

        return [
            'mode' => $mode,
            'mode_label' => $modeLabel,
            'last_sync_at' => (string) self::getSettingSafe('instagram_last_sync_at', ''),
            'last_count' => (int) self::getSettingSafe('instagram_last_count', (string) $fallbackCount),
            'last_error' => (string) self::getSettingSafe('instagram_last_error', ''),
            'token_expires_at' => (string) self::getSettingSafe('instagram_token_expires_at', ''),
        ];
    }

    protected static function recordSyncMeta(string $source, int $count, string $error): void
    {
        self::saveSettingSafe('instagram_last_source', $source);
        self::saveSettingSafe('instagram_last_count', (string) $count);
        self::saveSettingSafe('instagram_last_sync_at', now()->toIso8601String());
        self::saveSettingSafe('instagram_last_error', $error);
    }

    protected static function getSettingSafe(string $key, string $default = ''): string
    {
        try {
            if (! Schema::hasTable('settings')) {
                return $default;
            }

            return (string) Setting::get($key, $default);
        } catch (Throwable) {
            return $default;
        }
    }

    protected static function saveSettingSafe(string $key, string $value): void
    {
        try {
            if (! Schema::hasTable('settings')) {
                return;
            }

            Setting::set($key, $value, 'instagram');
        } catch (Throwable) {
            // Ignorar si se ejecuta antes de migraciones
        }
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    protected static function saveFallbackJson(array $items): void
    {
        $path = storage_path('app/instagram_feed.json');
        @file_put_contents($path, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected static function loadFallbackJson(): array
    {
        $path = storage_path('app/instagram_feed.json');
        if (file_exists($path)) {
            $data = json_decode((string) file_get_contents($path), true);
            if (is_array($data)) {
                return $data;
            }
        }

        return [];
    }
}
