@extends('layouts.admin')

@section('title', 'التصنيفات')

@section('content')
    <header class="page-head">
        <div class="page-head-text">
            <p class="kicker">إدارة المكتبة</p>
            <h1>التصنيفات</h1>
        </div>
        <span class="server-count tabular">{{ $genres->count() }} تصنيف</span>
    </header>

    <section class="panel">
        <div class="panel-head">
            <h2>إضافة تصنيف جديد</h2>
        </div>
        <form class="inline-form" method="post" action="{{ route('admin.genres.store') }}">
            @csrf
            <label>الاسم
                <input name="name" required placeholder="مثال: غموض">
            </label>
            <label>الرابط بالإنجليزي (اختياري)
                <input name="slug" placeholder="mystery">
            </label>
            <button class="button" type="submit">إضافة تصنيف</button>
        </form>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>كل التصنيفات</h2>
        </div>
        <div class="genre-admin-head" aria-hidden="true">
            <span>الاسم</span>
            <span>الرابط (Slug)</span>
            <span style="text-align: center;">الأعمال</span>
            <span style="text-align: end;">إجراءات</span>
        </div>
        <div class="genre-admin-list">
            @forelse ($genres as $genre)
                <form class="genre-admin-row" method="post" action="{{ route('admin.genres.update', $genre) }}">
                    @csrf
                    @method('PUT')
                    <input name="name" value="{{ $genre->name }}" aria-label="اسم التصنيف" required>
                    <input name="slug" value="{{ $genre->slug }}" aria-label="رابط التصنيف" required>
                    <span class="genre-count" title="عدد الأعمال">{{ $genre->animes_count }}</span>
                    <div class="genre-admin-actions">
                        <button class="button tiny" type="submit">حفظ</button>
                        <button class="button tiny danger" type="submit" form="delete-genre-{{ $genre->id }}">حذف</button>
                    </div>
                </form>
            @empty
                <p class="empty">لا توجد تصنيفات بعد.</p>
            @endforelse
        </div>
    </section>

    @foreach ($genres as $genre)
        <form id="delete-genre-{{ $genre->id }}" method="post" action="{{ route('admin.genres.destroy', $genre) }}" onsubmit="return confirm('حذف هذا التصنيف؟')">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
@endsection
