<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anime;
use App\Models\Episode;
use App\Models\Season;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EpisodeController extends Controller
{
    public function index(Anime $anime): View
    {
        $anime->load([
            'seasons.episodes.links',
        ]);

        foreach ($anime->seasons as $season) {
            foreach ($season->episodes as $episode) {
                $episode->setRelation('anime', $anime);
                $episode->setRelation('season', $season);
            }
        }

        return view('admin.animes.episodes', [
            'anime' => $anime,
        ]);
    }

    public function storeSeason(Request $request, Anime $anime): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:120'],
        ]);

        $number = ((int) $anime->seasons()->max('number')) + 1;

        $anime->seasons()->create([
            'number' => $number,
            'title' => $data['title'] ?: 'الموسم '.$number,
        ]);

        return back()->with('status', 'تمت إضافة الموسم.');
    }

    public function destroySeason(Season $season): RedirectResponse
    {
        $season->delete();

        return back()->with('status', 'تم حذف الموسم وحلقاته.');
    }

    public function storeEpisode(Request $request, Season $season): RedirectResponse
    {
        $data = $request->validate([
            'number' => [
                'required',
                'integer',
                'min:1',
                'max:5000',
                Rule::unique('episodes', 'number')->where('season_id', $season->id),
            ],
            'title' => ['required', 'string', 'max:180'],
            'synopsis' => ['nullable', 'string', 'max:3000'],
            'duration' => ['nullable', 'string', 'max:40'],
        ]);

        $season->episodes()->create([
            ...$data,
            'anime_id' => $season->anime_id,
        ]);

        return back()->with('status', 'تمت إضافة الحلقة.');
    }

    public function bulkEpisodes(Request $request, Season $season): RedirectResponse
    {
        $data = $request->validate([
            'count' => ['required', 'integer', 'min:1', 'max:40'],
        ]);

        $start = ((int) $season->episodes()->max('number')) + 1;

        for ($number = $start; $number < $start + $data['count']; $number++) {
            $season->episodes()->create([
                'anime_id' => $season->anime_id,
                'number' => $number,
                'title' => 'الحلقة '.$number,
            ]);
        }

        return back()->with('status', 'تمت إضافة '.$data['count'].' حلقات.');
    }

    public function updateEpisode(Request $request, Episode $episode): RedirectResponse
    {
        $data = $request->validate([
            'number' => [
                'required',
                'integer',
                'min:1',
                'max:5000',
                Rule::unique('episodes', 'number')->where('season_id', $episode->season_id)->ignore($episode->id),
            ],
            'title' => ['required', 'string', 'max:180'],
            'synopsis' => ['nullable', 'string', 'max:3000'],
            'duration' => ['nullable', 'string', 'max:40'],
        ]);

        $episode->update($data);

        return back()->with('status', 'تم تحديث الحلقة.');
    }

    public function destroyEpisode(Episode $episode): RedirectResponse
    {
        $episode->delete();

        return back()->with('status', 'تم حذف الحلقة.');
    }
}
