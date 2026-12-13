<?php

namespace App\Livewire\Missions;

use App\Models\MissionTask;
use App\Services\MissionWorkflow;
use Livewire\Component;
use Livewire\WithPagination;

class Inbox extends Component
{
    use WithPagination;

    public array $comments = [];
    public array $travel = [];

    public function act(int $taskId, string $action): void
    {
        $this->perform($taskId, $action);
    }

    public function saveTicket(int $taskId): void
    {
        abort_unless(auth()->check(), 403);

        MissionTask::query()
            ->where('assignee_id', auth()->id())
            ->where('step', 'ticket')
            ->where('status', 'pending')
            ->findOrFail($taskId);

        $travel = $this->validate([
            "travel.{$taskId}" => ['required', 'array'],
        ], [], ["travel.{$taskId}" => 'اطلاعات بلیت'])['travel'][$taskId];

        $this->perform($taskId, 'approve', $travel);
    }

    private function perform(int $taskId, string $action, array $travel = []): void
    {
        abort_unless(auth()->check(), 403);

        app(MissionWorkflow::class)->act(
            taskId: $taskId,
            actor: auth()->user(),
            action: $action,
            comment: $this->comments[$taskId] ?? null,
            travel: $travel,
        );

        unset($this->comments[$taskId], $this->travel[$taskId]);
        $this->resetValidation();
        $this->resetPage();

        session()->flash('inbox_status', $travel === []
            ? 'اقدام شما ثبت شد.'
            : 'اطلاعات بلیت و امضا ثبت شد؛ درخواست به مدیر منابع انسانی ارسال شد.');
    }

    public function render()
    {
        abort_unless(auth()->check(), 403);
        $issuedMissions = \App\Models\MissionRequest::query()
            ->where('requester_id', auth()->id())
            ->where('status', 'issued')
            ->latest('id')
            ->paginate(15, ['*'], 'issuedPage');

        $tasks = MissionTask::query()
            ->with('revision.mission')
            ->where('assignee_id', auth()->id())
            ->where('status', 'pending')
            ->whereHas('revision.mission', fn($query) => $query->where('status', 'submitted'))
            ->oldest('id')
            ->paginate(15);

        return view('livewire.missions.inbox', ['tasks' => $tasks,'issuedMissions'=>$issuedMissions])
            ->layout('components.layouts.purchase', ['title' => 'کارتابل مأموریت']);
    }
}
