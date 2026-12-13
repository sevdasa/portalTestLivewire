<x-layouts.purchase title="صفحهٔ اصلی | پرتال داخلی مبنا">
    @php
        // تمام محتوای این صفحه نمایشی است و از دیتابیس دریافت نمی‌شود.
        $services = [
            ['title' => 'برسام', 'icon' => 'send'],
            ['title' => 'مکاتبات اداری', 'icon' => 'document'],
            ['title' => 'داشبورد مدیریتی', 'icon' => 'dashboard'],
            ['title' => 'مدیریت یکپارچه', 'icon' => 'users'],
            ['title' => 'نشریات', 'icon' => 'news'],
            ['title' => 'بازار', 'icon' => 'bag'],
        ];

        // $greetings = [
        //     [
        //         'type' => 'تبریک',
        //         'text' => 'تولد همکار گرامی، آقای مهندس کاظمیان را تبریک می‌گوییم.',
        //     ],
        //     [
        //         'type' => 'تسلیت',
        //         'text' => 'با همکار گرامی، آقای مهندس رضایی ابراز همدردی می‌کنیم.',
        //     ],
        //     [
        //         'type' => 'تبریک',
        //         'text' => 'موفقیت همکاران در دورهٔ تخصصی مدیریت پروژه را تبریک می‌گوییم.',
        //     ],
        // ];

        $otherServices = [
            ['title' => 'نظرسنجی', 'icon' => 'star'],
            ['title' => 'رویدادها', 'icon' => 'calendar'],
            ['title' => 'آب و هوا', 'icon' => 'weather'],
            ['title' => 'سلامت', 'icon' => 'health'],
            ['title' => 'مسابقات', 'icon' => 'cup'],
            ['title' => 'گالری عکس', 'icon' => 'camera'],
        ];
    @endphp

    {{-- آیکون‌های خطی مشترک صفحه --}}
    <svg class="home-symbols" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <defs>
            <symbol id="home-send" viewBox="0 0 48 48">
                <path d="M3 12h41L26 25H12M3 19h18M26 25l-7 13M19 38l-3-10" />
            </symbol>

            <symbol id="home-document" viewBox="0 0 48 48">
                <path d="M13 9h25v34H13zM8 36H4V4h25v5" />
                <path d="M19 17h13M19 24h13M19 31h13" />
            </symbol>

            <symbol id="home-dashboard" viewBox="0 0 48 48">
                <rect x="12" y="5" width="25" height="38" rx="2" />
                <path d="M7 12h9M7 22h9M7 32h9M32 12h9M32 22h9M32 32h9" />
            </symbol>

            <symbol id="home-users" viewBox="0 0 48 48">
                <circle cx="24" cy="10" r="5" />
                <circle cx="9" cy="20" r="4" />
                <circle cx="39" cy="20" r="4" />
                <path d="M16 31v-5a8 8 0 0 1 16 0v5" />
                <path d="M2 38v-6a7 7 0 0 1 12-5M46 38v-6a7 7 0 0 0-12-5" />
                <path d="M20 36v8M28 36v8" />
            </symbol>

            <symbol id="home-news" viewBox="0 0 48 48">
                <path d="M11 6h32v35H9a5 5 0 0 1-5-5V13h7zM11 13v23" />
                <path d="M17 12h19M17 18h19M29 24h7M29 30h7M29 36h7" />
                <rect x="17" y="24" width="7" height="12" />
            </symbol>

            <symbol id="home-bag" viewBox="0 0 48 48">
                <path d="M9 15h30l3 28H6zM17 18V10a7 7 0 0 1 14 0v8" />
            </symbol>

            <symbol id="home-star" viewBox="0 0 48 48">
                <path d="m24 5 4 8 9 1-6 7 1 9-8-4-8 4 1-9-6-7 9-1z" />
                <path d="m5 8 2 4 5 1-4 3 1 5-4-2-4 2 1-5-3-3 4-1z" />
                <path d="m42 8 2 4 5 1-4 3 1 5-4-2-4 2 1-5-3-3 4-1z" />
                <path d="M12 35v8M24 33v10M36 35v8" />
            </symbol>

            <symbol id="home-calendar" viewBox="0 0 48 48">
                <rect x="5" y="9" width="38" height="34" rx="2" />
                <path d="M5 19h38M14 4v10M24 4v10M34 4v10" />
                <path d="M12 26h3M22 26h3M32 26h3M12 34h3M22 34h3M32 34h3" />
            </symbol>

            <symbol id="home-weather" viewBox="0 0 48 48">
                <path d="M10 28a9 9 0 0 1 1-18 12 12 0 0 1 23 1 8 8 0 0 1 3 17" />
                <path d="M13 33l-3 10M24 33l-3 10M35 33l-3 10" />
            </symbol>

            <symbol id="home-health" viewBox="0 0 48 48">
                <path d="M25 13c1-7 6-10 12-9-1 7-5 10-12 9z" />
                <path d="M24 16c-11-9-23 2-18 15 4 12 10 15 18 10 8 5 14 2 18-10 5-13-7-24-18-15z" />
                <path d="M24 15c0-5-2-8-5-10M7 28h10l4-6 5 12 4-6h11" />
            </symbol>

            <symbol id="home-cup" viewBox="0 0 48 48">
                <path d="M14 5h20v12c0 10-5 15-10 15s-10-5-10-15z" />
                <path d="M14 9H5v7c0 8 6 10 12 10M34 9h9v7c0 8-6 10-12 10" />
                <path d="M24 32v8M15 44h18M18 40h12v4" />
            </symbol>

            <symbol id="home-camera" viewBox="0 0 48 48">
                <path d="M5 13h10l4-6h10l4 6h10v29H5z" />
                <circle cx="24" cy="27" r="10" />
                <circle cx="24" cy="27" r="6" />
                <path d="M8 18h5M36 18h3" />
            </symbol>
        </defs>
    </svg>

    <div class="portal-front">
        {{-- تاریخ فعلاً ثابت و نمایشی است. --}}
        <header class="home-dateline">
            <span>{{ $portalDate['weekday'] }}</span>

            @if ($portalDate['persian'] !== null)
                <span>{{ $portalDate['persian'] }}</span>
            @endif

            <span lang="en" dir="ltr">{{ $portalDate['gregorian'] }}</span>
        </header>
        
        @if ($featuredNews->isNotEmpty())
            <div x-data="{ active: 0 }">
                @foreach ($featuredNews as $slide)
                    <section class="home-feature" aria-labelledby="home-feature-title-{{ $slide->id }}"
                        x-show="active === {{ $loop->index }}"
                        @if (!$loop->first) style="display: none;" @endif>
                        <div class="home-feature-copy">
                            <h1 id="home-feature-title-{{ $slide->id }}">
                                <a href="{{ route('news.show', ['news' => $slide->id]) }}"
                                    style="color: inherit; text-decoration: none;">
                                    {{ $slide->title }}
                                </a>
                            </h1>

                            <div class="home-feature-meta">
                                <span class="home-feature-category">
                                    {{ $slide->category?->name ?? 'اخبار' }}
                                </span>
                                <span>{{ $slideDates[$slide->id]['weekday'] }}</span>
                                <span>{{ $slideDates[$slide->id]['date'] }}</span>
                            </div>

                            @if (filled($slide->summary))
                                <p>{{ $slide->summary }}</p>
                            @endif

                            <details class="home-feature-details">
                                <summary>ادامهٔ خبر</summary>

                                <p>
                                    <a href="{{ route('news.show', ['news' => $slide->id]) }}">
                                        مشاهدهٔ متن کامل خبر
                                    </a>
                                </p>
                            </details>

                            @if ($featuredNews->count() > 1)
                                <div class="home-feature-dots" role="group" aria-label="انتخاب اسلاید خبر">
                                    @foreach ($featuredNews as $dot)
                                        <button type="button"
                                            aria-label="نمایش خبر {{ $loop->iteration }}: {{ $dot->title }}"
                                            x-bind:aria-pressed="active === {{ $loop->index }}"
                                            x-on:click="active = {{ $loop->index }}"
                                            style="border: 0; background: none; padding: 4px; cursor: pointer;">
                                            <span x-bind:class="{ 'is-current': active === {{ $loop->index }} }"
                                                style="display: block;"></span>
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="home-feature-media">
                            @if (filled($slide->image_path))
                                <img src="{{ asset('storage/' . ltrim($slide->image_path, '/')) }}"
                                    alt="{{ $slide->title }}"
                                    @if ($loop->first) fetchpriority="high" @endif>
                            @else
                                <div class="home-image-placeholder">
                                    <strong>این خبر تصویر ندارد</strong>
                                </div>
                            @endif
                        </div>
                    </section>
                @endforeach
            </div>
        @endif

        @if ($headlines->isNotEmpty())
            <div class="home-ticker" aria-label="تیتر اخبار">
                @foreach ($headlines as $headline)
                    <span>
                        <a href="{{ route('news.show', ['news' => $headline->id]) }}"
                            style="color: inherit; text-decoration: none;">
                            {{ $headline->title }}
                        </a>
                    </span>
                @endforeach
            </div>
        @endif

        <nav class="home-services" aria-label="سامانه‌های سازمانی">
            @foreach ($services as $service)
                <button type="button" class="home-service" title="لینک {{ $service['title'] }} هنوز تنظیم نشده است"
                    disabled>
                    <svg class="home-icon" aria-hidden="true">
                        <use href="#home-{{ $service['icon'] }}" />
                    </svg>

                    <span>{{ $service['title'] }}</span>
                </button>
            @endforeach
        </nav>

        <section class="home-section" aria-labelledby="home-news-heading">
            <header class="home-section-heading">
                <h2 id="home-news-heading">اخبار</h2>
            </header>

            <div class="home-news-list">
                @foreach ($news as $item)
                    <details class="home-news-item">
                        <summary>
                            <span class="home-news-new">
                                {{ $item['new'] ? 'جدید' : '' }}
                            </span>

                            <span class="home-news-title">
                                {{ $item['title'] }}
                            </span>

                            <span class="home-news-date">
                                ۱۴۰۵/۰۸/۱۸
                            </span>

                            <span @class([
                                'home-news-category',
                                'is-group' => $item['category'] === 'اخبار گروه',
                            ])>
                                {{ $item['category'] }}
                            </span>
                        </summary>

                        <div class="home-news-description">
                            محتوای نمایشی خبر «{{ $item['title'] }}».
                            متن کامل در مرحلهٔ اتصال به مدیریت اخبار جایگزین می‌شود.
                        </div>
                    </details>
                @endforeach
            </div>
        </section>

        <section class="home-section home-greetings" aria-labelledby="home-greetings-heading">
            <header class="home-section-heading">
                <h2 id="home-greetings-heading">تبریک و تسلیت</h2>
            </header>

            <div class="home-greetings-list">
                @foreach ($greetings as $greeting)
                    <div class="home-greeting">
                        <span class="home-greeting-type">
                            {{ $greeting['type'] }}
                        </span>

                        <p>{{ $greeting['text'] }}</p>

                        <span class="home-greeting-date">
                            ۱۴۰۵/۰۸/۱۸
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="home-section home-other" aria-labelledby="home-other-heading">
            <header class="home-section-heading">
                <h2 id="home-other-heading">سایر خدمات</h2>
            </header>

            <div class="home-other-grid">
                @foreach ($otherServices as $service)
                    <button type="button" class="home-other-service"
                        title="لینک {{ $service['title'] }} هنوز تنظیم نشده است" disabled>
                        <span class="home-other-icon">
                            <svg class="home-icon" aria-hidden="true">
                                <use href="#home-{{ $service['icon'] }}" />
                            </svg>
                        </span>

                        <span>{{ $service['title'] }}</span>
                    </button>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.purchase>
