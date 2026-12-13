<?php

namespace App\Services;

use App\Models\TenderWaiver;
use App\Models\TenderWaiverEvent;
use App\Models\TenderWaiverRevision;
use App\Models\TenderWaiverRevisionFile;
use App\Models\TenderWaiverTask;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SubmitTenderWaiver
{
    public function __construct(
        private readonly TenderWaiverApprovers $approvers,
        private readonly TenderWaiverSignatureSnapshot $signatures,
    ) {}


    public function handle(int $waiverId, User $requester): void
    {
        DB::transaction(function () use ($waiverId, $requester) {
            $waiver = TenderWaiver::query()
                ->where('requester_id', $requester->getKey())
                ->lockForUpdate()
                ->findOrFail($waiverId);

            if ($waiver->status !== 'draft') {
                throw ValidationException::withMessages([
                    'workflow' =>
                    'این درخواست دیگر پیش‌نویس نیست و قابل ارسال مجدد نیست.',
                ]);
            }

            $form = $waiver->draft_data ?? [];

            /*
             * قوانین ارسال از قوانین ذخیره پیش‌نویس جدا هستند.
             * فعلاً موضوع، واحد، حداقل یک دلیل و گزارش توجیهی
             * برای ارسال الزامی هستند.
             */
            Validator::make(
                [
                    'title' => $waiver->title,
                    'unit' => $form['unit'] ?? null,
                    'reasons' => $form['reasons'] ?? [],
                    'report' => $form['report'] ?? null,
                    'review_result' => $form['review_result'] ?? null,
                    'supplier' => $form['supplier'] ?? null,
                    'amount' => $form['amount'] ?? null,
                    'terms' => $form['terms'] ?? null,
                ],
                [
                    'title' => ['required', 'string', 'max:255'],
                    'unit' => ['required', 'string', 'max:255'],

                    'reasons' => ['required', 'array', 'min:1', 'max:3'],
                    'reasons.*' => [
                        'required',
                        'string',
                        'distinct',
                        'in:continuity,technical,other',
                    ],

                    'report' => ['required', 'string', 'max:20000'],
                    'review_result' => ['nullable', 'string', 'max:20000'],
                    'supplier' => ['nullable', 'string', 'max:255'],
                    'amount' => ['nullable', 'regex:/^[0-9]{1,18}$/'],
                    'terms' => ['nullable', 'string', 'max:20000'],
                ],
                [
                    'required' =>
                    'برای ارسال درخواست، تکمیل «:attribute» الزامی است.',
                    'reasons.min' =>
                    'برای ارسال درخواست، حداقل یک دلیل انتخاب کنید.',
                    'amount.regex' =>
                    'مبلغ باید یک عدد صحیح با حداکثر ۱۸ رقم باشد.',
                ],
                [
                    'title' => 'موضوع',
                    'unit' => 'واحد درخواست‌کننده',
                    'reasons' => 'دلایل پیشنهاد',
                    'reasons.*' => 'دلیل پیشنهاد',
                    'report' => 'گزارش توجیهی',
                    'review_result' => 'نتیجه بررسی‌ها',
                    'supplier' => 'طرف معامله',
                    'amount' => 'مبلغ پیشنهادی',
                    'terms' => 'سایر شرایط',
                ]
            )->validate();

            // تأییدکنندگان فقط از تنظیمات سمت سرور خوانده می‌شوند.
            $plan = $this->approvers->resolve($requester);
            // اطلاعات امضا از نمونه تازه و قفل‌شده کاربر خوانده می‌شود.
            $signer = User::query()
                ->lockForUpdate()
                ->findOrFail($requester->getKey());

            $requesterSignaturePath = $this->signatures->capture($signer);


            $submittedAt = now();
            $version = (int) $waiver->current_version + 1;

            $revision = new TenderWaiverRevision();
            $revision->tender_waiver_id = $waiver->id;
            $revision->version = $version;
            $revision->submitted_by = $signer->getKey();
            $revision->requester_name = (string) $signer->name;
            $revision->requester_signature_path = $requesterSignaturePath;
            $revision->title = $waiver->title;
            $revision->form_data = $form;
            $revision->approval_plan = $plan;
            $revision->submitted_at = $submittedAt;
            $revision->save();

            // ثبت مجموعه دقیق پیوست‌های همین نسخه؛ بدون کپی فایل.
            $attachmentIds = $waiver->attachments()
                ->orderBy('id')
                ->pluck('id');

            foreach ($attachmentIds as $attachmentId) {
                $file = new TenderWaiverRevisionFile();
                $file->revision_id = $revision->id;
                $file->attachment_id = $attachmentId;
                $file->save();
            }

            foreach ($plan as $index => $step) {
                $task = new TenderWaiverTask();
                $task->revision_id = $revision->id;
                $task->assignee_id = $step['assignee_id'];
                $task->step = $step['step'];
                $task->position = $step['position'];
                $task->status = $index === 0 ? 'pending' : 'waiting';
                $task->save();
            }

            $waiver->status = 'submitted';
            $waiver->current_version = $version;
            $waiver->submitted_at = $submittedAt;
            $waiver->completed_at = null;
            $waiver->save();

            $event = new TenderWaiverEvent();
            $event->tender_waiver_id = $waiver->id;
            $event->revision_id = $revision->id;
            $event->actor_id = $requester->getKey();
            $event->actor_name = (string) $signer->name;
            $event->action = 'submitted';
            $event->metadata = [
                'version' => $version,
                'attachment_count' => $attachmentIds->count(),
            ];
            $event->save();
        });
    }
}
