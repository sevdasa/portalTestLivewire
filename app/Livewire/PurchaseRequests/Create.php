<?php

namespace App\Livewire\PurchaseRequests;

use App\Models\PurchaseRequest;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use App\Services\PurchaseWorkflow;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;

class Create extends Component
{
    public string $title = '';

    public string $description = '';

    public string $required_date = '';

    public array $items = [
        [
            'name' => '',
            'quantity' => '1',
            'unit' => 'عدد',
        ],
    ];

    #[Locked]
    public ?int $savedRequestId = null;

    #[Locked]
    public bool $submitted = false;

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:10000'],
            'required_date' => ['nullable', 'date_format:Y-m-d'],

            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*' => ['array:name,quantity,unit'],
            'items.*.name' => ['required', 'string', 'max:200'],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
                'max:999999999',
            ],

            'items.*.unit' => ['required', 'string', 'max:30'],
        ];
    }

    protected function messages(): array
    {
        return [
            'title.required' => 'عنوان درخواست را وارد کنید.',
            'title.max' => 'عنوان نباید بیشتر از ۲۰۰ کاراکتر باشد.',
            'description.max' => 'توضیحات بیش از حد طولانی است.',
            'required_date.date_format' => 'تاریخ معتبر وارد کنید.',

            'items.required' => 'حداقل یک قلم کالا وارد کنید.',
            'items.min' => 'حداقل یک قلم کالا لازم است.',
            'items.max' => 'حداکثر ۱۰۰ قلم کالا قابل ثبت است.',

            'items.*.name.required' => 'نام کالا را وارد کنید.',
            'items.*.name.max' => 'نام کالا نباید بیشتر از ۲۰۰ کاراکتر باشد.',

            'items.*.quantity.required' => 'تعداد را وارد کنید.',
            'items.*.quantity.integer' => 'تعداد باید عدد صحیح و بدون اعشار باشد.',
            'items.*.quantity.min' => 'تعداد باید حداقل ۱ باشد.',
            'items.*.quantity.max' => 'تعداد واردشده بیش از حد مجاز است.',

            'items.*.unit.required' => 'واحد را وارد کنید.',
            'items.*.unit.max' => 'واحد نباید بیشتر از ۳۰ کاراکتر باشد.',
        ];
    }

    public function addItem(): void
    {
        if (count($this->items) >= 100) {
            $this->addError('items', 'حداکثر ۱۰۰ قلم کالا قابل ثبت است.');

            return;
        }

        $this->items[] = [
            'name' => '',
            'quantity' => '1',
            'unit' => 'عدد',
        ];
    }

    public function removeItem(int $index): void
    {
        if (count($this->items) <= 1) {
            return;
        }

        unset($this->items[$index]);

        $this->items = array_values($this->items);

        $this->resetValidation();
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

        $request = DB::transaction(function () use ($validated) {
            // $request = PurchaseRequest::create([
            //     'title' => $validated['title'],
            //     'description' => $validated['description'] ?: null,
            //     'required_date' => $validated['required_date'] ?: null,
            //     'status' => 'draft',
            // ]);
            $request = new PurchaseRequest();
            $request->title = $validated['title'];
            $request->description = $validated['description'] ?: null;
            $request->required_date = $validated['required_date'] ?: null;
            $request->status = PurchaseRequest::STATUS_DRAFT;
            $request->requester_id = Auth::id();
            $request->save();


            $request->items()->createMany($validated['items']);

            return $request;
        });

        $this->reset([
            'title',
            'description',
            'required_date',
            'items',
        ]);

        $this->resetValidation();

        $this->savedRequestId = $request->id;
    }
    public function submitToManager(PurchaseWorkflow $workflow): void
    {
        abort_unless(Auth::check(), 401);
        abort_if($this->savedRequestId === null, 404);

        $this->resetValidation('workflow');

        $workflow->submit(
            $this->savedRequestId,
            Auth::user()
        );

        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.purchase-requests.create')
            ->layout('components.layouts.purchase');
    }
}
