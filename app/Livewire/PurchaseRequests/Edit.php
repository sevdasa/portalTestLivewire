<?php

namespace App\Livewire\PurchaseRequests;

use App\Models\PurchaseRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;

class Edit extends Create
{
    #[Locked]
    public int $requestId;

    public function mount(int $requestId): void
    {
        abort_unless(Auth::check(), 401);

        $request = PurchaseRequest::query()
            ->where('requester_id', Auth::id())
            ->with('items')
            ->findOrFail($requestId);

        $this->ensureEditable($request);

        $this->requestId = $request->id;
        $this->title = $request->title;
        $this->description = $request->description ?? '';
        $this->required_date =
            $request->required_date?->format('Y-m-d') ?? '';

        $this->items = $request->items
            ->map(fn ($item) => [
                'name' => $item->name,
                'quantity' => (string) $item->quantity,
                'unit' => $item->unit,
            ])
            ->values()
            ->all();

        if ($this->items === []) {
            $this->items = [
                ['name' => '', 'quantity' => '1', 'unit' => 'عدد'],
            ];
        }
    }

    public function save(): void
    {
        abort_unless(Auth::check(), 401);

        $this->savedRequestId = null;
        $this->submitted = false;

        $this->title = trim($this->title);
        $this->description = trim($this->description);

        foreach ($this->items as $index => $item) {
            $this->items[$index]['name'] = trim($item['name'] ?? '');
            $this->items[$index]['unit'] = trim($item['unit'] ?? '');
        }

        $validated = $this->validate();

        DB::transaction(function () use ($validated) {
            $request = PurchaseRequest::query()
                ->where('requester_id', Auth::id())
                ->lockForUpdate()
                ->findOrFail($this->requestId);

            // حتی اگر وضعیت بعد از بازشدن صفحه تغییر کرده باشد،
            // اجازهٔ ویرایش درخواست ارسال‌شده را نمی‌دهیم.
            $this->ensureEditable($request);

            $request->title = $validated['title'];
            $request->description = $validated['description'] ?: null;
            $request->required_date = $validated['required_date'] ?: null;
            $request->save();

            // فقط اقلام همین درخواست قابل‌ویرایش جایگزین می‌شوند.
            $request->items()->delete();
            $request->items()->createMany($validated['items']);
        });

        $this->resetValidation();
        $this->savedRequestId = $this->requestId;
    }

    private function ensureEditable(PurchaseRequest $request): void
    {
        abort_unless(
            in_array($request->status, [
                PurchaseRequest::STATUS_DRAFT,
                PurchaseRequest::STATUS_RETURNED,
            ], true),
            403,
            'فقط پیش‌نویس یا درخواست برگشتی قابل ویرایش است.'
        );
    }

    public function render()
    {
        return view('livewire.purchase-requests.create', [
            'editing' => true,
        ])->layout('components.layouts.purchase');
    }
}
