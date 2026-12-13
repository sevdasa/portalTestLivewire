<?php

namespace App\Livewire\PurchaseRequests;

use App\Models\PurchaseAlert;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Alerts extends Component
{
    use WithPagination;

    public function markAsRead(int $alertId): void
    {
        abort_unless(Auth::check(), 401);

        // کاربر فقط اجازه دارد اعلان خودش را خوانده‌شده کند.
        $alert = PurchaseAlert::query()
            ->where('user_id', Auth::id())
            ->findOrFail($alertId);

        if ($alert->read_at === null) {
            $alert->read_at = now();
            $alert->save();
        }
    }

    public function render()
    {
        abort_unless(Auth::check(), 401);

        $alerts = PurchaseAlert::query()
            ->where('user_id', Auth::id())
            ->orderByDesc('id')
            ->paginate(10);

        $unreadCount = PurchaseAlert::query()
            ->where('user_id', Auth::id())
            ->whereNull('read_at')
            ->count();

        return view('livewire.purchase-requests.alerts', [
            'alerts' => $alerts,
            'unreadCount' => $unreadCount,
        ])->layout('components.layouts.purchase');
    }
}
