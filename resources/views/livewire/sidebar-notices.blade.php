<section class="sidebar-notices" aria-labelledby="sidebar-notices-heading">
    <header class="sidebar-section-heading">
        <h2 id="sidebar-notices-heading">اطلاعیه‌ها</h2>
    </header>

    <div class="sidebar-notices-list">
        @forelse ($notices as $notice)
            <article class="sidebar-notice" wire:key="sidebar-notice-{{ $notice['id'] }}">
                <details class="sidebar-notice-details">
                    <summary class="sidebar-notice-title">
                        {{ $notice['title'] }}
                    </summary>

                    <div class="sidebar-notice-description">
                        <div style="white-space: pre-line">{{ $notice['body'] }}</div>
                    </div>
                </details>

                <div class="sidebar-notice-meta">
                    <span class="sidebar-notice-new">
                        {{ $notice['new'] ? 'جدید' : '' }}
                    </span>

                    <span class="sidebar-notice-date">
                        {{ $notice['date'] }}
                    </span>
                </div>
            </article>
        @empty
            <p class="sidebar-notice-description">اطلاعیهٔ فعالی وجود ندارد.</p>
        @endforelse
    </div>

    @if ($hasMore)
        <button type="button" class="sidebar-notices-more" wire:click="loadMore"
            wire:loading.attr="disabled" wire:target="loadMore">
            <span wire:loading.remove wire:target="loadMore">اطلاعیه‌های بیشتر</span>
            <span wire:loading wire:target="loadMore">در حال بارگذاری…</span>
        </button>
    @endif
</section>
