<?php

namespace Tests\Feature;

use App\Models\Anime;
use App\Models\Episode;
use App\Models\Genre;
use App\Models\Season;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_home_page_exposes_indexable_seo_tags(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<meta name="robots" content="index, follow">', false);
        $response->assertSee('<link rel="canonical" href="'.route('home').'">', false);
        $response->assertSee('Anime4z — مشاهدة أفلام ومسلسلات الأنمي', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('SearchAction', false);
    }

    public function test_anime_page_uses_unique_title_canonical_and_movie_schema(): void
    {
        $anime = Anime::factory()->movie()->create([
            'title_ar' => 'آخر قطار',
            'title_en' => 'Last Train',
            'slug' => 'last-train',
            'synopsis' => 'آخر قطار في الليل لا يتوقف في المحطات المكتوبة على اللوحة.',
        ]);

        $response = $this->get(route('anime.show', $anime));

        $response->assertOk();
        $response->assertSee('<title>آخر قطار — Anime4z</title>', false);
        $response->assertSee('<link rel="canonical" href="'.route('anime.show', $anime).'">', false);
        $response->assertSee('"@type":"Movie"', false);
        $response->assertSee('BreadcrumbList', false);
    }

    public function test_watch_page_is_canonical_and_indexable(): void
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

        $response->assertOk();
        $response->assertSee('<link rel="canonical" href="'.route('watch', [$anime, $episode]).'">', false);
        $response->assertSee('<meta name="robots" content="index, follow">', false);
        $response->assertSee('"@type":"TVEpisode"', false);
    }

    public function test_search_page_is_not_indexed(): void
    {
        $response = $this->get(route('search', ['q' => 'قطار']));

        $response->assertOk();
        $response->assertSee('<meta name="robots" content="noindex, follow">', false);
    }

    public function test_filtered_catalog_is_not_indexed_and_keeps_clean_canonical(): void
    {
        $response = $this->get(route('browse', ['sort' => 'views']));

        $response->assertOk();
        $response->assertSee('<meta name="robots" content="noindex, follow">', false);
        $response->assertSee('<link rel="canonical" href="'.route('browse').'">', false);
    }

    public function test_genre_page_is_indexable(): void
    {
        $genre = Genre::factory()->create([
            'name' => 'أكشن',
            'slug' => 'action',
        ]);

        $response = $this->get(route('genres.show', $genre));

        $response->assertOk();
        $response->assertSee('<meta name="robots" content="index, follow">', false);
        $response->assertSee('<link rel="canonical" href="'.route('genres.show', $genre).'">', false);
    }

    public function test_admin_login_is_not_indexed(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertOk();
        $response->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_missing_page_is_not_indexed(): void
    {
        config(['app.debug' => false]);

        $response = $this->get('/anime/missing-title');

        $response->assertNotFound();
        $response->assertSee('<meta name="robots" content="noindex, follow">', false);
    }

    public function test_robots_txt_points_to_sitemap_and_hides_private_paths(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertSee('Disallow: /admin', false);
        $response->assertSee('Disallow: /search', false);
        $response->assertSee('Sitemap: '.route('sitemap'), false);
    }

    public function test_sitemap_lists_published_titles_and_skips_unpublished_ones(): void
    {
        $published = Anime::factory()->create([
            'slug' => 'published-show',
            'title_ar' => 'عمل منشور',
        ]);
        $unpublished = Anime::factory()->unpublished()->create([
            'slug' => 'hidden-show',
            'title_ar' => 'عمل مخفي',
        ]);
        $season = Season::factory()->create([
            'anime_id' => $published->id,
        ]);
        $episode = Episode::factory()->create([
            'anime_id' => $published->id,
            'season_id' => $season->id,
        ]);
        $genre = Genre::factory()->create([
            'slug' => 'drama',
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee(route('home'), false);
        $response->assertSee(route('anime.show', $published), false);
        $response->assertSee(route('watch', [$published, $episode]), false);
        $response->assertSee(route('genres.show', $genre), false);
        $response->assertDontSee(route('anime.show', $unpublished), false);
        $response->assertDontSee('/admin', false);
    }
}
