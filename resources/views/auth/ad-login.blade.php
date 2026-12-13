<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>ورود به پرتال داخلی</title>

    <link
        rel="stylesheet"
        href="{{ asset('css/auth.css') }}?v={{ filemtime(public_path('css/auth.css')) }}"
    >
</head>

<body>
    <main class="auth-shell">
        <section class="auth-card" aria-labelledby="login-title">
            <header class="auth-brand">
                <div class="company-logo">
                    @if (is_file(public_path('images/company-logo.png')))
                        <img
                            src="{{ asset('images/company-logo.png') }}"
                            alt="لوگوی شرکت"
                        >
                    @else
                        <span>شرکت<br>مبنا</span>
                    @endif
                </div>

                <div>
                    <p class="auth-brand-title">پرتال داخلی</p>
                    <p class="auth-brand-subtitle">
                        شرکت بهره‌برداری و تعمیراتی مبنا
                    </p>
                </div>
            </header>

            <div class="auth-content">
                <div class="auth-heading">
                    <span class="auth-heading-line" aria-hidden="true"></span>
                    <h1 id="login-title">ورود به حساب سازمانی</h1>
                </div>

                <p class="auth-description">
                    برای دسترسی به سامانه، نام کاربری و رمز عبور سازمانی خود را وارد کنید.
                </p>

                @if ($errors->any())
                    <div class="auth-errors" role="alert">
                        <strong>ورود انجام نشد</strong>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('ad.login.store') }}">
                    @csrf

                    <div class="auth-field">
                        <label for="username">نام کاربری سازمانی</label>

                        <input
                            id="username"
                            name="username"
                            type="text"
                            dir="ltr"
                            value="{{ old('username') }}"
                            autocomplete="username"
                            autocapitalize="none"
                            spellcheck="false"
                            required
                            autofocus
                        >
                    </div>

                    <div class="auth-field">
                        <label for="password">رمز عبور</label>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            dir="ltr"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <button class="auth-submit" type="submit">
                        <span>ورود به پرتال</span>

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M10 17l-5-5 5-5M5 12h14" />
                            <path d="M15 4h5v16h-5" />
                        </svg>
                    </button>
                </form>

                <p class="auth-help">
                    در صورت مشکل در ورود، با واحد فناوری اطلاعات تماس بگیرید.
                </p>
            </div>

            <footer class="auth-footer">
                ویژهٔ کاربران مجاز سازمان
            </footer>
        </section>

        <p class="auth-copyright">
            پرتال داخلی سازمان ـ سامانهٔ مدیریت درخواست خرید
        </p>
    </main>
</body>
</html>
