<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'episode_id',
    'purpose',
    'player',
    'server_name',
    'quality',
    'url',
    'size_label',
    'sort_order',
])]
class VideoLink extends Model
{
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function episode(): BelongsTo
    {
        return $this->belongsTo(Episode::class);
    }

    public function isEmbed(): bool
    {
        return $this->purpose === 'stream' && $this->player === 'embed';
    }

    public function isFile(): bool
    {
        return $this->purpose === 'stream' && $this->player === 'file';
    }

    public function purposeLabel(): string
    {
        return $this->purpose === 'download' ? 'تحميل' : 'مشاهدة';
    }

    public static function normalizeUrl(string $url): string
    {
        $url = trim($url);
        $url = preg_replace('/^\x{FEFF}/u', '', $url) ?? $url;

        if (preg_match('/src\s*=\s*["\']([^"\']+)["\']/i', $url, $matches)) {
            $url = html_entity_decode($matches[1], ENT_QUOTES);
        } elseif (preg_match('/src\s*=\s*([^\s>]+)/i', $url, $matches)) {
            $url = trim(html_entity_decode($matches[1], ENT_QUOTES), "\"'");
        }

        return trim($url);
    }

    public static function urlError(string $url): ?string
    {
        if ($url === '') {
            return 'الصق رابط المشاهدة أو التحميل.';
        }

        if (preg_match('/^blob:/i', $url)) {
            return 'هذا رابط مؤقت من المتصفح ويبدأ بـ blob، وما بيشتغل عند الزوار. من Mega افتح مشاركة وانسخ الرابط الذي يبدأ بـ https://mega.nz ، أو انسخ كود التضمين iframe.';
        }

        if (! preg_match('#^https?://#i', $url)) {
            return 'الرابط لازم يبدأ بـ https:// . إذا نسخت كود iframe الصقه كاملاً وفيه src.';
        }

        $base = preg_replace('/#.*$/s', '', $url) ?? $url;

        if (! filter_var($base, FILTER_VALIDATE_URL)) {
            return 'صيغة الرابط غير صحيحة. الصق رابطاً كاملاً مثل https://mega.nz/file/... أو رابط ملف mp4.';
        }

        return null;
    }

    public static function prepareForStorage(string $url, string $purpose, ?string $player): array
    {
        $player = $purpose === 'download' ? 'file' : ($player ?: 'embed');

        if ($purpose === 'stream' && self::isDirectFile($url)) {
            $player = 'file';
        }

        if ($purpose === 'stream' && self::isMega($url)) {
            $player = 'embed';
            $url = self::megaEmbed($url);
        }

        return [$url, $player];
    }

    public static function isDirectFile(string $url): bool
    {
        $path = strtolower((string) parse_url($url, PHP_URL_PATH));

        return (bool) preg_match('/\.(mp4|m3u8|webm|mkv|mov|m4v)$/', $path);
    }

    public static function isMega(string $url): bool
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        return $host === 'mega.nz' || $host === 'mega.io';
    }

    public static function megaEmbed(string $url): string
    {
        if (preg_match('~^https?://mega\.(?:nz|io)/(?:file|embed)/([^#/?\s]+)(?:\#(\S+))?~i', $url, $matches)) {
            $key = $matches[2] ?? '';

            return 'https://mega.nz/embed/'.$matches[1].($key !== '' ? '#'.$key : '');
        }

        return $url;
    }
}
