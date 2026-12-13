<div class="purchase-page">
    <header class="inbox-heading">
        <h1>اعلان‌های من</h1>
    </header>

    <div class="page-summary">
        <span>اعلان‌های خوانده‌نشده:</span>
        <strong class="page-count">{{ $unreadCount }}</strong>
    </div>

    @forelse ($alerts as $alert)
        <section
            class="page-panel"
            wire:key="purchase-alert-{{ $alert->id }}"
            aria-labelledby="alert-title-{{ $alert->id }}"
        >
            <header class="page-panel-header">
                <h2 id="alert-title-{{ $alert->id }}">
                    @if ($alert->purchase_request_id)
                        درخواست شمارهٔ {{ $alert->purchase_request_id }}
                    @else
                        اعلان سامانه
                    @endif
                </h2>

                <span class="inbox-status">
                    {{ $alert->read_at === null ? 'جدید' : 'خوانده‌شده' }}
                </span>
            </header>

            <div class="page-panel-body">
                <p class="page-message">
                    @if ($alert->read_at === null)
                        <strong>{{ $alert->message }}</strong>
                    @else
                        {{ $alert->message }}
                    @endif
                </p>

                <p class="page-small">
                    زمان اعلان:
                    <bdi dir="ltr">
                        {{ $alert->created_at?->format('Y-m-d H:i') ?? '—' }}
                    </bdi>
                </p>

                @if ($alert->read_at === null)
                    <div class="page-actions">
                        <button
                            type="button"
                            class="secondary"
                            wire:click="markAsRead({{ $alert->id }})"
                            wire:loading.attr="disabled"
                        >
                            خواندم
                        </button>
                    </div>
                @else
                    <p class="page-small">
                        خوانده‌شده در:
                        <bdi dir="ltr">
                            {{ $alert->read_at->format('Y-m-d H:i') }}
                        </bdi>
                    </p>
                @endif
            </div>
        </section>
    @empty
        <div class="inbox-empty" role="status">
            هنوز اعلانی ندارید.
        </div>
    @endforelse

    @if ($alerts->hasPages())
        <div class="inbox-pagination">
            {{ $alerts->links() }}
        </div>
    @endif
</div>
