@php
    $task = $editable ? null : $revision->tasks->firstWhere('step', $step);
    $planned = $editable ? null : collect($revision->approval_plan ?? [])->firstWhere('step', $step);
@endphp
@if ($task !== null)
    <div>نام: {{ $task->actor_name ?? ($planned['assignee_name'] ?? ($task->assignee?->name ?? '—')) }}</div>
    @if ($task->status === 'approved' && filled($task->actor_signature_path))
        <img src="{{ route('tender-waivers.tasks.signature', ['revisionId' => $revision->id, 'taskId' => $task->id]) }}"
             alt="امضای ثبت‌شدهٔ {{ $task->actor_name }}" class="tw-signature-image">
    @else
        <div class="tw-signature-placeholder">{{ $task->status === 'approved' ? 'تأیید ثبت شده؛ تصویر امضا ثبت نشده است.' : 'محل امضا ـ تأیید نشده' }}</div>
    @endif
    <div class="tw-muted">وضعیت: {{ $taskStatusLabels[$task->status] ?? $task->status }}</div>
    @if ($task->acted_at)
        <div class="tw-muted">تاریخ اقدام: <span dir="ltr">{{ $task->acted_at->format('Y-m-d H:i') }}</span></div>
    @endif
    @if (filled($task->comment))
        <div class="tw-read-value">{{ $task->comment }}</div>
    @endif
@else
    <div class="tw-signature-placeholder">هنوز تأیید نشده</div>
@endif
