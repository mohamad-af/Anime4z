<?php

namespace Tests\Feature;

use App\Models\Anime;
use App\Models\DailyAnalytic;
use App\Models\Episode;
use App\Models\Season;
use App\Models\User;
use App\Models\WatchEvent;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminAnalyticsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_from_analytics_to_admin_login(): void
    {
        $response = $this->get(route('admin.analytics'));

        $response->assertRedirectToRoute('admin.login');
    }

    public function test_non_admin_cannot_open_analytics(): void
    {
        $user = User::factory()->create([
            'is_admin' => false,
        ]);

        $response = $this->actingAs($user)->get(route('admin.analytics'));

        $response->assertRedirectToRoute('admin.login');
        $this->assertGuest();
    }

    public function test_admin_sees_daily_visits_and_most_watched_titles(): void
    {
        $this->freezeTime();

        $admin = User::factory()->create([
            'is_admin' => true,
        ]);
        $series = Anime::factory()->create([
            'title_ar' => 'ظلال النيون',
            'type' => 'series',
            'views' => 40,
        ]);
        $movie = Anime::factory()->movie()->create([
            'title_ar' => 'آخر قطار',
            'views' => 25,
        ]);
        DailyAnalytic::factory()->create([
            'date' => now()->toDateString(),
            'page_views' => 18,
            'unique_visitors' => 7,
            'watches' => 4,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.analytics', ['period' => 'all']));

        $response->assertOk();
        $response->assertSee('الإحصائيات', false);
        $response->assertSee('زيارات اليوم', false);
        $response->assertSee('18', false);
        $response->assertSee('زوار اليوم', false);
        $response->assertSee('7', false);
        $response->assertSee('أكثر المسلسلات مشاهدة', false);
        $response->assertSee('ظلال النيون', false);
        $response->assertSee('أكثر الأفلام مشاهدة', false);
        $response->assertSee('آخر قطار', false);
        $response->assertSee($series->title_ar, false);
        $response->assertSee($movie->title_ar, false);
    }

    public function test_period_filter_ranks_titles_by_recorded_watches(): void
    {
        $this->travelTo('2026-12-25 12:00:00');

        $admin = User::factory()->create([
            'is_admin' => true,
        ]);
        $popularToday = Anime::factory()->create([
            'title_ar' => 'مسلسل اليوم',
            'views' => 2,
        ]);
        $popularOverall = Anime::factory()->create([
            'title_ar' => 'مسلسل قديم',
            'views' => 90,
        ]);
        $season = Season::factory()->create([
            'anime_id' => $popularToday->id,
            'number' => 1,
        ]);
        $episode = Episode::factory()->create([
            'anime_id' => $popularToday->id,
            'season_id' => $season->id,
            'number' => 1,
        ]);
        WatchEvent::factory()->create([
            'anime_id' => $popularToday->id,
            'episode_id' => $episode->id,
            'watched_on' => '2026-12-25',
        ]);
        WatchEvent::factory()->create([
            'anime_id' => $popularToday->id,
            'episode_id' => $episode->id,
            'watched_on' => '2026-12-25',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.analytics', ['period' => 'today']));

        $response->assertOk();
        $response->assertSee('مسلسل اليوم', false);
        $response->assertDontSee('مسلسل قديم', false);
        $response->assertSee($popularToday->title_ar, false);
    }

    public function test_dashboard_shows_today_traffic_cards(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('زيارات اليوم', false);
        $response->assertSee('أكثر المسلسلات مشاهدة', false);
        $response->assertSee('أكثر الأفلام مشاهدة', false);
    }
}
