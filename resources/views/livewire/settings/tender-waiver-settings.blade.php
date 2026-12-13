<div class="tender-waiver-settings">
    <style>
        .tender-waiver-settings {
            max-width: 820px;
            margin: 24px auto;
        }

        .tender-waiver-settings .tw-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px;
        }

        .tender-waiver-settings h1 {
            margin: 0 0 12px;
            font-size: 22px;
        }

        .tender-waiver-settings .tw-description {
            color: #475569;
            line-height: 1.9;
            margin-bottom: 24px;
        }

        .tender-waiver-settings .tw-field {
            margin-bottom: 22px;
        }

        .tender-waiver-settings label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .tender-waiver-settings select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            color: #0f172a;
            font: inherit;
        }

        .tender-waiver-settings .tw-error {
            color: #b91c1c;
            margin: 7px 0 0;
        }

        .tender-waiver-settings .tw-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 20px;
        }

        .tender-waiver-settings .tw-save {
            background: #0f766e;
            color: #fff;
            border: 0;
            border-radius: 8px;
            padding: 11px 22px;
            cursor: pointer;
            font: inherit;
        }

        .tender-waiver-settings .tw-save:disabled {
            opacity: .6;
            cursor: wait;
        }
    </style>

    <section class="tw-card" aria-labelledby="tw-settings-title">
        <h1 id="tw-settings-title">تنظیمات ترک تشریفات</h1>

        <p class="tw-description">
            تأییدکنندگان مراحل بازرگانی، حقوقی و مدیرعامل را انتخاب کنید.
            مدیر مستقیم از مشخصات درخواست‌کننده تعیین می‌شود.
            این تغییرات در زمان تعیین تأییدکنندگان ارسال‌های بعدی خوانده می‌شوند؛
            برنامه تأیید ذخیره‌شده برای نسخه‌های قبلی تغییر نمی‌کند.
        </p>

        @if (session()->has('status'))
            <div class="tw-success" role="status">
                {{ session('status') }}
            </div>
        @endif

        <form wire:submit="save">
            @foreach ($roles as $role)
                <div class="tw-field" wire:key="approver-{{ $role->value }}">
                    <label for="approver-{{ $role->value }}">
                        {{ $role->label() }}
                    </label>

                    <select
                        id="approver-{{ $role->value }}"
                        wire:model="approvers.{{ $role->value }}"
                        required
                    >
                        <option value="">انتخاب کاربر...</option>

                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->name }} — {{ $user->ad_username }}
                            </option>
                        @endforeach
                    </select>

                    @error('approvers.' . $role->value)
                        <p class="tw-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <button
                type="submit"
                class="tw-save"
                wire:loading.attr="disabled"
                wire:target="save"
            >
                <span wire:loading.remove wire:target="save">
                    ذخیره تنظیمات
                </span>

                <span wire:loading wire:target="save">
                    در حال ذخیره...
                </span>
            </button>
        </form>
    </section>
</div>
