<?php

namespace App\Livewire\TenderWaivers;

use App\Models\TenderWaiverTask;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Inbox extends Component
{
    use WithPagination;

    public function render()
    {
        abort_unless(Auth::check(), 403);

        $tasks = TenderWaiverTask::query()
            ->where('assignee_id', Auth::id())
            ->where('status', 'pending')
            ->whereHas('revision.waiver', function ($query) {
                $query->where('status', 'submitted')
                    ->whereColumn(
                        'tender_waivers.current_version',
                        'tender_waiver_revisions.version'
                    );
            })
            ->with([
                'revision.waiver.requester',
            ])
            ->orderBy('created_at')
            ->orderBy('id')
            ->paginate(15);

        return view('livewire.tender-waivers.inbox', [
            'tasks' => $tasks,
        ])
            ->layout('components.layouts.purchase')
            ->title('کارتابل تأیید ترک تشریفات');
    }
}
