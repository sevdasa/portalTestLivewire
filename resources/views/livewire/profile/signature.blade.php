<div dir="rtl" style="max-width: 720px; margin: 24px auto; padding: 20px;">
    <h1 style="font-size: 22px; font-weight: bold; margin-bottom: 12px;">
        امضای من
    </h1>

    <p style="color: #475569; line-height: 2; margin-bottom: 20px;">
        تصویر امضای خود را با فرمت PNG یا JPG و حداکثر حجم یک مگابایت
        بارگذاری کنید. بهتر است تصویر فقط شامل امضا، با پس‌زمینه سفید
        یا شفاف باشد.
    </p>

    @if (session('success'))
        <div
            role="status"
            style="padding: 12px; margin-bottom: 16px;
                background: #dcfce7; color: #166534; border-radius: 8px;"
        >
            {{ session('success') }}
        </div>
    @endif

    @if ($hasSignature)
        <section style="margin-bottom: 24px;">
            <h2 style="font-weight: bold; margin-bottom: 12px;">
                امضای فعلی
            </h2>

            <img
                src="{{ route('profile.signature.image', [
                    'v' => $signatureUpdatedAt?->getTimestamp() ?? 0,
                ]) }}"
                alt="امضای فعلی شما"
                style="max-width: 100%; width: 300px; height: 150px;
                    object-fit: contain; background: white;
                    border: 1px solid #cbd5e1; border-radius: 8px;"
            >

            @if ($signatureUpdatedAt)
                <p style="margin-top: 8px; color: #64748b;">
                    آخرین تغییر:
                    <span dir="ltr">
                        {{ $signatureUpdatedAt->format('Y-m-d H:i') }}
                    </span>
                </p>
            @endif
        </section>
    @else
        <p style="margin-bottom: 20px; color: #64748b;">
            هنوز امضایی ثبت نکرده‌اید.
        </p>
    @endif

    <form wire:submit="save">
        <label
            for="signature-upload"
            style="display: block; margin-bottom: 8px;"
        >
            {{ $hasSignature ? 'انتخاب امضای جدید' : 'انتخاب تصویر امضا' }}
        </label>

        <input
            id="signature-upload"
            type="file"
            wire:model="signature"
            accept="image/png,image/jpeg"
        >

        <div wire:loading wire:target="signature" style="margin-top: 8px;">
            در حال بارگذاری فایل…
        </div>

        @error('signature')
            <p role="alert" style="color: #b91c1c; margin-top: 8px;">
                {{ $message }}
            </p>
        @enderror

        <p style="color: #64748b; line-height: 2; margin-top: 16px;">
            ثبت تصویر امضا به معنی تأیید درخواست نیست.
            امضا هنگام تأیید درخواست استفاده می‌شود.
            تغییر امضای فعلی نباید امضای تأییدهای قبلی را تغییر دهد.
        </p>

        <button
            type="submit"
            wire:loading.attr="disabled"
            wire:target="signature,save"
            style="margin-top: 16px; padding: 10px 20px;
                background: #2563eb; color: white; border: 0;
                border-radius: 8px; cursor: pointer;"
        >
            <span wire:loading.remove wire:target="save">
                ذخیره امضا
            </span>

            <span wire:loading wire:target="save">
                در حال ذخیره…
            </span>
        </button>
    </form>
</div>
