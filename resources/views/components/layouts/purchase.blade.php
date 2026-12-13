<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'سامانه درخواست خرید' }}</title>

    @livewireStyles

    <link rel="stylesheet" href="{{ asset('css/purchase.css') }}?v={{ filemtime(public_path('css/purchase.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/tender-waivers.css') }}">

    <link rel="stylesheet" href="{{ asset('css/mission-editor.css') }}">
    <link rel="stylesheet" href="{{ asset('css/news.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mission-signature.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/jalalidatepicker/jalalidatepicker.min.css') }}">

    @stack('styles')
</head>

<body @class(['portal-home-body' => request()->routeIs('home')])>
    {{-- آیکون‌های مشترک سایدبار --}}
    <svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" style="position: absolute; overflow: hidden;"
        aria-hidden="true" focusable="false">
        <defs>
            <symbol id="sidebar-icon-home" viewBox="0 0 48 48">
                <path d="m5 21 19-16 19 16" />
                <path d="M10 18v25h28V18M19 43V27h10v16" />
            </symbol>

            <symbol id="sidebar-icon-meeting" viewBox="0 0 48 48">
                <circle cx="24" cy="8" r="4" />
                <circle cx="10" cy="12" r="3.5" />
                <circle cx="38" cy="12" r="3.5" />
                <path d="M17 24v-5a7 7 0 0 1 14 0v5" />
                <path d="M4 27v-5a6 6 0 0 1 12 0v3" />
                <path d="M44 27v-5a6 6 0 0 0-12 0v3" />
                <path d="M8 27h32l-5 9H13z" />
                <path d="M15 36v9M33 36v9" />
                <path d="M21 26v-7M27 26v-7" />
                <path d="M5 29v7l5 4v5M43 29v7l-5 4v5" />
            </symbol>

            <symbol id="sidebar-icon-card" viewBox="0 0 48 48">
                <rect x="3" y="9" width="42" height="30" rx="2" />
                <circle cx="14" cy="20" r="4" />
                <path d="M7 33v-3a7 7 0 0 1 14 0v3" />
                <path d="M27 17h12M27 24h12M27 31h9" />
            </symbol>

            <symbol id="sidebar-icon-gift" viewBox="0 0 48 48">
                <path d="M5 16h25l2 28H3z" />
                <path d="M11 17v-6a6 6 0 0 1 12 0v6" />
                <path d="M26 29h19v6H26z" />
                <path d="M28 35v10h15V35M35 29v16" />
                <path d="M35 29c-9 0-9-8-4-8 4 0 4 8 4 8z" />
                <path d="M35 29c9 0 9-8 4-8-4 0-4 8-4 8z" />
            </symbol>

            <symbol id="sidebar-icon-keyboard" viewBox="0 0 48 48">
                <path d="M24 3c9 4-7 5 0 10" />

                <g transform="rotate(-10 24 30)">
                    <rect x="3" y="17" width="42" height="25" rx="2" />
                    <path d="M9 23h1M16 23h1M23 23h1M30 23h1M37 23h1" />
                    <path d="M9 29h1M16 29h1M23 29h1M30 29h1M37 29h1" />
                    <path d="M9 35h1M16 35h16M38 35h1" />
                </g>
            </symbol>

            <symbol id="sidebar-icon-purchase" viewBox="0 0 48 48">
                <path d="M4 7h6l6 25h23l5-18H12" />
                <path d="M19 21h17M27 15v12" />
                <circle cx="20" cy="40" r="3" />
                <circle cx="36" cy="40" r="3" />
            </symbol>
        </defs>
    </svg>

    <div class="app-shell">
        <aside class="app-sidebar" aria-label="منوی اصلی">
            <div class="sidebar-content">
                <div class="app-brand">
                    <div class="company-logo">
                        @if (is_file(public_path('images/company-logo.png')))
                            <img src="{{ asset('images/company-logo.png') }}" alt="لوگوی شرکت">
                        @else
                            <span>شرکت<br>مبنا</span>
                        @endif
                    </div>

                    <div class="brand-copy">
                        <div class="brand-name">پرتال داخلی</div>

                        <div class="brand-subtitle">
                            شرکت بهره‌برداری و تعمیراتی مبنا
                        </div>
                    </div>
                </div>

                @guest
                    <nav class="sidebar-nav" aria-label="ورود به سامانه">
                        <a href="{{ route('login') }}" class="menu-link">
                            <span>ورود به سامانه</span>
                        </a>
                    </nav>
                @endguest

                @auth
                    {{-- مشخصات کاربر --}}
                    <div class="sidebar-user reference-sidebar-user">
                        <div class="reference-user-copy">
                            <div class="user-name">
                                {{ auth()->user()->name }}
                            </div>

                            <div class="user-caption">
                                حساب سازمانی
                            </div>
                        </div>

                        {{-- <div class="reference-user-photo" aria-hidden="true">
                            <svg viewBox="0 0 64 72" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="32" cy="24" r="13" />
                                <path d="M8 69v-8a24 24 0 0 1 48 0v8" />
                            </svg>
                        </div> --}}
                        <div class="reference-user-photo" aria-hidden="true">
                            @if (auth()->user()?->avatarUrl)
                                <img src="{{ auth()->user()?->avatarUrl }}" alt=""
                                    style="display: block; width: 100%; height: 100%; object-fit: cover; border-radius: inherit;">
                            @else
                                <svg viewBox="0 0 64 72" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="32" cy="24" r="13" />
                                    <path d="M8 69v-8a24 24 0 0 1 48 0v8" />
                                </svg>
                            @endif
                        </div>

                    </div>

                    {{-- ابزارهای حساب کاربری --}}
                    <div class="account-toolbar reference-account-toolbar">
                        <button type="button" class="reference-account-icon" title="تغییر رمز ورود ـ فعلاً غیرفعال"
                            aria-label="تغییر رمز ورود ـ فعلاً غیرفعال" disabled>
                            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" aria-hidden="true">
                                <path d="M8 24a16 16 0 0 1 32 0" />
                                <path d="M13 26v-2a11 11 0 0 1 22 0v5" />
                                <path d="M18 30v-6a6 6 0 0 1 12 0v9" />
                                <path d="M24 23v10c0 5-2 9-5 12" />
                                <path d="M8 30c0 5-1 8-3 11M13 33c0 5-1 8-3 11" />
                                <path d="M34 37l5-6 6 6M39 31v13" />
                            </svg>
                        </button>

                        {{-- <button type="button" class="reference-account-icon" title="اطلاعات کاربری ـ فعلاً غیرفعال"
                            aria-label="اطلاعات کاربری ـ فعلاً غیرفعال" disabled>
                            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="24" cy="24" r="21" />
                                <path d="M12 39v-5l7-4v-5c-3-2-4-5-4-9 0-6 3-9 9-9s9 3 9 9c0 4-1 7-4 9v5l7 4v5" />
                                <path d="M16 15c5 2 10 0 13-4" />
                            </svg>
                        </button> --}}
                        <a href="{{ route('profile.edit') }}"
                            class="reference-account-icon inline-flex items-center justify-center p-2 rounded-full hover:bg-zinc-100 dark:hover:bg-zinc-800 transition"
                            title="اطلاعات کاربری" aria-label="اطلاعات کاربری" wire:navigate>
                            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="w-6 h-6">
                                <circle cx="24" cy="24" r="21" />
                                <path d="M12 39v-5l7-4v-5c-3-2-4-5-4-9 0-6 3-9 9-9s9 3 9 9c0 4-1 7-4 9v5l7 4v5" />
                                <path d="M16 15c5 2 10 0 13-4" />
                            </svg>
                        </a>


                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit" class="reference-account-icon" title="خروج از حساب کاربری"
                                aria-label="خروج از حساب کاربری">
                                <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M27 5h16v16l-6-6-13 13-7-7L30 8z" />
                                    <path d="M21 43H5V27l6 6 13-13 7 7-13 13z" />
                                </svg>
                            </button>
                        </form>

                        <span class="reference-account-spacer" aria-hidden="true"></span>
                    </div>

                    {{-- @include('missions.partials.sidebar') --}}

                    <div class="menu-caption">خدمات پرتال</div>

                    <nav class="sidebar-nav" aria-label="خدمات پرتال">
                        <a href="{{ route('home') }}" @class(['menu-link', 'is-active' => request()->routeIs('home')])
                            @if (request()->routeIs('home')) aria-current="page" @endif>
                            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.5"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <use href="#sidebar-icon-home" />
                            </svg>

                            <span>صفحهٔ اصلی پرتال</span>
                        </a>
                    </nav>

                    {{-- محتوای نمایشی؛ بدون ثبت اطلاعات در دیتابیس --}}
                    @php
                        // $sidebarNotices = [
                        //     [
                        //         'title' => 'اطلاعیهٔ ارزیابی همکاران مهمان‌یار دفتر مرکزی',
                        //         'date' => '۱۴۰۵/۰۸/۱۸',
                        //         'new' => true,
                        //     ],
                        //     [
                        //         'title' => 'اطلاعیهٔ ارزیابی همکاران مهمان‌یار دفتر مرکزی',
                        //         'date' => '۱۴۰۵/۰۸/۱۷',
                        //         'new' => true,
                        //     ],
                        //     [
                        //         'title' => 'قطعی سیستم پیگیری مکاتبات اداری فراگستر',
                        //         'date' => '۱۴۰۵/۰۸/۱۶',
                        //         'new' => false,
                        //     ],
                        //     [
                        //         'title' => 'اعلام برنامهٔ زمان‌بندی ممیزی داخلی سیستم مدیریت یکپارچهٔ شرکت ـ بخش اول',
                        //         'date' => '۱۴۰۵/۰۸/۱۵',
                        //         'new' => false,
                        //     ],
                        // ];

                        $sidebarRequestServices = [
                            [
                                'title' => 'رزرو اتاق جلسات',
                                'icon' => 'meeting',
                            ],
                            [
                                'title' => 'درخواست کارت ویزیت',
                                'icon' => 'card',
                            ],
                            [
                                'title' => 'درخواست هدیه و ملزومات',
                                'icon' => 'gift',
                            ],
                            [
                                'title' => 'درخواست خدمات ICT',
                                'icon' => 'keyboard',
                            ],
                        ];
                    @endphp

                    {{-- <section class="sidebar-notices" aria-labelledby="sidebar-notices-heading">
                        <header class="sidebar-section-heading">
                            <h2 id="sidebar-notices-heading">اطلاعیه‌ها</h2>
                        </header>

                        <div class="sidebar-notices-list">
                            @foreach ($sidebarNotices as $notice)
                                <article class="sidebar-notice">
                                    <details class="sidebar-notice-details">
                                        <summary class="sidebar-notice-title">
                                            {{ $notice['title'] }}
                                        </summary>

                                        <div class="sidebar-notice-description">
                                            {{ $notice['body'] }}
                                           
                                        </div>
                                    </details>

                                    <div class="sidebar-notice-meta">
                                        <span class="sidebar-notice-new">
                                            {{ $notice['new'] ? 'جدید' : '' }}
                                        </span>

                                        <span class="sidebar-notice-date">
                                            {{ $notice['date'] }}
                                        </span>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <button type="button" class="sidebar-notices-more" title="آرشیو اطلاعیه‌ها هنوز متصل نشده است"
                            disabled>
                            اطلاعیه‌های بیشتر
                        </button>

                        <span class="sidebar-demo-label">
                            اطلاعیه‌های نمایشی
                        </span>
                    </section> --}}
                    <livewire:sidebar-notices />

                    {{-- منوها در ابتدا بسته هستند --}}
                    <section class="sidebar-request-services portal-request-services"
                        aria-labelledby="sidebar-request-services-heading" x-data="{ purchaseOpen: false, tenderOpen: false }">
                        <header class="sidebar-section-heading">
                            <h2 id="sidebar-request-services-heading">
                                سامانه‌های درخواست
                            </h2>
                        </header>

                        <div class="portal-request-icons">
                            @foreach ($sidebarRequestServices as $service)
                                <div class="portal-request-item">
                                    <button type="button" class="portal-request-tile"
                                        aria-label="{{ $service['title'] }} ـ فعلاً غیرفعال"
                                        aria-describedby="portal-request-tip-{{ $loop->index }}" aria-disabled="true">
                                        <svg aria-hidden="true">
                                            <use href="#sidebar-icon-{{ $service['icon'] }}" />
                                        </svg>
                                    </button>

                                    <span id="portal-request-tip-{{ $loop->index }}" class="portal-request-tooltip"
                                        role="tooltip">
                                        {{ $service['title'] }}
                                        <small>فعلاً غیرفعال</small>
                                    </span>
                                </div>
                            @endforeach

                            <div class="portal-request-item">
                                <button type="button" class="portal-request-tile portal-purchase-toggle"
                                    :class="{ 'is-open': purchaseOpen }"
                                    @click="
                                        purchaseOpen = !purchaseOpen;
                                        if (!purchaseOpen) tenderOpen = false;
                                    "
                                    :aria-expanded="purchaseOpen.toString()" aria-expanded="false"
                                    aria-controls="portal-purchase-links" aria-label="منوی درخواست خرید"
                                    aria-describedby="portal-purchase-tip">
                                    <svg aria-hidden="true">
                                        <use href="#sidebar-icon-purchase" />
                                    </svg>

                                    <span class="portal-purchase-indicator" aria-hidden="true">
                                        <svg viewBox="0 0 16 16">
                                            <path d="m4 6 4 4 4-4" />
                                        </svg>
                                    </span>
                                </button>

                                <span id="portal-purchase-tip" class="portal-request-tooltip" role="tooltip">
                                    درخواست خرید
                                </span>
                            </div>
                        </div>

                        <nav id="portal-purchase-links" class="portal-purchase-links" aria-label="گزینه‌های درخواست خرید"
                            x-show="purchaseOpen" style="display: none;">

                            <a href="{{ route('purchase-requests.create') }}" wire:navigate @class([
                                'portal-purchase-link',
                                'is-active' => request()->routeIs('purchase-requests.create'),
                            ])
                                @if (request()->routeIs('purchase-requests.create')) aria-current="page" @endif>
                                <span>ثبت درخواست خرید</span>
                                {{-- <span class="portal-purchase-link-arrow" aria-hidden="true">‹</span> --}}
                            </a>
                            {{-- <a href="{{ route('profile.signature') }}" wire:navigate @class([
                                'portal-purchase-link',
                                'is-active' => request()->routeIs('profile.signature'),
                            ])
                                @if (request()->routeIs('profile.signature')) aria-current="page" @endif>
                                <span>امضای من </span>
                                {{-- <span class="portal-purchase-link-arrow" aria-hidden="true">‹</span> --}}
                            </a> --}}
                            <a href="{{ route('purchase-requests.mine') }}" wire:navigate @class([
                                'portal-purchase-link',
                                'is-active' => request()->routeIs(
                                    'purchase-requests.mine',
                                    'purchase-requests.edit'),
                            ])
                                @if (request()->routeIs('purchase-requests.mine')) aria-current="page" @endif>
                                <span>درخواست‌های من</span>
                                <span class="portal-purchase-link-arrow" aria-hidden="true">‹</span>
                            </a>

                            <a href="{{ route('purchase-requests.inbox') }}" wire:navigate @class([
                                'portal-purchase-link',
                                'is-active' => request()->routeIs('purchase-requests.inbox'),
                            ])
                                @if (request()->routeIs('purchase-requests.inbox')) aria-current="page" @endif>
                                <span>کارتابل</span>
                                <span class="portal-purchase-link-arrow" aria-hidden="true">‹</span>
                            </a>

                            <a href="{{ route('purchase-requests.alerts') }}" wire:navigate @class([
                                'portal-purchase-link',
                                'is-active' => request()->routeIs('purchase-requests.alerts'),
                            ])
                                @if (request()->routeIs('purchase-requests.alerts')) aria-current="page" @endif>
                                <span>اعلان‌ها</span>
                                <span class="portal-purchase-link-arrow" aria-hidden="true">‹</span>
                            </a>

                            {{-- منوی والد ترک تشریفات --}}
                            <div>
                                <button type="button" class="portal-purchase-link" :class="{ 'is-active': tenderOpen }"
                                    @click="tenderOpen = !tenderOpen" :aria-expanded="tenderOpen.toString()"
                                    aria-expanded="false" aria-controls="tender-waivers-submenu"
                                    style="
                                        width: 100%;
                                        box-sizing: border-box;
                                        font: inherit;
                                        text-align: inherit;
                                        cursor: pointer;
                                    ">
                                    <span>کارتابل ترک تشریفات</span>

                                    <span class="portal-purchase-link-arrow" aria-hidden="true"
                                        :style="tenderOpen ? 'transform: rotate(-90deg)' : ''">
                                        ‹
                                    </span>
                                </button>

                                {{-- زیرمنوی ترک تشریفات؛ ابتدا بسته است --}}
                                <div id="tender-waivers-submenu" x-show="tenderOpen" style="display: none;">
                                    <div
                                        style="
                                            margin: 6px 14px 10px 0;
                                            padding-right: 8px;
                                            border-right: 2px solid #c52d3a;
                                            display: grid;
                                            gap: 4px;
                                        ">
                                        <a href="{{ route('tender-waivers.create') }}" wire:navigate
                                            @class([
                                                'portal-purchase-link',
                                                'is-active' => request()->routeIs('tender-waivers.create'),
                                            ])
                                            @if (request()->routeIs('tender-waivers.create')) aria-current="page" @endif>
                                            <span>ثبت درخواست</span>
                                            <span class="portal-purchase-link-arrow" aria-hidden="true">‹</span>
                                        </a>

                                        <a href="{{ route('tender-waivers.index') }}" wire:navigate
                                            @class([
                                                'portal-purchase-link',
                                                'is-active' => request()->routeIs(
                                                    'tender-waivers.index',
                                                    'tender-waivers.edit'),
                                            ])
                                            @if (request()->routeIs('tender-waivers.index')) aria-current="page" @endif>
                                            <span>درخواست‌های من</span>
                                            <span class="portal-purchase-link-arrow" aria-hidden="true">‹</span>
                                        </a>

                                        <a href="{{ route('tender-waivers.inbox') }}" wire:navigate
                                            @class([
                                                'portal-purchase-link',
                                                'is-active' => request()->routeIs('tender-waivers.inbox'),
                                            ])
                                            @if (request()->routeIs('tender-waivers.inbox')) aria-current="page" @endif>
                                            <span>درخواست‌های منتظر تأیید</span>
                                            <span class="portal-purchase-link-arrow" aria-hidden="true">‹</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </nav>
                    </section>

                    <div class="sidebar-bottom">
                        <div class="sidebar-note">
                            سامانهٔ داخلی مدیریت درخواست خرید
                        </div>
                    </div>
                @endauth
            </div>
        </aside>

        <main class="app-main" id="main-content">
            <div class="container">
                {{ $slot }}
            </div>
        </main>
    </div>

    @auth
        <div class="portal-drawer-root" x-data="{ drawerOpen: false, activeGroup: null }" @keydown.escape.window="drawerOpen = false">
            {{-- دستگیرهٔ ثابت سمت راست --}}
            <button type="button" class="portal-drawer-handle" @click="drawerOpen = !drawerOpen"
                :class="{ 'is-open': drawerOpen }" :aria-expanded="drawerOpen.toString()"
                :aria-label="drawerOpen ? 'بستن منوی پرتال' : 'باز کردن منوی پرتال'" aria-label="باز کردن منوی پرتال"
                aria-expanded="false" aria-controls="portal-slide-menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 4-8 8 8 8" />
                </svg>

                <span class="portal-drawer-hint">منوی پرتال</span>
            </button>

            {{-- کلیک بیرون از منو، آن را می‌بندد --}}
            <div class="portal-drawer-backdrop" x-show="drawerOpen" x-transition.opacity style="display: none;"
                @click="drawerOpen = false" aria-hidden="true"></div>

            <nav id="portal-slide-menu" class="portal-slide-menu" aria-label="منوی کشویی پرتال" x-show="drawerOpen"
                x-transition:enter="portal-drawer-enter" x-transition:enter-start="portal-drawer-hidden"
                x-transition:enter-end="portal-drawer-visible" x-transition:leave="portal-drawer-enter"
                x-transition:leave-start="portal-drawer-visible" x-transition:leave-end="portal-drawer-hidden"
                style="display: none;">
                <header class="portal-drawer-brand">
                    @if (is_file(public_path('images/company-logo.png')))
                        <img src="{{ asset('images/company-logo.png') }}" alt="لوگوی شرکت مبنا">
                    @else
                        <strong>مبنا</strong>
                    @endif

                    <span>پرتال داخلی شرکت مبنا</span>
                </header>
<livewire:portal-drawer />

                
                <footer class="portal-drawer-footer">
                    <div class="portal-drawer-shortcuts">
                        <button type="button" disabled>پرتال گروه مبنا</button>
                        <button type="button" disabled>وب‌سایت شرکت</button>
                        <button type="button" disabled>پرتال خبری</button>
                    </div>

                    <div class="portal-drawer-utilities">
                        <button type="button" disabled>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M6 3 3 6c0 7 8 15 15 15l3-3-5-4-3 3-6-6 3-3z" />
                            </svg>
                            <span>مرکز تماس</span>
                        </button>

                        <button type="button" disabled>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="2" />
                                <path d="M8 3v18M12 7h5M12 11h5M12 15h5" />
                            </svg>
                            <span>تلفن‌های سازمان</span>
                        </button>

                        <button type="button" disabled>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 3v7M8 3v7M3 7h7M6 10v11M16 3v8h4V3M18 11v10" />
                            </svg>
                            <span>رزرو غذا</span>
                        </button>
                    </div>

                    <div class="portal-drawer-social">
                        <span>شبکه‌های اجتماعی</span>

                        <div>
                            <button type="button" disabled aria-label="لینکدین ـ هنوز متصل نشده">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="2" />
                                    <path d="M7 10v7M7 7v.1M11 17v-7M11 13a3 3 0 0 1 6 0v4" />
                                </svg>
                            </button>

                            <button type="button" disabled aria-label="اینستاگرام ـ هنوز متصل نشده">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="5" />
                                    <circle cx="12" cy="12" r="4" />
                                    <path d="M17 7h.01" />
                                </svg>
                            </button>

                            <button type="button" disabled aria-label="رسانهٔ ویدیویی ـ هنوز متصل نشده">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="m10 8 6 4-6 4z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <small class="portal-drawer-demo">
                        بخش‌های بدون مقصد، فعلاً غیرفعال‌اند.
                    </small>
                </footer>
            </nav>
        </div>
    @endauth

    @livewireScripts
    @stack('scripts')
    <script src="{{ asset('vendor/jalalidatepicker/jalalidatepicker.min.js') }}"></script>
    <script>
        window.jalaliDatepicker.startWatch({
            time: false,
            zIndex: 10000,
        });
    </script>
    <script src="{{ asset('js/mission-print-a4.js') }}" defer></script>
</body>

</html>
