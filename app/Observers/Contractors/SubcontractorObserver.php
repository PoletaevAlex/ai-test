<?php

namespace App\Observers\Contractors;

use App\Enums\Contracts\ContractTypeEnum;
use App\Models\Contracts\Subcontractor;

class SubcontractorObserver
{
    public function creating(Subcontractor $customer): void
    {
        $customer->type = ContractTypeEnum::SUBCONTRACT->value;
        $customer->system_number = (Subcontractor::max('system_number') ?: 0) + 1;
    }
}
