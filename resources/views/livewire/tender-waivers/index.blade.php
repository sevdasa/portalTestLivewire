<div class="tw-list" dir="rtl">
    @php
        $stepLabels = [
            'manager' => 'مدیر مستقیم',
            'commercial' => 'مدیر بازرگانی',
            'legal' => 'حقوقی',
            'ceo' => 'مدیرعامل',
            'finance' => 'اقدام مالی',
        ];

        $statusLabels = [
            'draft' => 'پیش‌نویس',
            'submitted' => 'در گردش تأیید',
            'approved' => 'تأیید نهایی',
            'finance_pending' => 'در انتظار اقدام مالی',
            'completed' => 'پایان‌یافته',
            'rejected' => 'رد شده',
        ];

        $statusClasses = [
            'draft' => 'tw-badge-draft',
            'submitted' => 'tw-badge-pending',
            'approved' => 'tw-badge-success',
            'finance_pending' => 'tw-badge-pending',
            'completed' => 'tw-badge-success',
            'rejected' => 'tw-badge-danger',
        ];
    @endphp

    <style>
        .tw-list {
            max-width: 1200px;
            margin: 24px auto;
            color: #222;
            line-height: 1.9;
        }

        .tw-list * {
            box-sizing: border-box;
        }

        .tw-list .tw-card {
            padding: 20px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .tw-list .tw-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .tw-list h1 {
            font-size: 20px;
            font-weight: bold;
            margin: 0 0 6px;
        }

        .tw-list .tw-muted {
            color: #64748b;
            font-size: 13px;
        }

        .tw-list .tw-button {
            display: inline-block;
            padding: 9px 18px;
            background: #a52633;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            white-space: nowrap;
        }

        .tw-list .tw-success {
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #a7f3d0;
            background: #ecfdf5;
            color: #065f46;
            border-radius: 6px;
        }

        .tw-list .tw-error {
            margin-bottom: 18px;
            padding: 12px 16px;
            border: 1px solid #fecaca;
            border-radius: 6px;
            background: #fef2f2;
            color: #991b1b;
        }

        .tw-list .tw-error ul {
            margin: 8px 0 0;
            padding-right: 20px;
        }

        .tw-list .tw-error p {
            margin-top: 8px;
            font-size: 13px;
        }

        .tw-list .tw-table-wrap {
            overflow-x: auto;
        }

        .tw-list table {
            width: 100%;
            border-collapse: collapse;
            text-align: right;
        }

        .tw-list th,
        .tw-list td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .tw-list th {
            background: #f8fafc;
            font-weight: bold;
            white-space: nowrap;
        }

        .tw-list .tw-title {
            min-width: 200px;
            overflow-wrap: anywhere;
        }

        .tw-list .tw-stage {
            min-width: 190px;
        }

        .tw-list .tw-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            background: #f1f5f9;
            color: #475569;
            white-space: nowrap;
        }

        .tw-list .tw-badge-draft {
            background: #fef3c7;
            color: #92400e;
        }

        .tw-list .tw-badge-pending {
            background: #dbeafe;
            color: #1e40af;
        }

        .tw-list .tw-badge-success {
            background: #dcfce7;
            color: #166534;
        }

        .tw-list .tw-badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .tw-list .tw-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            min-width: 170px;
        }

        .tw-list .tw-edit {
            display: inline-block;
            padding: 5px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            background: #fff;
            color: #334155;
            text-decoration: none;
            white-space: nowrap;
            font: inherit;
            font-size: 13px;
            line-height: inherit;
            cursor: pointer;
        }

        .tw-list .tw-submit {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #065f46;
        }

        .tw-list .tw-details {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #1e40af;
        }

        .tw-list .tw-edit:disabled {
            opacity: 0.6;
            cursor: wait;
        }

        .tw-list .tw-return-reason {
            margin-top: 6px;
            padding: 6px 8px;
            border-right: 3px solid #f59e0b;
            border-radius: 4px;
            background: #fffbeb;
            color: #92400e;
            font-size: 12px;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .tw-list .tw-date {
            white-space: nowrap;
        }

        .tw-list .tw-empty {
            padding: 40px 16px;
            text-align: center;
        }

        .tw-list .tw-pagination {
            margin-top: 20px;
        }

        @media (max-width: 650px) {
            .tw-list .tw-header {
                flex-direction: column;
                align-items: stretch;
            }

            .tw-list .tw-button {
                text-align: center;
            }

            .tw-list .tw-card {
                padding: 14px;
            }
        }
    </style>

    <section class="tw-card">
        <div class="tw-header">
            <div>
                <h1>درخواست‌های ترک تشریفات من</h1>

                <p class="tw-muted">
                    مشاهدهٔ وضعیت درخواست‌ها، مرحلهٔ جاری، مسئول رسیدگی و سوابق گردش
                </p>
            </div>

            <a href="{{ route('tender-waivers.create') }}" class="tw-button">
                ثبت درخواست جدید
            </a>
        </div>

        @if (session()->has('status'))
            <div class="tw-success" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="tw-error" role="alert">
                <strong>ارسال درخواست انجام نشد.</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <p>
                    اگر اطلاعات فرم ناقص است، از «ادامه ویرایش» آن را تکمیل کنید.
                    اگر خطا مربوط به مدیر مستقیم یا تأییدکنندگان است،
                    با مدیر سامانه تماس بگیرید.
                </p>
            </div>
        @endif

        @if ($waivers->count() > 0)
            <div class="tw-table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">شماره</th>
                            <th scope="col">موضوع</th>
                            <th scope="col">وضعیت</th>
                            <th scope="col">مرحلهٔ فعلی / مسئول</th>
                            <th scope="col">آخرین تغییر</th>
                            <th scope="col">عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($waivers as $waiver)
                            @php
                                $currentRevision = $currentRevisions->get($waiver->id);

                                $pendingTask = $currentRevision?->tasks
                                    ->firstWhere('status', 'pending');

                                $returnedTask = $currentRevision?->tasks
                                    ->firstWhere('status', 'returned');

                                $isReturned = $waiver->status === 'draft'
                                    && $returnedTask !== null;

                                $plannedStep = $pendingTask
                                    ? collect($currentRevision->approval_plan ?? [])
                                        ->firstWhere('step', $pendingTask->step)
                                    : null;

                                $assigneeName = $plannedStep['assignee_name']
                                    ?? $pendingTask?->assignee?->name
                                    ?? '—';

                                $badgeClass = $statusClasses[$waiver->status] ?? '';
                            @endphp

                            <tr wire:key="waiver-{{ $waiver->id }}">
                                <td>{{ $waiver->id }}</td>

                                <td class="tw-title">
                                    {{ $waiver->title ?: 'بدون موضوع' }}
                                </td>

                                <td>
                                    <span class="tw-badge {{ $badgeClass }}">
                                        @if ($isReturned)
                                            برگشت برای اصلاح
                                        @else
                                            {{ $statusLabels[$waiver->status] ?? $waiver->status }}
                                        @endif
                                    </span>
                                </td>

                                <td class="tw-stage">
                                    @if ($waiver->status === 'draft')
                                        <div>
                                            {{ $isReturned
                                                ? 'منتظر اصلاح و ارسال مجدد شما'
                                                : 'منتظر تکمیل و ارسال شما' }}
                                        </div>

                                        @if ($isReturned)
                                            <div class="tw-muted">
                                                برگشت از مرحلهٔ
                                                {{ $stepLabels[$returnedTask->step] ?? $returnedTask->step }}
                                            </div>

                                            @if (filled($returnedTask->comment))
                                                <div class="tw-return-reason">{{ 'علت: ' . $returnedTask->comment }}</div>
                                            @endif
                                        @endif

                                    @elseif (
                                        in_array($waiver->status, ['submitted', 'finance_pending'], true)
                                        && $pendingTask !== null
                                    )
                                        <div>
                                            {{ $stepLabels[$pendingTask->step] ?? $pendingTask->step }}
                                        </div>

                                        <div class="tw-muted">
                                            منتظر اقدام: {{ $assigneeName }}
                                        </div>

                                    @elseif ($waiver->status === 'finance_pending')
                                        <div>اقدام مالی</div>

                                        <div class="tw-muted">
                                            منتظر ثبت اقدام مسئول مالی
                                        </div>

                                    @elseif ($waiver->status === 'approved')
                                        <div>تأیید مدیرعامل انجام شده</div>

                                        <div class="tw-muted">
                                            منتظر اقدام مالی
                                        </div>

                                    @elseif ($waiver->status === 'completed')
                                        <div>فرایند تکمیل شده است</div>

                                    @elseif ($waiver->status === 'rejected')
                                        <div>گردش درخواست متوقف شده است</div>

                                        <div class="tw-muted">
                                            علت رد را در جزئیات مشاهده کنید.
                                        </div>

                                    @else
                                        <span class="tw-muted">
                                            مرحلهٔ فعالی یافت نشد؛ جزئیات را بررسی کنید.
                                        </span>
                                    @endif
                                </td>

                                <td class="tw-date">
                                    <span dir="ltr">
                                        {{ $waiver->updated_at?->format('Y-m-d H:i') ?? '—' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="tw-actions">
                                        @if ($waiver->status === 'draft')
                                            <a
                                                href="{{ route('tender-waivers.edit', [
                                                    'waiverId' => $waiver->id,
                                                ]) }}"
                                                class="tw-edit"
                                            >
                                                ادامه ویرایش
                                            </a>

                                            <button
                                                type="button"
                                                class="tw-edit tw-submit"
                                                wire:click="submit({{ $waiver->id }})"
                                                wire:confirm="درخواست برای تأیید ارسال شود؟ پس از ارسال، ویرایش پیش‌نویس امکان‌پذیر نیست."
                                                wire:loading.attr="disabled"
                                                wire:target="submit"
                                            >
                                                <span
                                                    wire:loading.remove
                                                    wire:target="submit({{ $waiver->id }})"
                                                >
                                                    {{ $isReturned
                                                        ? 'ارسال مجدد برای تأیید'
                                                        : 'ارسال برای تأیید' }}
                                                </span>

                                                <span
                                                    wire:loading
                                                    wire:target="submit({{ $waiver->id }})"
                                                >
                                                    در حال ارسال...
                                                </span>
                                            </button>
                                        @endif

                                        @if ($currentRevision !== null)
                                            <a
                                                href="{{ route('tender-waivers.show', [
                                                    'revisionId' => $currentRevision->id,
                                                ]) }}"
                                                class="tw-edit tw-details"
                                            >
                                                {{ $waiver->status === 'draft'
                                                    ? 'مشاهدهٔ آخرین نسخهٔ ارسالی'
                                                    : 'مشاهدهٔ مراحل و جزئیات' }}
                                            </a>
                                        @elseif ($waiver->status !== 'draft')
                                            <span class="tw-muted">
                                                نسخهٔ ارسالی یافت نشد.
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="tw-pagination">
                {{ $waivers->links() }}
            </div>
        @else
            <div class="tw-empty">
                <strong>هنوز درخواستی ثبت نکرده‌اید.</strong>

                <p class="tw-muted">
                    برای شروع، روی «ثبت درخواست جدید» بزنید.
                </p>
            </div>
        @endif
    </section>
</div>
