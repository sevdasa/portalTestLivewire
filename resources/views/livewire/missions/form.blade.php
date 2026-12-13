<div class="mission-editor" dir="rtl">
    @php
        $variant = $form['variant'] ?? '';
    @endphp

    <header>
        <h1>{{ $missionId ? 'ویرایش پیش‌نویس مأموریت' : 'درخواست مأموریت جدید' }}</h1>
        @if ($missionId)
            <p class="me-muted">درخواست شماره {{ $missionId }} · پیش‌نویس</p>
        @endif
    </header>

    @if (session('mission_status'))
        <div class="me-card me-notice" role="status">{{ session('mission_status') }}</div>
    @endif

    @if ($errors->any())
        <div class="me-card me-alert" role="alert">
            <strong>درخواست ذخیره یا ارسال نشد. موارد زیر را بررسی کنید:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form wire:submit="submit">
        <section class="me-card me-type" aria-labelledby="mission-type-heading">
            <h2 id="mission-type-heading">نوع فرم مأموریت</h2>
            <div class="me-grid">
                <div>
                    <label for="mission-variant">نوع فرم مأموریت</label>
                    <select id="mission-variant" wire:model.live="form.variant"
                        aria-invalid="{{ $errors->has('form.variant') ? 'true' : 'false' }}"
                        @if ($errors->has('form.variant')) aria-describedby="mission-error-variant" @endif>
                        <option value="">انتخاب کنید</option>
                        <option value="BKH">BK</option>
                        <option value="QN">QN</option>
                        <option value="OGDC" disabled>OGDC — در حال آماده‌سازی</option>
                    </select>
                    @error('form.variant')
                        <small class="me-error" id="mission-error-variant">{{ $message }}</small>
                    @enderror
                </div>
                <div aria-live="polite">
                    @if ($variant === 'QN')
                        <strong>فرم QN</strong>
                    @elseif ($variant === 'BKH')
                        <strong>فرم BK</strong>
                    @endif
                </div>
            </div>
        </section>

        @foreach ($sections as $section)
            <section class="me-card" aria-labelledby="mission-section-{{ $section->value }}">
                <h2 id="mission-section-{{ $section->value }}">{{ $section->label() }}</h2>
                <div class="me-grid">
                    @foreach ($section->fieldKeys() as $key)
                        @php
                            $field = $fields[$key];
                            $type = $field['type'] ?? 'text';
                            $invalid = $errors->has('form.' . $key);
                        @endphp
                        <div wire:key="mission-field-{{ $key }}" @class(['me-wide' => $type === 'textarea'])>
                            <label for="mission-{{ $key }}">{{ $field['label'] }}</label>

                            @if (array_key_exists($key, $requesterFields))
                                <input id="mission-{{ $key }}" type="text"
                                    value="{{ $requesterFields[$key] ?? '' }}"
                                    placeholder="در پروفایل ثبت نشده"
                                    aria-invalid="{{ $invalid ? 'true' : 'false' }}"
                                    @if ($invalid) aria-describedby="mission-error-{{ $key }}" @endif
                                    readonly>
                            @elseif ($key === 'province_id')
                                <select id="mission-{{ $key }}" wire:model.live="form.province_id">
                                    <option value="">انتخاب استان</option>
                                    @foreach ($provinces as $province)
                                        <option value="{{ $province->id }}">{{ $province->name }}</option>
                                    @endforeach
                                </select>
                            @elseif ($key === 'city_id')
                                <select id="mission-{{ $key }}"
                                    wire:key="mission-cities-{{ ($form['province_id'] ?? null) ?: 'none' }}"
                                    wire:model="form.city_id" wire:loading.attr="disabled"
                                    wire:target="form.province_id" @disabled(empty($form['province_id']))>
                                    <option value="">{{ empty($form['province_id']) ? 'ابتدا استان را انتخاب کنید' : 'انتخاب شهر' }}</option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->id }}">{{ $city->name }}</option>
                                    @endforeach
                                </select>
                                <small wire:loading wire:target="form.province_id">در حال دریافت شهرها…</small>
                            @elseif (isset($field['options']))
                                <select id="mission-{{ $key }}" wire:model="form.{{ $key }}">
                                    <option value="">انتخاب کنید</option>
                                    @foreach ($field['options'] as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            @elseif (in_array($key, ['departure_date', 'return_date', 'birth_date'], true))
                                <div wire:ignore x-data
                                    x-on:jdp:change="$wire.$set('form.{{ $key }}', $event.target.value, false)">
                                    <input id="mission-{{ $key }}" type="text" data-jdp data-jdp-only-date
                                        value="{{ $form[$key] ?? '' }}" placeholder="انتخاب تاریخ شمسی"
                                        autocomplete="off" readonly>
                                </div>
                            @elseif ($type === 'textarea')
                                <textarea id="mission-{{ $key }}" wire:model="form.{{ $key }}" rows="4"
                                    aria-invalid="{{ $invalid ? 'true' : 'false' }}"
                                    @if ($invalid) aria-describedby="mission-error-{{ $key }}" @endif></textarea>
                            @else
                                <input id="mission-{{ $key }}" type="{{ $type }}" wire:model="form.{{ $key }}"
                                    aria-invalid="{{ $invalid ? 'true' : 'false' }}"
                                    @if ($invalid) aria-describedby="mission-error-{{ $key }}" @endif
                                    @if ($type === 'number') min="{{ $key === 'duration_days' ? 1 : 0 }}" step="1" @endif
                                    @if (in_array($key, ['national_id', 'mobile'], true)) inputmode="numeric" @endif>
                            @endif

                            @error('form.' . $key)
                                <small class="me-error" id="mission-error-{{ $key }}">{{ $message }}</small>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach

        <footer class="me-card">
            <div class="me-actions">
                <button type="submit" class="me-button me-primary" wire:loading.attr="disabled">
                    ثبت و ارسال برای تأیید
                </button>
                <button type="button" class="me-button" wire:click="save" wire:loading.attr="disabled">
                    ذخیرهٔ پیش‌نویس
                </button>
                <span wire:loading wire:target="save,submit" role="status">در حال پردازش…</span>
            </div>
        </footer>
    </form>
</div>
