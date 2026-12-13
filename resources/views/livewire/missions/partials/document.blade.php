@php
    $variant = $data['variant'] ?? 'QN';

    $periods = [
        'morning' => 'صبح',
        'noon' => 'ظهر',
        'evening' => 'عصر',
        'night' => 'شب',
    ];

    $transports = [
        'plane' => 'هواپیما',
        'train' => 'قطار',
        'bus' => 'اتوبوس',
        'agency' => 'آژانس',
        'personal' => 'ماشین شخصی',
        'other' => 'سایر',
    ];

    $accommodations = [
        'camp' => 'کمپ',
        'hotel' => 'هتل',
        'other' => 'سایر',
    ];
@endphp

<article class="mission-paper" dir="rtl">
    <header class="document-header">
        <div>
            <strong>درخواست مأموریت</strong>
            <div>نسخه {{ $variant }}</div>
        </div>

        <div class="document-meta">
            <div>شماره درخواست: {{ $mission->id }}</div>
            <div>
                {{ $variant === 'QN' ? 'QN-0000-QLN-AD-FM-001-00' : 'BKH-0000-BKC-AD-FM-001-00' }}
            </div>
        </div>
    </header>

    <div class="draft-notice">
        @if ($mission->status === 'draft')
            پیش‌نویس — فاقد اعتبار ابلاغ و تأیید
        @else
            نسخهٔ ارسالی {{ $revision?->version }}
            ـ
            {{ match ($mission->status) {
                'submitted' => 'در حال تأیید — هنوز ابلاغ نشده',
                'hr_pending' => 'تأییدها تکمیل شده — در انتظار صدور حکم',
                'rejected' => 'رد شده — فاقد اعتبار ابلاغ',
                'issued' => 'ابلاغ شده',
                'completed' => 'دریافت حکم ثبت شده',
                default => $mission->status,
            } }}
        @endif
    </div>

    <table class="document-table">
        <tbody>
            <tr>
                <th class="section-label">درخواست مأموریت</th>
                <td>
                    <p>
                        معاونت / مدیریت محترم
                        <strong>{{ $data['addressed_to'] ?? '................' }}</strong>
                    </p>

                    <p>
                        با سلام، خواهشمند است در خصوص اعزام به مأموریت
                        اینجانب
                        <strong>{{ $mission->requester?->name }}</strong>
                        به شماره پرسنلی
                        <strong>{{ $data['personnel_number'] ?? '................' }}</strong>
                        به شرح ذیل دستور لازم را مبذول فرمایید.
                    </p>

                    <div class="signature-placeholder">
                        <span> امضای درخواست‌ کننده</span>

                        <div class="signature-placeholder">
                            @if ($revision?->requester_signature_path)
                                <img class="mission-requester-signature-image"
                                    src="{{ route('missions.requester-signature', [
                                        'revisionId' => $revision->id,
                                    ]) }}"
                                    alt="امضای درخواست‌کننده">
                            @else
                                <span>امضای درخواست‌کننده در این نسخه ثبت نشده است.</span>
                            @endif
                        </div>
                    </div>
                </td>
            </tr>

            <tr>
                <th class="section-label">مشخصات مأموریت</th>
                <td>
                    <p class="preserve-lines">
                        <strong>موضوع مأموریت:</strong>
                        {{ $data['subject'] ?? '—' }}
                    </p>

                    <div class="document-grid">
                        <div>
                            <strong>شهر مقصد:</strong>
                            {{ $data['destination'] ?? '—' }}
                        </div>

                        <div>
                            <strong>مدت مأموریت:</strong>
                            {{ $data['duration_days'] ?? '—' }} روز
                        </div>

                        <div>
                            <strong>تاریخ رفت:</strong>
                            {{ $data['departure_date'] ?? '—' }}
                        </div>

                        @php
                            $departure = $data['departure_period'] ?? '';
                            $departureDisplay = $data['departure_time'] ?? '';
                            if ($departureDisplay === '') {
                                $departureDisplay = $periods[$departure] ?? ($departure !== '' ? $departure : '—');
                            }
                        @endphp
                        <div>
                            <strong>زمان حرکت رفت:</strong>
                            {{ $departureDisplay }}
                        </div>


                        <div>
                            <strong>تاریخ برگشت:</strong>
                            {{ $data['return_date'] ?? '—' }}
                        </div>

                        @php
                            $return = $data['return_period'] ?? '';
                            $returnDisplay = $data['return_time'] ?? '';
                            if ($returnDisplay === '') {
                                $returnDisplay = $periods[$return] ?? ($return !== '' ? $return : '—');
                            }
                        @endphp
                        <div>
                            <strong>زمان حرکت برگشت:</strong>
                            {{ $returnDisplay }}
                        </div>


                    </div>

                    <p>
                        <strong>وسیله نقلیه رفت:</strong>
                        {{ $transports[$data['departure_transport'] ?? ''] ?? '—' }}

                        @if (($data['departure_transport'] ?? '') === 'other')
                            ـ {{ $data['departure_transport_other'] ?? '' }}
                        @endif
                    </p>

                    <p>
                        <strong>وسیله نقلیه برگشت:</strong>
                        {{ $transports[$data['return_transport'] ?? ''] ?? '—' }}

                        @if (($data['return_transport'] ?? '') === 'other')
                            ـ {{ $data['return_transport_other'] ?? '' }}
                        @endif
                    </p>

                    <p>
                        <strong>محل اسکان:</strong>
                        {{ $accommodations[$data['accommodation'] ?? ''] ?? '—' }}

                        @if (($data['accommodation'] ?? '') === 'other')
                            ـ {{ $data['accommodation_other'] ?? '' }}
                        @endif
                    </p>

                    <p>
                        <strong>نیاز به تنخواه:</strong>
                        {{ match ((string) ($data['needs_advance'] ?? '')) {
                            '1' => 'دارد',
                            '0' => 'ندارد',
                            default => '—',
                        } }}

                        <span style="margin-right: 20px;">
                            مبلغ:
                            {{ $data['advance_amount'] ?? '—' }}
                            ریال
                        </span>
                    </p>
                </td>
            </tr>

            <tr>
                <th class="section-label">اطلاعات هویتی</th>
                <td>
                    <div class="document-grid">
                        <div>
                            شماره ملی: {{ $data['national_id'] ?? '—' }}
                        </div>
                        <div>
                            تاریخ تولد: {{ $data['birth_date'] ?? '—' }}
                        </div>
                        <div>
                            تلفن همراه: {{ $data['mobile'] ?? '—' }}
                        </div>
                    </div>
                </td>
            </tr>

            <tr>
                <td colspan="2">
                    @include('livewire.missions.partials.approval-signatures', [
                        'revision' => $revision,
                    ])
                </td>
            </tr>


            @include('livewire.missions.partials.ticket-document-row')


            <tr>
                <th class="section-label">ابلاغ حکم مأموریت</th>
                <td>
                    <p>
                        {{ $mission->requester?->honorific }} {{ $mission->requester?->name }}
                    </p>

                    <p>
                        بدین‌وسیله حکم مأموریت جنابعالی به شرح اطلاعات فوق
                        به شما ابلاغ می‌گردد. لطفاً پس از بازگشت از مأموریت،
                        گزارش مأموریت و همچنین لاشه بلیت استفاده‌شده را
                        طی ۲ روز کاری به منابع انسانی تحویل نمایید.
                    </p>

                    <div class="signature-placeholder">
                        مدیر منابع انسانی
                        @php
                            $issuerTask = $revision?->tasks
                                ?->where('step', 'hr_manager')
                                ->firstWhere('status', 'approved');
                        @endphp

                        @if ($issuerTask)
                            <div>{{ $issuerTask->actor_name ?: $issuerTask->assignee_name }}</div>

                            @if ($issuerTask->signature_path && \Illuminate\Support\Facades\Route::has('missions.signature'))
                                <img src="{{ route('missions.signature', [
                                    'revisionId' => $revision->id,
                                    'kind' => 'task',
                                    'taskId' => $issuerTask->id,
                                ]) }}"
                                    alt="امضای نهایی مدیر منابع انسانی"
                                    style="display:block; max-width:160px; max-height:64px; object-fit:contain;">
                            @else
                                <small>تصویر امضای نهایی در دسترس نیست.</small>
                            @endif
                        @endif

                    </div>
                </td>
            </tr>

            <tr>
                <th class="section-label">رسید ابلاغ مأموریت</th>
                <td>
                    <p>
                        بدین‌وسیله اینجانب {{ $mission->requester?->name }}
                        اعلام می‌نمایم که در تاریخ ................
                        حکم مأموریت خود را دریافت و متعهد به حضور به‌موقع
                        در محل مأموریت می‌باشم.
                    </p>

                    <div class="signature-placeholder">
                        امضای مأمور

                        @include('livewire.missions.partials.receipt-signature')
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</article>
