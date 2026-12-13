<div class="card">
    <h1>درخواست خرید جدید</h1>

    <p class="muted">
        اطلاعات درخواست و اقلام موردنیاز را وارد کنید.
        درخواست به‌صورت پیش‌نویس ذخیره می‌شود.
    </p>

    @if ($savedRequestId)
        <div class="success" role="status">
            درخواست شمارهٔ {{ $savedRequestId }} با موفقیت ذخیره شد.
        </div>
    @endif

    <form wire:submit="save">
        <div class="field">
            <label for="title">عنوان درخواست *</label>

            <input
                id="title"
                type="text"
                wire:model="title"
                maxlength="200"
                placeholder="مثلاً خرید تجهیزات واحد مالی"
            >

            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="description">شرح نیاز</label>

            <textarea
                id="description"
                wire:model="description"
                rows="4"
                maxlength="10000"
            ></textarea>

            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="required_date">تاریخ موردنیاز ـ میلادی</label>

            <input
                id="required_date"
                type="date"
                wire:model="required_date"
            >

            @error('required_date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <h2>اقلام خرید</h2>

        @error('items')
            <div class="error">{{ $message }}</div>
        @enderror

        @foreach ($items as $index => $item)
            <div class="item" wire:key="purchase-item-{{ $index }}">
                <div class="item-header">
                    <strong>قلم {{ $index + 1 }}</strong>

                    <button
                        type="button"
                        class="danger"
                        wire:click="removeItem({{ $index }})"
                        @disabled(count($items) <= 1)
                    >
                        حذف
                    </button>
                </div>

                <div class="item-grid">
                    <div>
                        <label for="item-name-{{ $index }}">
                            نام کالا *
                        </label>

                        <input
                            id="item-name-{{ $index }}"
                            type="text"
                            wire:model="items.{{ $index }}.name"
                            maxlength="200"
                            placeholder="مثلاً مانیتور"
                        >

                        @error("items.$index.name")
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="item-quantity-{{ $index }}">
                            تعداد / مقدار *
                        </label>

                        <input
                            id="item-quantity-{{ $index }}"
                            type="number"
                            wire:model="items.{{ $index }}.quantity"
                            min="0.001"
                            max="999999999.999"
                            step="0.001"
                        >

                        @error("items.$index.quantity")
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="item-unit-{{ $index }}">
                            واحد *
                        </label>

                        <input
                            id="item-unit-{{ $index }}"
                            type="text"
                            wire:model="items.{{ $index }}.unit"
                            maxlength="30"
                            placeholder="عدد، بسته، کیلوگرم"
                        >

                        @error("items.$index.unit")
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        @endforeach

        <div class="actions">
            <button
                type="button"
                class="secondary"
                wire:click="addItem"
                @disabled(count($items) >= 100)
            >
                + افزودن قلم
            </button>

            <button
                type="submit"
                class="primary"
                wire:loading.attr="disabled"
                wire:target="save"
            >
                <span wire:loading.remove wire:target="save">
                    ذخیرهٔ پیش‌نویس
                </span>

                <span wire:loading wire:target="save">
                    در حال ذخیره...
                </span>
            </button>
        </div>
    </form>
</div>
