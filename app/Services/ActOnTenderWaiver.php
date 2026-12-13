<?php

namespace App\Services;

use App\Models\TenderWaiver;
use App\Models\TenderWaiverEvent;
use App\Models\TenderWaiverRevision;
use App\Models\TenderWaiverTask;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ActOnTenderWaiver
{
    public function __construct(
        private readonly TenderWaiverSignatureSnapshot $signatures,
    ) {
    }

    public function handle(
        int $taskId,
        User $actor,
        string $action,
        ?string $comment = null,
    ): void {
        $comment = trim($comment ?? '');

        Validator::make(
            [
                'action' => $action,
                'comment' => $comment,
            ],
            [
                'action' => [
                    'required',
                    'in:approve,return,reject',
                ],
                'comment' => [
                    'nullable',
                    'string',
                    'max:5000',
                    'required_if:action,return,reject',
                ],
            ],
            [
                'action.in' => 'عملیات انتخاب‌شده معتبر نیست.',
                'comment.required_if' =>
                    'برای برگشت یا رد درخواست، توضیح الزامی است.',
                'comment.max' =>
                    'توضیح نباید بیشتر از ۵۰۰۰ نویسه باشد.',
            ]
        )->validate();

        DB::transaction(function () use (
            $taskId,
            $actor,
            $action,
            $comment
        ) {
            /*
             * این خواندن‌ها فقط برای یافتن درخواست مادر هستند.
             * اعتبارسنجی نهایی پس از گرفتن قفل انجام می‌شود.
             */
            $taskReference = TenderWaiverTask::query()
                ->findOrFail($taskId);

            abort_unless(
                (int) $taskReference->assignee_id === (int) $actor->getKey(),
                403,
                'این وظیفه به شما ارجاع نشده است.'
            );

            $revisionReference = TenderWaiverRevision::query()
                ->findOrFail($taskReference->revision_id);

            /*
             * ابتدا درخواست مادر قفل می‌شود تا اقدامات
             * هم‌زمان روی همین درخواست سریالی شوند.
             */
            $waiver = TenderWaiver::query()
                ->lockForUpdate()
                ->findOrFail($revisionReference->tender_waiver_id);

            $task = TenderWaiverTask::query()
                ->lockForUpdate()
                ->findOrFail($taskId);

            $revision = TenderWaiverRevision::query()
                ->findOrFail($task->revision_id);

            abort_unless(
                (int) $task->assignee_id === (int) $actor->getKey(),
                403,
                'این وظیفه به شما ارجاع نشده است.'
            );

            if ((int) $revision->tender_waiver_id !== (int) $waiver->id) {
                $this->fail('ارتباط وظیفه با درخواست معتبر نیست.');
            }

            if ((int) $revision->version !== (int) $waiver->current_version) {
                $this->fail(
                    'این وظیفه مربوط به نسخه قبلی درخواست است.'
                );
            }

            if ($waiver->status !== 'submitted') {
                $this->fail(
                    'درخواست در وضعیت قابل بررسی نیست. '
                    . 'لطفاً صفحه را تازه‌سازی کنید.'
                );
            }

            if ($task->status !== 'pending') {
                $this->fail(
                    'این وظیفه قبلاً تعیین تکلیف شده '
                    . 'یا هنوز نوبت اقدام آن نرسیده است.'
                );
            }

            $hasUnapprovedPreviousTask = TenderWaiverTask::query()
                ->where('revision_id', $revision->id)
                ->where('position', '<', $task->position)
                ->where('status', '!=', 'approved')
                ->exists();

            if ($hasUnapprovedPreviousTask) {
                $this->fail(
                    'تمام مراحل قبلی درخواست هنوز تأیید نشده‌اند.'
                );
            }

            /*
             * مرحله بعد پیش از ثبت اقدام بررسی می‌شود.
             * برای برگشت و رد، نیازی به فعال‌کردن مرحله بعد نیست.
             */
            $nextTask = null;

            if ($action === 'approve') {
                $nextTask = TenderWaiverTask::query()
                    ->where('revision_id', $revision->id)
                    ->where('position', '>', $task->position)
                    ->orderBy('position')
                    ->lockForUpdate()
                    ->first();

                if ($nextTask !== null && $nextTask->status !== 'waiting') {
                    $this->fail(
                        'وضعیت مرحله بعد معتبر نیست؛ '
                        . 'با مدیر سامانه تماس بگیرید.'
                    );
                }

                if ($nextTask === null && $task->step !== 'ceo') {
                    $this->fail(
                        'برنامه گردش ناقص است؛ '
                        . 'مرحله پایانی مدیرعامل پیدا نشد.'
                    );
                }
            }

            /*
             * نام کاربر از دیتابیس خوانده می‌شود.
             * امضا فقط برای تأیید الزامی است.
             */
            $signer = User::query()
                ->lockForUpdate()
                ->findOrFail($actor->getKey());

            $actorName = (string) $signer->name;

            $signaturePath = $action === 'approve'
                ? $this->signatures->capture($signer)
                : null;

            $actedAt = now();

            $taskStatus = match ($action) {
                'approve' => 'approved',
                'return' => 'returned',
                'reject' => 'rejected',
            };

            /*
             * مسیر ذخیره‌شده متعلق به نسخه مستقل تصویر است،
             * نه فایل قابل‌تغییر امضای پروفایل.
             */
            $task->actor_signature_path = $signaturePath;
            $task->status = $taskStatus;
            $task->acted_by = $signer->getKey();
            $task->actor_name = $actorName;
            $task->comment = $comment !== '' ? $comment : null;
            $task->acted_at = $actedAt;
            $task->save();

            if ($action === 'approve') {
                if ($nextTask !== null) {
                    $nextTask->status = 'pending';
                    $nextTask->save();
                } else {
                    /*
                     * تأیید مدیرعامل پایان اخذ مجوز است.
                     * اقدام مالی هنوز در این سرویس پیاده نشده است.
                     */
                    $waiver->status = 'approved';
                    $waiver->completed_at = null;
                }
            } else {
                /*
                 * فقط وظایف انجام‌نشده لغو می‌شوند.
                 * تأییدها، امضاها و تاریخچه قبلی باقی می‌مانند.
                 */
                TenderWaiverTask::query()
                    ->where('revision_id', $revision->id)
                    ->whereIn('status', ['waiting', 'pending'])
                    ->update([
                        'status' => 'cancelled',
                        'updated_at' => $actedAt,
                    ]);

                if ($action === 'return') {
                    /*
                     * ارسال مجدد، نسخه جدید خواهد ساخت.
                     * نسخه فعلی و امضاهای آن تغییر نمی‌کنند.
                     */
                    $waiver->status = 'draft';
                    $waiver->completed_at = null;
                } else {
                    $waiver->status = 'rejected';
                    $waiver->completed_at = $actedAt;
                }
            }

            $waiver->save();

            $event = new TenderWaiverEvent();
            $event->tender_waiver_id = $waiver->id;
            $event->revision_id = $revision->id;
            $event->actor_id = $signer->getKey();
            $event->actor_name = $actorName;
            $event->action = $taskStatus;
            $event->comment = $comment !== '' ? $comment : null;

            $event->metadata = [
                'task_id' => $task->id,
                'step' => $task->step,
                'position' => $task->position,
                'version' => $revision->version,
                'next_task_id' => $nextTask?->id,
                'next_step' => $nextTask?->step,
                'waiver_status' => $waiver->status,
            ];

            $event->save();
        }, 3);
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages([
            'workflow' => $message,
        ]);
    }
}
