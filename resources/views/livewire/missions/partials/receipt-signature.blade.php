@if ($revision?->received_at)
    <div>تاریخ دریافت: <span dir="ltr">{{ $revision->received_at->format('Y/m/d H:i') }}</span></div>
    @if ($revision->receipt_signature_path && \Illuminate\Support\Facades\Route::has('missions.receipt-signature'))
        <img src="{{ route('missions.receipt-signature', ['revisionId' => $revision->id]) }}"
             alt="امضای مأمور در رسید ابلاغ"
             style="display:block; max-width:160px; max-height:64px; object-fit:contain;">
    @endif
@endif
