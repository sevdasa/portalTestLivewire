<div id="profile-settings" dir="rtl" lang="fa">
    <style>
        #profile-settings {
            box-sizing: border-box;
            inline-size: 100%;
            max-inline-size: 740px;
            min-inline-size: 0;
            margin-inline: auto;
            padding: 24px 16px;
            color: #172b25;
        }

        #profile-settings *,
        #profile-settings *::before {
            box-sizing: border-box;
        }

        #profile-settings .ps-card {
            background: #fff;
            border: 1px solid #dce8e2;
            border-radius: 20px;
            padding: clamp(16px, 4vw, 30px);
            box-shadow: 0 8px 28px rgb(15 44 32 / 7%);
        }

        #profile-settings h1 {
            margin: 0 0 6px;
            font-size: 1.5rem;
        }

        #profile-settings h2 {
            margin: 0;
            font-size: 1rem;
        }

        #profile-settings .ps-note {
            margin: 4px 0 0;
            color: #52645c;
            font-size: .875rem;
        }

        #profile-settings .ps-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin: 20px 0;
        }

        #profile-settings .ps-meta>div {
            padding: 12px 14px;
            border: 1px solid #e0ebe5;
            border-radius: 12px;
            background: #f5f9f7;
        }

        #profile-settings dt {
            color: #52645c;
            font-size: .875rem;
        }

        #profile-settings dd {
            margin: 5px 0 0;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        #profile-settings .ps-form {
            display: grid;
            gap: 18px;
            border-block-start: 1px solid #e0ebe5;
            padding-block-start: 20px;
        }

        #profile-settings .ps-photo,
        #profile-settings .ps-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        #profile-settings .ps-avatar {
            display: grid;
            place-items: center;
            flex: 0 0 64px;
            inline-size: 64px;
            block-size: 64px;
            border-radius: 50%;
            object-fit: cover;
            background: #d1fae5;
            color: #065f46;
            font-size: 1.25rem;
            font-weight: 700;
        }

        #profile-settings label {
            display: block;
            margin-block-end: 6px;
            font-weight: 600;
        }

        #profile-settings .ps-input {
            display: block;
            inline-size: 100%;
            min-inline-size: 0;
            padding: 9px 12px;
            border: 1px solid #baccc2;
            border-radius: 10px;
            background: #fff;
            color: inherit;
            font: inherit;
        }

        #profile-settings .ps-date {
            max-inline-size: 240px;
            text-align: start;
        }

        #profile-settings input::file-selector-button {
            margin-inline-end: 10px;
            padding: 7px 10px;
            border: 0;
            border-radius: 7px;
            background: #d1fae5;
            color: #065f46;
            cursor: pointer;
        }

        #profile-settings .ps-save {
            padding: 10px 18px;
            border: 0;
            border-radius: 10px;
            background: #047857;
            color: #fff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        #profile-settings .ps-save:hover:not(:disabled) {
            background: #065f46;
        }

        #profile-settings .ps-save:disabled {
            opacity: .6;
            cursor: wait;
        }

        #profile-settings :focus-visible {
            outline: 2px solid #047857;
            outline-offset: 3px;
        }

        #profile-settings .ps-error {
            display: block;
            margin-block-start: 5px;
            color: #b91c1c;
        }

        #profile-settings .ps-success {
            margin: 0;
            color: #065f46;
        }

        @media (max-width: 520px) {
            #profile-settings .ps-meta {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @php($user = auth()->user())

    <section class="ps-card" aria-labelledby="profile-title">
        <h1 id="profile-title">تنظیمات پروفایل</h1>
        <p class="ps-note">در این صفحه فقط می‌توانید عکس پروفایل و تاریخ تولد را تغییر دهید.</p>

        <dl class="ps-meta">
            <div>
                <dt>نام و نام خانوادگی</dt>
                <dd><bdi>{{ $user->name ?: 'ثبت نشده' }}</bdi></dd>
            </div>
            <div>
                <dt>ایمیل سازمانی</dt>
                <dd>
                    @if ($user->email && !str_ends_with($user->email, '@users.invalid'))
                        <bdi dir="ltr">{{ $user->email }}</bdi>
                    @else
                        ثبت نشده
                    @endif
                </dd>
            </div>
        </dl>

        <form wire:submit="updateProfileInformation" class="ps-form">
            <h2>ویرایش اطلاعات پروفایل</h2>

            <div>
                <label for="profile-avatar">عکس پروفایل</label>
                <div class="ps-photo">
                    @if ($avatar)
                        <img class="ps-avatar" src="{{ $avatar->temporaryUrl() }}" alt="پیش‌نمایش عکس جدید">
                    @elseif ($user->avatar_url)
                        <img class="ps-avatar" src="{{ $user->avatar_url }}" alt="عکس پروفایل">
                    @else
                        <span class="ps-avatar"
                            aria-hidden="true">{{ mb_substr($user->name ?? '', 0, 1) ?: '؟' }}</span>
                    @endif

                    <div style="flex: 1 1 220px; min-inline-size: 0;">
                        <input id="profile-avatar" class="ps-input" type="file" wire:model="avatar" accept="image/*"
                            aria-describedby="profile-avatar-help">
                        <p id="profile-avatar-help" class="ps-note">حداکثر حجم عکس: ۲ مگابایت</p>
                        <small wire:loading wire:target="avatar" role="status">در حال بارگذاری عکس…</small>
                        @error('avatar')
                            <small class="ps-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <div>
                <label for="profile-birthday">تاریخ تولد شمسی</label>
                <fieldset style="margin: 0; padding: 0; border: 0; min-inline-size: 0;">
                    <legend style="font-weight: 600; margin-block-end: 6px;">
                        تاریخ تولد شمسی
                    </legend>

                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        <label style="flex: 1 1 100px;">
                            سال
                            <select class="ps-input" wire:model.change.live="birthYear">
                                <option value="">انتخاب سال</option>
                                @foreach ($birthYears as $year)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label style="flex: 1 1 100px;">
                            ماه
                            <select class="ps-input" wire:model.change.live="birthMonth">
                                <option value="">انتخاب ماه</option>
                                @foreach ($birthMonths as $index => $month)
                                    <option value="{{ sprintf('%02d', $index + 1) }}">{{ $month }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label style="flex: 1 1 100px;">
                            روز
                            <select class="ps-input" wire:model="birthDay"
                                wire:key="profile-birth-day-{{ $birthYear }}-{{ $birthMonth }}">
                                <option value="">انتخاب روز</option>
                                @foreach ($birthDays as $day)
                                    <option value="{{ sprintf('%02d', $day) }}">{{ $day }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>

                    <p class="ps-note">برای حذف تاریخ تولد، هر سه گزینه را خالی کن و ذخیره بزن.</p>

                    @error('birthday')
                        <small class="ps-error">{{ $message }}</small>
                    @enderror
                </fieldset>


            </div>

            <div class="ps-actions">
                <button type="submit" class="ps-save" wire:loading.attr="disabled"
                    wire:target="avatar,updateProfileInformation">
                    ذخیره تغییرات
                </button>

                @if (session('status') === 'profile-updated')
                    <p class="ps-success" role="status">تغییرات ذخیره شد.</p>
                @endif
            </div>
        </form>
    </section>
</div>
@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/persian-datepicker@1.2.0/dist/css/persian-datepicker.min.css" />
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/persian-date@1.1.0/dist/persian-date.min.js"></script>
    <script src="https://unpkg.com/persian-datepicker@1.2.0/dist/js/persian-datepicker.min.js"></script>
@endpush
