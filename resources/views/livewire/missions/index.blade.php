<div class="mission-list" dir="rtl">
    <style>
        .mission-list {
            max-width: 1200px;
            margin: 24px auto;
            padding: 20px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            line-height: 1.9;
        }

        .mission-list .header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .mission-list h1 {
            font-size: 22px;
            font-weight: bold;
        }

        .mission-list .button {
            display: inline-block;
            background: #a52633;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
        }

        .mission-list .search {
            width: 100%;
            max-width: 320px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 10px;
            margin-bottom: 20px;
        }

        .mission-list table {
            width: 100%;
            border-collapse: collapse;
        }

        .mission-list th,
        .mission-list td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: right;
        }

        .mission-list th {
            background: #f8fafc;
        }

        .mission-list .actions {
            display: flex;
            gap: 12px;
            white-space: nowrap;
        }

        .mission-list .actions a {
            color: #a52633;
        }
    </style>

    <div class="header">
        <h1>درخواست‌های مأموریت من</h1>
        @if (session('mission_status'))
            <div role="status" style="background: #dcfce7; color: #166534; padding: 12px; margin-bottom: 16px;">
                {{ session('mission_status') }}
            </div>
        @endif

        <div>
            @if (auth()->user()->can_manage_mission_settings)
                <a href="{{ route('missions.settings') }}" class="button">
                    تنظیمات
                </a>
            @endif

            <a href="{{ route('missions.create') }}" class="button">
                درخواست جدید
            </a>
            <a href="{{ route('missions.inbox') }}" class="button">
                کارتابل تأیید
            </a>

        </div>
    </div>

    <input type="search" class="search" wire:model.live.debounce.400ms="search" placeholder="جست‌وجو با شماره درخواست"
        aria-label="شماره درخواست">

    @php
        $statuses = [
            'draft' => 'پیش‌نویس / نیازمند اصلاح',
            'submitted' => 'در حال تأیید',
            'hr_pending' => 'در انتظار صدور حکم',
            'issued' => 'ابلاغ شده',
            'completed' => 'تکمیل‌شده',
            'rejected' => 'رد شده',
        ];
    @endphp

    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>شماره</th>
                    <th>فرم</th>
                    <th>موضوع</th>
                    <th>مقصد</th>
                    <th>وضعیت</th>
                    <th>عملیات</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($missions as $mission)
                    <tr wire:key="mission-{{ $mission->id }}">
                        <td>{{ $mission->id }}</td>
                        <td>{{ data_get($mission->draft_data, 'variant', '—') }}</td>
                        <td>{{ data_get($mission->draft_data, 'subject') ?: 'بدون موضوع' }}</td>
                        <td>{{ data_get($mission->draft_data, 'destination') ?: '—' }}</td>
                        <td>{{ $statuses[$mission->status] ?? $mission->status }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('missions.show', $mission) }}">
                                    مشاهده / چاپ
                                </a>

                                @if ($mission->status === 'draft')
                                    <a href="{{ route('missions.edit', $mission) }}">
                                        ویرایش
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            درخواستی پیدا نشد.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $missions->links() }}
    </div>
</div>
