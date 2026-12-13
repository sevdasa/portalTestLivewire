<?php

namespace App\Livewire\Missions;

use App\Models\MissionRequest;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Show extends Component
{
    #[Locked]
    public int $missionId;

    public function mount(MissionRequest $mission): void
    {
        $this->authorizeView($mission);

        $this->missionId = $mission->id;
    }


    public function render()
    {
        $mission = MissionRequest::query()
            ->with('requester')
            ->findOrFail($this->missionId);

        $this->authorizeView($mission);

        $revision = $mission->revisions()
            ->with('tasks')
            ->where('version', $mission->current_version)
            ->first();


        $data = $mission->status === 'draft'
            ? ($mission->draft_data ?? [])
            : ($revision?->form_data ?? []);

        return view('livewire.missions.show', [
            'mission' => $mission,
            'data' => $data,
            'revision' => $revision,
        ])->layout('components.layouts.purchase', [
            'title' => 'نمایش درخواست مأموریت',
        ]);
    }

    private function authorizeView(MissionRequest $mission): void
    {
        $userId = auth()->id();

        abort_if($userId === null, 403);

        if ((int) $mission->requester_id === (int) $userId) {
            return;
        }

        $revision = $mission->revisions()
            ->where('version', $mission->current_version)
            ->first();

        abort_if($revision === null, 403);

        $canReview = $mission->status === 'submitted'
            && $revision->tasks()
            ->where('assignee_id', $userId)
            ->where('status', 'pending')
            ->exists();

        $canIssue = $mission->status === 'hr_pending'
            && (int) $revision->hr_id === (int) $userId;

        abort_unless($canReview || $canIssue, 403);
    }
}
