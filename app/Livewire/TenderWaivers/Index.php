<?php

namespace App\Livewire\TenderWaivers;

use App\Models\TenderWaiver;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use App\Services\SubmitTenderWaiver;
use App\Models\TenderWaiverRevision;

class Index extends Component
{
    use WithPagination;
    public function submit(int $waiverId): void
    {
        abort_unless(Auth::check(), 403);

        $this->resetValidation();

        app(SubmitTenderWaiver::class)->handle(
            $waiverId,
            Auth::user()
        );

        session()->flash(
            'status',
            "درخواست شماره {$waiverId} برای تأیید مدیر مستقیم ارسال شد."
        );
    }

    public function render()
    {
        abort_unless(Auth::check(), 403);

        $waivers = TenderWaiver::query()
            ->where('requester_id', Auth::id())
            ->orderByDesc('id')
            ->paginate(15);

        $versionByWaiver = $waivers->getCollection()
            ->filter(fn($waiver) => (int) $waiver->current_version > 0)
            ->mapWithKeys(fn($waiver) => [
                (int) $waiver->id => (int) $waiver->current_version,
            ]);

        $currentRevisions = collect();

        if ($versionByWaiver->isNotEmpty()) {
            $currentRevisions = TenderWaiverRevision::query()
                ->where(function ($query) use ($versionByWaiver) {
                    foreach ($versionByWaiver as $waiverId => $version) {
                        $query->orWhere(function ($pair) use ($waiverId, $version) {
                            $pair->where('tender_waiver_id', $waiverId)
                                ->where('version', $version);
                        });
                    }
                })
                ->with('tasks.assignee')
                ->get()
                ->keyBy('tender_waiver_id');
        }

        return view('livewire.tender-waivers.index', [
            'waivers' => $waivers,
            'currentRevisions' => $currentRevisions,
        ])
            ->layout('components.layouts.purchase')
            ->title('درخواست‌های ترک تشریفات من');
    }
}
