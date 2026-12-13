<div class="portal-news-page portal-news-manage" dir="rtl">
    <header class="portal-news-header">
        <h1>{{ $heading }}</h1>
        <div class="portal-news-actions">
            <a href="{{ route('announcements.manage') }}">اطلاعیه‌ها</a>
            <a href="{{ route('occasion-messages.manage') }}">تبریک و تسلیت</a>
        </div>
    </header>
    <section class="portal-news-panel">
        <h2>{{ $editingId === null ? 'ثبت پیام جدید' : 'ویرایش پیام' }}</h2>
        @if (session('portalMessageSaved'))
            <p class="portal-news-message" role="status">{{ session('portalMessageSaved') }}</p>
        @endif
        @if ($errors->any())
            <ul class="portal-news-errors" role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <form wire:submit="save" class="portal-news-form">
            <label class="portal-news-field">عنوان <input type="text" wire:model="title" maxlength="250"
                    required></label>
            <label class="portal-news-field">{{ $kindLabel }}
                <select wire:model="kind" required>
                    <option value="">انتخاب کنید</option>
                    @foreach ($options as $code => $label)
                        <option value="{{ $code }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="portal-news-field">متن
                <textarea wire:model="body" rows="6" maxlength="20000" required></textarea>
            </label>
            <label class="portal-news-field">وضعیت
                <select wire:model="status">
                    <option value="draft">پیش‌نویس</option>
                    <option value="published">منتشرشده / زمان‌بندی انتشار</option>
                </select>
            </label>
            <label class="portal-news-field">زمان انتشار (اختیاری)
                <input type="text" data-jdp wire:model="publishedAt" dir="ltr" placeholder="۱۴۰۵/۰۹/۰۲"
                    autocomplete="off" x-on:jdp:change="$wire.$set('publishedAt', $el.value, false)">
            </label>
            <label class="portal-news-field">ساعت انتشار (اختیاری)
                <input type="time" wire:model="publishedTime" dir="ltr">
            </label>
            <label class="portal-news-field">پایان نمایش (اختیاری)
                <input type="text" data-jdp wire:model="expiresAt" dir="ltr" placeholder="۱۴۰۵/۰۹/۰۲"
                    autocomplete="off" x-on:jdp:change="$wire.$set('expiresAt', $el.value, false)">
            </label>
            <label class="portal-news-field">ساعت پایان نمایش (اختیاری)
                <input type="time" wire:model="expiresTime" dir="ltr">
            </label>
            <p class="portal-news-help">در وضعیت انتشار، خالی گذاشتن زمان انتشار یعنی زمان فعلی. ساعت‌ها به وقت
                تهران‌اند. اگر تاریخ را انتخاب کنی ولی ساعت را خالی بگذاری، ساعت ۰۰:۰۰ در نظر گرفته می‌شود.</p>
            <div class="portal-news-actions">
                <button type="submit" wire:loading.attr="disabled">ذخیره</button>
                @if ($editingId !== null)
                    <button type="button" wire:click="clearForm">انصراف از ویرایش</button>
                @endif
            </div>
        </form>
    </section>
    <section class="portal-news-panel">
        <h2>پیام‌های ثبت‌شده</h2>
        <div class="portal-news-table-wrap">
            <table class="portal-news-table">
                <thead>
                    <tr>
                        <th>عنوان</th>
                        <th>{{ $kindLabel }}</th>
                        <th>وضعیت ثبت‌شده</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr wire:key="message-{{ $item->id }}">
                            <td>{{ $item->title }}</td>
                            <td>{{ $options[$item->{$kindColumn}] ?? $item->{$kindColumn} }}</td>
                            <td>{{ $item->status === 'published' ? 'انتشار' : 'پیش‌نویس' }}</td>
                            <td><button type="button" wire:click="edit({{ (int) $item->id }})">ویرایش</button></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">هنوز پیامی ثبت نشده است.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $items->links() }}
    </section>
</div>
