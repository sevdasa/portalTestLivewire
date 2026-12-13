<x-layouts.purchase title="صفحهٔ اصلی | پرتال داخلی مبنا">
    <div class="purchase-page">
        <header class="inbox-heading">
            <h1>پرتال داخلی مبنا</h1>
        </header>

        <p class="page-intro">
            پرتال داخلی شرکت بهره‌برداری و تعمیراتی مبنا
            برای دسترسی به خدمات سازمانی، اخبار و اطلاعیه‌ها.
        </p>

        @auth
            <section class="page-panel">
                <header class="page-panel-header">
                    <h2>خدمات سازمانی</h2>
                    <span class="inbox-status">سامانهٔ درخواست خرید</span>
                </header>

                <div class="page-panel-body">
                    <p>
                        {{ auth()->user()->name }}، خوش آمدید.
                        از این بخش می‌توانید درخواست‌های خرید خود را ثبت
                        و وضعیت آن‌ها را پیگیری کنید.
                    </p>

                    <div class="page-actions">
                        <a href="{{ route('purchase-requests.create') }}"
                            class="page-button primary">
                            ثبت درخواست خرید
                        </a>

                        <a href="{{ route('purchase-requests.mine') }}"
                            class="page-button secondary">
                            درخواست‌های من
                        </a>

                        <a href="{{ route('purchase-requests.inbox') }}"
                            class="page-button secondary">
                            کارتابل
                        </a>

                        <a href="{{ route('purchase-requests.alerts') }}"
                            class="page-button secondary">
                            اعلان‌های من
                        </a>
                    </div>
                </div>
            </section>
        @else
            <section class="page-panel">
                <header class="page-panel-header">
                    <h2>ورود به خدمات سازمانی</h2>
                </header>

                <div class="page-panel-body">
                    <p>
                        برای ثبت و پیگیری درخواست‌های خرید،
                        با حساب سازمانی خود وارد شوید.
                    </p>

                    <div class="page-actions">
                        <a href="{{ route('login') }}"
                            class="page-button primary">
                            ورود با حساب سازمانی
                        </a>
                    </div>
                </div>
            </section>
        @endauth

        <section class="page-panel" aria-labelledby="portal-news-heading">
            <header class="page-panel-header">
                <h2 id="portal-news-heading">اخبار شرکت</h2>
            </header>

            <div class="page-panel-body">
                <p class="page-intro">
                    بخش اخبار شرکت هنوز راه‌اندازی نشده است.
                </p>
            </div>
        </section>

        <section class="page-panel" aria-labelledby="portal-notices-heading">
            <header class="page-panel-header">
                <h2 id="portal-notices-heading">اطلاعیه‌های سازمانی</h2>
            </header>

            <div class="page-panel-body">
                <p class="page-intro">
                    بخش اطلاعیه‌های سازمانی هنوز راه‌اندازی نشده است.
                </p>
            </div>
        </section>
    </div>
</x-layouts.purchase>
