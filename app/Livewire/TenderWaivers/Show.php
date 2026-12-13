<?php

namespace App\Livewire\TenderWaivers;

use App\Models\TenderWaiverRevision;
use App\Services\ActOnTenderWaiver;
use App\Services\TenderWaiverRevisionAccess;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Show extends Component
{
    #[Locked]
    public int $revisionId;

    public string $comment = '';

    public function mount(int $revisionId): void
    {
        $this->revisionId = $revisionId;

        $this->authorizedRevision();
    }

    private function authorizedRevision(): TenderWaiverRevision
    {
        abort_unless(Auth::check(), 403);

        $revision = TenderWaiverRevision::query()
            ->with('waiver.requester')
            ->findOrFail($this->revisionId);

        app(TenderWaiverRevisionAccess::class)->authorize(
            $revision,
            Auth::user()
        );

        return $revision;
    }

    public function decide(string $action): void
    {
        $this->resetValidation();

        $revision = $this->authorizedRevision();

        /*
         * شناسه وظیفه را از مرورگر نمی‌گیریم.
         * وظیفه قابل اقدام از پایگاه داده پیدا می‌شود.
         */
        $task = $revision->tasks()
            ->where('assignee_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if ($task === null) {
            $this->addError(
                'workflow',
                'وظیفه فعالی برای اقدام شما وجود ندارد.'
            );

            return;
        }

        app(ActOnTenderWaiver::class)->handle(
            (int) $task->id,
            Auth::user(),
            $action,
            $this->comment
        );

        $this->reset('comment');

        session()->flash(
            'status',
            match ($action) {
                'approve' => 'تأیید شما ثبت شد.',
                'return' => 'درخواست برای اصلاح به درخواست‌کننده برگشت داده شد.',
                'reject' => 'رد درخواست ثبت شد.',
                default => 'عملیات ثبت شد.',
            }
        );
    }

    public function render()
    {
        $revision = $this->authorizedRevision();

        $revision->load([
            'tasks.assignee',

            /*
             * پیوست حذف نرم‌شده نیز باید در نسخه ارسالی
             * قابل مشاهده بماند؛ فایل فیزیکی نباید پاک شود.
             */
            'attachments' => fn ($query) => $query
                ->withTrashed()
                ->orderBy('tender_waiver_attachments.id'),

            'events' => fn ($query) => $query
                ->orderBy('created_at')
                ->orderBy('id'),
        ]);

        $waiver = $revision->waiver;

        $currentTask = $revision->tasks->first(
            fn ($task) =>
                (int) $task->assignee_id === (int) Auth::id()
                && $task->status === 'pending'
        );

        $canAct = $waiver->status === 'submitted'
            && (int) $waiver->current_version === (int) $revision->version
            && $currentTask !== null;

        return view('livewire.tender-waivers.show', [
            'revision' => $revision,
            'waiver' => $waiver,
            'form' => $revision->form_data ?? [],
            'canAct' => $canAct,
        ])
            ->layout('components.layouts.purchase')
            ->title('مشاهده درخواست ترک تشریفات');
    }
}
