<?php

namespace App\Livewire\News;

use Livewire\Component;

class Show extends Component
{
    public function render()
    {
        return view('livewire.news.show')
            ->layout('components.layouts.purchase', [
                'title' => 'صفحهٔ خبر | پرتال داخلی',
            ]);
    }
}
