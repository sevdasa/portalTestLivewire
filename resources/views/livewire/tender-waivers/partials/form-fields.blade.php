            <header class="tw-heading">
                <div>
                    <strong>نام سازمان</strong>
                    <div class="tw-muted">محل نشان سازمان</div>
                </div>

                <div>
                    <h1>فرم پیشنهاد ترک تشریفات مناقصه</h1>
                    <span class="tw-muted">وضعیت: {{ $editable ? 'پیش‌نویس' : ($waiverStatusLabels[$waiver->status] ?? $waiver->status) }}</span>
                </div>

                <div>
                    <div class="tw-muted">درخواست‌کننده</div>
                    <strong>{{ $editable ? auth()->user()->name : ($waiver->requester?->name ?? '—') }}</strong>
                </div>
            </header>

            <div class="tw-row tw-two">
                <div>
                    <label class="tw-label" for="tw-title">
                        موضوع *
                    </label>

                    @if ($editable)
<input id="tw-title" type="text" wire:model="title" maxlength="255" required>
@else
<div class="tw-read-value">{{ filled($revision->title) ? ($revision->title) : '—' }}</div>
@endif
                </div>

                <div>
                    <label class="tw-label" for="tw-unit">
                        واحد درخواست‌کننده
                    </label>

                    @if ($editable)
<input id="tw-unit" type="text" wire:model="unit" maxlength="255">
@else
<div class="tw-read-value">{{ filled($form['unit'] ?? '') ? ($form['unit'] ?? '') : '—' }}</div>
@endif
                </div>
            </div>

            <div class="tw-row">
                <h2>دلایل پیشنهاد ترک تشریفات</h2>

                <label class="tw-option">
                    @if ($editable)
<input type="checkbox" wire:model="reasons" value="continuity">
@else
<input type="checkbox" disabled @checked(in_array('continuity', $selectedReasons, true))>
@endif

                    <span>
                        ضرورت تداوم خدمات و جلوگیری از وقفه در فعالیت‌ها
                    </span>
                </label>

                <label class="tw-option">
                    @if ($editable)
<input type="checkbox" wire:model="reasons" value="technical">
@else
<input type="checkbox" disabled @checked(in_array('technical', $selectedReasons, true))>
@endif

                    <span>
                        وجود شرایط خاص فنی یا محدودیت تأمین‌کننده
                    </span>
                </label>

                <label class="tw-option">
                    @if ($editable)
<input type="checkbox" wire:model="reasons" value="other">
@else
<input type="checkbox" disabled @checked(in_array('other', $selectedReasons, true))>
@endif

                    <span>سایر دلایل مطابق گزارش توجیهی زیر</span>
                </label>
            </div>

            <div class="tw-row">
                <label class="tw-label" for="tw-report">
                    گزارش توجیهی
                </label>

                @if ($editable)
<textarea id="tw-report" wire:model="report" maxlength="20000"></textarea>
@else
<div class="tw-read-value">{{ filled($form['report'] ?? '') ? ($form['report'] ?? '') : '—' }}</div>
@endif
            </div>

            <div class="tw-row">
                <label class="tw-label" for="tw-review">
                    نتیجه بررسی‌های انجام‌شده
                </label>

                @if ($editable)
<textarea id="tw-review" wire:model="reviewResult" maxlength="20000"></textarea>
@else
<div class="tw-read-value">{{ filled($form['review_result'] ?? '') ? ($form['review_result'] ?? '') : '—' }}</div>
@endif
            </div>

            <div class="tw-row tw-two">
                <div>
                    <label class="tw-label" for="tw-supplier">
                        طرف معامله پیشنهادی
                    </label>

                    @if ($editable)
<input id="tw-supplier" type="text" wire:model="supplier" maxlength="255">
@else
<div class="tw-read-value">{{ filled($form['supplier'] ?? '') ? ($form['supplier'] ?? '') : '—' }}</div>
@endif
                </div>

                <div>
                    <label class="tw-label" for="tw-amount">
                        مبلغ پیشنهادی (ریال)
                    </label>

                    @if ($editable)
<input id="tw-amount" type="text" inputmode="numeric" wire:model="amount"
                        placeholder="مثلاً ۱٬۲۰۰٬۰۰۰٬۰۰۰">
@else
<div class="tw-read-value">{{ filled($form['amount'] ?? '') ? ($form['amount'] ?? '') : '—' }}</div>
@endif
                </div>
            </div>

            <div class="tw-row">
                <label class="tw-label" for="tw-terms">
                    سایر شرایط / مدت قرارداد
                </label>

                @if ($editable)
<textarea id="tw-terms" wire:model="terms" maxlength="20000"></textarea>
@else
<div class="tw-read-value">{{ filled($form['terms'] ?? '') ? ($form['terms'] ?? '') : '—' }}</div>
@endif
            </div>

