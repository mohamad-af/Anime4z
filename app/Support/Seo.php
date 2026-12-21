<?php

namespace App\Support;

use Illuminate\Support\Str;

class Seo
{
    public static function defaultDescription(): string
    {
        return 'Anime4z مكتبة عربية لأفلام ومسلسلات الأنمي، مع صفحات الأعمال والحلقات وروابط المشاهدة.';
    }

    public static function description(?string $text, int $limit = 160): string
    {
        $normalized = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $text)) ?? '');

        if ($normalized === '') {
            return self::defaultDescription();
        }

        return Str::limit($normalized, $limit, '…');
    }

    public static function absoluteUrl(?string $path): string
    {
        if (! $path) {
            return asset('favicon.svg');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return url($path);
    }

    /**
     * @return array<string, mixed>
     */
    public static function websiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'Anime4z',
            'url' => route('home'),
            'inLanguage' => 'ar',
            'description' => self::defaultDescription(),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('search').'?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }
}
