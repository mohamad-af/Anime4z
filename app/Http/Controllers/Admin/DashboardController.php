<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anime;
use App\Models\Episode;
use App\Models\VideoLink;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'seriesCount' => Anime::query()->where('type', 'series')->count(),
            'movieCount' => Anime::query()->where('type', 'movie')->count(),
            'episodeCount' => Episode::query()->count(),
            'linkCount' => VideoLink::query()->count(),
            'views' => (int) Anime::query()->sum('views'),
            'latest' => Anime::query()->latest()->take(6)->get(),
        ]);
    }
}
