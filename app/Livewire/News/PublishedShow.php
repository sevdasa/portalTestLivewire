<?php

namespace App\Livewire\News;

use App\Models\News;
use Livewire\Attributes\Locked;
use Livewire\Component;

class PublishedShow extends Component
{
    #[Locked]
    public int $newsId;

    public function mount(int $news): void
    {
        $this->newsId = $news;
    }

    public function render()
    {
        $news = News::published()
            ->with(['author', 'category'])
            ->findOrFail($this->newsId);

        $related = collect();

        if ($news->category_id !== null) {
            $related = News::published()
                ->where('category_id', $news->category_id)
                ->where('id', '<>', $news->id)
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(4)
                ->get();
        }

        return view('livewire.news.published-show', [
            'news' => $news,
            'related' => $related,
        ])->layout('components.layouts.purchase', [
            'title' => $news->title . ' | پرتال داخلی',
        ]);
    }
}
