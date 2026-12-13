<?php

namespace App\Livewire\News;

use App\Models\News;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function render()
    {
        $items = News::published()
            ->with(['author', 'category'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12);

        return view('livewire.news.index', [
            'items' => $items,
        ])->layout('components.layouts.purchase', [
            'title' => 'اخبار پرتال',
        ]);
    }
}
