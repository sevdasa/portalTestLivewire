<?php

namespace App\Livewire;

use App\Models\Announcement;
use App\Support\JalaliDate;
use Livewire\Attributes\Locked;
use Livewire\Component;

final class SidebarNotices extends Component
{
    #[Locked]
    public int $visibleCount = 3;

    public function loadMore(): void
    {
        abort_unless(auth()->check(), 403);
        $this->visibleCount += 3;
    }

    public function render()
    {
        abort_unless(auth()->check(), 403);

        $rows = Announcement::published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit($this->visibleCount + 1)
            ->get(['id', 'title', 'body', 'published_at']);

        $newSince = now()->subDays(2);
        $notices = $rows->take($this->visibleCount)->map(fn(Announcement $notice) => [
            'id' => $notice->id,
            'title' => $notice->title,
            'body' => $notice->body,
            'date' => class_exists(JalaliDate::class) && class_exists(\IntlDateFormatter::class)
                ? JalaliDate::format($notice->published_at)
                : $notice->published_at->format('Y/m/d'),
            'new' => $notice->published_at->gte($newSince),
        ]);

        return view('livewire.sidebar-notices', [
            'notices' => $notices,
            'hasMore' => $rows->count() > $this->visibleCount,
        ]);
    }
    #[\Livewire\Attributes\On('announcements-updated')]
    public function refreshNotices(): void {}
}
