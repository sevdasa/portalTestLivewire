<?php

namespace App\Livewire\Missions;

use App\Models\MissionRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use App\Models\MissionCity;
use App\Models\MissionProvince;
use App\Enums\Missions\MissionFormSection;

class Form extends Component
{
    #[Locked]
    public ?int $missionId = null;

    public array $form = [];

    public function mount(?MissionRequest $mission = null): void
    {
        $this->form = array_fill_keys(
            array_keys($this->fields()),
            ''
        );
        if ($mission?->exists) {
            $this->authorizeDraft($mission);

            $this->missionId = $mission->id;

            $this->form = array_replace(
                $this->form,
                array_intersect_key(
                    $mission->draft_data ?? [],
                    $this->form
                )
            );
        }
    }

    private function authorizeDraft(MissionRequest $mission): void
    {
        abort_unless(
            (int) $mission->requester_id === (int) auth()->id(),
            403
        );

        abort_if(
            $mission->status !== 'draft',
            403,
            'فقط پیش‌نویس قابل ویرایش است.'
        );
    }

    private function fields(): array
    {
        $transports = [
            'plane' => 'هواپیما',
            'train' => 'قطار',
            'bus' => 'اتوبوس',
            'agency' => 'آژانس',
            'personal' => 'خودروی شخصی',
            'other' => 'سایر',
        ];

        return [
            'variant' => [
                'label' => 'نسخه فرم',
                'options' => ['QN' => 'QN', 'BKH' => 'BKH'],
            ],
            'personnel_number' => [
                'label' => 'شماره پرسنلی',
            ],
            'addressed_to' => [
                'label' => 'معاونت / مدیریت مخاطب',
            ],
            'subject' => [
                'label' => 'موضوع مأموریت',
                'type' => 'textarea',
            ],
            'province_id' => [
                'label' => 'استان مقصد',
            ],
            'city_id' => [
                'label' => 'شهر مقصد',
            ],

            'duration_days' => [
                'label' => 'مدت مأموریت به روز',
                'type' => 'number',
            ],
            'departure_date' => [
                'label' => 'تاریخ رفت ـ شمسی، مانند 1405/08/25',
            ],
            'departure_period' => [
                'label' => 'ساعت حرکت رفت',
                'type' => 'time',
            ],
            'return_date' => [
                'label' => 'تاریخ برگشت ـ شمسی',
            ],
            'return_period' => [
                'label' => 'ساعت حرکت برگشت',
                'type' => 'time',
            ],
            'departure_transport' => [
                'label' => 'وسیله نقلیه رفت',
                'options' => $transports,
            ],
            'departure_transport_other' => [
                'label' => 'توضیح وسیله رفت، در صورت انتخاب سایر',
            ],
            'return_transport' => [
                'label' => 'وسیله نقلیه برگشت',
                'options' => $transports,
            ],
            'return_transport_other' => [
                'label' => 'توضیح وسیله برگشت، در صورت انتخاب سایر',
            ],
            'accommodation' => [
                'label' => 'محل اسکان',
                'options' => [
                    'camp' => 'کمپ',
                    'hotel' => 'هتل',
                    'other' => 'سایر',
                ],
            ],
            'accommodation_other' => [
                'label' => 'توضیح اسکان، در صورت انتخاب سایر',
            ],
            'needs_advance' => [
                'label' => 'نیاز به تنخواه',
                'options' => [
                    '1' => 'دارد',
                    '0' => 'ندارد',
                ],
            ],
            'advance_amount' => [
                'label' => 'مبلغ تنخواه ـ ریال',
                'type' => 'number',
            ],
            'national_id' => [
                'label' => 'کد ملی',
            ],
            'birth_date' => [
                'label' => 'تاریخ تولد ـ شمسی',
            ],
            'mobile' => [
                'label' => 'تلفن همراه',
            ],
        ];
    }

    protected function rules(): array
    {
        $rules = [
            'form' => [
                'required',
                'array:' . implode(',', array_keys($this->fields())),
            ],

        ];

        foreach ($this->fields() as $key => $field) {
            $rules["form.$key"] = isset($field['options'])
                ? ['nullable', Rule::in(array_keys($field['options']))]
                : ['nullable', 'string', 'max:250'];
        }

        $rules['form.variant'] = [
            'required',
            Rule::in(['QN', 'BKH']),
        ];

        $rules['form.subject'] = [
            'nullable',
            'string',
            'max:4000',
        ];

        $rules['form.duration_days'] = [
            'nullable',
            'integer',
            'min:1',
            'max:365',
        ];

        $rules['form.advance_amount'] = [
            'nullable',
            'integer',
            'min:0',
            'max:999999999999999',
        ];

        $rules['form.national_id'] = [
            'nullable',
            'regex:/^[0-9]{10}$/',
        ];

        $rules['form.mobile'] = [
            'nullable',
            'regex:/^09[0-9]{9}$/',
        ];
        $rules['form.province_id'] = [
            'nullable',
            'integer',
            Rule::exists('mission_provinces', 'id')
                ->where('is_active', true),
        ];

        $rules['form.city_id'] = [
            'nullable',
            'integer',
            Rule::exists('mission_cities', 'id')
                ->where(
                    'province_id',
                    $this->form['province_id'] ?: null
                )
                ->where('is_active', true),
        ];

        $rules['form.variant'] = ['required', Rule::in(['QN', 'BKH'])];
        $rules['form.departure_period'] = ['nullable', 'date_format:H:i'];
        $rules['form.return_period'] = ['nullable', 'date_format:H:i'];

        return $rules;
    }

    protected function validationAttributes(): array
    {
        $attributes = [];

        foreach ($this->fields() as $key => $field) {
            $attributes["form.$key"] = $field['label'];
        }

        return $attributes;
    }
    protected function messages(): array
    {
        return [
            'form.variant.required' => 'لطفاً نوع فرم مأموریت را انتخاب کنید.',
            'form.variant.in' => 'نوع فرم مأموریت باید BK یا QN باشد.',
            'form.departure_period.date_format' => 'ساعت حرکت رفت را به‌صورت ساعت و دقیقه وارد کنید.',
            'form.return_period.date_format' => 'ساعت حرکت برگشت را به‌صورت ساعت و دقیقه وارد کنید.',

        ];
    }

    private function persist(bool $submit)
    {
        abort_unless(auth()->check(), 403);

        // تبدیل ارقام فارسی و عربی به انگلیسی
        foreach ($this->form as $key => $value) {
            if (is_string($value)) {
                $this->form[$key] = trim(strtr($value, [
                    '۰' => '0',
                    '۱' => '1',
                    '۲' => '2',
                    '۳' => '3',
                    '۴' => '4',
                    '۵' => '5',
                    '۶' => '6',
                    '۷' => '7',
                    '۸' => '8',
                    '۹' => '9',
                    '٠' => '0',
                    '١' => '1',
                    '٢' => '2',
                    '٣' => '3',
                    '٤' => '4',
                    '٥' => '5',
                    '٦' => '6',
                    '٧' => '7',
                    '٨' => '8',
                    '٩' => '9',
                ]));
            }
        }
        $this->form = array_replace($this->form, $this->requesterFields());

        $validated = $this->validate();

        $validated = $this->validate();
        $city = ! empty($validated['form']['city_id'])
            ? MissionCity::query()
            ->with('province')
            ->findOrFail($validated['form']['city_id'])
            : null;

        // نام‌ها برای نمایش فعلی و نگهداری اطلاعات فرم ذخیره می‌شوند.
        // هنگام ارسال نهایی نیز دوباره از دیتابیس خوانده خواهند شد.
        $validated['form']['destination'] = $city?->name;

        $validated['form']['destination_province'] =
            $city?->province?->name;

        $missionId = DB::transaction(function () use ($validated, $submit) {
            if ($this->missionId !== null) {
                $mission = MissionRequest::query()
                    ->lockForUpdate()
                    ->findOrFail($this->missionId);

                $this->authorizeDraft($mission);
            } else {
                $mission = new MissionRequest();

                $mission->requester_id = auth()->id();
                $mission->status = 'draft';
                $mission->current_version = 0;
            }

            $mission->draft_data = $validated['form'];
            $mission->save();
            if ($submit) {
                app(\App\Services\MissionWorkflow::class)->submit(
                    $mission->id,
                    auth()->user()
                );
            }

            return $mission->id;
        }, 3);

        session()->flash(
            'mission_status',
            $submit
                ? 'درخواست ثبت و برای مسئول مرحلهٔ اول ارسال شد.'
                : 'پیش‌نویس ذخیره شد.'
        );

        return $this->redirectRoute('missions.index');
    }
    public function updatedFormProvinceId(): void
    {
        $this->form['city_id'] = '';

        $this->resetValidation(['form.province_id', 'form.city_id']);
    }

    public function save()
    {
        return $this->persist(false);
    }

    public function submit()
    {
        return $this->persist(true);
    }
    private function requesterFields(): array
    {
        $requester = auth()->user();
        abort_if($requester === null, 403);

        $requester->refresh();

        return [
            // 'addressed_to' => $requester->mission_addressee,
            'addressed_to' => $requester->manager?->name,
        ];
    }

    public function render()
    {
        $provinces = MissionProvince::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        $cities = MissionCity::query()
            ->where('is_active', true)
            ->where(
                'province_id',
                $this->form['province_id'] ?: null
            )
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('livewire.missions.form', [
            'fields' => $this->fields(),
            'sections' => MissionFormSection::cases(),
            'provinces' => $provinces,
            'cities' => $cities,
            'requesterFields' => $this->requesterFields(),
        ])->layout('components.layouts.purchase', [
            'title' => 'درخواست مأموریت',
        ]);
    }
}
