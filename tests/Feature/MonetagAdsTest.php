<?php

namespace Tests\Feature;

use App\Models\Anime;
use App\Models\Episode;
use App\Models\Season;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class MonetagAdsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_home_page_includes_one_tag_for_each_active_monetag_zone(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $this->assertPublicPageHasActiveMonetagTags($response->getContent());
        $response->assertSee('href="https://uplcm.com/4/12542265"', false);
        $response->assertSee('عروض', false);
        $response->assertDontSee('رابط العروض اختياري ويفتح صفحة معلن خارجي.', false);
    }

    public function test_watch_page_keeps_direct_link_off_watch_and_download_actions(): void
    {
        $anime = Anime::factory()->create([
            'title_ar' => 'ظلال النيون',
            'slug' => 'neon-shadows',
        ]);
        $season = Season::factory()->create([
            'anime_id' => $anime->id,
            'number' => 1,
        ]);
        $episode = Episode::factory()->create([
            'anime_id' => $anime->id,
            'season_id' => $season->id,
            'number' => 1,
            'title' => 'الحلقة 1',
        ]);

        $response = $this->get(route('watch', [$anime, $episode]));
        $html = $response->getContent();

        $response->assertOk();
        $this->assertPublicPageHasActiveMonetagTags($html);
        $this->assertSame(1, substr_count($html, 'https://uplcm.com/4/12542265'));
        $response->assertSee('id="downloads"', false);
        $response->assertSee('href="https://uplcm.com/4/12542265"', false);
    }

    public function test_admin_login_does_not_include_monetag_tags(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertOk();
        $response->assertDontSee('12542208', false);
        $response->assertDontSee('12542203', false);
        $response->assertDontSee('12542201', false);
        $response->assertDontSee('12542199', false);
        $response->assertDontSee('https://uplcm.com/4/12542265', false);
        $response->assertSee('serviceWorker', false);
    }

    public function test_admin_dashboard_does_not_include_monetag_tags(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertDontSee('12542208', false);
        $response->assertDontSee('12542203', false);
        $response->assertDontSee('12542201', false);
        $response->assertDontSee('12542199', false);
        $response->assertDontSee('https://uplcm.com/4/12542265', false);
        $response->assertSee('serviceWorker', false);
    }

    public function test_disabled_monetag_config_hides_tags_and_direct_link(): void
    {
        config(['monetag.enabled' => false]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('12542208', false);
        $response->assertDontSee('12542203', false);
        $response->assertDontSee('12542201', false);
        $response->assertDontSee('12542199', false);
        $response->assertDontSee('https://uplcm.com/4/12542265', false);
    }

    public function test_service_worker_file_matches_the_push_zone(): void
    {
        $path = public_path('sw.js');
        $contents = (string) file_get_contents($path);

        $this->assertFileExists($path);
        $this->assertStringContainsString('"domain": "5gvci.com"', $contents);
        $this->assertStringContainsString('"zoneId": 12542201', $contents);
        $this->assertStringContainsString("importScripts('https://5gvci.com/act/files/service-worker.min.js?r=sw')", $contents);
    }

    private function assertPublicPageHasActiveMonetagTags(string $html): void
    {
        $this->assertSame(1, substr_count($html, "s.dataset.zone='12542208'"));
        $this->assertSame(1, substr_count($html, "s.dataset.zone='12542203'"));
        $this->assertSame(1, substr_count($html, 'tag.min.js?z=12542201'));
        $this->assertSame(1, substr_count($html, "s.dataset.zone='12542199'"));
        $this->assertStringNotContainsString('12542202', $html);
        $this->assertStringNotContainsString('12542194', $html);
        $this->assertStringNotContainsString('12542198', $html);
        $this->assertStringNotContainsString('12542197', $html);
        $this->assertStringNotContainsString('12542193', $html);
    }
}
