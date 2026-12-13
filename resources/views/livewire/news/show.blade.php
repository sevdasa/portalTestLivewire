<div>
    <article class="portal-news-page" dir="rtl">
        @php
            // اطلاعات نمایشی برای بررسی طراحی؛ در دیتابیس ذخیره نمی‌شود.
            $newsTitle = 'پروژهٔ تعمیرات اساسی واحد دو نیروگاه با موفقیت به انجام رسید';

            $newsSummary =
                'عملیات تعمیرات اساسی با تلاش همکاران و رعایت الزامات فنی و ایمنی انجام شد. این خبر صرفاً برای پیش‌نمایش قالب صفحه است.';

            $imagePath = 'images/portal/hero.jpg';
            $hasImage = is_file(public_path($imagePath));

            $relatedNews = [
                'گزارش فعالیت‌های بهره‌برداری نیروگاه',
                'پایان عملیات تعمیرات دوره‌ای تجهیزات',
                'برگزاری نشست تخصصی همکاران',
                'گزارش اقدامات حوزهٔ ایمنی و سلامت',
            ];
        @endphp

        {{-- مسیر صفحه --}}
        <nav class="portal-news-breadcrumb" aria-label="مسیر صفحه">
            <a href="{{ route('home') }}" wire:navigate>
                صفحهٔ اصلی
            </a>

            <span aria-hidden="true">/</span>
            <span>اخبار</span>

            <span aria-hidden="true">/</span>
            <span>پیش‌نمایش خبر</span>
        </nav>

        {{-- عنوان و مشخصات خبر --}}
        <header class="portal-news-header">
            <span class="portal-news-preview-label">
                پیش‌نمایش طراحی
            </span>

            <h1>{{ $newsTitle }}</h1>

            <div class="portal-news-meta">
                <span class="portal-news-category">
                    اخبار شرکت
                </span>

                <span>روابط عمومی</span>

                <span>تاریخ انتشار: —</span>
            </div>
        </header>

        {{-- خلاصهٔ خبر روی زمینهٔ خاکستری --}}
        <div class="portal-news-summary">
            {{ $newsSummary }}
        </div>

        {{-- تصویر اصلی خبر --}}
        <figure class="portal-news-figure">
            @if ($hasImage)
                <img src="{{ asset($imagePath) }}" alt="تصویر نمایشی خبر" fetchpriority="high">
            @else
                <div class="portal-news-image-placeholder">
                    محل تصویر اصلی خبر
                </div>
            @endif
        </figure>

        {{-- متن خبر --}}
        <div class="portal-news-content">
            <p>
                این متن برای نمایش ساختار صفحهٔ خبر قرار گرفته است.
                در نسخهٔ نهایی، متن، تصویر، خلاصه و اطلاعات انتشار
                از خبر منتشرشده دریافت خواهند شد.
            </p>

            <p>
                قالب صفحه شامل تصویر اصلی، متن خوانا و بخش اخبار مرتبط است.
                سربرگ و سایدبار از قالب مشترک پرتال استفاده می‌کنند
                و بخش درخواست خرید بدون تغییر باقی می‌ماند.
            </p>
        </div>

        {{-- اطلاعات پایین خبر --}}
        <footer class="portal-news-footer">
            <span>روابط عمومی</span>

            <span>
                نسخهٔ نمایشی — آمار بازدید فعال نیست
            </span>
        </footer>

        {{-- اخبار مرتبط --}}
        <section class="portal-news-related" aria-labelledby="portal-news-related-title">
            <header class="portal-news-related-heading">
                <h2 id="portal-news-related-title">
                    اخبار مرتبط
                </h2>
            </header>

            <div class="portal-news-related-grid">
                @foreach ($relatedNews as $relatedTitle)
                    <article class="portal-news-related-card" wire:key="related-news-preview-{{ $loop->index }}">
                        @if ($hasImage)
                            <img src="{{ asset($imagePath) }}" alt="" loading="lazy">
                        @else
                            <div class="portal-news-related-placeholder">
                                تصویر خبر
                            </div>
                        @endif

                        <h3>{{ $relatedTitle }}</h3>

                        <p>
                            خلاصهٔ نمایشی خبر مرتبط برای بررسی
                            فاصله‌ها و چیدمان صفحه.
                        </p>
                    </article>
                @endforeach
            </div>
        </section>
    </article>
</div>
