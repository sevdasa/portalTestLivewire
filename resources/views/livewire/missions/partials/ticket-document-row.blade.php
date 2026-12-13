@php
    $travelDetails = $revision?->travel_data ?? [];
    $ticketTask = $revision?->tasks->firstWhere('step', 'ticket');
    $ticketFields = ['date' => 'تاریخ بلیت', 'time' => 'ساعت حرکت', 'origin' => 'مبدأ', 'destination' => 'مقصد', 'ticket' => 'شماره بلیت', 'company' => 'شرکت مسافرتی'];
@endphp
<tr>
    <th class="section-label">تکمیل توسط منابع انسانی</th>
    <td>
        @if (($travelDetails['mode'] ?? null) === 'no_ticket')
            <p>نیاز به بلیت ندارد.</p>
        @else
            @foreach (['outbound' => 'رفت', 'inbound' => 'برگشت'] as $leg => $title)
                @if (!$loop->first)<hr>@endif
                <div class="document-grid">
                    @foreach ($ticketFields as $key => $label)
                        <div>{{ $label }}{{ $key === 'date' ? ' '.$title : '' }}: {{ $travelDetails[$leg][$key] ?? '................' }}</div>
                    @endforeach
                </div>
            @endforeach
        @endif
        <p>ملاحظات: {{ $travelDetails['notes'] ?? '................' }}</p>
        <div class="signature-placeholder">
            نام و امضای مسئول ثبت بلیت
            @if ($ticketTask?->status === 'approved')
                <div>{{ $ticketTask->actor_name ?: $ticketTask->assignee_name }}</div>
                @if ($ticketTask->signature_path && \Illuminate\Support\Facades\Route::has('missions.signature'))
                    <img class="mission-requester-signature-image" alt="امضای مسئول ثبت بلیت"
                         src="{{ route('missions.signature', ['revisionId' => $revision->id, 'kind' => 'task', 'taskId' => $ticketTask->id]) }}">
                @endif
            @endif
        </div>
    </td>
</tr>
