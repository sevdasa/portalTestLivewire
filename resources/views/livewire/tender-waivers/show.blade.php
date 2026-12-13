<div dir="rtl" class="tw-page">
    @php

        $approvalTasks = $revision->tasks->sortBy('position')->filter(fn($task) => $task->step !== 'finance');

        $selectedReasons = $form['reasons'] ?? [];
    @endphp

    <style>
        .tw-page {
            max-width: 1100px;
            margin: 24px auto;
            padding: 0 12px;
            color: #111827;
        }

        .tw-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .tw-button {
            display: inline-block;
            padding: 9px 16px;
            border: 0;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            cursor: pointer;
        }

        .tw-button:disabled {
            opacity: .5;
            cursor: wait;
        }

        .tw-paper {
            background: white;
            border: 1px solid #374151;
            font-size: 14px;
            line-height: 2;
        }

        .tw-header {
            display: grid;
            grid-template-columns: 1fr 2fr 1fr;
            border-bottom: 1px solid #374151;
        }

        .tw-header>div {
            padding: 14px;
        }

        .tw-header>div+div {
            border-right: 1px solid #374151;
        }

        .tw-header-title {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 19px;
            font-weight: bold;
        }

        .tw-section {
            padding: 12px 16px;
            border-bottom: 1px solid #374151;
        }

        .tw-section-title {
            font-weight: bold;
            margin-bottom: 6px;
        }

        .tw-text {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .tw-report {
            min-height: 150px;
        }

        .tw-review {
            min-height: 90px;
        }

        .tw-band {
            padding: 5px 16px;
            background: #e5e7eb;
            border-bottom: 1px solid #374151;
            font-weight: bold;
        }

        .tw-signatures {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .tw-signature {
            padding: 14px;
            min-height: 185px;
            border-bottom: 1px solid #374151;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .tw-signature:nth-child(even) {
            border-right: 1px solid #374151;
        }

        .tw-signature-image {
            display: block;
            max-width: 100%;
            width: 190px;
            height: 85px;
            object-fit: contain;
            margin: 8px auto;
        }

        .tw-signature-placeholder {
            min-height: 85px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 12px;
        }

        .tw-meta {
            font-size: 12px;
            color: #475569;
        }

        .tw-panel {
            margin-top: 20px;
            padding: 20px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .tw-alert {
            padding: 12px;
            margin-bottom: 16px;
            border-radius: 6px;
        }

        .tw-success {
            background: #dcfce7;
            color: #166534;
        }

        .tw-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .tw-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .tw-table {
            width: 100%;
            border-collapse: collapse;
            text-align: right;
        }

        .tw-table th,
        .tw-table td {
            padding: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        @media screen and (max-width: 640px) {
            .tw-header {
                grid-template-columns: 1fr;
            }

            .tw-header>div+div {
                border-right: 0;
                border-top: 1px solid #374151;
            }

            .tw-signatures {
                grid-template-columns: 1fr;
            }

            .tw-signature:nth-child(even) {
                border-right: 0;
            }
        }

        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        @media print {
            body * {
                visibility: hidden !important;
            }

            #tw-print-document,
            #tw-print-document * {
                visibility: visible !important;
            }

            /* حذف اجزای خود صفحه از جریان چاپ */
            .tw-no-print {
                display: none !important;
            }

            html,
            body {
                margin: 0 !important;
                padding: 0 !important;
                background: white !important;
            }

            .tw-page {
                max-width: none;
                margin: 0;
                padding: 0;
            }

            #tw-print-document {
                position: absolute;
                top: 0;
                right: 0;
                width: 100%;
                box-sizing: border-box;
                font-size: 11pt;
                line-height: 1.8;
                color: black;
                border-color: black;
            }

            .tw-header {
                grid-template-columns: 1fr 2fr 1fr;
            }

            .tw-header>div+div {
                border-top: 0;
                border-right: 1px solid black;
            }

            .tw-signatures {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .tw-signature:nth-child(even) {
                border-right: 1px solid black;
            }

            .tw-header,
            .tw-signature {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .tw-section-title,
            .tw-band {
                break-after: avoid;
                page-break-after: avoid;
            }

            .tw-text {
                orphans: 3;
                widows: 3;
            }

            .tw-band {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .tw-meta,
            .tw-signature-placeholder {
                color: black;
            }
        }
    </style>

    <div class="tw-no-print">
        <div class="tw-toolbar">
            <div>
                <a href="{{ route('tender-waivers.inbox') }}">
                    کارتابل
                </a>
                |
                <a href="{{ route('tender-waivers.index') }}">
                    درخواست‌های من
                </a>
            </div>

            <button type="button" class="tw-button" onclick="window.print()">
                چاپ فرم / ذخیره PDF
            </button>
        </div>

        @if (session()->has('status'))
            <div role="status" class="tw-alert tw-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="tw-alert tw-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ((int) $revision->version !== (int) $waiver->current_version)
            <div class="tw-alert tw-warning">
                این صفحه مربوط به نسخه قدیمی درخواست است و قابل اقدام نیست.
            </div>
        @endif
    </div>

    <article id="tw-print-document" class="tw-paper">
        <header class="tw-header">
            <div>
                <strong>واحد درخواست‌کننده</strong>
                <div>{{ $form['unit'] ?? '—' }}</div>
            </div>

            <div class="tw-header-title">
                فرم پیشنهاد ترک تشریفات مناقصه
            </div>

            <div class="tw-meta">
                <div>شماره درخواست: {{ $waiver->id }}</div>
                <div>نسخه: {{ $revision->version }}</div>
                <div>
                    تاریخ ارسال:
                    <span dir="ltr">
                        {{ $revision->submitted_at?->format('Y-m-d') ?? '—' }}
                    </span>
                </div>
            </div>
        </header>

        <section class="tw-section">
            <strong>موضوع:</strong>
            {{ $revision->title }}
        </section>

        <section class="tw-section">
            <strong>درخواست‌کننده:</strong>
            {{ $revision->requester_name ?? ($waiver->requester?->name ?? '—') }}

            <div class="tw-meta">
                وضعیت فعلی درخواست:
                {{ $waiverStatusLabels[$waiver->status] ?? $waiver->status }}
                ـ وضعیت در زمان مشاهده / چاپ
            </div>
        </section>

        <section class="tw-section">
            <h2 class="tw-section-title">دلایل پیشنهاد ترک تشریفات</h2>

            @foreach (__('tender_waiver.reasons', [], 'fa') as $value => $label)
                <div>
                    {{ in_array($value, $selectedReasons, true) ? '☑' : '☐' }}
                    {{ $label }}
                </div>
            @endforeach

            @foreach ($selectedReasons as $reason)
                @if (!array_key_exists($reason, __('tender_waiver.reasons', [], 'fa')))
                    <div>☑ {{ $reason }}</div>
                @endif
            @endforeach
        </section>


        <section class="tw-section tw-report">
            <h2 class="tw-section-title">گزارش توجیهی</h2>
            <div class="tw-text">{{ filled($form['report'] ?? null) ? $form['report'] : '—' }}</div>
        </section>

        <section class="tw-section tw-review">
            <h2 class="tw-section-title">نتیجه بررسی‌های انجام‌شده</h2>
            <div class="tw-text">{{ filled($form['review_result'] ?? null) ? $form['review_result'] : '—' }}</div>
        </section>

        <section class="tw-section">
            <h2 class="tw-section-title">پیشنهاد انجام معامله</h2>

            <div>
                <strong>طرف معامله:</strong>
                {{ filled($form['supplier'] ?? null) ? $form['supplier'] : '—' }}
            </div>

            <div>
                <strong>مبلغ پیشنهادی:</strong>
                {{ filled($form['amount'] ?? null) ? $form['amount'] : '—' }}
            </div>

            <div style="margin-top: 8px;">
                <strong>سایر شرایط:</strong>
                <div class="tw-text">{{ filled($form['terms'] ?? null) ? $form['terms'] : '—' }}</div>
            </div>
        </section>

        <div class="tw-band">تأییدات این نسخه</div>

        <div class="tw-signatures">
            <section class="tw-signature">
                <strong>واحد درخواست‌کننده</strong>

                <div>
                    نام:
                    {{ $revision->requester_name ?? ($waiver->requester?->name ?? '—') }}
                </div>

                @if (filled($revision->requester_signature_path))
                    <img src="{{ route('tender-waivers.revisions.requester-signature', [
                        'revisionId' => $revision->id,
                    ]) }}"
                        alt="امضای درخواست‌کننده" class="tw-signature-image" loading="eager">
                @else
                    <div class="tw-signature-placeholder">
                        برای این نسخه، تصویر امضای درخواست‌کننده ثبت نشده است.
                    </div>
                @endif

                <div class="tw-meta">
                    تاریخ ارسال:
                    <span dir="ltr">
                        {{ $revision->submitted_at?->format('Y-m-d H:i') ?? '—' }}
                    </span>
                </div>
            </section>

            @foreach ($approvalTasks as $task)
                @php
                    $plannedStep = collect($revision->approval_plan ?? [])->firstWhere('step', $task->step);
                @endphp

                <section class="tw-signature">
                    <strong>
                        {{ __('tender_waiver.steps.' . $task->step, [], 'fa') }}
                    </strong>

                    <div>
                        نام:
                        {{ $task->actor_name ?? ($plannedStep['assignee_name'] ?? ($task->assignee?->name ?? '—')) }}
                    </div>

                    @if ($task->status === 'approved' && filled($task->actor_signature_path))
                        <img src="{{ route('tender-waivers.tasks.signature', [
                            'revisionId' => $revision->id,
                            'taskId' => $task->id,
                        ]) }}"
                            alt="امضای {{ $task->actor_name }}" class="tw-signature-image" loading="eager">
                    @else
                        <div class="tw-signature-placeholder">
                            @if ($task->status === 'approved')
                                تأیید ثبت شده؛ تصویر امضا ثبت نشده است.
                            @else
                                محل امضا ـ تأیید نشده
                            @endif
                        </div>
                    @endif

                    <div class="tw-meta">
                        وضعیت:
                        {{ __('tender_waiver.task_statuses.' . $task->status, [], 'fa') }}

                        @if ($task->acted_at)
                            <div>
                                تاریخ اقدام:
                                <span dir="ltr">
                                    {{ $task->acted_at->format('Y-m-d H:i') }}
                                </span>
                            </div>
                        @endif
                    </div>

                    @if (filled($task->comment))
                        <div class="tw-text" style="margin-top: 6px;">{{ $task->comment }}</div>
                    @endif
                </section>
            @endforeach
        </div>

        <footer style="padding: 8px 16px; font-size: 11px;">
            این فرم مربوط به نسخه {{ $revision->version }}
            از درخواست شماره {{ $waiver->id }} است.
            تصاویر امضا، در صورت وجود، مربوط به تأییدهای ثبت‌شده همین نسخه هستند.
        </footer>
    </article>

    <div class="tw-no-print">
        <section class="tw-panel">
            <h2 style="font-weight: bold;">پیوست‌های همین نسخه</h2>

            <ul style="margin-top: 12px; line-height: 2;">
                @forelse ($revision->attachments as $attachment)
                    <li>
                        <a href="{{ route('tender-waivers.attachments.download', [
                            'revisionId' => $revision->id,
                            'attachmentId' => $attachment->id,
                        ]) }}"
                            style="color: #2563eb; text-decoration: underline;">
                            {{ $attachment->original_name }}
                        </a>

                        <span class="tw-meta">
                            ({{ number_format($attachment->size_bytes / 1024, 1) }}
                            کیلوبایت)
                        </span>
                    </li>
                @empty
                    <li>پیوستی برای این نسخه ثبت نشده است.</li>
                @endforelse
            </ul>
        </section>

        <section class="tw-panel">
            <h2 style="font-weight: bold;">مراحل بررسی این نسخه</h2>

            <div style="overflow-x: auto; margin-top: 12px;">
                <table class="tw-table">
                    <thead>
                        <tr>
                            <th>مرحله</th>
                            <th>مسئول</th>
                            <th>وضعیت</th>
                            <th>تاریخ اقدام</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($revision->tasks->sortBy('position') as $task)
                            @php
                                $plannedStep = collect($revision->approval_plan ?? [])->firstWhere('step', $task->step);
                            @endphp

                            <tr>
                                <td>
                                    {{ $stepLabels[$task->step] ?? $task->step }}
                                </td>
                                <td>
                                    {{ $task->actor_name ?? ($plannedStep['assignee_name'] ?? ($task->assignee?->name ?? '—')) }}
                                </td>
                                <td>
                                    {{ $taskStatusLabels[$task->status] ?? $task->status }}
                                </td>
                                <td>
                                    <span dir="ltr">
                                        {{ $task->acted_at?->format('Y-m-d H:i') ?? '—' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        @if ($canAct)
            <form wire:submit="decide('approve')" class="tw-panel">
                <h2 style="font-weight: bold;">ثبت نظر شما</h2>
                <p class="tw-meta" style="margin-top: 8px;">
                    برای تأیید درخواست، باید تصویر امضای خود را ثبت کرده باشید.

                    <a href="{{ route('profile.signature') }}" target="_blank" rel="noopener noreferrer"
                        style="color: #2563eb; text-decoration: underline;">
                        ثبت یا تغییر امضای من
                    </a>
                </p>

                <label for="decision-comment" style="display: block; margin-top: 12px;">
                    توضیح ـ برای برگشت و رد الزامی است
                </label>

                <textarea id="decision-comment" wire:model="comment" rows="4" maxlength="5000"
                    style="width: 100%; margin-top: 8px; padding: 8px;
                        border: 1px solid #cbd5e1; border-radius: 6px;"></textarea>

                <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 16px;">
                    <button type="submit" class="tw-button" wire:confirm="آیا تأیید این درخواست را ثبت می‌کنید؟"
                        wire:loading.attr="disabled" style="background: #15803d;">
                        تأیید
                    </button>

                    <button type="button" class="tw-button" wire:click="decide('return')"
                        wire:confirm="درخواست برای اصلاح به درخواست‌کننده برگشت داده شود؟" wire:loading.attr="disabled"
                        style="background: #d97706;">
                        برگشت برای اصلاح
                    </button>

                    <button type="button" class="tw-button" wire:click="decide('reject')"
                        wire:confirm="آیا از رد درخواست اطمینان دارید؟" wire:loading.attr="disabled"
                        style="background: #b91c1c;">
                        رد درخواست
                    </button>
                </div>

                <p wire:loading style="margin-top: 12px;">
                    در حال ثبت عملیات…
                </p>
            </form>
        @endif

        <section class="tw-panel">
            <h2 style="font-weight: bold;">تاریخچه این نسخه</h2>

            @foreach ($revision->events as $event)
                <div style="padding: 12px 0; border-bottom: 1px solid #e2e8f0;">
                    <strong>
                        {{ $actionLabels[$event->action] ?? $event->action }}
                    </strong>

                    ـ {{ $event->actor_name }}

                    ـ
                    <span dir="ltr">
                        {{ $event->created_at?->format('Y-m-d H:i') }}
                    </span>

                    @if (filled($event->comment))
                        <p class="tw-text" style="margin-top: 6px;">{{ $event->comment }}</p>
                    @endif
                </div>
            @endforeach
        </section>
    </div>
</div>
