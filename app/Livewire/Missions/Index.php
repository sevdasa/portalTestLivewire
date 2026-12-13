<?php

namespace App\Livewire\Missions;

use App\Models\MissionRequest;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        abort_unless(auth()->check(), 403);

        $search = trim($this->search);

        $missions = MissionRequest::query()
            ->where('requester_id', auth()->id())
            ->when($search !== '', function ($query) use ($search) {
                // فعلاً جست‌وجو بر اساس شماره درخواست؛
                // جست‌وجوی موضوع بعداً با ستون مستقل اضافه می‌شود.
                if (ctype_digit($search)) {
                    $query->where('id', $search);
                } else {
                    $query->whereRaw('1 = 0');
                }
            })
            ->latest('id')
            ->paginate(15);

        return view('livewire.missions.index', [
            'missions' => $missions,
        ])->layout('components.layouts.purchase', [
            'title' => 'درخواست‌های مأموریت',
        ]);
    }
}
