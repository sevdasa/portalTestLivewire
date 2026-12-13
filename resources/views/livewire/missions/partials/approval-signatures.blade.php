@if ($revision)
    @php
        $approvalRoles = [
            'manager' => 'مدیر واحد',
            'deputy' => 'معاونت مربوطه',
            'hr' => 'مدیر منابع انسانی',
            'hr_preapproval' => 'تأیید اولیهٔ مدیر منابع انسانی',
            'ticket' => 'کارشناس ثبت بلیت',
            'hr_manager' => 'امضای حکم توسط مدیر منابع انسانی',
            'ceo' => 'مدیرعامل',
        ];
        $approvalStatuses = [
            'pending' => 'در انتظار اقدام',
            'waiting' => 'در انتظار نوبت',
            'approved' => 'تأیید شده',
            'returned' => 'برگشت برای اصلاح',
            'rejected' => 'رد شده',
            'cancelled' => 'لغو شده',
        ];
    @endphp
    <div class="approval-grid">
        @foreach ($revision->tasks->whereNotIn('step', ['ticket', 'hr_manager']) as $approval)
            <div>
                <strong>{{ $approvalRoles[$approval->step] ?? $approval->step }}</strong><br>
                {{ $approval->actor_name ?: $approval->assignee_name }}<br>
                @if ($approval->status === 'approved' && $approval->signature_path && \Illuminate\Support\Facades\Route::has('missions.signature'))
                    <img
                        src="{{ route('missions.signature', ['revisionId' => $revision->id, 'kind' => 'task', 'taskId' => $approval->id]) }}"
                        alt="امضای {{ $approval->actor_name ?: $approval->assignee_name }}"
                        style="display:block; width:auto; height:auto; max-width:min(100%, 160px); max-height:64px; margin:4px auto; object-fit:contain;"
                    >
                @elseif ($approval->status === 'approved' && $approval->signature_path)
                    <small>نمایش تصویر امضا در دسترس نیست.</small><br>
                @endif
                <small>{{ $approvalStatuses[$approval->status] ?? $approval->status }}</small>
                @if ($approval->acted_at)
                    <small dir="ltr">{{ $approval->acted_at->format('Y-m-d H:i') }}</small>
                @endif
            </div>
        @endforeach
    </div>
@endif
