<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Services\InstagramFeedService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InstagramFeedIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private ?string $originalFallbackJson = null;
    private string $fallbackPath;

    /** @var list<string> */
    private array $createdTestImages = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->fallbackPath = storage_path('app/instagram_feed.json');
        if (file_exists($this->fallbackPath)) {
            $this->originalFallbackJson = (string) file_get_contents($this->fallbackPath);
        }
    }

    protected function tearDown(): void
    {
        if ($this->originalFallbackJson !== null) {
            file_put_contents($this->fallbackPath, $this->originalFallbackJson);
        } elseif (file_exists($this->fallbackPath)) {
            @unlink($this->fallbackPath);
        }

        foreach ($this->createdTestImages as $file) {
            if (file_exists($file)) {
                @unlink($file);
            }
        }

        parent::tearDown();
    }

    public function test_meta_graph_api_sync_maps_spanish_dates_and_media_types(): void
    {
        $fakeJpg = str_repeat('J', 1500);

        Http::fake([
            'https://graph.instagram.com/me/media*' => Http::response([
                'data' => [
                    [
                        'id' => '999000111',
                        'caption' => 'Reel de prueba Toyota Hilux',
                        'media_type' => 'VIDEO',
                        'thumbnail_url' => 'https://cdn.example.com/thumb1.jpg',
                        'permalink' => 'https://www.instagram.com/reel/test1/',
                        'timestamp' => '2026-12-19T12:00:00+0000',
                        'username' => 'consur_toyota',
                        'like_count' => 42,
                        'comments_count' => 5,
                    ],
                    [
                        'id' => '999000222',
                        'caption' => 'Carrusel de prueba RAV4',
                        'media_type' => 'CAROUSEL_ALBUM',
                        'media_url' => 'https://cdn.example.com/img2.jpg',
                        'permalink' => 'https://www.instagram.com/p/test2/',
                        'timestamp' => '2026-01-05T10:00:00+0000',
                        'username' => 'consur_toyota',
                        'like_count' => 15,
                        'comments_count' => 2,
                    ],
                ],
            ], 200),
            'https://cdn.example.com/*' => Http::response($fakeJpg, 200),
        ]);

        $this->createdTestImages[] = public_path('images/instagram/ig_999000111.jpg');
        $this->createdTestImages[] = public_path('images/instagram/ig_999000222.jpg');

        Setting::set('instagram_access_token', 'test-meta-token', 'instagram');

        $result = InstagramFeedService::forceSync();

        $this->assertTrue($result['ok']);
        $this->assertSame('graph_api', $result['source']);
        $this->assertSame(2, $result['count']);
        $this->assertSame('reels', $result['items'][0]['type']);
        $this->assertSame('Dic 19', $result['items'][0]['date_label']);
        $this->assertSame(42, $result['items'][0]['likes']);
        $this->assertSame(5, $result['items'][0]['comments']);
        $this->assertSame('/images/instagram/ig_999000111.jpg', $result['items'][0]['image']);
        $this->assertSame('carousel', $result['items'][1]['type']);
        $this->assertSame('Ene 5', $result['items'][1]['date_label']);
        $this->assertSame('graph_api', Setting::get('instagram_last_source'));
        $this->assertSame('2', Setting::get('instagram_last_count'));
        $this->assertSame('', Setting::get('instagram_last_error'));
    }

    public function test_behold_json_feed_sync_works_when_meta_token_is_empty(): void
    {
        $fakeJpg = str_repeat('B', 1500);

        Http::fake([
            'https://feeds.behold.so/test-feed' => Http::response([
                'username' => 'consur_toyota',
                'posts' => [
                    [
                        'id' => 'bh12345',
                        'mediaType' => 'IMAGE',
                        'sizes' => [
                            'medium' => [
                                'mediaUrl' => 'https://behold.example.com/post1.jpg',
                            ],
                        ],
                        'permalink' => 'https://www.instagram.com/p/bh12345/',
                        'timestamp' => '2026-11-28T15:00:00+0000',
                        'prunedCaption' => 'Post desde Behold.so',
                        'likeCount' => 31,
                        'commentsCount' => 4,
                    ],
                ],
            ], 200),
            'https://behold.example.com/*' => Http::response($fakeJpg, 200),
        ]);

        $this->createdTestImages[] = public_path('images/instagram/feed_bh12345.jpg');

        Setting::set('instagram_access_token', '', 'instagram');
        Setting::set('instagram_feed_url', 'https://feeds.behold.so/test-feed', 'instagram');

        $result = InstagramFeedService::forceSync();

        $this->assertTrue($result['ok']);
        $this->assertSame('json_feed', $result['source']);
        $this->assertSame(1, $result['count']);
        $this->assertSame('consur_toyota', $result['items'][0]['username']);
        $this->assertSame('Post desde Behold.so', $result['items'][0]['caption']);
        $this->assertSame('Nov 28', $result['items'][0]['date_label']);
        $this->assertSame('image', $result['items'][0]['type']);
        $this->assertSame(31, $result['items'][0]['likes']);
        $this->assertSame('/images/instagram/feed_bh12345.jpg', $result['items'][0]['image']);
    }

    public function test_artisan_sync_command_refreshes_meta_token_and_syncs_feed(): void
    {
        $fakeJpg = str_repeat('R', 1500);

        Http::fake([
            'https://graph.instagram.com/refresh_access_token*' => Http::response([
                'access_token' => 'new-refreshed-token',
                'token_type' => 'bearer',
                'expires_in' => 5184000,
            ], 200),
            'https://graph.instagram.com/me/media*' => Http::response([
                'data' => [
                    [
                        'id' => '999000333',
                        'caption' => 'Post luego de renovar token',
                        'media_type' => 'IMAGE',
                        'media_url' => 'https://cdn.example.com/refreshed.jpg',
                        'permalink' => 'https://www.instagram.com/p/test3/',
                        'timestamp' => '2026-12-10T10:00:00+0000',
                        'username' => 'consur_toyota',
                    ],
                ],
            ], 200),
            'https://cdn.example.com/*' => Http::response($fakeJpg, 200),
        ]);

        $this->createdTestImages[] = public_path('images/instagram/ig_999000333.jpg');

        Setting::set('instagram_access_token', 'old-token', 'instagram');

        $this->artisan('instagram:sync', ['--refresh-token' => true])
            ->assertSuccessful();

        $this->assertSame('new-refreshed-token', Setting::get('instagram_access_token'));
        $this->assertNotEmpty(Setting::get('instagram_token_expires_at'));
        $this->assertSame('graph_api', Setting::get('instagram_last_source'));
        $this->assertSame('1', Setting::get('instagram_last_count'));
    }
}
