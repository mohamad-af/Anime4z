<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anime;
use App\Models\Episode;
use App\Models\VideoLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VideoLinkController extends Controller
{
    public function store(Request $request, Anime $anime): RedirectResponse
    {
        $data = $this->validated($request);

        $episode = Episode::query()
            ->where('anime_id', $anime->id)
            ->findOrFail($data['episode_id']);

        $episode->links()->create($this->attributes($data));

        return back()->with('status', 'تمت إضافة الرابط.');
    }

    public function update(Request $request, VideoLink $link): RedirectResponse
    {
        $data = $this->validated($request, $link->episode_id);
        $link->update($this->attributes($data));

        return back()->with('status', 'تم تحديث الرابط.');
    }

    public function destroy(VideoLink $link): RedirectResponse
    {
        $link->delete();

        return back()->with('status', 'تم حذف الرابط.');
    }

    private function validated(Request $request, ?int $episodeId = null): array
    {
        $request->merge([
            'url' => VideoLink::normalizeUrl((string) $request->input('url', '')),
        ]);

        return $request->validate([
            'episode_id' => [$episodeId ? 'nullable' : 'required', 'integer', 'exists:episodes,id'],
            'purpose' => ['required', 'in:stream,download'],
            'player' => ['nullable', 'in:embed,file'],
            'server_name' => ['required', 'string', 'max:80'],
            'quality' => ['nullable', 'string', 'max:30'],
            'url' => ['required', 'string', 'max:4000', function (string $attribute, mixed $value, \Closure $fail): void {
                $message = VideoLink::urlError(trim((string) $value));

                if ($message) {
                    $fail($message);
                }
            }],
            'size_label' => ['nullable', 'string', 'max:40'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [
            'episode_id.required' => 'أضف حلقة أولاً ثم الصق الرابط داخلها.',
            'server_name.required' => 'اكتب اسم السيرفر، مثل: ميجا أو سيرفر 1.',
        ]);
    }

    private function attributes(array $data): array
    {
        $purpose = $data['purpose'];
        [$url, $player] = VideoLink::prepareForStorage($data['url'], $purpose, $data['player'] ?? null);

        return [
            'purpose' => $purpose,
            'player' => $player,
            'server_name' => $data['server_name'],
            'quality' => $data['quality'] ?? null,
            'url' => $url,
            'size_label' => $data['size_label'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
        ];
    }
}
