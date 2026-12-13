<?php

namespace App\Livewire\Settings;

use App\Enums\TenderWaiverRole;
use App\Models\TenderWaiverApprover;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class TenderWaiverSettings extends Component
{
    public array $approvers = [
        'commercial' => '',
        'legal' => '',
        'ceo' => '',
    ];

    protected function ensureAuthorized(): void
    {
        $user = Auth::user();

        abort_unless(
            $user !== null
                && (bool) $user->can_manage_tender_waiver_settings,
            403,
            'اجازه مدیریت تنظیمات ترک تشریفات را ندارید.'
        );
    }

    public function mount(): void
    {
        $this->ensureAuthorized();

        foreach (TenderWaiverApprover::query()->get() as $approver) {
            $this->approvers[$approver->role->value] =
                (string) $approver->user_id;
        }
    }

    public function save(): void
    {
        $this->ensureAuthorized();

        $rules = [];
        $attributes = [];

        foreach (TenderWaiverRole::cases() as $role) {
            $key = 'approvers.' . $role->value;

            $rules[$key] = ['required', 'integer', 'exists:users,id'];
            $attributes[$key] = $role->label();
        }

        $validated = $this->validate(
            $rules,
            [
                'required' => 'انتخاب :attribute الزامی است.',
                'integer' => 'مقدار :attribute معتبر نیست.',
                'exists' => 'کاربر انتخاب‌شده برای :attribute موجود نیست.',
            ],
            $attributes
        );

        DB::transaction(function () use ($validated) {
            foreach (TenderWaiverRole::cases() as $role) {
                $approver = TenderWaiverApprover::query()
                    ->where('role', $role->value)
                    ->first();

                if ($approver === null) {
                    $approver = new TenderWaiverApprover();
                    $approver->role = $role;
                }

                // مدل guarded است؛ انتساب مستقیم و کنترل‌شده انجام می‌شود.
                $approver->user_id =
                    (int) $validated['approvers'][$role->value];

                $approver->updated_by = (int) Auth::id();
                $approver->save();
            }
        });

        session()->flash('status', 'تنظیمات تأییدکنندگان با موفقیت ذخیره شد.');
    }

    public function render()
    {
        $this->ensureAuthorized();

        return view('livewire.settings.tender-waiver-settings', [
            'roles' => TenderWaiverRole::cases(),
            'users' => User::query()
                ->orderBy('name')
                ->get(['id', 'name', 'ad_username']),
        ])
            ->layout('components.layouts.purchase')
            ->title('تنظیمات ترک تشریفات');
    }
}
