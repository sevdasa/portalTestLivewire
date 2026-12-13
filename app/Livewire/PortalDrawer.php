<?php

namespace App\Livewire;

use App\Support\PortalDrawerMenu;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class PortalDrawer extends Component
{
    public function render(): View
    {
        $user = auth()->user();

        return view('livewire.portal-drawer', [
            'portalDrawerGroups' => $user
                ? app(PortalDrawerMenu::class)->groups($user)
                : [],
        ]);
    }
}
