<?php

namespace App\Livewire\PurchaseRequests;

use App\Models\PurchaseRequest;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class MyRequests extends Component
{
    use WithPagination;

    public function render()
    {
        abort_unless(Auth::check(), 401);

        $requests = PurchaseRequest::query()
            ->where('requester_id', Auth::id())
            ->with([
                'items',
                'tasks' => fn ($query) => $query->orderBy('id'),
                'tasks.assignee',
            ])
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.purchase-requests.my-requests', [
            'requests' => $requests,
        ])->layout('components.layouts.purchase');
    }
}
