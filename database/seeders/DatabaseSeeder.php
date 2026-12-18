<?php

namespace Database\Seeders;

use App\Models\Anime;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@anime4z.local'],
            [
                'name' => 'مدير Anime4z',
                'password' => 'Anime4z@2026',
                'is_admin' => true,
                'email_verified_at' => now(),
            ],
        );

        $genres = [];
        foreach ([
            'أكشن' => 'action',
            'مغامرة' => 'adventure',
            'خيال' => 'fantasy',
            'دراما' => 'drama',
            'رعب' => 'horror',
            'كوميديا' => 'comedy',
            'رومانسي' => 'romance',
            'غموض' => 'mystery',
            'رياضي' => 'sports',
            'خيال علمي' => 'sci-fi',
            'شريحة حياة' => 'slice-of-life',
            'فوق الطبيعة' => 'supernatural',
        ] as $name => $slug) {
            $genres[$name] = Genre::query()->firstOrCreate(
                ['slug' => $slug],
                ['name' => $name],
            );
        }

        $demos = [
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/Sintel.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4',
        ];

        $catalog = [
            [
                'title_ar' => 'ظلال النيون',
                'title_en' => 'Neon Shadows',
                'type' => 'series',
                'synopsis' => 'في مدينة لا تنام، يستيقظ محقق بذاكرة مكسورة ليكتشف أن الظلال في الأزقة تحتفظ بأسماء من اختفوا. كل حلقة تقوده أقرب إلى البث الذي يغيّر المدينة.',
                'release_year' => 2026,
                'status' => 'ongoing',
                'rating' => 8.8,
                'studio' => 'استوديو القناة الرابعة',
                'duration' => '24 د',
                'age_rating' => '+13',
                'is_featured' => true,
                'views' => 18420,
                'genres' => ['خيال علمي', 'أكشن', 'غموض'],
                'seasons' => [
                    ['title' => 'الموسم الأول', 'episodes' => 8],
                    ['title' => 'الموسم الثاني', 'episodes' => 4],
                ],
            ],
            [
                'title_ar' => 'بوابة الرماد',
                'title_en' => 'Ash Gate',
                'type' => 'series',
                'synopsis' => 'تنفتح بوابة تحت رماد معبد قديم، ويُستدعى حارس شاب لإغلاقها قبل أن تعبر الكائنات إلى البلدات. رحلته تربط بين ولاء العشيرة وسر العائلة.',
                'release_year' => 2025,
                'status' => 'ongoing',
                'rating' => 8.4,
                'studio' => 'رماد للإنتاج',
                'duration' => '24 د',
                'age_rating' => '+13',
                'is_featured' => true,
                'views' => 14210,
                'genres' => ['خيال', 'مغامرة'],
                'seasons' => [
                    ['title' => 'الموسم الأول', 'episodes' => 6],
                ],
            ],
            [
                'title_ar' => 'همس القمر',
                'title_en' => 'Moon Whisper',
                'type' => 'series',
                'synopsis' => 'رسامة تسمع صوتاً لا يسمعه غيرها كلما اكتمل القمر. الصوت يطلب منها أن تنهي لوحة لم ترسمها بعد، وفي كل ليلة تتغير حياة من حولها.',
                'release_year' => 2024,
                'status' => 'completed',
                'rating' => 8.1,
                'studio' => 'ورشة الهلال',
                'duration' => '23 د',
                'age_rating' => '+13',
                'is_featured' => true,
                'views' => 9800,
                'genres' => ['رومانسي', 'دراما', 'فوق الطبيعة'],
                'seasons' => [
                    ['title' => 'الموسم الأول', 'episodes' => 6],
                ],
            ],
            [
                'title_ar' => 'ملعب الشياطين',
                'title_en' => 'Demon Pitch',
                'type' => 'series',
                'synopsis' => 'فريق ثانوي في دوري المدارس يتحدى أندية لا تخسر، بشرط واحد: كل مباراة تُلعب حتى آخر دقيقة بلا تبديل للقلب. الملعب هنا لا يرحم المتهاونين.',
                'release_year' => 2026,
                'status' => 'ongoing',
                'rating' => 7.9,
                'studio' => 'خط التماس',
                'duration' => '24 د',
                'age_rating' => '+10',
                'is_featured' => false,
                'views' => 7650,
                'genres' => ['رياضي', 'أكشن'],
                'seasons' => [
                    ['title' => 'الموسم الأول', 'episodes' => 5],
                ],
            ],
            [
                'title_ar' => 'أرشيف الأشباح',
                'title_en' => 'Ghost Archive',
                'type' => 'series',
                'synopsis' => 'أمينة أرشيف تجد أشرطة صوت لأشخاص ما زالوا أحياء. كل شريط يروي ليلة لم تحدث بعد، وعليها أن تقرر أي تسجيل يُمحى قبل الفجر.',
                'release_year' => 2023,
                'status' => 'completed',
                'rating' => 8.6,
                'studio' => 'غرفة التسجيل',
                'duration' => '25 د',
                'age_rating' => '+17',
                'is_featured' => true,
                'views' => 12110,
                'genres' => ['رعب', 'غموض'],
                'seasons' => [
                    ['title' => 'الموسم الأول', 'episodes' => 6],
                ],
            ],
            [
                'title_ar' => 'مقهى منتصف الليل',
                'title_en' => 'Midnight Cafe',
                'type' => 'series',
                'synopsis' => 'مقهى صغير يفتح بعد منتصف الليل فقط، وزبائنه يطلبون أشياء لا تُكتب في قائمة الطعام: وقت إضافي، اعتذار، أو طاولة بجانب النافذة المطرة.',
                'release_year' => 2025,
                'status' => 'completed',
                'rating' => 8.2,
                'studio' => 'كوب دافئ',
                'duration' => '22 د',
                'age_rating' => '+10',
                'is_featured' => false,
                'views' => 6400,
                'genres' => ['شريحة حياة', 'كوميديا', 'دراما'],
                'seasons' => [
                    ['title' => 'الموسم الأول', 'episodes' => 5],
                ],
            ],
            [
                'title_ar' => 'آخر قطار',
                'title_en' => 'Last Train',
                'type' => 'movie',
                'synopsis' => 'آخر قطار في الليل لا يتوقف في المحطات المكتوبة على اللوحة. راكبة واحدة تحاول النزول قبل أن تُعاد الرحلة من أولها.',
                'release_year' => 2024,
                'status' => 'completed',
                'rating' => 8.3,
                'studio' => 'سكة ليل',
                'duration' => '1 س 48 د',
                'age_rating' => '+13',
                'is_featured' => true,
                'views' => 15330,
                'genres' => ['غموض', 'دراما'],
                'seasons' => [
                    ['title' => 'الفيلم', 'episodes' => 1],
                ],
            ],
            [
                'title_ar' => 'تاج العاصفة',
                'title_en' => 'Storm Crown',
                'type' => 'movie',
                'synopsis' => 'أميرة منفية تعود إلى ميناء مملكتها في ليلة عاصفة، ومعها خريطة لا يقرأها إلا من خسر تاجه. البحر يختار الملك، لا النسب.',
                'release_year' => 2026,
                'status' => 'completed',
                'rating' => 7.7,
                'studio' => 'المرفأ',
                'duration' => '1 س 56 د',
                'age_rating' => '+13',
                'is_featured' => false,
                'views' => 8900,
                'genres' => ['مغامرة', 'خيال'],
                'seasons' => [
                    ['title' => 'الفيلم', 'episodes' => 1],
                ],
            ],
            [
                'title_ar' => 'صفر مطلق',
                'title_en' => 'Absolute Zero',
                'type' => 'movie',
                'synopsis' => 'محطة أبحاث في جليد الشمال تفقد الاتصال، والفريق الذي يُرسل لإغلاقها يجد أن الحرارة داخل المحطة أقل مما يسمح بالحياة... وما زال هناك من يتحرك.',
                'release_year' => 2025,
                'status' => 'completed',
                'rating' => 8.0,
                'studio' => 'خط العرض',
                'duration' => '1 س 42 د',
                'age_rating' => '+17',
                'is_featured' => false,
                'views' => 10120,
                'genres' => ['خيال علمي', 'رعب'],
                'seasons' => [
                    ['title' => 'الفيلم', 'episodes' => 1],
                ],
            ],
        ];

        foreach ($catalog as $item) {
            if (Anime::query()->where('slug', Anime::uniqueSlug($item['title_en']))->exists() && Anime::query()->where('title_en', $item['title_en'])->exists()) {
                continue;
            }

            if (Anime::query()->where('title_en', $item['title_en'])->exists()) {
                continue;
            }

            $anime = Anime::query()->create([
                'title_ar' => $item['title_ar'],
                'title_en' => $item['title_en'],
                'slug' => Anime::uniqueSlug($item['title_en']),
                'type' => $item['type'],
                'synopsis' => $item['synopsis'],
                'release_year' => $item['release_year'],
                'status' => $item['status'],
                'rating' => $item['rating'],
                'studio' => $item['studio'],
                'duration' => $item['duration'],
                'age_rating' => $item['age_rating'],
                'is_featured' => $item['is_featured'],
                'is_published' => true,
                'views' => $item['views'],
                'admin_note' => 'عمل تجريبي. روابط السيرفر تشير إلى أفلام مفتوحة للتجربة، واستبدلها بروابط العرض والتحميل من المصدر الذي تستخدمه.',
            ]);

            $anime->genres()->sync(collect($item['genres'])->map(fn ($name) => $genres[$name]->id));

            foreach ($item['seasons'] as $index => $seasonData) {
                $season = $anime->seasons()->create([
                    'number' => $index + 1,
                    'title' => $seasonData['title'],
                ]);

                for ($number = 1; $number <= $seasonData['episodes']; $number++) {
                    $episode = $season->episodes()->create([
                        'anime_id' => $anime->id,
                        'number' => $number,
                        'title' => $anime->type === 'movie' ? $anime->title_ar : 'الحلقة '.$number,
                        'duration' => $anime->duration,
                        'synopsis' => $anime->type === 'movie'
                            ? $anime->synopsis
                            : 'حلقة '.$number.' من '.$season->title.'. أضف وصف الحلقة من لوحة التحكم.',
                    ]);

                    $primary = $demos[$number % count($demos)];

                    $episode->links()->create([
                        'purpose' => 'stream',
                        'player' => 'file',
                        'server_name' => 'سيرفر 1',
                        'quality' => '720p',
                        'url' => $primary,
                        'sort_order' => 1,
                    ]);

                    if ($number === 1) {
                        $episode->links()->create([
                            'purpose' => 'stream',
                            'player' => 'file',
                            'server_name' => 'سيرفر 2',
                            'quality' => '1080p',
                            'url' => $demos[($number + 1) % count($demos)],
                            'sort_order' => 2,
                        ]);

                        $episode->links()->create([
                            'purpose' => 'download',
                            'player' => 'file',
                            'server_name' => 'تحميل مباشر',
                            'quality' => '720p',
                            'url' => $primary,
                            'size_label' => 'تجريبي',
                            'sort_order' => 1,
                        ]);
                    }
                }
            }
        }
    }
}
