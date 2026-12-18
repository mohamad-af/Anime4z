<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GenreController extends Controller
{
    public function index(): View
    {
        return view('admin.genres.index', [
            'genres' => Genre::query()->withCount('animes')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'slug' => ['nullable', 'string', 'max:80'],
        ]);

        Genre::query()->create([
            'name' => $data['name'],
            'slug' => Genre::uniqueSlug($data['slug'] ?: $data['name']),
        ]);

        return back()->with('status', 'تمت إضافة التصنيف.');
    }

    public function update(Request $request, Genre $genre): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'slug' => ['nullable', 'string', 'max:80'],
        ]);

        $genre->update([
            'name' => $data['name'],
            'slug' => Genre::uniqueSlug($data['slug'] ?: $data['name'], $genre->id),
        ]);

        return back()->with('status', 'تم تحديث التصنيف.');
    }

    public function destroy(Genre $genre): RedirectResponse
    {
        $genre->delete();

        return back()->with('status', 'تم حذف التصنيف.');
    }
}
