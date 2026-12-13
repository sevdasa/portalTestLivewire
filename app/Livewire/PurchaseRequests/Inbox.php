<?php

namespace App\Livewire\PurchaseRequests;

use App\Models\PurchaseTask;
use App\Models\User;
use App\Services\PurchaseWorkflow;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Inbox extends Component
{
    use WithPagination;

    public array $comments = [];

    public array $officerIds = [];

    public function decide(
        int $taskId,
        string $decision,
        PurchaseWorkflow $workflow
    ): void {
        abort_unless(Auth::check(), 401);

        $this->resetValidation();

        $data = validator([
            'comment' => $this->comments[$taskId] ?? null,
            'officer_id' => $this->officerIds[$taskId] ?? null,
        ], [
            'comment' => ['nullable', 'string', 'max:5000'],
            'officer_id' => ['nullable', 'integer'],
        ])->validate();

        $workflow->decide(
            $taskId,
            Auth::user(),
            $decision,
            $data['comment'] ?? null,
            isset($data['officer_id'])
                ? (int) $data['officer_id']
                : null
        );

        unset($this->comments[$taskId], $this->officerIds[$taskId]);

        session()->flash('success', 'تصمیم شما ثبت شد.');
    }

    public function complete(
        int $taskId,
        PurchaseWorkflow $workflow
    ): void {
        abort_unless(Auth::check(), 401);

        $this->resetValidation();

        $data = validator([
            'comment' => $this->comments[$taskId] ?? null,
        ], [
            'comment' => ['required', 'string', 'max:5000'],
        ])->validate();

        $workflow->complete(
            $taskId,
            Auth::user(),
            $data['comment']
        );

        unset($this->comments[$taskId]);

        session()->flash('success', 'تکمیل خرید ثبت شد.');
    }

    public function returnFromPurchase(
        int $taskId,
        PurchaseWorkflow $workflow
    ): void {
        abort_unless(Auth::check(), 401);

        $this->resetValidation();

        $data = validator([
            'comment' => $this->comments[$taskId] ?? null,
        ], [
            'comment' => ['required', 'string', 'max:5000'],
        ])->validate();

        $workflow->returnFromPurchase(
            $taskId,
            Auth::user(),
            $data['comment']
        );

        unset($this->comments[$taskId]);

        session()->flash(
            'success',
            'درخواست توسط مسئول خرید برای اصلاح برگشت داده شد.'
        );
    }

    public function markUnfulfillable(
        int $taskId,
        PurchaseWorkflow $workflow
    ): void {
        abort_unless(Auth::check(), 401);

        $this->resetValidation();

        $data = validator([
            'comment' => $this->comments[$taskId] ?? null,
        ], [
            'comment' => ['required', 'string', 'max:5000'],
        ])->validate();

        $workflow->markUnfulfillable(
            $taskId,
            Auth::user(),
            $data['comment']
        );

        unset($this->comments[$taskId]);

        session()->flash(
            'success',
            'عدم امکان خرید با دلیل ثبت شد و درخواست بسته شد.'
        );
    }

    public function render()
    {
        abort_unless(Auth::check(), 401);

        $tasks = PurchaseTask::query()
            ->where('assignee_id', Auth::id())
            ->where('status', PurchaseTask::STATUS_PENDING)
            ->with([
                'purchaseRequest.requester',
                'purchaseRequest.items',
            ])
            ->orderByDesc('id')
            ->paginate(10);

        $officers = User::query()
            ->where('is_purchase_officer', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('livewire.purchase-requests.inbox', [
            'tasks' => $tasks,
            'officers' => $officers,
        ])->layout('components.layouts.purchase');
    }
}
