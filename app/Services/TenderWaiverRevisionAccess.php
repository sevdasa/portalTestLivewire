<?php

namespace App\Services;

use App\Models\TenderWaiverRevision;
use App\Models\User;

class TenderWaiverRevisionAccess
{
    public function authorize(
        TenderWaiverRevision $revision,
        User $user,
    ): void {
        $waiver = $revision->waiver;

        abort_if($waiver === null, 404);

        $isRequester = (int) $waiver->requester_id
            === (int) $user->getKey();

        /*
         * تأییدکننده از زمان فعال‌شدن وظیفه خود می‌تواند
         * نسخه را ببیند؛ تخصیص یک مرحله آینده کافی نیست.
         *
         * پس از اقدام نیز دسترسی برای مشاهده سابقه حفظ می‌شود.
         */
        $isParticipant = $revision->tasks()
            ->where('assignee_id', $user->getKey())
            ->whereIn('status', [
                'pending',
                'approved',
                'returned',
                'rejected',
            ])
            ->exists();

        abort_unless(
            $isRequester || $isParticipant,
            403,
            'اجازه مشاهده این نسخه از درخواست را ندارید.'
        );
    }
}
