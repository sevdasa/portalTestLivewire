GapGPT 6
GapGPT 6
لیست مدل‌ها
تولید تصویر
تولید ویدئو
برنامه‌ها
برنامه‌نویسی
پروژه جدید

پین‌شده‌ها

دیروز

هفته گذشته

۳۰ روز قبل
تمدید اشتراک
کمتر از یک هفته تا پایان اشتراک

حساب کاربری

بازم نشد

مدل‌های هوش‌مصنوعی می‌توانند اشتباه کنند، صحت اطلاعات مهم را بررسی کنید و از وارد کردن اطلاعات حساس بپرهیزید.
Image 1
Image 2
الان اینه inbox
  ,و میری توی مشاهده و چاپ
اینجوریه

از تصویر اول مشخص است که کارتابل درست شده: حکم شمارهٔ ۱۶ برای مأمور در بخش «در انتظار دریافت» دیده می‌شود. چیزی که هنوز کم است، تیک تأیید و دکمهٔ «دریافت حکم و امضا» در صفحه‌ای است که لینک باز می‌کند. خالی بودن امضای مأمور در تصویر دوم، تا قبل از ثبت رسید، طبیعی است.

الان دیگر inbox.blade.php را تغییر نده. در نمای فعال App\Livewire\Missions\Show (معمولاً resources/views/livewire/missions/show.blade.php)، این خط را بلافاصله بعد از بلوکی که سند را نمایش می‌دهد، داخل ریشهٔ صفحه و بیرون بخش مخصوص چاپ بگذار:

blade
@include('livewire.missions.partials.receive-form')
این خط باید در صفحهٔ وبِ مشاهدهٔ حکم تیک و دکمه را نشان دهد، نه داخل برگهٔ چاپی. بعد از اینکه مأمور خودش تأیید کند، تاریخ و امضایش در کادر «رسید ابلاغ مأموریت» روی سند می‌آید.

نسخهٔ فعال نمای Show در فایل‌هایی که اینجا دارم موجود نیست. اگر نمی‌دانی سند در آن فایل کجا نمایش داده می‌شود، همان چند خط اطراف دکمهٔ «مشاهده و چاپ» یا @include سند را بفرست تا دقیقاً بگویم فرم را بعد از کدام خط بگذاری. برای تست هم همین درخواست ۱۶ کافی است.

<div class="mission-show" dir="rtl" x-data>
    <style>
        .mission-show {
            color: #111;
            line-height: 1.8;
        }


        .mission-show * {
            box-sizing: border-box;
        }


        .mission-show .toolbar {
            max-width: 900px;
            margin: 20px auto;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }


        .mission-show .toolbar a,
        .mission-show .toolbar button {
            border: 0;
            border-radius: 6px;
            background: #a52633;
            color: #fff;
            padding: 9px 18px;
            cursor: pointer;
            text-decoration: none;
        }


        .mission-paper {
            max-width: 900px;
            margin: 0 auto 30px;
            padding: 24px;
            background: white;
            border: 1px solid #cbd5e1;
            font-size: 13px;
        }


        .mission-paper .document-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 12px;
        }


        .mission-paper .document-header strong {
            font-size: 20px;
        }


        .mission-paper .document-meta {
            font-size: 11px;
            text-align: left;
        }


        .mission-paper .draft-notice {
            padding: 5px;
            margin-bottom: 10px;
            border: 1px dashed #777;
            text-align: center;
            font-weight: bold;
        }


        .mission-paper .document-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }


        .mission-paper .document-table td,
        .mission-paper .document-table th {
            border: 1px solid #222;
            padding: 8px;
            vertical-align: top;
            overflow-wrap: anywhere;
        }


        .mission-paper .section-label {
            width: 95px;
            background: #f1f5f9;
            text-align: center;
            vertical-align: middle !important;
        }


        .mission-paper p {
            margin: 5px 0 9px;
        }


        .mission-paper .document-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 16px;
        }


        .mission-paper .approval-grid {
            display: flex;
            text-align: center;
        }


        .mission-paper .approval-grid>div {
            flex: 1;
            min-height: 75px;
            padding: 4px;
            border-left: 1px solid #777;
        }


        .mission-paper .approval-grid>div:last-child {
            border-left: 0;
        }


        .mission-paper .signature-placeholder {
            text-align: left;
            min-height: 35px;
            margin-top: 8px;
        }


        .mission-paper .preserve-lines {
            white-space: pre-line;
        }


        .mission-paper hr {
            margin: 9px 0;
            border: 0;
            border-top: 1px solid #aaa;
        }


        @page {
            size: A4 portrait;
            margin: 10mm;
        }


        @media print {
            body * {
                visibility: hidden !important;
            }


            .mission-paper,
            .mission-paper * {
                visibility: visible !important;
            }


            .mission-paper {
                position: absolute;
                top: 0;
                right: 0;
                width: 100%;
                max-width: none;
                margin: 0;
                padding: 0;
                border: 0;
                font-size: 10pt;
                line-height: 1.55;
            }


            .mission-show .toolbar {
                display: none !important;
            }


            .mission-paper tr {
                break-inside: avoid;
            }
        }
    </style>


    <div class="toolbar">
        <a href="{{ route('missions.index') }}">
            فهرست درخواست‌ها
        </a>


        @if ($mission->status === 'draft')
            <a href="{{ route('missions.edit', $mission) }}">
                ویرایش پیش‌نویس
            </a>
        @endif


        <button type="button" x-on:click="window.printMissionDocument($root)">
            {{ $mission->status === 'draft' ? 'چاپ پیش‌نویس' : 'چاپ درخواست' }}
        </button>
    </div>


    @include('livewire.missions.partials.document')


    @if ((int) $mission->requester_id === (int) auth()->id())
        @include('livewire.missions.partials.approval-tracking', [
            'mission' => $mission,
            'revision' => $revision,
        ])
    @endif
</div>

در resources/views/livewire/missions/show.blade.php، فرم دریافت را بعد از @include سند و قبل از بخش پیگیری تأییدها بگذار. انتهای همین فایلی که فرستادی باید این‌طور شود:


نمایش کد


    @include('livewire.missions.partials.document')

    <div class="toolbar">
        @include('livewire.missions.partials.receive-form', [
            'mission' => $mission,
            'revision' => $revision,
        ])
    </div>

    @if ((int) $mission->requester_id === (int) auth()->id())
        @include('livewire.missions.partials.approval-tracking', [
            'mission' => $mission,
            'revision' => $revision,
        ])
    @endif
</div>
کلاس toolbar باعث می‌شود فرم زیر سند در صفحهٔ وب دیده شود ولی در چاپ نیاید؛ CSS فعلی‌ات همین کلاس را موقع چاپ مخفی می‌کند. لازم نیست inbox.blade.php یا document.blade.php را برای اضافه‌کردن دکمه تغییر بدهی.

حالا با حساب ثبت‌کنندهٔ درخواست ۱۶، از کارتابل «مشاهدهٔ حکم و ثبت رسید» را باز کن و پایین سند برو. اگر حکم همچنان issued است، باید تیک تأیید و دکمهٔ «دریافت حکم و امضا» را ببینی. بعد از ثبت موفق، امضا و تاریخ باید در کادر «رسید ابلاغ مأموریت» ظاهر شوند.

اگر به‌جای فرم خطای Route [missions.receive] not defined گرفتی، یعنی محل فرم درست است، اما مسیر POST missions.receive هنوز ثبت نشده است.


الان با QNتست کردم مشکل خورد
مسئول «تأیید اولیهٔ مدیر منابع انسانی» تعیین نشده یا موجود نیست.

این خطا از تنظیمات مسئولان QN است، نه از فرم دریافت حکم. در MissionWorkflow.php بررسی کردم: هم «تأیید اولیه» و هم «امضای نهایی حکم» از hr_manager_id ردیف QN خوانده می‌شوند. خطا یعنی آن شناسه خالی است یا کاربری با آن شناسه پیدا نشده. تنظیم مدیر منابع انسانی برای BK به QN منتقل نمی‌شود.

در تنظیمات مأموریت → QN، فیلد مدیر منابع انسانی را روی حساب درست تنظیم کن و ذخیره کن. کارشناس ثبت بلیت (hr_id) و معاون (deputy_id) فیلدهای جداگانه‌اند؛ برای رفع این خطا آن‌ها را تغییر نده.

اگر فیلد «مدیر منابع انسانی» در تنظیمات QN نیست، یا ذخیره کردی و خطا باقی ماند، در محیطی که artisan را اجرا می‌کنی، با php artisan tinker این بررسی فقط‌خواندنی را انجام بده:

php
$qn = \Illuminate\Support\Facades\DB::table('mission_settings')->where('variant', 'QN')->first();
$id = $qn->hr_manager_id ?? null;
['hr_manager_id' => $id, 'user_exists' => $id ? \App\Models\User::query()->whereKey($id)->exists() : false];
اگر hr_manager_id خالی است و فرم تنظیمات هم فیلدش را ندارد، فایل فعال app/Livewire/Settings/MissionSettings.php و نمای تنظیماتش را بفرست تا فیلد را به نمایش، اعتبارسنجی و ذخیرهٔ تنظیمات QN وصل کنیم.

بعد از اصلاح، همان پیش‌نویس QN را دوباره ارسال کن؛ در سرویس بررسی‌شده، خطا پیش از ساخت نسخه و مراحل تأیید رخ می‌دهد، پس نیازی به درخواست جدید نیست.

فقط جهت یاداوری از اول ساختمش یه درخواست جدید ساختم و نوع فرم رو QNگرفتم
qn = \Illuminate\Support\Facades\DB::table('mission_settings')->where('variant', 'QN')->first();


   Illuminate\Database\QueryException  could not find driver (Connection: sqlsrv, Host: sqlserver, Port: 1433, Database: purchase_system, SQL: select top 1 * from [mission_settings] where [variant] = QN).


> $id = $qn->hr_manager_id ?? null;


= null


> 'hr_manager_id' => $id, 'user_exists' => $id ? \App\Models\User::query()->whereKey($id)->exists() : false];


   PARSE ERROR  PHP Parse error: Syntax error, unexpected T_DOUBLE_ARROW in vendor/psy/psysh/src/Exception/ParseErrorException.php on line 44.


> 
درست، این درخواست تازه با فرم QN است؛ پس مسئله از گردش ذخیره‌شدهٔ درخواست‌های قدیمی نیست. اما خروجی Tinker هنوز ثابت نمی‌کند که hr_manager_id خالی است: کوئری با could not find driver شکست خورده، بنابراین $qn مقدار نگرفته و ?? null مقدار پیش‌فرض را برگردانده است.

طبق فایل Compose، سرویس PHP اسمش app است. از Tinker فعلی با exit خارج شو و از پوشهٔ پروژه اجرا کن:

bash
docker compose exec app php artisan tinker
سپس این سه خط را کامل، با $ ابتدای $qn و با هر دو براکت آرایه وارد کن:

php
$qn = \Illuminate\Support\Facades\DB::table('mission_settings')->where('variant', 'QN')->first();
$id = $qn->hr_manager_id ?? null;
['qn_exists' => $qn !== null, 'hr_manager_id' => $id, 'user_exists' => $id !== null && \App\Models\User::query()->whereKey($id)->exists()];
خطای T_DOUBLE_ARROW برای این بود که خط آخر را بدون [ شروع کرده بودی. این بررسی فقط‌خواندنی است و چیزی را تغییر نمی‌دهد.

اگر qn_exists برابر false بود، ردیف تنظیمات QN پیدا نشده است.
اگر ردیف هست ولی hr_manager_id برابر null است یا user_exists برابر false است، مدیر منابع انسانی را در تنظیمات QN انتخاب و ذخیره کن؛ hr_id کارشناس بلیت را تغییر نده.
اگر شناسه معتبر بود و user_exists برابر true شد، همان خروجی را بفرست؛ آن‌وقت باید کد فعالِ ارسال QN را بررسی کنیم.
درخواست تازهٔ دیگری نساز. بعد از اصلاح تنظیمات، همین پیش‌نویس QN را دوباره ارسال کن.

Image 1
یه مشکلی که هست پیام اون مدیر که برگشت داده اصلا هیجا نمایش داده نمیشه به نفر قبلی و بقیه باید توی مراحل نشون بده 
در تصویر، وضعیت «برگشت برای اصلاح» نمایش داده می‌شود، ولی دلیل برگشت نه. در سرویس بررسی‌شده، متن مدیر در comment همان مرحله ذخیره می‌شود؛ قالب پیگیری فقط نام مسئول و وضعیت را نمایش می‌داد.

۱. دلیل برگشت را زیر همان مرحله نشان بده
فایل approval-tracking.blade.php اصلاح‌شده را جایگزین این فایل کن:

text
resources/views/livewire/missions/partials/approval-tracking.blade.php
بعد از جایگزینی، در همان درخواست QN، زیر مرحلهٔ «مدیر واحد — برگشت برای اصلاح»، «دلیل برگشت: …» نمایش داده می‌شود، به شرط اینکه متن موقع برگشت ذخیره شده باشد. دلیل رد هم به همین شکل زیر مرحلهٔ مربوط می‌آید. برای تست نیازی به ساخت درخواست جدید یا برگشت دوباره نیست.

۲. پیگیری را فقط به درخواست‌دهنده محدود نکن
در resources/views/livewire/missions/show.blade.php که فرستادی، بخش پیگیری داخل شرط «فقط درخواست‌دهنده» بود. اگر دسترسی به صفحهٔ جزئیات در Show.php کنترل می‌شود، فقط شرط دور بخش پیگیری را بردار و خود @include را نگه دار:

blade
@include('livewire.missions.partials.approval-tracking', [
    'mission' => $mission,
    'revision' => $revision,
])
این‌طوری درخواست‌دهنده و مسئولان مراحل که مجوز مشاهدهٔ همان درخواست را دارند، متن را در بخش پیگیری می‌بینند. شرط‌های فرم «دریافت حکم و امضا» را تغییر نده؛ آن فرم همچنان فقط برای خود مأمور است.

این تغییر نمایش دلیل در جزئیات را اصلاح می‌کند؛ برای نفر قبلی وظیفهٔ جدید در کارتابل نمی‌سازد. همچنین پیگیری فعلی فقط نسخه‌ای را نشان می‌دهد که صفحه باز کرده؛ اگر می‌خواهی پیام برگشت بعد از ارسال مجدد هم دیده شود، باید آن را در تاریخچهٔ نسخه‌های قبلی هم نمایش دهیم.


approval-tracking.blade.php
فایل ⁨PHP⁩، ۲٫۹ کیلوبایت
Image 1
یه چیزی میره جلو و توی معاون برگشت میخوره یا رد میشه دلیلش باید بمونه
و وقتی دوباره ارسال میشه برای بقیه این نمایش داده بشه

فایل پیگیری را اصلاح کردم تا دلیل برگشت یا رد بعد از ارسال مجدد هم باقی بماند و نمایش داده شود. مراحل نسخهٔ جاری بالا می‌مانند و تصمیم‌های نسخه‌های قبلی پایین آن، در بخش «سابقهٔ برگشت و رد در نسخه‌های قبلی»، با شمارهٔ نسخه، نام تصمیم‌گیرنده، زمان و متن دلیل نمایش داده می‌شوند.

مثلاً اگر معاون نسخهٔ ۱ را برای اصلاح برگردانده باشد، بعد از ارسال نسخهٔ ۲، مدیر واحد در جزئیات درخواست هم «نسخهٔ جاری: در انتظار اقدام» را می‌بیند و هم «نسخهٔ ۱: معاون — برگشت برای اصلاح» و دلیل آن را. دلیل رد هم در نسخه‌ای که ثبت شده می‌ماند؛ این تغییر امکان ارسال مجدد درخواست ردشده را اضافه نمی‌کند.

اعمال تغییر
فایل اصلاح‌شدهٔ approval-tracking.blade.php را جایگزین این فایل کن:

text
resources/views/livewire/missions/partials/approval-tracking.blade.php
در show.blade.php هم مطمئن شو @include مربوط به پیگیری درخواست دیگر داخل شرط «فقط درخواست‌دهنده» نیست؛ وگرنه مدیر و معاون حتی با داشتن دسترسی به جزئیات، تاریخچه را نمی‌بینند. کنترل دسترسی خود صفحهٔ جزئیات را تغییر نده.

برای تست، همین درخواست QN که دوباره ارسال شده را با حساب مدیر واحد از کارتابل باز کن. اگر دلیل در نسخهٔ قبلی ذخیره شده باشد، باید زیر مراحل جاری دیده شود. این تغییر فقط نمایش را اصلاح می‌کند؛ نه مهاجرت دیتابیس لازم دارد، نه ساخت درخواست جدید. در پروژهٔ فعال هنوز تست نشده است.


approval-tracking.blade.php
فایل ⁨PHP⁩، ۴٫۴ کیلوبایت
Image 1
اونجا که مسول hr بیلیط اینارو وارد میکنه باید تاریخها datepicker باشه
برای تاریخ بلیت رفت و برگشت از همان تقویم شمسی فرم مأموریت (data-jdp) استفاده کن. ساعت و سایر فیلدها تغییری نمی‌کنند و تاریخ همچنان با قالب 1405/08/25 به Livewire می‌رسد.

در resources/views/livewire/missions/inbox.blade.php، داخل حلقهٔ @foreach ($fields as $key => $label) در فرم بلیت، فقط <input> فعلی را با این بلوک جایگزین کن. <label> و {{ $label }} را نگه دار:


نمایش کد


@if ($key === 'date')
    <span wire:ignore x-data
        x-on:jdp:change="$wire.$set('travel.{{ $task->id }}.{{ $leg }}.date', $event.target.value, false)">
        <input type="text" data-jdp data-jdp-only-date
            value="{{ data_get($travel, $task->id.'.'.$leg.'.date', '') }}"
            placeholder="انتخاب تاریخ شمسی"
            dir="ltr" autocomplete="off" readonly>
    </span>
@else
    <input type="{{ $key === 'time' ? 'time' : 'text' }}"
        wire:model="travel.{{ $task->id }}.{{ $leg }}.{{ $key }}">
@endif
این حلقه برای هر دو مسیر اجرا می‌شود، پس یک تغییر کافی است. کل فایل کارتابل را جایگزین نکن تا بخش «حکم‌های در انتظار دریافت» حفظ شود. تاریخ برگشت هم همچنان اختیاری است.

برای تست، با حساب کارشناس بلیت گزینهٔ «بلیت دارد» را انتخاب کن و روی فیلد تاریخ کلیک کن. اگر تقویم در فرم اصلی مأموریت باز می‌شود ولی اینجا نه، باید بارگذاری و راه‌اندازی همان تقویم را در صفحهٔ کارتابل بررسی کنیم. این تغییر در پروژهٔ فعال هنوز تست نشده است.


inbox.blade.php
فایل ⁨PHP⁩، ۷٫۲ کیلوبایت
چرا زمان حرکت ذخیره نمیشه؟
وقتی کاربر درخواست رو پر میکنه
طبق کدهایی که بررسی کردم، احتمالاً ساعت ذخیره می‌شود ولی قالب سند آن را از کلید اشتباه می‌خواند. در فرم درخواست‌دهنده، ساعت دقیق رفت و برگشت را با همان کلیدهای departure_period و return_period نگه داشتیم؛ اما قالب سندی که قبلاً فرستادی هنوز دنبال departure_time و return_time می‌گردد و *_period را هم مثل گزینه‌های قدیمی «صبح/ظهر» تفسیر می‌کند. در نتیجه مقدار 08:30 ممکن است در سند به شکل — دیده شود.

اصلاح نمایش در سند
در resources/views/livewire/missions/partials/document.blade.php، فقط بخش نمایش ساعت حرکت رفت و برگشت را به این دو عبارت تغییر بده. این کد هم ساعت دقیق را نشان می‌دهد و هم برچسب درخواست‌های قدیمی را حفظ می‌کند:

blade
{{-- ساعت حرکت رفت --}}
@php($departure = $data['departure_period'] ?? null)
{{ filled($departure) ? ($periods[$departure] ?? $departure) : '—' }}

{{-- ساعت حرکت برگشت --}}
@php($return = $data['return_period'] ?? null)
{{ filled($return) ? ($periods[$return] ?? $return) : '—' }}
خطوط قدیمی نمایش departure_time و return_time را از همان دو بخش بردار. کلیدهای فرم را عوض نکن؛ گردش ارسال هنوز departure_period و return_period را می‌خواند. این تغییر به فرم بلیت HR یا دیتابیس کاری ندارد.

برای تشخیص قطعی: در یک پیش‌نویس، ساعت را انتخاب کن، ذخیره کن و دوباره صفحهٔ ویرایش را باز کن. اگر ساعت در ورودی باقی مانده ولی در چاپ خط تیره است، مشکل از قالب سند است. اگر خود ورودی ویرایش هم خالی است، مشکل در مسیر ذخیره یا بارگذاری فرم است؛ در آن صورت بخش‌های fields()، rules() و persist() از فایل فعال app/Livewire/Missions/Form.php را بفرست تا مشخص کنیم مقدار کجا حذف می‌شود.

اینه کد من
@php
    $variant = $data['variant'] ?? 'QN';


    $periods = [
        'morning' => 'صبح',
        'noon' => 'ظهر',
        'evening' => 'عصر',
        'night' => 'شب',
    ];


    $transports = [
        'plane' => 'هواپیما',
        'train' => 'قطار',
        'bus' => 'اتوبوس',
        'agency' => 'آژانس',
        'personal' => 'ماشین شخصی',
        'other' => 'سایر',
    ];


    $accommodations = [
        'camp' => 'کمپ',
        'hotel' => 'هتل',
        'other' => 'سایر',
    ];
@endphp


<article class="mission-paper" dir="rtl">
    <header class="document-header">
        <div>
            <strong>درخواست مأموریت</strong>
            <div>نسخه {{ $variant }}</div>
        </div>


        <div class="document-meta">
            <div>شماره درخواست: {{ $mission->id }}</div>
            <div>
                {{ $variant === 'QN' ? 'QN-0000-QLN-AD-FM-001-00' : 'BKH-0000-BKC-AD-FM-001-00' }}
            </div>
        </div>
    </header>


    <div class="draft-notice">
        @if ($mission->status === 'draft')
            پیش‌نویس — فاقد اعتبار ابلاغ و تأیید
        @else
            نسخهٔ ارسالی {{ $revision?->version }}
            ـ
            {{ match ($mission->status) {
                'submitted' => 'در حال تأیید — هنوز ابلاغ نشده',
                'hr_pending' => 'تأییدها تکمیل شده — در انتظار صدور حکم',
                'rejected' => 'رد شده — فاقد اعتبار ابلاغ',
                'issued' => 'ابلاغ شده',
                'completed' => 'دریافت حکم ثبت شده',
                default => $mission->status,
            } }}
        @endif
    </div>


    <table class="document-table">
        <tbody>
            <tr>
                <th class="section-label">درخواست مأموریت</th>
                <td>
                    <p>
                        معاونت / مدیریت محترم
                        <strong>{{ $data['addressed_to'] ?? '................' }}</strong>
                    </p>


                    <p>
                        با سلام، خواهشمند است در خصوص اعزام به مأموریت
                        اینجانب
                        <strong>{{ $mission->requester?->name }}</strong>
                        به شماره پرسنلی
                        <strong>{{ $data['personnel_number'] ?? '................' }}</strong>
                        به شرح ذیل دستور لازم را مبذول فرمایید.
                    </p>


                    <div class="signature-placeholder">
                        <span> امضای درخواست‌ کننده</span>


                        <div class="signature-placeholder">
                            @if ($revision?->requester_signature_path)
                                <img class="mission-requester-signature-image"
                                    src="{{ route('missions.requester-signature', [
                                        'revisionId' => $revision->id,
                                    ]) }}"
                                    alt="امضای درخواست‌کننده">
                            @else
                                <span>امضای درخواست‌کننده در این نسخه ثبت نشده است.</span>
                            @endif
                        </div>
                    </div>
                </td>
            </tr>


            <tr>
                <th class="section-label">مشخصات مأموریت</th>
                <td>
                    <p class="preserve-lines">
                        <strong>موضوع مأموریت:</strong>
                        {{ $data['subject'] ?? '—' }}
                    </p>


                    <div class="document-grid">
                        <div>
                            <strong>شهر مقصد:</strong>
                            {{ $data['destination'] ?? '—' }}
                        </div>


                        <div>
                            <strong>مدت مأموریت:</strong>
                            {{ $data['duration_days'] ?? '—' }} روز
                        </div>


                        <div>
                            <strong>تاریخ رفت:</strong>
                            {{ $data['departure_date'] ?? '—' }}
                        </div>


                        <div>
                            <strong>زمان حرکت:</strong>
                            {{ $periods[$data['departure_period'] ?? ''] ?? '—' }}
                            {{ $data['departure_time'] ?? '' }}
                        </div>


                        <div>
                            <strong>تاریخ برگشت:</strong>
                            {{ $data['return_date'] ?? '—' }}
                        </div>


                        <div>
                            <strong>زمان حرکت:</strong>
                            {{ $periods[$data['return_period'] ?? ''] ?? '—' }}
                            {{ $data['return_time'] ?? '' }}
                        </div>
                    </div>


                    <p>
                        <strong>وسیله نقلیه رفت:</strong>
                        {{ $transports[$data['departure_transport'] ?? ''] ?? '—' }}


                        @if (($data['departure_transport'] ?? '') === 'other')
                            ـ {{ $data['departure_transport_other'] ?? '' }}
                        @endif
                    </p>


                    <p>
                        <strong>وسیله نقلیه برگشت:</strong>
                        {{ $transports[$data['return_transport'] ?? ''] ?? '—' }}


                        @if (($data['return_transport'] ?? '') === 'other')
                            ـ {{ $data['return_transport_other'] ?? '' }}
                        @endif
                    </p>


                    <p>
                        <strong>محل اسکان:</strong>
                        {{ $accommodations[$data['accommodation'] ?? ''] ?? '—' }}


                        @if (($data['accommodation'] ?? '') === 'other')
                            ـ {{ $data['accommodation_other'] ?? '' }}
                        @endif
                    </p>


                    <p>
                        <strong>نیاز به تنخواه:</strong>
                        {{ match ((string) ($data['needs_advance'] ?? '')) {
                            '1' => 'دارد',
                            '0' => 'ندارد',
                            default => '—',
                        } }}


                        <span style="margin-right: 20px;">
                            مبلغ:
                            {{ $data['advance_amount'] ?? '—' }}
                            ریال
                        </span>
                    </p>
                </td>
            </tr>


            <tr>
                <th class="section-label">اطلاعات هویتی</th>
                <td>
                    <div class="document-grid">
                        <div>
                            شماره ملی: {{ $data['national_id'] ?? '—' }}
                        </div>
                        <div>
                            تاریخ تولد: {{ $data['birth_date'] ?? '—' }}
                        </div>
                        <div>
                            تلفن همراه: {{ $data['mobile'] ?? '—' }}
                        </div>
                    </div>
                </td>
            </tr>


            <tr>
                <td colspan="2">
                    @include('livewire.missions.partials.approval-signatures', [
                        'revision' => $revision,
                    ])
                </td>
            </tr>




            @include('livewire.missions.partials.ticket-document-row')




            <tr>
                <th class="section-label">ابلاغ حکم مأموریت</th>
                <td>
                    <p>
                        {{ $mission->requester?->honorific }} {{ $mission->requester?->name }}
                    </p>


                    <p>
                        بدین‌وسیله حکم مأموریت جنابعالی به شرح اطلاعات فوق
                        به شما ابلاغ می‌گردد. لطفاً پس از بازگشت از مأموریت،
                        گزارش مأموریت و همچنین لاشه بلیت استفاده‌شده را
                        طی ۲ روز کاری به منابع انسانی تحویل نمایید.
                    </p>


                    <div class="signature-placeholder">
                        مدیر منابع انسانی
                        @php
                            $issuerTask = $revision?->tasks
                                ?->where('step', 'hr_manager')
                                ->firstWhere('status', 'approved');
                        @endphp


                        @if ($issuerTask)
                            <div>{{ $issuerTask->actor_name ?: $issuerTask->assignee_name }}</div>


                            @if ($issuerTask->signature_path && \Illuminate\Support\Facades\Route::has('missions.signature'))
                                <img src="{{ route('missions.signature', [
                                    'revisionId' => $revision->id,
                                    'kind' => 'task',
                                    'taskId' => $issuerTask->id,
                                ]) }}"
                                    alt="امضای نهایی مدیر منابع انسانی"
                                    style="display:block; max-width:160px; max-height:64px; object-fit:contain;">
                            @else
                                <small>تصویر امضای نهایی در دسترس نیست.</small>
                            @endif
                        @endif


                    </div>
                </td>
            </tr>


            <tr>
                <th class="section-label">رسید ابلاغ مأموریت</th>
                <td>
                    <p>
                        بدین‌وسیله اینجانب {{ $mission->requester?->name }}
                        اعلام می‌نمایم که در تاریخ ................
                        حکم مأموریت خود را دریافت و متعهد به حضور به‌موقع
                        در محل مأموریت می‌باشم.
                    </p>


                    <div class="signature-placeholder">
                        امضای مأمور


                        @include('livewire.missions.partials.receipt-signature')
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</article>

بله، در همین document.blade.php ایراد نمایش مشخص است: اگر departure_period مقدار 08:30 داشته باشد، قالب دنبال 08:30 در آرایهٔ $periods می‌گردد. چون آن آرایه فقط کلیدهای morning، noon و مانند آن را دارد، به‌جای ساعت — نشان می‌دهد. این خط تیره به‌تنهایی به معنی ذخیره‌نشدن ساعت نیست.

در resources/views/livewire/missions/partials/document.blade.php، فقط دو بلوک «زمان حرکت» را عوض کن:

بلوک اول، بعد از «تاریخ رفت»:


نمایش کد


<div>
    <strong>زمان حرکت رفت:</strong>
    @php($departure = $data['departure_period'] ?? '')
    {{ filled($data['departure_time'] ?? null)
        ? $data['departure_time']
        : ($periods[$departure] ?? ($departure !== '' ? $departure : '—')) }}
</div>
بلوک دوم، بعد از «تاریخ برگشت»:


نمایش کد


<div>
    <strong>زمان حرکت برگشت:</strong>
    @php($return = $data['return_period'] ?? '')
    {{ filled($data['return_time'] ?? null)
        ? $data['return_time']
        : ($periods[$return] ?? ($return !== '' ? $return : '—')) }}
</div>
این تغییر ساعت دقیق را از هر دو ساختار نمایش می‌دهد و برای درخواست‌های قدیمی، مقدارهایی مثل morning را همچنان «صبح» نشان می‌دهد. به فرم، دیتابیس و ساعت بلیت HR دست نزن.

بعد از تغییر، همان درخواست را دوباره باز کن؛ لازم نیست دوباره ارسالش کنی. اگر هنوز — می‌بینی، باید بررسی کنیم آیا ساعت در دادهٔ پیش‌نویس یا نسخهٔ ارسالی وجود دارد؛ قالب فقط می‌تواند مقداری را نشان بدهد که به آن رسیده است.

resources/views/livewire/missions/partials/document.blade.php:123
syntax error, unexpected token "{"


LARAVEL
13.40.0
PHP
8.4.27
UNHANDLED
CODE 0
500
GET
http://172.16.16.2:8080/mission
در resources/views/livewire/missions/partials/document.blade.php، دو بلوک «زمان حرکت» را کامل جایگزین کن. این بار به‌جای @php(...) تک‌خطی که در پاسخ قبلی دادم، از بلوک صریح @php و @endphp استفاده کن. خط‌های قبلی را حذف کن؛ کد جدید را کنار آن‌ها نگذار.

بعد از تاریخ رفت:


نمایش کد


@php
    $departure = $data['departure_period'] ?? '';
    $departureDisplay = $data['departure_time'] ?? '';
    if ($departureDisplay === '') {
        $departureDisplay = $periods[$departure] ?? ($departure !== '' ? $departure : '—');
    }
@endphp
<div>
    <strong>زمان حرکت رفت:</strong>
    {{ $departureDisplay }}
</div>
بعد از تاریخ برگشت:


نمایش کد


@php
    $return = $data['return_period'] ?? '';
    $returnDisplay = $data['return_time'] ?? '';
    if ($returnDisplay === '') {
        $returnDisplay = $periods[$return] ?? ($return !== '' ? $return : '—');
    }
@endphp
<div>
    <strong>زمان حرکت برگشت:</strong>
    {{ $returnDisplay }}
</div>
بعد از ذخیره، کش نما را پاک کن و همان درخواست را دوباره باز کن:

bash
docker compose exec app php artisan view:clear
اگر هنوز unexpected token "{" می‌آید، خطوط ۱۱۵ تا ۱۳۵ فایل بعد از ویرایش را بفرست. خط ۱۲۳ ممکن است جایی باشد که PHP به {{ رسیده، در حالی که اشکال اصلی یک بلوک @php بسته‌نشده در چند خط بالاتر است.

یه مشکلی که هست اینه که دیگه چاپ کار نمیکنه تو show
اگر صفحهٔ Show باز می‌شود ولی کلیک روی «چاپ درخواست» هیچ کاری نمی‌کند، اول خود دکمه را اصلاح کن. در کدی که فرستادی، دکمه window.printMissionDocument($root) را صدا می‌زند، اما تعریف این تابع را در فایل‌های موجود پیدا نکردم. چون خودِ صفحه از قبل CSS مخصوص چاپ دارد، می‌توانی مستقیماً از چاپ مرورگر استفاده کنی.

در resources/views/livewire/missions/show.blade.php، فقط دکمهٔ چاپ داخل .toolbar را با این کد جایگزین کن:


نمایش کد


<button type="button" x-on:click="window.print()">
    {{ $mission->status === 'draft' ? 'چاپ پیش‌نویس' : 'چاپ درخواست' }}
</button>
@media print و @include سند را دست نزن. CSS فعلی نوار دکمه‌ها و فرم دریافت را در چاپ مخفی می‌کند و .mission-paper را برای چاپ نشان می‌دهد.

بعد همان درخواست را تازه‌سازی کن و دکمه را بزن. اگر پنجرهٔ چاپ باز شد ولی پیش‌نمایش سفید بود، مشکل از دکمه نیست و باید CSS چاپ را بررسی کنیم؛ برای مقایسه، در همان صفحه Ctrl+P را هم امتحان کن.

وقتی کیلیک کرد یه لحطه باز میشه و سریع بسته میشه
اگر پنجره فقط لحظه‌ای باز می‌شود و می‌بندد، اول مشخص کنیم کد دکمه آن را می‌بندد یا خود چاپ مرورگر هم همین مشکل را دارد.

در همان صفحهٔ Show، بدون کلیک روی دکمه، Ctrl+P بزن.
اگر پیش‌نمایش باز می‌ماند و سند را درست نشان می‌دهد، در resources/views/livewire/missions/show.blade.php کل دکمهٔ چاپ را با این جایگزین کن تا چاپ به Alpine یا پنجرهٔ جدا وابسته نباشد:

نمایش کد


   <button type="button" onclick="window.print()">
       {{ $mission->status === 'draft' ? 'چاپ پیش‌نویس' : 'چاپ درخواست' }}
   </button>
روی همین دکمه نباید x-on:click، wire:click یا فراخوانی printMissionDocument باقی بماند. صفحه را با Ctrl+Shift+R تازه‌سازی کن و دوباره تست کن.

در کد چاپ قدیمی، اگر یکی از تصاویر یا امضاها بارگذاری نشود، تابع عمداً پنجرهٔ جدا را با popup.close() می‌بندد. اگر همراه بسته‌شدن پیغام «یکی از تصاویر سند یا امضاها بارگذاری نشد» می‌بینی، همان پیغام سرنخ اصلی است و باید بارگذاری تصویر امضا را بررسی کنیم.

اگر Ctrl+P هم بلافاصله بسته می‌شود، تغییر دکمه مشکل را حل نمی‌کند. در آن حالت بگو Ctrl+P در یک صفحهٔ دیگر همین مرورگر باز می‌ماند یا نه؛ این تست مشخص می‌کند بررسی را از صفحهٔ مأموریت ادامه بدهیم یا از مرورگر.

اوکی شد اما دوبرگ میشه چاپش باید تک برگ بشه
دکمهٔ چاپ را دست نزن؛ حالا که درست کار می‌کند، فقط CSS چاپ در resources/views/livewire/missions/show.blade.php را اصلاح کن. در کد فعلی، بخش پیگیری با visibility: hidden دیده نمی‌شود، اما همچنان می‌تواند در صفحه‌بندی جا بگیرد و یک برگ سفید اضافه بسازد.

بلوک @page و @media print فعلی را کامل با این دو بلوک جایگزین کن:

css
@page {
    size: A4 portrait;
    margin: 8mm;
}

@media print {
    html,
    body {
        margin: 0 !important;
        padding: 0 !important;
    }

    body * {
        visibility: hidden !important;
    }

    .mission-show > :not(.mission-paper) {
        display: none !important;
    }

    .mission-show .mission-paper,
    .mission-show .mission-paper * {
        visibility: visible !important;
    }

    .mission-show .mission-paper {
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 0;
        border: 0;
        font-size: 9pt;
        line-height: 1.35;
    }

    .mission-show .mission-paper .document-table td,
    .mission-show .mission-paper .document-table th {
        padding: 4px 6px;
    }

    .mission-show .mission-paper p {
        margin: 2px 0 4px;
    }

    .mission-show .mission-paper .approval-grid > div {
        min-height: 0;
    }

    .mission-show .mission-paper .signature-placeholder {
        min-height: 0;
        margin-top: 4px;
    }

    .mission-show .mission-paper img {
        max-height: 42px !important;
        object-fit: contain;
    }

    .mission-show .mission-paper tr {
        break-inside: avoid;
    }
}
این تغییر فقط روی چاپ اثر دارد: فرم دریافت و بخش پیگیری از صفحه‌بندی حذف می‌شوند و فاصلهٔ ردیف‌ها و ارتفاع امضاها کمتر می‌شود. در پیش‌نمایش، کاغذ را روی A4 بگذار و Headers and footers را خاموش کن. اگر برای یک درخواست با توضیحات طولانی هنوز صفحهٔ دوم محتوا دارد، مقیاس چاپ را روی ۹۰٪ امتحان کن تا متن یا امضا بریده نشود.

بازم نشد
چون فشرده‌کردن CSS صفحهٔ Show جواب نداد، اسکریپت چاپ تک‌برگ A4 را آماده کردم. این نسخه فقط خود سند و امضاها را به پنجرهٔ چاپ می‌برد؛ نوار ابزار، فرم دریافت و تاریخچه اصلاً وارد خروجی نمی‌شوند. بعد از بارگذاری تصاویر، اگر سند بلندتر از فضای A4 باشد، مقیاسش را متناسب کم می‌کند، نه اینکه انتهای سند را ببُرد.

نصب
۱. فایل دانلودشده را در public/js/mission-print-a4.js بگذار.

۲. در resources/views/components/layouts/purchase.blade.php، قبل از </body> این خط را اضافه کن:

blade
<script src="{{ asset('js/mission-print-a4.js') }}" defer></script>
۳. در resources/views/livewire/missions/show.blade.php، فقط دکمهٔ چاپ را با این جایگزین کن:


نمایش کد


<button type="button" onclick="window.printMissionA4(this)">
    {{ $mission->status === 'draft' ? 'چاپ پیش‌نویس' : 'چاپ درخواست' }}
</button>
بعد از Ctrl+Shift+R، با همین دکمه تست کن، نه Ctrl+P؛ Ctrl+P هنوز کل صفحهٔ Show را چاپ می‌کند. در پیش‌نمایش، کاغذ را روی A4، مقیاس را روی ۱۰۰٪ و سربرگ و پابرگ مرورگر را روی خاموش بگذار.

سینتکس اسکریپت بررسی شده؛ تک‌برگ بودن خروجی هنوز باید در مرورگر خودت تأیید شود.


mission-print-a4.js
متن ⁨JS⁩، ۳٫۸ کیلوبایت

mission-print-a4.js
متن ⁨JS⁩، ۳٫۸ کیلوبایت
window.printMissionA4 = async function (button) {
    const source = button.closest('.mission-show')?.querySelector('.mission-paper');
    if (!source) return;
    const popup = window.open('', '_blank');
    if (!popup) {
        alert('لطفاً اجازهٔ باز شدن پنجرهٔ چاپ را بدهید.');
        return;
    }
    const doc = popup.document;
    doc.open();
    doc.write('<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><title>چاپ حکم مأموریت</title></head><body><div id="mission-a4"></div></body></html>');
    doc.close();
    const base = doc.createElement('base');
    base.href = document.baseURI;
    doc.head.prepend(base);
    const styles = Array.from(document.querySelectorAll('link[rel="stylesheet"], style')).filter(node => !node.closest('.mission-show'));
    const loaded = styles.map(node => {
        const copy = node.cloneNode(true);
        const ready = copy.tagName === 'LINK' ? new Promise(resolve => {
            copy.addEventListener('load', resolve, { once: true });
            copy.addEventListener('error', resolve, { once: true });
        }) : Promise.resolve();
        doc.head.append(copy);
        return ready;
    });
    const css = doc.createElement('style');
    css.textContent = `
        @page { size: A4 portrait; margin: 8mm; }
        html, body { display: block !important; margin: 0 !important; padding: 0 !important; min-height: 0 !important; background: white !important; }
        #mission-a4, #mission-a4 * { visibility: visible !important; box-sizing: border-box; }
        #mission-a4 { width: 193mm; margin: 0 auto; color: #111; print-color-adjust: exact; }
        #mission-a4 .mission-paper { position: static !important; width: 193mm; max-width: none; margin: 0 auto; padding: 0; border: 0; font-size: 10pt; line-height: 1.4; background: white; }
        #mission-a4 .document-header, #mission-a4 .approval-grid { display: flex; justify-content: space-between; gap: 8px; }
        #mission-a4 .approval-grid > div { flex: 1; text-align: center; }
        #mission-a4 .document-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3px 12px; }
        #mission-a4 .draft-notice { text-align: center; border: 1px dashed #777; margin: 4px 0; }
        #mission-a4 table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        #mission-a4 th, #mission-a4 td { border: 1px solid #222; padding: 4px 6px; overflow-wrap: anywhere; }
        #mission-a4 .section-label { width: 90px; background: #f1f5f9; text-align: center; }
        #mission-a4 p { margin: 2px 0 4px; }
        #mission-a4 img { max-height: 44px !important; max-width: 100%; object-fit: contain; }
        #mission-a4 .signature-placeholder { text-align: left; }
        #mission-a4 .preserve-lines { white-space: pre-line; }
    `;
    doc.head.append(css);
    const sheet = doc.getElementById('mission-a4');
    const paper = doc.importNode(source, true);
    sheet.append(paper);
    const images = Array.from(paper.querySelectorAll('img'));
    images.forEach(img => { img.loading = 'eager'; });
    await Promise.race([Promise.all(loaded), new Promise(resolve => setTimeout(resolve, 4000))]);
    const assets = Promise.all([doc.fonts?.ready, ...images.map(img => img.decode().catch(() => {}))]);
    await Promise.race([assets, new Promise(resolve => setTimeout(resolve, 6000))]);
    if (popup.closed) return;
    if (images.some(img => !img.complete || !img.naturalWidth)) {
        popup.alert('یکی از تصاویر یا امضاها بارگذاری نشد؛ چاپ خودکار انجام نشد.');
        return;
    }
    // A4 height minus margins, with a small buffer for browser rounding.
    const heightLimit = 277 * 96 / 25.4;
    const height = paper.getBoundingClientRect().height;
    if (height > heightLimit) paper.style.zoom = String(heightLimit / height);
    popup.focus();
    popup.print();
};