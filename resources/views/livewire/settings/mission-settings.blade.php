<div dir="rtl" style="max-width: 1000px; margin: 24px auto; padding: 16px;">
    <h1 style="font-size: 24px; font-weight: bold; margin-bottom: 16px;">
        تنظیمات مأموریت
    </h1>

    @if (session()->has('mission_settings_status'))
        <div
            role="status"
            style="padding: 12px; background: #dcfce7; color: #166534; margin-bottom: 16px;"
        >
            {{ session('mission_settings_status') }}
        </div>
    @endif

    @if ($errors->any())
        <div
            role="alert"
            style="padding: 12px; background: #fee2e2; color: #991b1b; margin-bottom: 16px;"
        >
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <p style="margin-bottom: 20px; line-height: 2;">
        مدیر مستقیم از اطلاعات کاربر خوانده می‌شود.
        مسئولان هر نسخه را در این صفحه مشخص کنید.
        تغییر تنظیمات، نسخه‌های قبلاً ارسال‌شده را تغییر نخواهد داد.
    </p>

    <form wire:submit="save">
        @foreach (['QN', 'BKH'] as $variant)
            <section
                wire:key="mission-settings-{{ $variant }}"
                style="border: 1px solid #d1d5db; border-radius: 8px; padding: 20px; margin-bottom: 20px;"
            >
                <h2 style="font-size: 20px; font-weight: bold; margin-bottom: 16px;">
                    مسئولان نسخه {{ $variant }}
                </h2>

                @foreach ([
                    'deputy_id' => 'معاون مربوطه',
                    'hr_id' => 'مسئول منابع انسانی',
                    'ceo_id' => 'مدیرعامل',
                ] as $role => $caption)

                    @continue($variant === 'BKH' && $role === 'deputy_id')

                    <div
                        wire:key="mission-role-{{ $variant }}-{{ $role }}"
                        style="margin-bottom: 16px;"
                    >
                        <label
                            for="{{ $variant }}-{{ $role }}"
                            style="display: block; margin-bottom: 8px;"
                        >
                            {{ $caption }}
                        </label>

                        <select
                            id="{{ $variant }}-{{ $role }}"
                            wire:model="approvers.{{ $variant }}.{{ $role }}"
                            required
                            style="width: 100%; border: 1px solid #9ca3af; border-radius: 6px; padding: 10px;"
                        >
                            <option value="">انتخاب کنید</option>

                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->name }}
                                    — {{ $user->ad_username ?: $user->id }}
                                </option>
                            @endforeach
                        </select>

                        @error('approvers.'.$variant.'.'.$role)
                            <p style="color: #dc2626; margin-top: 6px;">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                @endforeach
            </section>
        @endforeach

        <section style="border: 1px solid #d1d5db; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
            <h2 style="font-size: 20px; font-weight: bold; margin-bottom: 12px;">
                کاربران مدیر ارشد
            </h2>

            <p style="margin-bottom: 16px;">
                فقط درخواست این کاربران نیازمند تأیید مدیرعامل است.
                این فهرست بین QN و BKH مشترک است.
            </p>

            <div style="max-height: 350px; overflow-y: auto;">
                @foreach ($users as $user)
                    <label
                        wire:key="mission-senior-{{ $user->id }}"
                        style="display: block; padding: 8px 0;"
                    >
                        <input
                            type="checkbox"
                            wire:model="seniorIds"
                            value="{{ $user->id }}"
                        >

                        {{ $user->name }}
                        — {{ $user->ad_username ?: $user->id }}
                    </label>
                @endforeach
            </div>
        </section>

        <button
            type="submit"
            wire:loading.attr="disabled"
            wire:target="save"
            style="background: #2563eb; color: white; border: 0; border-radius: 6px; padding: 12px 24px; cursor: pointer;"
        >
            <span wire:loading.remove wire:target="save">
                ذخیره تنظیمات
            </span>

            <span wire:loading wire:target="save">
                در حال ذخیره…
            </span>
        </button>
    </form>
</div>
