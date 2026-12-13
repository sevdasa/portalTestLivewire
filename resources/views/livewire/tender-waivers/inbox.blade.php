<div dir="rtl" style="max-width: 1100px; margin: 24px auto;">
    <section
        style="
            padding: 20px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        ">
        <div
            style="
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 16px;
                flex-wrap: wrap;
                margin-bottom: 20px;
            ">
            <div>
                <h1 style="font-size: 20px; font-weight: bold;">
                    کارتابل تأیید ترک تشریفات
                </h1>

                <p style="margin-top: 6px; color: #64748b;">
                    درخواست‌هایی که در حال حاضر منتظر اقدام شما هستند.
                </p>
            </div>

            <a href="{{ route('tender-waivers.index') }}" style="color: #334155; text-decoration: underline;">
                درخواست‌های من
            </a>
        </div>

        @if ($tasks->count() > 0)
            <div style="overflow-x: auto;">
                <table
                    style="
                        width: 100%;
                        border-collapse: collapse;
                        text-align: right;
                    ">
                    <thead>
                        <tr style="background: #f8fafc;">
                            <th style="padding: 12px;">شماره درخواست</th>
                            <th style="padding: 12px;">موضوع</th>
                            <th style="padding: 12px;">درخواست‌کننده</th>
                            <th style="padding: 12px;">مرحله</th>
                            <th style="padding: 12px;">تاریخ ارسال</th>
                            <th style="padding: 12px;">وضعیت</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($tasks as $task)
                            @php
                                $revision = $task->revision;

                                $stepLabel = match ($task->step) {
                                    'manager' => 'مدیر مستقیم',
                                    'commercial' => 'مدیر بازرگانی',
                                    'legal' => 'حقوقی',
                                    'ceo' => 'مدیرعامل',
                                    default => $task->step,
                                };
                            @endphp

                            <tr wire:key="inbox-task-{{ $task->id }}" style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px;">
                                    {{ $revision->tender_waiver_id }}
                                </td>

                                <td style="padding: 12px; min-width: 200px;">
                                    <a href="{{ route('tender-waivers.show', [
                                        'revisionId' => $revision->id,
                                    ]) }}"
                                        style="color: #2563eb; text-decoration: underline;">
                                        {{ $revision->title }}
                                    </a>
                                </td>


                                <td style="padding: 12px;">
                                    {{ $revision->waiver->requester?->name ?? '—' }}
                                </td>

                                <td style="padding: 12px;">
                                    {{ $stepLabel }}
                                </td>

                                <td style="padding: 12px; white-space: nowrap;">
                                    <span dir="ltr">
                                        {{ $revision->submitted_at?->format('Y-m-d H:i') }}
                                    </span>
                                </td>

                                <td style="padding: 12px; white-space: nowrap;">
                                    <span
                                        style="
                                            display: inline-block;
                                            padding: 3px 10px;
                                            border-radius: 999px;
                                            background: #fef3c7;
                                            color: #92400e;
                                        ">
                                        منتظر اقدام شما
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 20px;">
                {{ $tasks->links() }}
            </div>
        @else
            <div style="padding: 40px 16px; text-align: center;">
                <strong>درخواستی منتظر اقدام شما نیست.</strong>

                <p style="margin-top: 8px; color: #64748b;">
                    درخواست‌های ارجاع‌شده به شما در این بخش نمایش داده می‌شوند.
                </p>
            </div>
        @endif
    </section>
</div>
