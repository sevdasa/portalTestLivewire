
@use('App\Support\JalaliDate')
<div class="portal-news-page portal-news-published" dir="rtl">
    <nav class="portal-news-breadcrumb" aria-label="مسیر صفحه">
        <a href="{{ route('home') }}" wire:navigate>صفحهٔ اصلی</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('news.index') }}" wire:navigate>اخبار</a>
        <span aria-hidden="true">/</span>
        <span>{{ $news->title }}</span>
    </nav>

    <article>
        <header class="portal-news-header">
            <h1>{{ $news->title }}</h1>

            <div class="portal-news-meta">
                @if ($news->category)
                    <span class="portal-news-category">
                        {{ $news->category->name }}
                    </span>
                @endif

                @if ($news->author)
                    <span>{{ $news->author->name }}</span>
                @endif

                <span>
                    تاریخ انتشار:
                    {{ filled($news->published_at) ? JalaliDate::format($news->published_at) : '-' }}


                    {{-- {{ $news->published_at?->format('Y/m/d') ?? '—' }} --}}
                </span>
            </div>
        </header>

        @if (filled($news->summary))
            <div class="portal-news-summary">
                {{ $news->summary }}
            </div>
        @endif

        @if (filled($news->image_path))
            <figure class="portal-news-figure">
                <img
                    src="{{ '/storage/' . ltrim($news->image_path, '/') }}"
                    alt="{{ $news->title }}"
                    fetchpriority="high"
                >
            </figure>
        @endif

        {{-- نمایش امن متن؛ HTML واردشده اجرا نمی‌شود. --}}
        <div class="portal-news-content">
            @foreach (preg_split('/\R\s*\R/u', (string) $news->body) as $paragraph)
                @if (trim($paragraph) !== '')
                    <p>{!! nl2br(e($paragraph)) !!}</p>
                @endif
            @endforeach
        </div>

        <footer class="portal-news-footer">
            <span>{{ $news->author?->name ?? 'اخبار پرتال' }}</span>

            <a href="{{ route('news.index') }}" wire:navigate>
                بازگشت به اخبار
            </a>
        </footer>
    </article>

    @if ($related->isNotEmpty())
        <section class="portal-news-related" aria-labelledby="portal-news-related-title">
            <header class="portal-news-related-heading">
                <h2 id="portal-news-related-title">اخبار مرتبط</h2>
            </header>

            <div class="portal-news-related-grid">
                @foreach ($related as $item)
                    <article
                        class="portal-news-related-card"
                        wire:key="show-{{ $news->id }}-related-{{ $item->id }}"
                    >
                        <a
                            href="{{ route('news.show', ['news' => $item->id]) }}"
                            wire:navigate
                            aria-label="{{ $item->title }}"
                        >
                            @if (filled($item->image_path))
                                <img
                                    src="{{ '/storage/' . ltrim($item->image_path, '/') }}"
                                    alt=""
                                    loading="lazy"
                                >
                            @else
                                <div class="portal-news-related-placeholder">
                                    بدون تصویر
                                </div>
                            @endif
                        </a>

                        <h3>
                            <a href="{{ route('news.show', ['news' => $item->id]) }}" wire:navigate>
                                {{ $item->title }}
                            </a>
                        </h3>

                        @if (filled($item->summary))
                            <p>{{ \Illuminate\Support\Str::limit($item->summary, 180) }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</div>
