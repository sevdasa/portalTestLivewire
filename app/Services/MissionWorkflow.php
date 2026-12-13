<?php

namespace App\Services;

use App\Models\MissionCity;
use App\Models\MissionRequest;
use App\Models\MissionRevision;
use App\Models\MissionTask;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MissionWorkflow
{
    public function __construct(private readonly MissionSignatureSnapshot $signatures) {}

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['workflow' => $message]);
    }

    public function submit(int $missionId, User $actor): void
    {
        DB::transaction(function () use ($missionId, $actor) {
            $mission = MissionRequest::query()->lockForUpdate()->findOrFail($missionId);
            abort_unless((int) $mission->requester_id === (int) $actor->id, 403);
            if ($mission->status !== 'draft') {
                $this->fail('این درخواست قبلاً ارسال شده است.');
            }

            $data = $mission->draft_data ?? [];
            $required = [
                'variant' => 'نسخه فرم', 'personnel_number' => 'شماره پرسنلی',
                'addressed_to' => 'مدیریت مخاطب', 'subject' => 'موضوع مأموریت',
                'province_id' => 'استان مقصد', 'city_id' => 'شهر مقصد',
                'duration_days' => 'مدت مأموریت', 'departure_date' => 'تاریخ رفت',
                'return_date' => 'تاریخ برگشت', 'departure_period' => 'زمان حرکت رفت',
                'return_period' => 'زمان حرکت برگشت', 'departure_transport' => 'وسیله رفت',
                'return_transport' => 'وسیله برگشت', 'accommodation' => 'محل اسکان',
                'needs_advance' => 'وضعیت تنخواه', 'national_id' => 'کد ملی',
                'birth_date' => 'تاریخ تولد', 'mobile' => 'تلفن همراه',
            ];
            foreach ($required as $key => $label) {
                if (blank($data[$key] ?? null)) {
                    $this->fail("تکمیل «{$label}» برای ارسال الزامی است.");
                }
            }
            if (! in_array($data['variant'], ['QN', 'BKH'], true)) {
                $this->fail('نسخه فرم معتبر نیست.');
            }
            foreach (['departure_transport', 'return_transport', 'accommodation'] as $key) {
                if ($data[$key] === 'other' && blank($data[$key.'_other'] ?? null)) {
                    $this->fail('توضیحات گزینهٔ «سایر» را تکمیل کنید.');
                }
            }
            $amount = (string) ($data['advance_amount'] ?? '');
            if ((string) $data['needs_advance'] === '1' && (! ctype_digit($amount) || (int) $amount < 1)) {
                $this->fail('مبلغ تنخواه باید عدد صحیح بزرگ‌تر از صفر باشد.');
            }
            foreach (['departure_date', 'return_date', 'birth_date'] as $key) {
                $this->validateJalaliDate((string) $data[$key]);
            }
            if (strcmp($data['return_date'], $data['departure_date']) < 0) {
                $this->fail('تاریخ برگشت نمی‌تواند قبل از رفت باشد.');
            }
            $city = MissionCity::query()->with('province')->where('is_active', true)
                ->where('province_id', $data['province_id'])
                ->whereHas('province', fn ($query) => $query->where('is_active', true))
                ->find($data['city_id']);
            if (! $city) {
                $this->fail('استان یا شهر مقصد معتبر نیست.');
            }
            $data['destination'] = $city->name;
            $data['destination_province'] = $city->province->name;

            $requester = User::query()->lockForUpdate()->findOrFail($actor->id);
            $settings = DB::table('mission_settings')->where('variant', $data['variant'])->lockForUpdate()->first();
            if (! $settings) {
                $this->fail('مسئولان این نسخه هنوز تنظیم نشده‌اند.');
            }
            $isSenior = DB::table('mission_senior_users')->where('user_id', $requester->id)->exists();
            $steps = ['manager' => $requester->manager_id];
            if ($data['variant'] === 'QN') {
                $steps['deputy'] = $settings->deputy_id;
            }
            if ($isSenior) {
                $steps['ceo'] = $settings->ceo_id;
            } else {
                $steps['hr_preapproval'] = $settings->hr_manager_id ?? null;
            }
            $steps['ticket'] = $settings->hr_id;
            $steps['hr_manager'] = $settings->hr_manager_id ?? null;
            $labels = [
                'manager' => 'مدیر مستقیم', 'deputy' => 'معاون', 'ceo' => 'مدیرعامل',
                'hr_preapproval' => 'تأیید اولیهٔ مدیر منابع انسانی',
                'ticket' => 'کارشناس ثبت بلیت', 'hr_manager' => 'مدیر منابع انسانی',
            ];
            $plan = [];
            foreach ($steps as $step => $userId) {
                $assignee = $userId ? User::query()->find($userId) : null;
                if (! $assignee) {
                    $this->fail("مسئول «{$labels[$step]}» تعیین نشده یا موجود نیست.");
                }
                if ((int) $assignee->id === (int) $requester->id) {
                    $this->fail('درخواست‌دهنده نمی‌تواند درخواست خودش را تأیید کند؛ مسئولان را اصلاح کنید.');
                }
                $plan[$step] = ['step' => $step, 'assignee_id' => $assignee->id, 'assignee_name' => $assignee->name];
            }
            $version = (int) $mission->current_version + 1;
            $revision = MissionRevision::query()->create([
                'mission_request_id' => $mission->id,
                'version' => $version,
                'variant' => $data['variant'],
                'is_senior' => $isSenior,
                'form_data' => $data,
                'approval_plan' => array_values($plan),
                'requester_name' => $requester->name,
                'requester_signature_path' => $this->signatures->capture($requester),
                'hr_id' => $plan['ticket']['assignee_id'],
                'hr_name' => $plan['ticket']['assignee_name'],
                'submitted_at' => now(),
            ]);
            foreach (array_values($plan) as $index => $entry) {
                MissionTask::query()->create($entry + [
                    'mission_revision_id' => $revision->id,
                    'position' => $index + 1,
                    'status' => $index === 0 ? 'pending' : 'waiting',
                ]);
            }
            $mission->attachments()->whereNull('submitted_version')->update(['submitted_version' => $version]);
            $mission->forceFill(['draft_data' => $data, 'status' => 'submitted', 'current_version' => $version])->save();
            $this->event($mission, $revision, $requester, 'submitted');
        }, 3);
    }

    public function act(int $taskId, User $actor, string $action, ?string $comment = null, array $travel = []): void
    {
        $validated = validator(['action' => $action, 'comment' => $comment], [
            'action' => ['required', 'in:approve,return,reject'],
            'comment' => ['required_if:action,return,reject', 'nullable', 'string', 'max:4000'],
        ], [], ['comment' => 'توضیح'])->validate();

        DB::transaction(function () use ($taskId, $actor, $action, $validated, $travel) {
            $reference = MissionTask::query()->with('revision')->findOrFail($taskId);
            $mission = MissionRequest::query()->lockForUpdate()->findOrFail($reference->revision->mission_request_id);
            $revision = $mission->revisions()->findOrFail($reference->mission_revision_id);
            $task = $revision->tasks()->lockForUpdate()->findOrFail($taskId);
            abort_unless((int) $task->assignee_id === (int) $actor->id, 403);
            if ($mission->status !== 'submitted' || (int) $mission->current_version !== (int) $revision->version || $task->status !== 'pending') {
                $this->fail('این مرحله دیگر قابل اقدام نیست؛ صفحه را تازه کنید.');
            }
            if ($revision->tasks()->where('position', '<', $task->position)->where('status', '!=', 'approved')->exists()) {
                $this->fail('مراحل قبلی هنوز تأیید نشده‌اند.');
            }

            $next = null;
            $travelData = null;
            if ($action === 'approve') {
                // رابطه tasks() خودش بر اساس position مرتب است.
                $next = $revision->tasks()->where('position', '>', $task->position)->lockForUpdate()->first();
                if ($next && $next->status !== 'waiting') {
                    $this->fail('وضعیت مرحله بعد معتبر نیست.');
                }
                if ($task->step === 'ticket') {
                    if ($next?->step !== 'hr_manager') {
                        $this->fail('مرحله بعد از ثبت بلیت باید مدیر منابع انسانی باشد.');
                    }
                    $travelData = $this->validateTravel($travel);
                }
                if ($task->step === 'hr_manager' && ($next || ! $revision->tasks()->where('step', 'ticket')->where('status', 'approved')->exists() || empty($revision->travel_data))) {
                    $this->fail('صدور حکم فقط پس از ثبت و امضای مرحلهٔ بلیت و در آخرین مرحله ممکن است.');
                }
            }

            $signer = User::query()->lockForUpdate()->findOrFail($actor->id);
            $status = match ($action) {
                'approve' => 'approved', 'return' => 'returned', 'reject' => 'rejected',
            };
            $signature = $action === 'approve' ? $this->signatures->capture($signer) : null;
            $task->forceFill([
                'status' => $status, 'actor_name' => $signer->name, 'signature_path' => $signature,
                'comment' => $validated['comment'] ?? null, 'acted_at' => now(),
            ])->save();

            if ($action === 'approve') {
                if ($travelData !== null) {
                    $revision->forceFill(['travel_data' => $travelData])->save();
                }
                if ($next) {
                    $next->forceFill(['status' => 'pending'])->save();
                } elseif ($task->step === 'hr_manager') {
                    $revision->forceFill([
                        'issuer_name' => $signer->name,
                        'issuer_signature_path' => $signature,
                        'issued_at' => now(),
                    ])->save();
                    $mission->status = 'issued';
                } else {
                    // گردش قدیمی که مرحله hr_manager ندارد.
                    $mission->status = 'hr_pending';
                }
            } else {
                $revision->tasks()->whereIn('status', ['pending', 'waiting'])->update([
                    'status' => 'cancelled', 'updated_at' => now(),
                ]);
                $mission->status = $action === 'return' ? 'draft' : 'rejected';
            }
            $mission->save();
            $this->event($mission, $revision, $signer, $status, $validated['comment'] ?? null);
            if ($action === 'approve' && $task->step === 'hr_manager') {
                $this->event($mission, $revision, $signer, 'issued');
            }
        }, 3);
    }

    public function receive(int $missionId, int $revisionId, User $actor): void
    {
        DB::transaction(function () use ($missionId, $revisionId, $actor) {
            $mission = MissionRequest::query()->lockForUpdate()->findOrFail($missionId);
            abort_unless((int) $mission->requester_id === (int) $actor->id, 403);
            $revision = $mission->revisions()->findOrFail($revisionId);
            if ((int) $mission->current_version !== (int) $revision->version || $mission->status !== 'issued' || $revision->received_at) {
                $this->fail('این نسخه در انتظار ثبت رسید نیست؛ صفحه را تازه کنید.');
            }
            $signer = User::query()->lockForUpdate()->findOrFail($actor->id);
            $revision->forceFill([
                'receipt_signature_path' => $this->signatures->capture($signer),
                'received_at' => now(),
            ])->save();
            $mission->forceFill(['status' => 'completed'])->save();
            $this->event($mission, $revision, $signer, 'received');
        }, 3);
    }

    private function validateTravel(array $travel): array
    {
        $input = ['travel' => $travel];
        $data = validator($input, [
            'travel.mode' => ['required', 'in:ticket,no_ticket'],
            'travel.notes' => ['nullable', 'string', 'max:2000'],
        ])->validate()['travel'];

        if ($data['mode'] === 'no_ticket') {
            return $data;
        }

        $rules = [];
        foreach (['outbound', 'inbound'] as $leg) {
            $key = "travel.{$leg}";
            $values = $travel[$leg] ?? null;
            if ($leg === 'inbound' && ($values === null || (is_array($values) && ! array_filter($values, fn ($value) => filled($value))))) {
                continue;
            }
            $rules[$key] = ['required', 'array:date,time,origin,destination,ticket,company'];
            $rules[$key.'.date'] = ['required', 'string', 'regex:~^1[2345][0-9]{2}/(0[1-9]|1[0-2])/(0[1-9]|[12][0-9]|3[01])$~'];
            $rules[$key.'.time'] = ['required', 'date_format:H:i'];
            foreach (['origin' => 120, 'destination' => 120, 'ticket' => 100, 'company' => 150] as $field => $max) {
                $rules[$key.'.'.$field] = ['required', 'string', 'max:'.$max];
            }
        }
        $legs = validator($input, $rules)->validate()['travel'];
        foreach ($legs as $leg => $fields) {
            $this->validateJalaliDate($fields['date'], "travel.{$leg}.date");
        }
        return $data + $legs;
    }

    private function validateJalaliDate(string $value, string $errorKey = 'workflow'): void
    {
        if (! preg_match('~^(1[2345][0-9]{2})/(0[1-9]|1[0-2])/(0[1-9]|[12][0-9]|3[01])$~', $value, $parts)) {
            throw ValidationException::withMessages([$errorKey => 'تاریخ شمسی باید مانند 1405/08/25 باشد.']);
        }
        $year = (int) $parts[1];
        $month = (int) $parts[2];
        $day = (int) $parts[3];
        $breaks = [-61, 9, 38, 199, 426, 686, 756, 818, 1111, 1181, 1210, 1635, 2060, 2097, 2192, 2262, 2324, 2394, 2456, 3178];
        $previous = $breaks[0];
        foreach (array_slice($breaks, 1) as $break) {
            $jump = $break - $previous;
            if ($year < $break) {
                break;
            }
            $previous = $break;
        }
        $n = $year - $previous;
        if ($jump - $n < 6) {
            $n = $n - $jump + intdiv($jump + 4, 33) * 33;
        }
        $leap = (($n + 1) % 33 - 1) % 4;
        $maxDay = $month <= 6 ? 31 : ($month <= 11 ? 30 : ($leap === 0 ? 30 : 29));
        if ($day > $maxDay) {
            throw ValidationException::withMessages([$errorKey => 'روز تاریخ شمسی معتبر نیست.']);
        }
    }

    private function event(MissionRequest $mission, MissionRevision $revision, User $actor, string $action, ?string $comment = null): void
    {
        DB::table('mission_events')->insert([
            'mission_request_id' => $mission->id,
            'mission_revision_id' => $revision->id,
            'actor_id' => $actor->id,
            'actor_name' => $actor->name,
            'action' => $action,
            'comment' => $comment,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
