@if ($revision)
    @php
        $roles = [
            'manager' => 'مدیر واحد',
            'deputy' => 'معاون',
            'hr' => 'مدیر منابع انسانی',
            'hr_preapproval' => 'تأیید اولیهٔ مدیر منابع انسانی',
            'ticket' => 'کارشناس ثبت بلیت',
            'hr_manager' => 'امضای حکم توسط مدیر منابع انسانی',
            'ceo' => 'مدیرعامل',
        ];
        $statuses = [
            'pending' => 'در انتظار اقدام',
            'waiting' => 'هنوز نوبت این مرحله نرسیده',
            'approved' => 'تأیید شده',
            'returned' => 'برگشت برای اصلاح',
            'rejected' => 'رد شده',
            'cancelled' => 'لغو شده',
        ];
        $currentTask = $revision->tasks->firstWhere('status', 'pending');
        $hasDecisionReason = static fn ($query) => $query
            ->whereIn('status', ['returned', 'rejected'])
            ->whereNotNull('comment');
        $previousDecisions = $mission->revisions()
            ->where('version', '<', $revision->version)
            ->whereHas('tasks', $hasDecisionReason)
            ->with(['tasks' => $hasDecisionReason])
            ->orderByDesc('version')
            ->get();
    @endphp

    <section aria-labelledby="mission-tracking-heading">
        <h2 id="mission-tracking-heading">پیگیری درخواست</h2>

        @if ($mission->status === 'submitted' && $currentTask)
            <p>در انتظار اقدام <strong>{{ $currentTask->assignee_name }}</strong> ({{ $roles[$currentTask->step] ?? $currentTask->step }}).</p>
        @elseif ($mission->status === 'hr_pending')
            <p>در انتظار صدور حکم توسط <strong>{{ $revision->hr_name }}</strong>.</p>
        @elseif ($mission->status === 'issued')
            <p>حکم صادر شده و در انتظار ثبت دریافت توسط درخواست‌دهنده است.</p>
        @elseif ($mission->status === 'completed')
            <p>دریافت حکم ثبت شده است.</p>
        @elseif ($mission->status === 'draft')
            <p>در انتظار ارسال دوباره توسط درخواست‌دهنده است. مراحل زیر مربوط به آخرین نسخهٔ ارسالی‌اند.</p>
        @elseif ($mission->status === 'rejected')
            <p>درخواست رد شده است.</p>
        @endif

        <ol>
            @foreach ($revision->tasks as $task)
                <li>
                    <strong>{{ $roles[$task->step] ?? $task->step }}</strong>:
                    {{ $task->assignee_name }} — {{ $statuses[$task->status] ?? $task->status }}
                    @if (in_array($task->status, ['returned', 'rejected'], true) && filled($task->comment))
                        <div style="margin:6px 0 12px;padding:8px 12px;background:#fff7ed;border-inline-start:3px solid #c2410c">
                            <strong>{{ $task->status === 'returned' ? 'دلیل برگشت:' : 'دلیل رد:' }}</strong>
                            <div style="white-space:pre-wrap;overflow-wrap:anywhere">{{ $task->comment }}</div>
                        </div>
                    @endif
                </li>
            @endforeach
        </ol>

        @if ($previousDecisions->isNotEmpty())
            <h3>سابقهٔ برگشت و رد در نسخه‌های قبلی</h3>
            @foreach ($previousDecisions as $previousRevision)
                <h4>نسخهٔ {{ $previousRevision->version }}</h4>
                <ul>
                    @foreach ($previousRevision->tasks as $previousTask)
                        <li>
                            <strong>{{ $roles[$previousTask->step] ?? $previousTask->step }}</strong>:
                            {{ $previousTask->actor_name ?: $previousTask->assignee_name }}
                            — {{ $statuses[$previousTask->status] }}
                            @if ($previousTask->acted_at)
                                <small>({{ $previousTask->acted_at->format('Y-m-d H:i') }})</small>
                            @endif
                            <div style="white-space:pre-wrap;overflow-wrap:anywhere">{{ $previousTask->comment }}</div>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        @endif
    </section>
@endif
