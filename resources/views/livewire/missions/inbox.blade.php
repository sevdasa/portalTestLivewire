<div dir="rtl" style="max-width:1100px;margin:24px auto;padding:20px">
    <h1>کارتابل تأیید مأموریت</h1>
    <a href="{{ route('missions.index') }}">درخواست‌های من</a>

    @if (session('inbox_status'))
        <p role="status" style="background:#dcfce7;padding:12px">{{ session('inbox_status') }}</p>
    @endif
    @if ($errors->any())
        <ul role="alert" style="background:#fee2e2;color:#991b1b;padding:16px 32px">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @php
        $steps = [
            'manager' => 'مدیر مستقیم',
            'deputy' => 'معاون',
            'hr' => 'منابع انسانی',
            'ceo' => 'مدیرعامل',
            'hr_preapproval' => 'تأیید اولیهٔ مدیر منابع انسانی',
            'ticket' => 'کارشناس ثبت بلیت',
            'hr_manager' => 'مدیر منابع انسانی',
        ];
        $fields = [
            'date' => 'تاریخ شمسی',
            'time' => 'ساعت',
            'origin' => 'مبدأ',
            'destination' => 'مقصد',
            'ticket' => 'شماره بلیت',
            'company' => 'شرکت مسافرتی',
        ];
    @endphp
    <section style="background:white;border:1px solid #cbd5e1;border-radius:8px;padding:20px;margin:20px 0">
        <h2>حکم‌های صادرشده در انتظار دریافت</h2>

        @forelse ($issuedMissions as $issuedMission)
            <p>
                حکم مأموریت شمارهٔ {{ $issuedMission->id }} —
                <a href="{{ route('missions.show', ['mission' => $issuedMission->id]) }}">
                    مشاهدهٔ حکم و ثبت رسید
                </a>
            </p>
        @empty
            <p>حکمی در انتظار دریافت نیست.</p>
        @endforelse

        {{ $issuedMissions->links() }}
    </section>

    @forelse ($tasks as $task)
        @php
            $revision = $task->revision;
            $data = $revision->form_data ?? [];
        @endphp
        <section wire:key="inbox-task-{{ $task->id }}"
            style="background:white;border:1px solid #cbd5e1;border-radius:8px;padding:20px;margin:20px 0">
            <h2>درخواست {{ $revision->mission_request_id }} ـ {{ $revision->requester_name }}</h2>
            <p>مرحله: {{ $steps[$task->step] ?? $task->step }}</p>
            <p>نسخه فرم: {{ $revision->variant }}</p>
            <p>موضوع: {{ $data['subject'] ?? '—' }}</p>
            <p>مقصد: {{ $data['destination'] ?? '—' }}</p>
            <p>از {{ $data['departure_date'] ?? '—' }} تا {{ $data['return_date'] ?? '—' }}</p>
            <a href="{{ route('missions.show', $revision->mission_request_id) }}">مشاهده کامل درخواست</a>

            @if ($task->step === 'ticket')
                <form wire:submit="saveTicket({{ $task->id }})" style="margin-block:16px">
                    <label>
                        وضعیت بلیت
                        <select wire:model.live="travel.{{ $task->id }}.mode">
                            <option value="">انتخاب کنید</option>
                            <option value="ticket">بلیت دارد</option>
                            <option value="no_ticket">نیاز به بلیت ندارد</option>
                        </select>
                    </label>
                    @if (data_get($travel, $task->id . '.mode') === 'ticket')
                        @foreach (['outbound' => 'بلیت رفت (الزامی)', 'inbound' => 'بلیت برگشت (اختیاری؛ در صورت ورود، کامل کنید)'] as $leg => $title)
                            <fieldset style="margin-block:12px;padding:12px;border:1px solid #cbd5e1">
                                <legend>{{ $title }}</legend>
                                @foreach ($fields as $key => $label)
                                    <label style="display:block;margin-block:6px">
                                        {{ $label }}
                                        @if ($key === 'date')
                                            <span wire:ignore x-data
                                                x-on:jdp:change="$wire.$set('travel.{{ $task->id }}.{{ $leg }}.date', $event.target.value, false)">
                                                <input type="text" data-jdp data-jdp-only-date
                                                    value="{{ data_get($travel, $task->id . '.' . $leg . '.date', '') }}"
                                                    placeholder="انتخاب تاریخ شمسی" dir="ltr" autocomplete="off"
                                                    readonly>
                                            </span>
                                        @else
                                            <input type="{{ $key === 'time' ? 'time' : 'text' }}"
                                                wire:model="travel.{{ $task->id }}.{{ $leg }}.{{ $key }}">
                                        @endif

                                    </label>
                                @endforeach
                            </fieldset>
                        @endforeach
                    @endif
                    <label style="display:block;margin-block:8px">
                        ملاحظات ثبت بلیت
                        <textarea wire:model="travel.{{ $task->id }}.notes" rows="2" maxlength="2000"></textarea>
                    </label>
                    <button type="submit" wire:loading.attr="disabled">ثبت بلیت و امضا</button>
                </form>
            @elseif ($task->step === 'hr_manager')
                @php($ticket = $revision->travel_data ?? [])
                <div style="margin-block:12px">
                    <strong>اطلاعات ثبت‌شدهٔ بلیت</strong>
                    @if (($ticket['mode'] ?? null) === 'no_ticket')
                        <p>نیاز به بلیت ندارد.</p>
                    @else
                        @foreach (['outbound' => 'رفت', 'inbound' => 'برگشت'] as $leg => $title)
                            @if (!empty($ticket[$leg]))
                                <p>{{ $title }}:</p>
                                <ul>
                                    @foreach ($fields as $key => $label)
                                        <li>{{ $label }}: {{ $ticket[$leg][$key] ?? '—' }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                    @endif
                    @if (!empty($ticket['notes']))
                        <p>ملاحظات: {{ $ticket['notes'] }}</p>
                    @endif
                </div>
            @endif

            <label for="comment-{{ $task->id }}" style="display:block;margin-top:16px">توضیح ـ برای رد یا برگشت
                الزامی است</label>
            <textarea id="comment-{{ $task->id }}" wire:model="comments.{{ $task->id }}" rows="3" maxlength="4000"
                style="width:100%"></textarea>
            <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:12px">
                @if ($task->step !== 'ticket')
                    <button type="button" wire:click="act({{ $task->id }}, 'approve')"
                        wire:confirm="درخواست با امضای شما تأیید شود؟" wire:loading.attr="disabled">
                        {{ $task->step === 'hr_manager' ? 'تأیید و امضای حکم' : 'تأیید و امضا' }}
                    </button>
                @endif
                <button type="button" wire:click="act({{ $task->id }}, 'return')"
                    wire:loading.attr="disabled">برگشت برای اصلاح</button>
                <button type="button" wire:click="act({{ $task->id }}, 'reject')" wire:confirm="درخواست رد شود؟"
                    wire:loading.attr="disabled">رد درخواست</button>
            </div>
        </section>
    @empty
        <p>درخواستی در انتظار اقدام شما نیست.</p>
    @endforelse

    {{ $tasks->links() }}
</div>
