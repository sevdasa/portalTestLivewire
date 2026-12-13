<div class="purchase-page">
    <header class="inbox-heading">
        <h1>
            {{ ($editing ?? false) ? 'ویرایش درخواست خرید' : 'درخواست خرید جدید' }}
        </h1>
    </header>

    <p class="page-intro">
        اطلاعات درخواست و اقلام موردنیاز را وارد کنید.
        درخواست به‌صورت پیش‌نویس ذخیره می‌شود.
    </p>

    @if ($savedRequestId)
        <div class="success" role="status">
            @if ($submitted)
                درخواست شمارهٔ {{ $savedRequestId }}
                برای تأیید به مدیر مستقیم ارسال شد.
            @else
                اطلاعات درخواست شمارهٔ {{ $savedRequestId }}
                با موفقیت ذخیره شد.
            @endif
        </div>

        @unless ($submitted)
            <div class="page-actions">
                <button type="button"
                    class="primary"
                    wire:click="submitToManager"
                    wire:loading.attr="disabled"
                    wire:target="submitToManager,save">
                    <span wire:loading.remove wire:target="submitToManager">
                        ارسال درخواست ذخیره‌شده به مدیر
                    </span>

                    <span wire:loading wire:target="submitToManager">
                        در حال ارسال...
                    </span>
                </button>
            </div>
        @endunless
    @endif

    @error('workflow')
        <div class="error" role="alert">{{ $message }}</div>
    @enderror

    <form wire:submit="save">
        <section class="page-panel">
            <header class="page-panel-header">
                <h2>اطلاعات درخواست</h2>
                <span class="inbox-status">
                    فیلدهای ستاره‌دار الزامی‌اند
                </span>
            </header>

            <div class="page-panel-body">
                <div class="page-form-grid">
                    <div class="page-field">
                        <label for="title">عنوان درخواست *</label>

                        <input id="title"
                            type="text"
                            wire:model="title"
                            maxlength="200"
                            placeholder="مثلاً خرید تجهیزات واحد مالی">

                        @error('title')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="page-field">
                        <label for="required_date">
                            تاریخ موردنیاز ـ میلادی
                        </label>

                        <input id="required_date"
                            type="date"
                            wire:model="required_date">

                        @error('required_date')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="page-field">
                    <label for="description">شرح نیاز</label>

                    <textarea id="description"
                        wire:model="description"
                        rows="3"
                        maxlength="10000"></textarea>

                    @error('description')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </section>

        <section class="page-panel">
            <header class="page-panel-header">
                <h2>اقلام خرید</h2>

                <span class="inbox-status">
                    {{ count($items) }} ردیف کالا
                </span>
            </header>

            <div class="page-panel-body">
                @error('items')
                    <div class="error">{{ $message }}</div>
                @enderror

                @foreach ($items as $index => $item)
                    <div class="page-item"
                        wire:key="purchase-item-{{ $index }}">
                        <div class="page-item-header">
                            <strong>
                                قلم {{ $loop->iteration }}
                                — تعداد:
                                {{ ($item['quantity'] ?? '') !== '' ? $item['quantity'] : '—' }}
                            </strong>

                            <button type="button"
                                class="page-button danger"
                                wire:click="removeItem({{ $index }})"
                                @disabled(count($items) <= 1)>
                                حذف
                            </button>
                        </div>

                        <div class="page-item-grid">
                            <div class="page-field">
                                <label for="item-name-{{ $index }}">
                                    نام کالا *
                                </label>

                                <input id="item-name-{{ $index }}"
                                    type="text"
                                    wire:model="items.{{ $index }}.name"
                                    maxlength="200"
                                    placeholder="مثلاً مانیتور">

                                @error("items.$index.name")
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="page-field">
                                <label for="item-quantity-{{ $index }}">
                                    تعداد *
                                </label>

                                <input id="item-quantity-{{ $index }}"
                                    type="number"
                                    wire:model.live.debounce.300ms="items.{{ $index }}.quantity"
                                    min="1"
                                    max="999999999"
                                    step="1">

                                @error("items.$index.quantity")
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="page-field">
                                <label for="item-unit-{{ $index }}">
                                    واحد *
                                </label>

                                <input id="item-unit-{{ $index }}"
                                    type="text"
                                    wire:model="items.{{ $index }}.unit"
                                    maxlength="30"
                                    placeholder="عدد، بسته، کیلوگرم">

                                @error("items.$index.unit")
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="page-actions">
                    <button type="button"
                        class="secondary"
                        wire:click="addItem"
                        @disabled(count($items) >= 100)>
                        + افزودن قلم
                    </button>

                    <button type="submit"
                        class="primary"
                        wire:loading.attr="disabled"
                        wire:target="save">
                        <span wire:loading.remove wire:target="save">
                            ذخیرهٔ پیش‌نویس
                        </span>

                        <span wire:loading wire:target="save">
                            در حال ذخیره...
                        </span>
                    </button>
                </div>
            </div>
        </section>
    </form>
</div>
