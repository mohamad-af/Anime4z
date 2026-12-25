<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AnimeController as AdminAnimeController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EpisodeController as AdminEpisodeController;
use App\Http\Controllers\Admin\GenreController as AdminGenreController;
use App\Http\Controllers\Admin\VideoLinkController;
use App\Http\Controllers\AnimeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WatchController;
use Illuminate\Support\Facades\Route;

Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/series', [CatalogController::class, 'index'])->name('series');
Route::get('/movies', [CatalogController::class, 'index'])->name('movies');
Route::get('/browse', [CatalogController::class, 'index'])->name('browse');
Route::get('/genres/{genre}', [CatalogController::class, 'index'])->name('genres.show');
Route::get('/search', [CatalogController::class, 'search'])->name('search');
Route::get('/anime/{anime}', [AnimeController::class, 'show'])->name('anime.show');
Route::get('/watch/{anime}/{episode}', [WatchController::class, 'show'])->name('watch');

Route::get('/admin/login', [AuthController::class, 'show'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');

Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');

    Route::get('/genres', [AdminGenreController::class, 'index'])->name('genres.index');
    Route::post('/genres', [AdminGenreController::class, 'store'])->name('genres.store');
    Route::put('/genres/{genre}', [AdminGenreController::class, 'update'])->name('genres.update');
    Route::delete('/genres/{genre}', [AdminGenreController::class, 'destroy'])->name('genres.destroy');

    Route::get('/animes', [AdminAnimeController::class, 'index'])->name('animes.index');
    Route::get('/animes/create', [AdminAnimeController::class, 'create'])->name('animes.create');
    Route::post('/animes', [AdminAnimeController::class, 'store'])->name('animes.store');
    Route::get('/animes/{anime}/edit', [AdminAnimeController::class, 'edit'])->name('animes.edit');
    Route::put('/animes/{anime}', [AdminAnimeController::class, 'update'])->name('animes.update');
    Route::delete('/animes/{anime}', [AdminAnimeController::class, 'destroy'])->name('animes.destroy');
    Route::get('/animes/{anime}/episodes', [AdminEpisodeController::class, 'index'])->name('animes.episodes');
    Route::post('/animes/{anime}/seasons', [AdminEpisodeController::class, 'storeSeason'])->name('seasons.store');
    Route::post('/animes/{anime}/links', [VideoLinkController::class, 'store'])->name('links.store');

    Route::delete('/seasons/{season}', [AdminEpisodeController::class, 'destroySeason'])->name('seasons.destroy');
    Route::post('/seasons/{season}/episodes', [AdminEpisodeController::class, 'storeEpisode'])->name('episodes.store');
    Route::post('/seasons/{season}/episodes/bulk', [AdminEpisodeController::class, 'bulkEpisodes'])->name('episodes.bulk');
    Route::put('/episodes/{episode}', [AdminEpisodeController::class, 'updateEpisode'])->name('episodes.update');
    Route::delete('/episodes/{episode}', [AdminEpisodeController::class, 'destroyEpisode'])->name('episodes.destroy');
    Route::put('/links/{link}', [VideoLinkController::class, 'update'])->name('links.update');
    Route::delete('/links/{link}', [VideoLinkController::class, 'destroy'])->name('links.destroy');
});
