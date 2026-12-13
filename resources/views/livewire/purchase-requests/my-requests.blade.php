<div class="purchase-page">
    <header class="inbox-heading">
        <h1>درخواست‌های من</h1>
    </header>

    <p class="page-intro">
        وضعیت درخواست‌های خرید و مراحل رسیدگی به آن‌ها را مشاهده کنید.
    </p>

    @forelse ($requests as $purchase)
        <article
            class="page-panel"
            wire:key="my-request-{{ $purchase->id }}"
            aria-labelledby="request-title-{{ $purchase->id }}"
        >
            <header class="page-panel-header">
                <h2 id="request-title-{{ $purchase->id }}">
                    درخواست شمارهٔ {{ $purchase->id }}
                    ـ {{ $purchase->title }}
                </h2>

                <span class="inbox-status">
                    {{ $purchase->status_label }}
                </span>
            </header>

            <div class="page-panel-body">
                <dl class="inbox-meta">
                    <div>
                        <dt>تاریخ ثبت:</dt>
                        <dd>
                            <bdi dir="ltr">
                                {{ $purchase->created_at?->format('Y-m-d H:i') ?? '—' }}
                            </bdi>
                        </dd>
                    </div>

                    <div>
                        <dt>تاریخ موردنیاز:</dt>
                        <dd>
                            @if ($purchase->required_date)
                                <bdi dir="ltr">
                                    {{ $purchase->required_date->format('Y-m-d') }}
                                </bdi>
                            @else
                                تعیین نشده
                            @endif
                        </dd>
                    </div>
                </dl>

                @if ($purchase->description)
                    <p class="inbox-description">{{ $purchase->description }}</p>
                @endif

                @if (in_array($purchase->status, ['draft', 'returned'], true))
                    <div class="page-actions">
                        <a
                            class="page-button primary"
                            href="{{ route('purchase-requests.edit', [
                                'requestId' => $purchase->id,
                            ]) }}"
                            wire:navigate
                        >
                            ویرایش و ارسال درخواست
                        </a>
                    </div>
                @endif
            </div>

            <details
                class="page-details"
                wire:key="request-details-{{ $purchase->id }}"
            >
                <summary>مشاهدهٔ اقلام و گردش درخواست</summary>

                <div class="page-details-body">
                    <section aria-labelledby="items-heading-{{ $purchase->id }}">
                        <h3
                            class="inbox-section-title"
                            id="items-heading-{{ $purchase->id }}"
                        >
                            اقلام درخواست
                        </h3>

                        <div
                            class="inbox-table-scroll"
                            role="region"
                            aria-label="اقلام درخواست شمارهٔ {{ $purchase->id }}"
                            tabindex="0"
                        >
                            <table class="inbox-table">
                                <thead>
                                    <tr>
                                        <th scope="col" class="number-column">
                                            ردیف
                                        </th>
                                        <th scope="col">نام کالا یا خدمت</th>
                                        <th scope="col" class="quantity-column">
                                            مقدار
                                        </th>
                                        <th scope="col" class="unit-column">
                                            واحد
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($purchase->items as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ $item->unit }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="muted">
                                                قلمی برای این درخواست ثبت نشده است.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section aria-labelledby="workflow-heading-{{ $purchase->id }}">
                        <h3
                            class="inbox-section-title"
                            id="workflow-heading-{{ $purchase->id }}"
                        >
                            مراحل رسیدگی
                        </h3>

                        @forelse ($purchase->tasks as $task)
                            <div
                                @class([
                                    'page-workflow-item',
                                    'is-pending' => $task->status === 'pending',
                                ])
                                wire:key="request-{{ $purchase->id }}-task-{{ $task->id }}"
                            >
                                <div class="page-workflow-top">
                                    <strong>
                                        {{ match ($task->step) {
                                            'manager_approval' => 'تأیید مدیر',
                                            'purchasing' => 'اقدام خرید',
                                            default => 'نامشخص',
                                        } }}
                                    </strong>

                                    <span class="inbox-status">
                                        {{ match ($task->status) {
                                            'pending' => 'در انتظار اقدام',
                                            'approved' => 'تأیید شد',
                                            'rejected' => 'رد شد',
                                            'returned' => 'برای اصلاح برگشت داده شد',
                                            'completed' => 'تکمیل شد',
                                            'unfulfillable' => 'عدم امکان خرید',
                                            default => 'نامشخص',
                                        } }}
                                    </span>
                                </div>

                                <p class="page-small">
                                    مسئول رسیدگی:
                                    {{ $task->assignee?->name ?? 'نامشخص' }}
                                </p>

                                @if ($task->comment)
                                    <p class="page-workflow-comment">{{ $task->comment }}</p>
                                @endif

                                @if ($task->acted_at)
                                    <p class="page-small">
                                        زمان اقدام:
                                        <bdi dir="ltr">
                                            {{ $task->acted_at->format('Y-m-d H:i') }}
                                        </bdi>
                                    </p>
                                @endif
                            </div>
                        @empty
                            <p class="page-small">
                                درخواست هنوز وارد گردش تأیید نشده است.
                            </p>
                        @endforelse
                    </section>
                </div>
            </details>
        </article>
    @empty
        <div class="inbox-empty">
            <h2 class="page-empty-title">
                هنوز درخواستی ثبت نکرده‌اید
            </h2>

            <p class="page-empty-text">
                برای شروع، از منوی سمت راست «ثبت درخواست» را انتخاب کنید.
            </p>
        </div>
    @endforelse

    @if ($requests->hasPages())
        <div class="inbox-pagination">
            {{ $requests->links() }}
        </div>
    @endif
</div>
