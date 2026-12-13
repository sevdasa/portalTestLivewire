@use('App\Support\JalaliDate')
<div class="portal-news-list-page" dir="rtl">


    <nav class="portal-news-list-breadcrumb" aria-label="مسیر صفحه">
        <a href="{{ route('home') }}" wire:navigate>صفحهٔ اصلی</a>
        <span aria-hidden="true">/</span>
        <span>اخبار</span>
    </nav>

    <header class="portal-news-list-header">
        <h1 class="portal-news-list-title">اخبار پرتال</h1>

        @if (auth()->user()?->can_manage_news)
            <a
                class="portal-news-list-manage"
                href="{{ route('news.manage') }}"
                wire:navigate
            >
                مدیریت اخبار
            </a>
        @endif
    </header>

    @if ($items->count())
        <div class="portal-news-list-grid">
            @foreach ($items as $item)
                <article
                    class="portal-news-list-card"
                    wire:key="news-list-{{ $item->id }}"
                >
                    <a
                        class="portal-news-list-image-link"
                        href="{{ route('news.show', ['news' => $item->id]) }}"
                        wire:navigate
                        aria-label="{{ $item->title }}"
                    >
                        @if (filled($item->image_path))
                            <img
                                class="portal-news-list-image"
                                src="{{ '/storage/' . ltrim($item->image_path, '/') }}"
                                alt="{{ $item->title }}"
                                loading="lazy"
                            >
                        @else
                            <div class="portal-news-list-placeholder">
                                بدون تصویر
                            </div>
                        @endif
                    </a>

                    <div class="portal-news-list-meta">
                        @if ($item->category)
                            <span class="portal-news-list-category">
                                {{ $item->category->name }}
                            </span>
                        @endif

                        <span>
                            {{ filled($item->published_at) ? JalaliDate::format($item->published_at) : '-' }}

                        </span>
                    </div>

                    <h2 class="portal-news-list-card-title">
                        <a
                            href="{{ route('news.show', ['news' => $item->id]) }}"
                            wire:navigate
                        >
                            {{ $item->title }}
                        </a>
                    </h2>

                    @if (filled($item->summary))
                        <p class="portal-news-list-summary">
                            {{ \Illuminate\Support\Str::limit($item->summary, 180) }}
                        </p>
                    @endif

                    <a
                        class="portal-news-list-read-more"
                        href="{{ route('news.show', ['news' => $item->id]) }}"
                        wire:navigate
                    >
                        ادامهٔ خبر
                    </a>
                </article>
            @endforeach
        </div>

        @if ($items->hasPages())
            <div class="portal-news-list-pagination">
                {{ $items->links() }}
            </div>
        @endif
    @else
        <p class="portal-news-list-empty">
            هنوز خبری منتشر نشده است.
        </p>
    @endif
</div>
