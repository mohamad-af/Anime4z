@extends('layouts.admin')

@section('title', $anime->exists ? 'تعديل عمل' : 'إضافة عمل')

@section('content')
    <header class="page-head">
        <div class="page-head-text">
            <p class="kicker">{{ $anime->exists ? 'تعديل البيانات' : 'عمل جديد' }}</p>
            <h1>{{ $anime->exists ? $anime->title_ar : 'إضافة عمل' }}</h1>
        </div>
        @if ($anime->exists)
            <div class="hero-actions" style="margin-top: 0;">
                <a class="button ghost" href="{{ route('admin.animes.episodes', $anime) }}">الحلقات والسيرفرات</a>
                @if ($anime->is_published)
                    <a class="button ghost" href="{{ route('anime.show', $anime) }}" target="_blank" rel="noopener">عرض للزوار</a>
                @endif
            </div>
        @endif
    </header>

    <form class="form-stack" method="post" enctype="multipart/form-data" action="{{ $anime->exists ? route('admin.animes.update', $anime) : route('admin.animes.store') }}">
        @csrf
        @if ($anime->exists)
            @method('PUT')
        @endif

        <section class="form-section">
            <div class="form-section-head">
                <h2>البيانات الأساسية</h2>
            </div>
            <div class="form-grid">
                <label>العنوان العربي
                    <input name="title_ar" value="{{ old('title_ar', $anime->title_ar) }}" placeholder="مثال: ظلال النيون" required>
                </label>
                <label>العنوان الإنجليزي
                    <input name="title_en" value="{{ old('title_en', $anime->title_en) }}" placeholder="Neon Shadows" required>
                </label>
                <label>الرابط المختصر (Slug)
                    <input name="slug" value="{{ old('slug', $anime->slug) }}" placeholder="يُولَّد تلقائياً من العنوان الإنجليزي">
                </label>
                <label>النوع
                    @if ($anime->exists)
                        <input value="{{ $anime->typeLabel() }}" disabled>
                    @else
                        <select name="type">
                            <option value="series" @selected(old('type', $anime->type) === 'series')>مسلسل</option>
                            <option value="movie" @selected(old('type', $anime->type) === 'movie')>فيلم</option>
                        </select>
                    @endif
                </label>
                <label>الحالة
                    <select name="status">
                        @foreach (['ongoing' => 'مستمر', 'completed' => 'مكتمل', 'upcoming' => 'قريباً'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $anime->status ?: 'ongoing') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label>سنة الإنتاج
                    <input type="number" name="release_year" value="{{ old('release_year', $anime->release_year) }}" min="1960" max="2100" placeholder="2026">
                </label>
                <label>موسم العرض
                    <select name="air_season">
                        <option value="">غير محدد</option>
                        @foreach (['ربيع', 'صيف', 'خريف', 'شتاء'] as $seasonName)
                            <option value="{{ $seasonName }}" @selected(old('air_season', $anime->air_season) === $seasonName)>{{ $seasonName }}</option>
                        @endforeach
                    </select>
                </label>
                <label>التقييم من 10
                    <input type="number" step="0.1" min="0" max="10" name="rating" value="{{ old('rating', $anime->rating) }}" placeholder="8.5">
                </label>
                <label>الاستوديو
                    <input name="studio" value="{{ old('studio', $anime->studio) }}" placeholder="Toei Animation">
                </label>
                <label>المصدر
                    <input name="source" value="{{ old('source', $anime->source) }}" placeholder="مانجا">
                </label>
                <label>البلد
                    <input name="country" value="{{ old('country', $anime->country) }}" placeholder="اليابان">
                </label>
                <label>المدة
                    <input name="duration" value="{{ old('duration', $anime->duration) }}" placeholder="24 دقيقة">
                </label>
                <label>عدد الحلقات
                    <input type="number" name="total_episodes" value="{{ old('total_episodes', $anime->total_episodes) }}" min="1" max="20000" placeholder="12">
                </label>
                <label>التصنيف العمري
                    <input name="age_rating" value="{{ old('age_rating', $anime->age_rating) }}" placeholder="PG-13">
                </label>
                <label class="wide">القصة
                    <textarea name="synopsis" rows="5" placeholder="ملخص القصة..." required>{{ old('synopsis', $anime->synopsis) }}</textarea>
                </label>
            </div>
        </section>

        <section class="form-section">
            <div class="form-section-head">
                <h2>الصور والإعلان</h2>
            </div>
            <div class="form-grid">
                <div class="media-field">
                    <label>رابط الملصق (عمودي)
                        <input name="poster_url" value="{{ old('poster_url', $anime->poster_url) }}" placeholder="https://...">
                    </label>
                    @if ($anime->poster_url)
                        <div class="media-preview">
                            <img src="{{ $anime->poster_url }}" alt="معاينة الملصق">
                        </div>
                    @endif
                </div>
                <label>أو ارفع ملصقاً من جهازك
                    <input type="file" name="poster" accept="image/png,image/jpeg,image/webp">
                </label>

                <div class="media-field">
                    <label>رابط الغلاف العريض (أفقي)
                        <input name="cover_url" value="{{ old('cover_url', $anime->cover_url) }}" placeholder="https://...">
                    </label>
                    @if ($anime->cover_url)
                        <div class="media-preview is-cover">
                            <img src="{{ $anime->cover_url }}" alt="معاينة الغلاف">
                        </div>
                    @endif
                </div>
                <label>أو ارفع غلافاً من جهازك
                    <input type="file" name="cover" accept="image/png,image/jpeg,image/webp">
                </label>

                <label class="wide">رابط الإعلان (Trailer)
                    <input name="trailer_url" value="{{ old('trailer_url', $anime->trailer_url) }}" placeholder="https://...">
                </label>
            </div>
        </section>

        <section class="form-section">
            <div class="form-section-head">
                <h2>التصنيفات</h2>
            </div>
            <div class="checks">
                @php
                    $selected = old('genres', $anime->exists ? $anime->genres->pluck('id')->all() : []);
                @endphp
                @forelse ($genres as $genre)
                    <label class="check">
                        <input type="checkbox" name="genres[]" value="{{ $genre->id }}" @checked(in_array($genre->id, $selected))>
                        <span>{{ $genre->name }}</span>
                    </label>
                @empty
                    <p class="empty">أضف تصنيفات أولاً من قسم التصنيفات.</p>
                @endforelse
            </div>
        </section>

        <section class="form-section">
            <div class="form-section-head">
                <h2>النشر والملاحظات</h2>
            </div>
            <div class="form-grid">
                <label class="check-card">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $anime->is_featured))>
                    <span class="check-card-text">
                        <strong>عمل مميز في الرئيسية</strong>
                        <small>يظهر في القسم البارز أعلى الصفحة الرئيسية</small>
                    </span>
                </label>
                <label class="check-card">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $anime->exists ? $anime->is_published : true))>
                    <span class="check-card-text">
                        <strong>منشور على الموقع</strong>
                        <small>يظهر للزوار في القوائم والبحث</small>
                    </span>
                </label>
                <label class="wide">ملاحظة داخلية (لا تظهر للزوار)
                    <textarea name="admin_note" rows="3" placeholder="مثال: المصدر الذي نُسخت منه روابط الحلقات">{{ old('admin_note', $anime->admin_note) }}</textarea>
                </label>
            </div>
        </section>

        <div class="panel form-actions" style="margin-top: 0;">
            <button class="button" type="submit">{{ $anime->exists ? 'حفظ التعديلات' : 'حفظ وإضافة السيرفرات' }}</button>
            @if ($anime->exists)
                <button class="button danger" type="submit" form="delete-anime">حذف العمل نهائياً</button>
            @endif
        </div>
    </form>

    @if ($anime->exists)
        <form id="delete-anime" method="post" action="{{ route('admin.animes.destroy', $anime) }}" onsubmit="return confirm('حذف العمل وكل حلقاته وروابطه؟')">
            @csrf
            @method('DELETE')
        </form>
    @endif
@endsection
