@extends('layouts.admin')

@section('title', 'حلقات '.$anime->title_ar)

@section('content')
    <header class="page-head">
        <div class="page-head-text">
            <p class="kicker">{{ $anime->typeLabel() }} · إدارة الحلقات والروابط</p>
            <h1>{{ $anime->title_ar }}</h1>
        </div>
        <div class="hero-actions" style="margin-top: 0;">
            <a class="button ghost" href="{{ route('admin.animes.edit', $anime) }}">بيانات العمل</a>
            @if ($anime->is_published)
                <a class="button ghost" href="{{ route('anime.show', $anime) }}" target="_blank" rel="noopener">صفحة الزوار</a>
            @endif
        </div>
    </header>

    <details class="panel guide-panel">
        <summary>
            <span>ترتيب العمل السريع وملاحظة روابط Mega</span>
            <svg class="icon icon-sm chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
        </summary>
        <div class="guide-body">
            <ol class="guide-list">
                <li>أضف موسماً إذا لم يوجد موسم.</li>
                <li>داخل الموسم أضف الحلقة برقم وعنوان (أو دفعة واحدة للمسلسلات).</li>
                <li>داخل نفس الحلقة الصق رابط المشاهدة أو التحميل.</li>
            </ol>
            <p class="hint">رابط ميجا الصحيح يبدأ بـ https://mega.nz . رابط blob الذي ينسخه المتصفح مؤقت ولا يُحفظ.</p>
        </div>
    </details>

    @forelse ($anime->seasons as $season)
        <section class="panel season-panel" id="season-{{ $season->id }}">
            <div class="season-head">
                <div>
                    <p class="kicker">موسم {{ $season->number }}</p>
                    <h2>{{ $season->label() }}</h2>
                </div>
                <div class="inline-actions">
                    <span class="server-count">{{ $season->episodes->count() }} حلقة</span>
                    <form method="post" action="{{ route('admin.seasons.destroy', $season) }}" onsubmit="return confirm('حذف الموسم وكل حلقاته؟')">
                        @csrf
                        @method('DELETE')
                        <button class="button tiny danger" type="submit">حذف الموسم</button>
                    </form>
                </div>
            </div>

            <h3>إضافة حلقة جديدة</h3>
            <form class="episode-create" method="post" action="{{ route('admin.episodes.store', $season) }}">
                @csrf
                <label class="stack-label">رقم الحلقة
                    <input type="number" name="number" min="1" value="{{ old('number') }}" placeholder="1" required>
                </label>
                <label class="stack-label">عنوان الحلقة
                    <input name="title" value="{{ old('title') }}" placeholder="الحلقة 1" required>
                </label>
                <label class="stack-label">المدة
                    <input name="duration" value="{{ old('duration') }}" placeholder="24 د">
                </label>
                <button class="button" type="submit">إضافة الحلقة</button>
            </form>

            @if ($anime->type === 'series')
                <form class="bulk-create" method="post" action="{{ route('admin.episodes.bulk', $season) }}">
                    @csrf
                    <label class="stack-label">إنشاء عدة حلقات دفعة واحدة
                        <input type="number" name="count" min="1" max="40" value="6" required>
                    </label>
                    <button class="button ghost" type="submit">إنشاء الحلقات</button>
                </form>
            @endif

            @forelse ($season->episodes as $episode)
                @php
                    $createForm = 'episode-'.$episode->id;
                    $filling = old('_form') === $createForm;
                @endphp
                <article class="episode-card {{ $filling ? 'is-attention' : '' }}" id="{{ $createForm }}">
                    <div class="episode-card-head">
                        <h3>{{ $episode->label() }} — {{ $episode->title }}</h3>
                        <span @class(['status-pill', 'is-published' => $episode->links->isNotEmpty(), 'is-draft' => $episode->links->isEmpty()])>
                            {{ $episode->links->count() }} روابط
                        </span>
                    </div>

                    <form class="episode-edit" method="post" action="{{ route('admin.episodes.update', $episode) }}">
                        @csrf
                        @method('PUT')
                        <label class="stack-label">الرقم
                            <input type="number" name="number" value="{{ $episode->number }}" min="1" required>
                        </label>
                        <label class="stack-label">العنوان
                            <input name="title" value="{{ $episode->title }}" required>
                        </label>
                        <label class="stack-label">المدة
                            <input name="duration" value="{{ $episode->duration }}" placeholder="24 د">
                        </label>
                        <div class="inline-actions">
                            <button class="button tiny" type="submit">حفظ الحلقة</button>
                            <button class="button tiny danger" type="submit" form="delete-episode-{{ $episode->id }}">حذف</button>
                        </div>
                    </form>
                    <form id="delete-episode-{{ $episode->id }}" method="post" action="{{ route('admin.episodes.destroy', $episode) }}" onsubmit="return confirm('حذف الحلقة وروابطها؟')">
                        @csrf
                        @method('DELETE')
                    </form>

                    <div class="link-block">
                        <h3>روابط هذه الحلقة</h3>
                        @forelse ($episode->links as $link)
                            @php $editForm = 'link-'.$link->id; $editing = old('_form') === $editForm; @endphp
                            <div class="link-list">
                                <div class="link-row">
                                    <div class="link-info">
                                        <div class="link-meta">
                                            <span @class(['status-pill', 'is-published' => $link->purpose === 'stream', 'is-draft' => $link->purpose !== 'stream'])>{{ $link->purposeLabel() }}</span>
                                            <strong>{{ $link->server_name }}</strong>
                                            @if ($link->quality)<span class="type-pill">{{ $link->quality }}</span>@endif
                                            @if ($link->size_label)<span class="server-count">{{ $link->size_label }}</span>@endif
                                            <span class="server-count">{{ $link->player === 'embed' ? 'تضمين iframe' : 'ملف مباشر' }}</span>
                                        </div>
                                        <a class="link-url" href="{{ $link->url }}" target="_blank" rel="noopener noreferrer">{{ \Illuminate\Support\Str::limit($link->url, 95) }}</a>
                                    </div>
                                    <form method="post" action="{{ route('admin.links.destroy', $link) }}" onsubmit="return confirm('حذف الرابط؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button tiny danger" type="submit">حذف الرابط</button>
                                    </form>
                                </div>
                                <details class="link-edit-details" {{ $editing ? 'open' : '' }}>
                                    <summary>تعديل الرابط</summary>
                                    <form class="link-form" method="post" action="{{ route('admin.links.update', $link) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="_form" value="{{ $editForm }}">
                                        <label class="stack-label">الغرض
                                            <select name="purpose">
                                                <option value="stream" @selected(($editing ? old('purpose') : $link->purpose) === 'stream')>مشاهدة</option>
                                                <option value="download" @selected(($editing ? old('purpose') : $link->purpose) === 'download')>تحميل</option>
                                            </select>
                                        </label>
                                        <label class="stack-label">طريقة العرض
                                            <select name="player">
                                                <option value="embed" @selected(($editing ? old('player') : $link->player) === 'embed')>تضمين iframe</option>
                                                <option value="file" @selected(($editing ? old('player') : $link->player) === 'file')>ملف mp4 / m3u8</option>
                                            </select>
                                        </label>
                                        <label class="stack-label">اسم السيرفر
                                            <input name="server_name" value="{{ $editing ? old('server_name') : $link->server_name }}" required>
                                        </label>
                                        <label class="stack-label">الجودة
                                            <input name="quality" value="{{ $editing ? old('quality') : $link->quality }}" placeholder="1080p">
                                        </label>
                                        <label class="stack-label">الحجم
                                            <input name="size_label" value="{{ $editing ? old('size_label') : $link->size_label }}" placeholder="450 MB">
                                        </label>
                                        <label class="stack-label">ترتيب الزر
                                            <input type="number" name="sort_order" value="{{ $editing ? old('sort_order') : $link->sort_order }}" min="0">
                                        </label>
                                        <label class="stack-label span-all">الرابط
                                            <textarea name="url" rows="3" required placeholder="https://mega.nz/file/... أو كود iframe">{{ $editing ? old('url') : $link->url }}</textarea>
                                        </label>
                                        <div class="span-all form-actions">
                                            <button class="button tiny" type="submit">حفظ التعديل</button>
                                        </div>
                                    </form>
                                </details>
                            </div>
                        @empty
                            <p class="empty" style="padding: 16px;">لا توجد روابط لهذه الحلقة بعد.</p>
                        @endforelse

                        <div class="link-form-box">
                            <h3>إضافة رابط جديد لـ {{ $episode->label() }}</h3>
                            <form class="link-form" method="post" action="{{ route('admin.links.store', $anime) }}">
                                @csrf
                                <input type="hidden" name="episode_id" value="{{ $episode->id }}">
                                <input type="hidden" name="_form" value="{{ $createForm }}">
                                <label class="stack-label">الغرض
                                    <select name="purpose">
                                        <option value="stream" @selected(! $filling || old('purpose', 'stream') === 'stream')>مشاهدة</option>
                                        <option value="download" @selected($filling && old('purpose') === 'download')>تحميل</option>
                                    </select>
                                </label>
                                <label class="stack-label">طريقة العرض
                                    <select name="player">
                                        <option value="embed" @selected(! $filling || old('player', 'embed') === 'embed')>تضمين iframe</option>
                                        <option value="file" @selected($filling && old('player') === 'file')>ملف mp4 / m3u8</option>
                                    </select>
                                </label>
                                <label class="stack-label">اسم السيرفر
                                    <input name="server_name" value="{{ $filling ? old('server_name') : '' }}" placeholder="ميجا أو سيرفر 1" required>
                                </label>
                                <label class="stack-label">الجودة
                                    <input name="quality" value="{{ $filling ? old('quality') : '' }}" placeholder="1080p">
                                </label>
                                <label class="stack-label">الحجم للتحميل
                                    <input name="size_label" value="{{ $filling ? old('size_label') : '' }}" placeholder="450 MB">
                                </label>
                                <label class="stack-label">ترتيب الزر
                                    <input type="number" name="sort_order" value="{{ $filling ? old('sort_order', 1) : 1 }}" min="0">
                                </label>
                                <label class="stack-label span-all">الرابط أو كود التضمين iframe
                                    <textarea name="url" rows="3" required placeholder="https://mega.nz/file/... أو كود iframe كامل">{{ $filling ? old('url') : '' }}</textarea>
                                </label>
                                <p class="hint span-all" style="margin-top: 0;">للمشاهدة الصق رابط المشاركة أو كود iframe. للتحميل الصق رابط الملف المباشر. رابط mega.nz/file يتحول تلقائياً لرابط تضمين.</p>
                                <div class="span-all form-actions">
                                    <button class="button" type="submit">حفظ الرابط على {{ $episode->label() }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <p class="empty" style="margin-top: 14px;">هذا الموسم فارغ. أدخل رقم الحلقة وعنوانها أعلاه ثم اضغط «إضافة الحلقة».</p>
            @endforelse
        </section>
    @empty
        <section class="panel">
            <p class="empty">لا توجد مواسم بعد. أضف الموسم الأول من النموذج بالأسفل.</p>
        </section>
    @endforelse

    @if ($anime->type === 'series' || $anime->seasons->isEmpty())
        <form class="panel season-create" method="post" action="{{ route('admin.seasons.store', $anime) }}">
            @csrf
            <label class="stack-label">إضافة موسم جديد
                <input name="title" placeholder="الموسم الأول (يُرقّم تلقائياً)">
            </label>
            <button class="button" type="submit">إضافة موسم</button>
        </form>
    @endif
@endsection
