<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Validation\ValidationException;
use App\Models\TenderWaiverApprover;

class TenderWaiverApprovers
{
    /**
     * Resolve on submission only; persist this plan with the revision.
     * Never accept approver IDs from browser input.
     *
     * @return array<int, array{position: int, step: string, role: string, assignee_id: int, assignee_name: string}>
     */
    public function resolve(User $requester): array
    {
        $requester = User::query()->findOrFail($requester->getKey());
        if (empty($requester->manager_id)) {
            $this->fail(
                'برای حساب شما مدیر مستقیم تعیین نشده است. '
                    . 'لطفاً از مدیر سامانه بخواهید مدیر مستقیم شما را مشخص کند؛ '
                    . 'سپس همین پیش‌نویس را دوباره ارسال کنید.'
            );
        }

        // $steps = [
        //     ['manager', 'مدیر مستقیم', $requester->manager_id],
        //     ['commercial', 'مدیر بازرگانی', config('tender-waivers.approvers.commercial')],
        //     ['legal', 'حقوقی', config('tender-waivers.approvers.legal')],
        //     ['ceo', 'مدیرعامل', config('tender-waivers.approvers.ceo')],
        // ];
        $configuredApprovers = TenderWaiverApprover::query()
            ->pluck('user_id', 'role');

        $steps = [
            ['manager', 'مدیر مستقیم', $requester->manager_id],
            ['commercial', 'مدیر بازرگانی', $configuredApprovers->get('commercial')],
            ['legal', 'حقوقی', $configuredApprovers->get('legal')],
            ['ceo', 'مدیرعامل', $configuredApprovers->get('ceo')],
        ];

        $plan = [];

        foreach ($steps as $index => [$step, $role, $rawId]) {
            $id = filter_var($rawId, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]);

            if ($id === false) {
                $this->fail("تأییدکنندهٔ مرحلهٔ {$role} تنظیم نشده است.");
            }

            $assignee = User::query()->find($id);

            if ($assignee === null) {
                $this->fail("حساب تأییدکنندهٔ مرحلهٔ {$role} در سامانه موجود نیست.");
            }

            if ((int) $assignee->getKey() === (int) $requester->getKey()) {
                $this->fail("درخواست‌کننده نمی‌تواند تأییدکنندهٔ مرحلهٔ {$role} باشد.");
            }

            $plan[] = [
                'position' => $index + 1,
                'step' => $step,
                'role' => $role,
                'assignee_id' => (int) $assignee->getKey(),
                'assignee_name' => (string) $assignee->name,
            ];
        }

        return $plan;
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['workflow' => $message]);
    }
}
