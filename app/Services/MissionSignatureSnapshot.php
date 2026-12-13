<?php

namespace App\Services;

use App\Models\User;

class MissionSignatureSnapshot
{
    public function __construct(
        private readonly TenderWaiverSignatureSnapshot $snapshots
    ) {
    }

    public function capture(User $signer): string
    {
        return $this->snapshots->capture($signer);
    }
}
