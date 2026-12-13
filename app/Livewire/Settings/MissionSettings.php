<?php

namespace App\Livewire\Settings;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class MissionSettings extends Component
{
    public array $approvers = [
        'QN' => [
            'deputy_id' => '',
            'hr_id' => '',
            'ceo_id' => '',
        ],
        'BKH' => [
            'hr_id' => '',
            'ceo_id' => '',
        ],
    ];

    public array $seniorIds = [];

    private function authorizeManager(): void
    {
        abort_unless(
            (bool) auth()->user()?->can_manage_mission_settings,
            403
        );
    }

    public function mount(): void
    {
        $this->authorizeManager();

        $settings = DB::table('mission_settings')
            ->get()
            ->keyBy('variant');

        foreach ($this->approvers as $variant => $roles) {
            $setting = $settings->get($variant);

            foreach (array_keys($roles) as $role) {
                $this->approvers[$variant][$role] =
                    (string) ($setting?->{$role} ?? '');
            }
        }

        $this->seniorIds = DB::table('mission_senior_users')
            ->pluck('user_id')
            ->map(fn ($id) => (string) $id)
            ->all();
    }

    protected function rules(): array
    {
        return [
            'approvers' => ['required', 'array:QN,BKH'],

            'approvers.QN' => [
                'required',
                'array:deputy_id,hr_id,ceo_id',
            ],

            'approvers.QN.deputy_id' => [
                'required', 'integer', 'exists:users,id',
            ],

            'approvers.QN.hr_id' => [
                'required', 'integer', 'exists:users,id',
            ],

            'approvers.QN.ceo_id' => [
                'required', 'integer', 'exists:users,id',
            ],

            'approvers.BKH' => [
                'required',
                'array:hr_id,ceo_id',
            ],

            'approvers.BKH.hr_id' => [
                'required', 'integer', 'exists:users,id',
            ],

            'approvers.BKH.ceo_id' => [
                'required', 'integer', 'exists:users,id',
            ],

            'seniorIds' => ['array'],

            'seniorIds.*' => [
                'integer',
                'distinct',
                'exists:users,id',
            ],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'approvers.QN.deputy_id' => 'معاون نسخه QN',
            'approvers.QN.hr_id' => 'منابع انسانی نسخه QN',
            'approvers.QN.ceo_id' => 'مدیرعامل نسخه QN',
            'approvers.BKH.hr_id' => 'منابع انسانی نسخه BKH',
            'approvers.BKH.ceo_id' => 'مدیرعامل نسخه BKH',
            'seniorIds.*' => 'کاربر مدیر ارشد',
        ];
    }

    public function save(): void
    {
        // بررسی مجدد مجوز در هر بار ذخیره، نه فقط هنگام باز شدن صفحه
        $this->authorizeManager();

        $validated = $this->validate();

        DB::transaction(function () use ($validated) {
            DB::table('mission_settings')
                ->orderBy('variant')
                ->lockForUpdate()
                ->get();

            foreach (['QN', 'BKH'] as $variant) {
                $roles = $validated['approvers'][$variant];

                $existing = DB::table('mission_settings')
                    ->where('variant', $variant)
                    ->first();

                $values = [
                    'deputy_id' => $variant === 'QN'
                        ? (int) $roles['deputy_id']
                        : null,

                    'hr_id' => (int) $roles['hr_id'],
                    'ceo_id' => (int) $roles['ceo_id'],
                    'updated_by' => auth()->id(),
                    'updated_at' => now(),
                ];

                if ($existing) {
                    DB::table('mission_settings')
                        ->where('id', $existing->id)
                        ->update($values);
                } else {
                    DB::table('mission_settings')->insert([
                        'variant' => $variant,
                        'created_at' => now(),
                        ...$values,
                    ]);
                }
            }

            DB::table('mission_senior_users')->delete();

            foreach ($validated['seniorIds'] as $userId) {
                DB::table('mission_senior_users')->insert([
                    'user_id' => (int) $userId,
                ]);
            }
        }, 3);

        session()->flash(
            'mission_settings_status',
            'تنظیمات مأموریت با موفقیت ذخیره شد.'
        );
    }

    public function render()
{
    $this->authorizeManager();

    return view('livewire.settings.mission-settings', [
        'users' => User::query()
            ->orderBy('name')
            ->get(['id', 'name', 'ad_username']),
    ])->layout('components.layouts.purchase', [
        'title' => 'تنظیمات مأموریت',
    ]);
}

}
