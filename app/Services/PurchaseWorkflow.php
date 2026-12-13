<?php

namespace App\Services;

use App\Models\PurchaseAlert;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestEvent;
use App\Models\PurchaseTask;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseWorkflow
{
    public function submit(int $requestId, User $actor): void
    {
        DB::transaction(function () use ($requestId, $actor) {
            $request = PurchaseRequest::query()
                ->lockForUpdate()
                ->findOrFail($requestId);

            abort_unless(
                (int) $request->requester_id === (int) $actor->id,
                403
            );

            $this->ensure(
                in_array($request->status, [
                    PurchaseRequest::STATUS_DRAFT,
                    PurchaseRequest::STATUS_RETURNED,
                ], true),
                'این درخواست در وضعیت قابل ارسال نیست.'
            );

            $this->ensure(
                $request->items()->exists(),
                'درخواست باید حداقل یک قلم کالا داشته باشد.'
            );

            // مدیر از رکورد به‌روز کاربر خوانده می‌شود، نه ورودی فرم.
            $user = User::query()->findOrFail($actor->id);

            $manager = $user->manager_id
                ? User::query()->find($user->manager_id)
                : null;

            $this->ensure(
                $manager !== null,
                'مدیر مستقیم شما مشخص نیست؛ ابتدا اطلاعات AD باید همگام شود.'
            );

            $this->ensure(
                (int) $manager->id !== (int) $user->id,
                'کاربر نمی‌تواند مدیر تأییدکنندهٔ خودش باشد.'
            );

            $this->ensure(
                ! $request->tasks()
                    ->where('status', PurchaseTask::STATUS_PENDING)
                    ->exists(),
                'این درخواست از قبل یک کار فعال دارد.'
            );

            $request->status = PurchaseRequest::STATUS_PENDING_MANAGER;
            $request->submitted_at = now();
            $request->save();

            $this->createTask(
                $request,
                $manager,
                PurchaseTask::STEP_MANAGER_APPROVAL
            );

            $this->recordEvent(
                $request,
                $actor,
                'submitted',
                null,
                $manager
            );

            $this->notify(
                $manager,
                $request,
                "درخواست خرید شماره {$request->id} منتظر تأیید شماست."
            );
        });
    }

    public function decide(
        int $taskId,
        User $actor,
        string $decision,
        ?string $comment = null,
        ?int $purchaseOfficerId = null
    ): void {
        $comment = trim($comment ?? '');

        $this->ensure(
            in_array($decision, ['approve', 'reject', 'return'], true),
            'عملیات معتبر نیست.'
        );

        $this->ensure(
            mb_strlen($comment) <= 5000,
            'توضیحات نباید بیشتر از ۵۰۰۰ کاراکتر باشد.'
        );

        $this->ensure(
            $decision === 'approve' || $comment !== '',
            'برای رد یا بازگشت درخواست، توضیح وارد کنید.'
        );

        DB::transaction(function () use (
            $taskId,
            $actor,
            $decision,
            $comment,
            $purchaseOfficerId
        ) {
            [$request, $task] = $this->lockTask($taskId, $actor);

            $this->ensure(
                $task->step === PurchaseTask::STEP_MANAGER_APPROVAL
                    && $request->status === PurchaseRequest::STATUS_PENDING_MANAGER,
                'این کار در مرحلهٔ تأیید مدیر نیست.'
            );

            $this->ensure(
                (int) $request->requester_id !== (int) $actor->id,
                'تأیید درخواست خودتان مجاز نیست.'
            );

            $requester = User::query()
                ->findOrFail($request->requester_id);

            if ($decision === 'approve') {
                // انتخاب از فهرست مسئولان مجاز خرید؛ نه هر کاربر دلخواه
                $officer = User::query()
                    ->where('is_purchase_officer', true)
                    ->find($purchaseOfficerId ?? 0);

                $this->ensure(
                    $officer !== null,
                    'یک مسئول خرید مجاز انتخاب کنید.'
                );

                $this->ensure(
                    (int) $officer->id !== (int) $requester->id,
                    'درخواست‌کننده نمی‌تواند مسئول خرید همین درخواست باشد.'
                );

                $this->finishTask(
                    $task,
                    PurchaseTask::STATUS_APPROVED,
                    $comment
                );

                $request->status =
                    PurchaseRequest::STATUS_PENDING_PURCHASE;
                $request->save();

                $this->createTask(
                    $request,
                    $officer,
                    PurchaseTask::STEP_PURCHASING
                );

                $this->recordEvent(
                    $request,
                    $actor,
                    'manager_approved',
                    $comment,
                    $officer
                );

                $this->notify(
                    $officer,
                    $request,
                    "درخواست شماره {$request->id} برای اقدام خرید به شما ارجاع شد."
                );

                $this->notify(
                    $requester,
                    $request,
                    "درخواست شماره {$request->id} توسط مدیر تأیید شد."
                );

                return;
            }

            $returned = $decision === 'return';

            $this->finishTask(
                $task,
                $returned
                    ? PurchaseTask::STATUS_RETURNED
                    : PurchaseTask::STATUS_REJECTED,
                $comment
            );

            $request->status = $returned
                ? PurchaseRequest::STATUS_RETURNED
                : PurchaseRequest::STATUS_REJECTED;

            $request->save();

            $this->recordEvent(
                $request,
                $actor,
                $returned ? 'returned' : 'rejected',
                $comment,
                $requester
            );

            $message = $returned
                ? "درخواست شماره {$request->id} برای اصلاح به شما برگشت داده شد."
                : "درخواست شماره {$request->id} رد شد.";

            $this->notify($requester, $request, $message);
        });
    }

    public function complete(
        int $taskId,
        User $actor,
        string $comment
    ): void {
        $comment = trim($comment);

        $this->ensure(
            $comment !== '' && mb_strlen($comment) <= 5000,
            'شرح انجام خرید را وارد کنید؛ حداکثر ۵۰۰۰ کاراکتر.'
        );

        DB::transaction(function () use ($taskId, $actor, $comment) {
            [$request, $task] = $this->lockTask($taskId, $actor);

            $this->ensure(
                $task->step === PurchaseTask::STEP_PURCHASING
                    && $request->status === PurchaseRequest::STATUS_PENDING_PURCHASE,
                'این درخواست در مرحلهٔ خرید نیست.'
            );

            $this->ensure(
                User::query()
                    ->whereKey($actor->id)
                    ->where('is_purchase_officer', true)
                    ->exists(),
                'شما دیگر نقش مسئول خرید ندارید.'
            );

            $this->finishTask(
                $task,
                PurchaseTask::STATUS_COMPLETED,
                $comment
            );

            $request->status = PurchaseRequest::STATUS_COMPLETED;
            $request->completed_at = now();
            $request->save();

            $requester = User::query()
                ->findOrFail($request->requester_id);

            $this->recordEvent(
                $request,
                $actor,
                'completed',
                $comment,
                $requester
            );

            $this->notify(
                $requester,
                $request,
                "خرید مربوط به درخواست شماره {$request->id} تکمیل شد."
            );
        });
    }

    public function returnFromPurchase(
        int $taskId,
        User $actor,
        string $comment
    ): void {
        $comment = trim($comment);

        $this->ensure(
            $comment !== '' && mb_strlen($comment) <= 5000,
            'دلیل بازگشت برای اصلاح را وارد کنید؛ حداکثر ۵۰۰۰ کاراکتر.'
        );

        DB::transaction(function () use ($taskId, $actor, $comment) {
            [$request, $task] = $this->lockTask($taskId, $actor);

            $this->ensure(
                $task->step === PurchaseTask::STEP_PURCHASING
                    && $request->status === PurchaseRequest::STATUS_PENDING_PURCHASE,
                'این درخواست در مرحلهٔ خرید نیست.'
            );

            $this->ensure(
                User::query()
                    ->whereKey($actor->id)
                    ->where('is_purchase_officer', true)
                    ->exists(),
                'شما دیگر نقش مسئول خرید ندارید.'
            );

            $this->finishTask(
                $task,
                PurchaseTask::STATUS_RETURNED,
                $comment
            );

            $request->status = PurchaseRequest::STATUS_RETURNED;
            $request->save();

            $requester = User::query()
                ->findOrFail($request->requester_id);

            $this->recordEvent(
                $request,
                $actor,
                'purchase_returned',
                $comment,
                $requester
            );

            $this->notify(
                $requester,
                $request,
                "درخواست شماره {$request->id} توسط مسئول خرید برای اصلاح برگشت داده شد."
            );
        });
    }

    public function markUnfulfillable(
        int $taskId,
        User $actor,
        string $comment
    ): void {
        $comment = trim($comment);

        $this->ensure(
            $comment !== '' && mb_strlen($comment) <= 5000,
            'دلیل عدم امکان خرید را وارد کنید؛ حداکثر ۵۰۰۰ کاراکتر.'
        );

        DB::transaction(function () use ($taskId, $actor, $comment) {
            [$request, $task] = $this->lockTask($taskId, $actor);

            $this->ensure(
                $task->step === PurchaseTask::STEP_PURCHASING
                    && $request->status === PurchaseRequest::STATUS_PENDING_PURCHASE,
                'این درخواست در مرحلهٔ خرید نیست.'
            );

            $this->ensure(
                User::query()
                    ->whereKey($actor->id)
                    ->where('is_purchase_officer', true)
                    ->exists(),
                'شما دیگر نقش مسئول خرید ندارید.'
            );

            $this->finishTask(
                $task,
                PurchaseTask::STATUS_UNFULFILLABLE,
                $comment
            );

            $request->status = PurchaseRequest::STATUS_UNFULFILLABLE;
            $request->save();

            $requester = User::query()
                ->findOrFail($request->requester_id);

            $this->recordEvent(
                $request,
                $actor,
                'purchase_unfulfillable',
                $comment,
                $requester
            );

            $this->notify(
                $requester,
                $request,
                "برای درخواست شماره {$request->id} عدم امکان خرید ثبت شد؛ دلیل را در جزئیات درخواست ببینید."
            );
        });
    }

    private function lockTask(int $taskId, User $actor): array
    {
        $requestId = PurchaseTask::query()
            ->whereKey($taskId)
            ->value('purchase_request_id');

        abort_if($requestId === null, 404);

        // ترتیب قفل‌گذاری در همهٔ عملیات یکسان است.
        $request = PurchaseRequest::query()
            ->lockForUpdate()
            ->findOrFail($requestId);

        $task = PurchaseTask::query()
            ->lockForUpdate()
            ->findOrFail($taskId);

        abort_unless(
            (int) $task->assignee_id === (int) $actor->id,
            403
        );

        $this->ensure(
            $task->status === PurchaseTask::STATUS_PENDING,
            'این کار قبلاً انجام شده است.'
        );

        return [$request, $task];
    }

    private function createTask(
        PurchaseRequest $request,
        User $assignee,
        string $step
    ): void {
        $task = new PurchaseTask();
        $task->purchase_request_id = $request->id;
        $task->assignee_id = $assignee->id;
        $task->step = $step;
        $task->status = PurchaseTask::STATUS_PENDING;
        $task->save();
    }

    private function finishTask(
        PurchaseTask $task,
        string $status,
        string $comment
    ): void {
        $task->status = $status;
        $task->comment = $comment !== '' ? $comment : null;
        $task->acted_at = now();
        $task->save();
    }

    private function recordEvent(
        PurchaseRequest $request,
        User $actor,
        string $action,
        ?string $comment,
        ?User $recipient = null
    ): void {
        $event = new PurchaseRequestEvent();
        $event->purchase_request_id = $request->id;
        $event->actor_id = $actor->id;
        $event->recipient_id = $recipient?->id;
        $event->action = $action;
        $event->comment = $comment !== '' ? $comment : null;
        $event->save();
    }

    private function notify(
        User $user,
        PurchaseRequest $request,
        string $message
    ): void {
        $alert = new PurchaseAlert();
        $alert->user_id = $user->id;
        $alert->purchase_request_id = $request->id;
        $alert->message = $message;
        $alert->save();
    }

    private function ensure(bool $condition, string $message): void
    {
        if (! $condition) {
            throw ValidationException::withMessages([
                'workflow' => $message,
            ]);
        }
    }
}
