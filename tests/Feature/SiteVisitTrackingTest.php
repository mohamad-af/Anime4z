<?php

namespace Tests\Feature;

use App\Models\Anime;
use App\Models\DailyAnalytic;
use App\Models\Episode;
use App\Models\Season;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SiteVisitTrackingTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_public_page_visit_records_daily_views_and_unique_visitor(): void
    {
        $this->freezeTime();

        $this->get('/')->assertOk();
        $this->get('/')->assertOk();

        $daily = DailyAnalytic::query()->whereDate('date', now()->toDateString())->firstOrFail();

        $this->assertSame(2, $daily->page_views);
        $this->assertSame(1, $daily->unique_visitors);
        $this->assertSame(0, $daily->watches);
    }

    public function test_admin_pages_and_robots_are_not_counted_as_visits(): void
    {
        $this->get(route('admin.login'))->assertOk();
        $this->get('/robots.txt')->assertOk();

        $this->assertDatabaseCount('daily_analytics', 0);
    }

    public function test_watching_an_episode_records_views_once_per_session(): void
    {
        $this->freezeTime();

        $anime = Anime::factory()->create([
            'views' => 10,
        ]);
        $season = Season::factory()->create([
            'anime_id' => $anime->id,
            'number' => 1,
        ]);
        $episode = Episode::factory()->create([
            'anime_id' => $anime->id,
            'season_id' => $season->id,
            'number' => 1,
            'views' => 0,
        ]);

        $this->get(route('watch', [$anime, $episode]))->assertOk();
        $this->get(route('watch', [$anime, $episode]))->assertOk();

        $this->assertSame(11, $anime->fresh()->views);
        $this->assertSame(1, $episode->fresh()->views);
        $this->assertDatabaseCount('watch_events', 1);
        $this->assertDatabaseHas('watch_events', [
            'anime_id' => $anime->id,
            'episode_id' => $episode->id,
        ]);
        $this->assertSame(1, DailyAnalytic::query()->whereDate('date', now()->toDateString())->value('watches'));
    }
}
