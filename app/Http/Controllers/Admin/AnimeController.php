<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anime;
use App\Models\Genre;
use App\Support\Uploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AnimeController extends Controller
{
    public function index(Request $request): View
    {
        $animes = Anime::query()
            ->with('genres')
            ->withCount('episodes')
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.addcslashes(trim($request->string('q')->toString()), '%_\\').'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('title_ar', 'like', $term)->orWhere('title_en', 'like', $term);
                });
            })
            ->latest()
            ->paginate(18)
            ->withQueryString();

        return view('admin.animes.index', compact('animes'));
    }

    public function create(): View
    {
        return view('admin.animes.form', [
            'anime' => new Anime([
                'type' => 'series',
                'status' => 'ongoing',
                'is_published' => true,
            ]),
            'genres' => Genre::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $anime = DB::transaction(function () use ($request, $data) {
            $anime = Anime::query()->create($this->payload($request, $data));
            $anime->genres()->sync($data['genres'] ?? []);

            $season = $anime->seasons()->create([
                'number' => 1,
                'title' => $anime->type === 'movie' ? 'الفيلم' : 'الموسم 1',
            ]);

            if ($anime->type === 'movie') {
                $anime->episodes()->create([
                    'season_id' => $season->id,
                    'number' => 1,
                    'title' => $anime->title_ar,
                    'duration' => $anime->duration,
                ]);
            }

            return $anime;
        });

        return redirect()
            ->route('admin.animes.episodes', $anime)
            ->with('status', 'تم حفظ العمل. أضف روابط السيرفرات والتحميل من هذه الصفحة.');
    }

    public function edit(Anime $anime): View
    {
        $anime->load('genres');

        return view('admin.animes.form', [
            'anime' => $anime,
            'genres' => Genre::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Anime $anime): RedirectResponse
    {
        $data = $this->validated($request, $anime);
        $anime->update($this->payload($request, $data, $anime));
        $anime->genres()->sync($data['genres'] ?? []);

        return redirect()
            ->route('admin.animes.edit', $anime)
            ->with('status', 'تم تحديث بيانات العمل.');
    }

    public function destroy(Anime $anime): RedirectResponse
    {
        Uploads::deleteLocal($anime->poster_url);
        Uploads::deleteLocal($anime->cover_url);
        $anime->delete();

        return redirect()->route('admin.animes.index')->with('status', 'تم حذف العمل.');
    }

    private function validated(Request $request, ?Anime $anime = null): array
    {
        $request->merge([
            'type' => $anime?->type ?: $request->input('type'),
        ]);

        return $request->validate([
            'title_ar' => ['required', 'string', 'max:180'],
            'title_en' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'alpha_dash', 'max:160', Rule::unique('animes', 'slug')->ignore($anime?->id)],
            'type' => ['required', 'in:series,movie'],
            'synopsis' => ['required', 'string', 'max:5000'],
            'poster_url' => ['nullable', 'string', 'max:2000'],
            'cover_url' => ['nullable', 'string', 'max:2000'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'release_year' => ['nullable', 'integer', 'min:1960', 'max:2100'],
            'air_season' => ['nullable', 'string', 'max:40'],
            'status' => ['required', 'in:ongoing,completed,upcoming'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'studio' => ['nullable', 'string', 'max:120'],
            'source' => ['nullable', 'string', 'max:80'],
            'country' => ['nullable', 'string', 'max:80'],
            'duration' => ['nullable', 'string', 'max:40'],
            'total_episodes' => ['nullable', 'integer', 'min:1', 'max:20000'],
            'age_rating' => ['nullable', 'string', 'max:20'],
            'trailer_url' => ['nullable', 'url', 'max:2000'],
            'admin_note' => ['nullable', 'string', 'max:5000'],
            'genres' => ['nullable', 'array'],
            'genres.*' => ['integer', 'exists:genres,id'],
        ]);
    }

    private function payload(Request $request, array $data, ?Anime $anime = null): array
    {
        $poster = $this->imageValue($data['poster_url'] ?? null, 'poster_url');
        $cover = $this->imageValue($data['cover_url'] ?? null, 'cover_url');

        if ($request->hasFile('poster')) {
            Uploads::deleteLocal($anime?->poster_url);
            $poster = Uploads::image($request->file('poster'), 'posters');
        }

        if ($request->hasFile('cover')) {
            Uploads::deleteLocal($anime?->cover_url);
            $cover = Uploads::image($request->file('cover'), 'covers');
        }

        return [
            'title_ar' => $data['title_ar'],
            'title_en' => $data['title_en'],
            'slug' => $data['slug'] ?: Anime::uniqueSlug($data['title_en'], $anime?->id),
            'type' => $anime?->type ?: $data['type'],
            'synopsis' => $data['synopsis'],
            'poster_url' => $poster,
            'cover_url' => $cover,
            'release_year' => $data['release_year'] ?? null,
            'air_season' => $data['air_season'] ?? null,
            'status' => $data['status'],
            'rating' => $data['rating'] ?? 0,
            'studio' => $data['studio'] ?? null,
            'source' => $data['source'] ?? null,
            'country' => $data['country'] ?? null,
            'duration' => $data['duration'] ?? null,
            'total_episodes' => $data['total_episodes'] ?? null,
            'age_rating' => $data['age_rating'] ?? null,
            'trailer_url' => $data['trailer_url'] ?? null,
            'admin_note' => $data['admin_note'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
        ];
    }

    private function imageValue(?string $value, string $field): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        if (str_starts_with($value, '/uploads/')) {
            return $value;
        }

        if (filter_var($value, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $value)) {
            return $value;
        }

        throw ValidationException::withMessages([
            $field => 'ضع رابط صورة يبدأ بـ http أو https، أو ارفع ملفاً من جهازك.',
        ]);
    }
}
