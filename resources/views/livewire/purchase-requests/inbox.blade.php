<div class="purchase-inbox" wire:poll.15s>
    <header class="inbox-heading">
        <h1>کارتابل من</h1>
    </header>

    @if (session()->has('success'))
        <div class="success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @forelse ($tasks as $task)
        @php
            $purchase = $task->purchaseRequest;
        @endphp

        <section
            class="inbox-task"
            wire:key="purchase-task-{{ $task->id }}"
            aria-labelledby="task-title-{{ $task->id }}"
        >
            <header class="inbox-task-header">
                <h2 id="task-title-{{ $task->id }}">
                    درخواست شمارهٔ {{ $purchase->id }}
                    ـ {{ $purchase->title }}
                </h2>

                <span class="inbox-status">
                    {{ $purchase->status_label }}
                </span>
            </header>

            <div class="inbox-task-body">
                <dl class="inbox-meta">
                    <div>
                        <dt>درخواست‌کننده:</dt>
                        <dd>
                            {{ $purchase->requester?->name ?? 'نامشخص' }}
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

                    <div>
                        <dt>مرحلهٔ رسیدگی:</dt>
                        <dd>
                            {{ match ($task->step) {
                                \App\Models\PurchaseTask::STEP_MANAGER_APPROVAL => 'تأیید مدیر',
                                \App\Models\PurchaseTask::STEP_PURCHASING => 'اقدام خرید',
                                default => 'نامشخص',
                            } }}
                        </dd>
                    </div>
                </dl>

                @if ($purchase->description)
                    <p class="inbox-description">{{ $purchase->description }}</p>
                @endif

                <h3 class="inbox-section-title">اقلام درخواست</h3>

                <div
                    class="inbox-table-scroll"
                    role="region"
                    aria-label="اقلام درخواست شمارهٔ {{ $purchase->id }}"
                    tabindex="0"
                >
                    <table class="inbox-table">
                        <thead>
                            <tr>
                                <th scope="col" class="number-column">ردیف</th>
                                <th scope="col">نام کالا یا خدمت</th>
                                <th scope="col" class="quantity-column">تعداد</th>
                                <th scope="col" class="unit-column">واحد</th>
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
                                        قلمی ثبت نشده است.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <h3 class="inbox-section-title">ثبت اقدام</h3>

                <div class="inbox-decision">
                    @if ($task->step === \App\Models\PurchaseTask::STEP_MANAGER_APPROVAL)
                        <div class="field inbox-officer-field">
                            <label for="officer-{{ $task->id }}">
                                مسئول خرید
                            </label>

                            <p
                                class="inbox-help"
                                id="officer-help-{{ $task->id }}"
                            >
                                برای تأیید درخواست، انتخاب مسئول خرید الزامی است.
                            </p>

                            <select
                                id="officer-{{ $task->id }}"
                                wire:model="officerIds.{{ $task->id }}"
                                aria-describedby="officer-help-{{ $task->id }}"
                            >
                                <option value="">انتخاب کنید</option>

                                @foreach ($officers as $officer)
                                    @if ((int) $officer->id !== (int) $purchase->requester_id)
                                        <option value="{{ $officer->id }}">
                                            {{ $officer->name }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="field">
                        <label for="comment-{{ $task->id }}">
                            توضیحات اقدام
                        </label>

                        <p
                            class="inbox-help"
                            id="comment-help-{{ $task->id }}"
                        >
                            برای رد، بازگشت، تکمیل یا عدم امکان خرید الزامی است.
                        </p>

                        <textarea
                            id="comment-{{ $task->id }}"
                            wire:model="comments.{{ $task->id }}"
                            aria-describedby="comment-help-{{ $task->id }}"
                            maxlength="5000"
                            rows="2"
                        ></textarea>
                    </div>

                    <div class="inbox-actions">
                        @if ($task->step === \App\Models\PurchaseTask::STEP_MANAGER_APPROVAL)
                            <button
                                type="button"
                                class="primary"
                                wire:click="decide({{ $task->id }}, 'approve')"
                                wire:loading.attr="disabled"
                            >
                                تأیید و ارجاع به خرید
                            </button>

                            <button
                                type="button"
                                class="secondary"
                                wire:click="decide({{ $task->id }}, 'return')"
                                wire:loading.attr="disabled"
                            >
                                بازگشت برای اصلاح
                            </button>

                            <button
                                type="button"
                                class="danger"
                                wire:click="decide({{ $task->id }}, 'reject')"
                                wire:confirm="آیا درخواست رد شود؟"
                                wire:loading.attr="disabled"
                            >
                                رد درخواست
                            </button>
                        @elseif ($task->step === \App\Models\PurchaseTask::STEP_PURCHASING)
                            <button
                                type="button"
                                class="primary"
                                wire:click="complete({{ $task->id }})"
                                wire:confirm="آیا خرید انجام شده و تکمیل آن ثبت شود؟"
                                wire:loading.attr="disabled"
                            >
                                ثبت تکمیل خرید
                            </button>

                            <button
                                type="button"
                                class="secondary"
                                wire:click="returnFromPurchase({{ $task->id }})"
                                wire:confirm="درخواست برای اصلاح به درخواست‌کننده برگردد؟"
                                wire:loading.attr="disabled"
                            >
                                بازگشت برای اصلاح
                            </button>

                            <button
                                type="button"
                                class="danger"
                                wire:click="markUnfulfillable({{ $task->id }})"
                                wire:confirm="درخواست با نتیجهٔ عدم امکان خرید بسته شود؟ این اقدام بازگشت برای اصلاح نیست."
                                wire:loading.attr="disabled"
                            >
                                اعلام عدم امکان خرید
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @empty
        <div class="inbox-empty" role="status">
            کار در انتظار اقدامی ندارید.
        </div>
    @endforelse

    @if ($tasks->hasPages())
        <div class="inbox-pagination">
            {{ $tasks->links() }}
        </div>
    @endif
</div>
